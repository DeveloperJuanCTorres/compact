$(function () {

    'use strict';

    let addingProduct = false;

    $(document).on('click', '.addcart', function (e) {

        e.preventDefault();

        if (addingProduct) return;

        const button = $(this);

        const token = $('meta[name="csrf-token"]')
            .attr('content');

        const id = button.data('id');

        const qty = parseInt($('#qty').val(), 10) || 1;

        const color_id = $('input[name="color_id"]:checked')
            .val() || null;

        const size_id = $('input[name="size_id"]:checked')
            .val() || null;

        const originalHtml = button.html();

        addingProduct = true;

        button
            .prop('disabled', true)
            .attr('aria-disabled', 'true')
            .addClass('is-adding')
            .html(
                '<i class="fas fa-spinner fa-spin"></i> Agregando...'
            );

        $.ajax({

            url: '/add',
            method: 'POST',
            dataType: 'json',

            data: {

                _token: token,
                id: id,
                qty: qty,
                color_id: color_id,
                size_id: size_id

            },

            success: function (response) {

                if (response.status) {

                    $('#cartCount, #cartCount1')
                        .text(response.count);

                    if (window.CompactCart) {

                        window.CompactCart.open();

                    } else {

                        Swal.fire({

                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.msg,
                            showConfirmButton: false,
                            timer: 2500

                        });

                    }

                } else {

                    Swal.fire({

                        icon: 'warning',
                        title: 'No se pudo agregar',
                        text: response.msg ||
                            'Verifica el producto seleccionado.'

                    });

                }

            },

            error: function (xhr) {

                Swal.fire({

                    icon: 'error',
                    title: 'No se pudo agregar el producto',
                    text: xhr.responseJSON?.message ||
                        'Inténtalo nuevamente.'

                });

            },

            complete: function () {

                addingProduct = false;

                button
                    .prop('disabled', false)
                    .removeAttr('aria-disabled')
                    .removeClass('is-adding')
                    .html(originalHtml);

            }

        });

    });

});