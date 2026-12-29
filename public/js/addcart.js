/* Compact Cart — seleccionar cantidad y variantes únicamente de la ficha activa. */
$(function () {
    'use strict';

    let addingProduct = false;

    function notify(icon, title, message) {
        if (window.Swal) {
            Swal.fire({ icon, titleText: title, text: message || '', confirmButtonColor: '#f5820b' });
        } else {
            window.alert(title + (message ? ': ' + message : ''));
        }
    }

    $(document)
        .off('click.compactAddcart', '.addcart')
        .on('click.compactAddcart', '.addcart', function (e) {
            e.preventDefault();

            if (addingProduct || this.disabled || this.getAttribute('aria-disabled') === 'true') return;

            const button = $(this);
            const choose = button.closest('[data-cpd-choose-url]');
            if (choose.length) {
                window.location.href = choose.attr('data-cpd-choose-url');
                return;
            }

            const purchase = button.closest('[data-cpd-purchase]');
            const token = $('meta[name="csrf-token"]').attr('content');
            const id = button.data('id');
            let qty = 1, color_id = null, size_id = null;

            if (purchase.length) {
                const quantity = purchase.find('#qty');
                qty = Number(quantity.val());
                const max = Number(quantity.attr('max'));
                if (!Number.isInteger(qty) || qty < 1 || (Number.isFinite(max) && qty > max)) {
                    notify('warning', 'Cantidad no válida', 'Verifica la cantidad disponible.');
                    return;
                }
                color_id = purchase.find('input[name="color_id"]:checked').val() || null;
                size_id = purchase.find('input[name="size_id"]:checked').val() || null;
            }
            if (!id || !token) {
                notify('warning', 'No se pudo agregar', 'Actualiza la página y vuelve a intentar.');
                return;
            }

            const originalHtml = button.html();
            addingProduct = true;
            button.prop('disabled', true).attr('aria-disabled', 'true')
                .addClass('is-adding').html('<i class="fas fa-spinner fa-spin"></i> Agregando...');

            $.ajax({
                url: purchase.attr('data-add-url') || '/add',
                method: 'POST',
                dataType: 'json',
                data: { _token: token, id, qty, color_id, size_id },
                success: function (response) {
                    if (!response.status) {
                        notify('warning', 'No se pudo agregar', response.msg || 'Verifica el producto.');
                        return;
                    }
                    $('#cartCount, #cartCount1').text(response.count);
                    if (window.CompactCart) {
                        window.CompactCart.open();
                    } else {
                        if (window.Swal) {
                            Swal.fire({
                                toast: true, position: 'top-end', icon: 'success',
                                titleText: response.msg || 'Producto agregado',
                                showConfirmButton: false, timer: 2500
                            });
                        } else {
                            notify('success', 'Producto agregado');
                        }
                    }
                },
                error: function (xhr) {
                    notify('error', 'No se pudo agregar el producto',
                        xhr.responseJSON?.message || 'Inténtalo nuevamente.');
                },
                complete: function () {
                    addingProduct = false;
                    button.prop('disabled', false).removeAttr('aria-disabled')
                        .removeClass('is-adding').html(originalHtml);
                }
            });
        });
});
