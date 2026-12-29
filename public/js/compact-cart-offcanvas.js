(function ($) {

    'use strict';

    $(function () {

        const drawer = $('#compactCartDrawer');
        const overlay = $('#compactCartOverlay');
        const content = $('#compactCartContent');

        if (!drawer.length) return;

        const token = $('meta[name="csrf-token"]')
            .attr('content');

        let busy = false;
        let previousFocus = null;
        let refreshRequest = null;

        /* =====================================
           CONTADORES
        ===================================== */

        function updateCount(count) {

            $('#cartCount, #cartCount1').text(count);

        }

        /* =====================================
           MENSAJES
        ===================================== */

        function showError(message) {

            if (window.Swal) {

                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo completar',
                    text: message
                });

            } else {

                alert(message);

            }

        }

        /* =====================================
           ACTUALIZAR CONTENIDO
        ===================================== */

        function refreshCart() {

            if (refreshRequest) {
                refreshRequest.abort();
            }

            content.addClass('is-loading');

            const scrollTop = content
                .find('.cco-items')
                .scrollTop() || 0;

            const request = $.ajax({

                url: drawer.data('content-url'),
                method: 'GET',
                dataType: 'json',
                cache: false,

                success: function (response) {

                    if (response.success) {

                        content.html(response.html);

                        updateCount(response.count);

                        content.find('.cco-items')
                            .scrollTop(scrollTop);

                    }

                },

                error: function (xhr, status) {

                    if (status !== 'abort') {

                        showError(
                            'No se pudo cargar el carrito.'
                        );

                    }

                }

            });

            refreshRequest = request;

            request.always(function () {

                if (refreshRequest === request) {

                    refreshRequest = null;
                    content.removeClass('is-loading');

                }

            });

            return request;

        }

        /* =====================================
           ABRIR CARRITO
        ===================================== */

        function openCart() {

            if (!drawer.hasClass('is-open')) {

                previousFocus = document.activeElement;

                drawer
                    .removeAttr('inert')
                    .addClass('is-open')
                    .attr('aria-hidden', 'false');

                overlay
                    .addClass('is-open')
                    .attr('aria-hidden', 'false');

                $('[data-cco-open]')
                    .attr('aria-expanded', 'true');

                $('body').addClass('cco-lock');

                drawer.find('.cco-close').trigger('focus');

            }

            return refreshCart();

        }

        /* =====================================
           CERRAR CARRITO
        ===================================== */

        function closeCart() {

            if (previousFocus && previousFocus.isConnected) {

                previousFocus.focus();

            } else {

                $('[data-cco-open]').first().trigger('focus');

            }

            drawer
                .removeClass('is-open')
                .attr('aria-hidden', 'true')
                .attr('inert', '');

            overlay
                .removeClass('is-open')
                .attr('aria-hidden', 'true');

            $('[data-cco-open]')
                .attr('aria-expanded', 'false');

            $('body').removeClass('cco-lock');

        }

        /* =====================================
           EVENTOS DE APERTURA Y CIERRE
        ===================================== */

        $(document).on('click', '[data-cco-open]', function (e) {

            e.preventDefault();

            openCart();

        });

        $(document).on('click', '[data-cco-close]', function () {

            closeCart();

        });

        overlay.on('click', closeCart);

        $(document).on('keydown', function (e) {

            if (!drawer.hasClass('is-open')) return;

            if (e.key === 'Escape') {

                closeCart();

            }

            // Mantener la navegación por teclado dentro del panel
            if (e.key === 'Tab') {

                const elements = drawer.find(
                    'a[href], button:not(:disabled), input:not(:disabled)'
                ).filter(':visible').toArray();

                if (!elements.length) return;

                const first = elements[0];
                const last = elements[elements.length - 1];

                if (e.shiftKey &&
                    (document.activeElement === first ||
                    !drawer[0].contains(document.activeElement))) {

                    e.preventDefault();
                    last.focus();

                } else if (!e.shiftKey &&
                    (document.activeElement === last ||
                    !drawer[0].contains(document.activeElement))) {

                    e.preventDefault();
                    first.focus();

                }

            }

        });

        /* =====================================
           OPERACIONES AJAX
        ===================================== */

        function mutateCart(url, data) {

            if (busy) return;

            busy = true;

            content.addClass('is-loading');

            $.ajax({

                url: url,
                method: 'POST',
                dataType: 'json',

                data: Object.assign({
                    _token: token
                }, data),

                success: function (response) {

                    if (!response.success) {

                        busy = false;
                        content.removeClass('is-loading');

                        showError(
                            response.msg ||
                            'No se pudo actualizar el carrito.'
                        );

                        return;

                    }

                    updateCount(response.count);

                    // Mantener consistencia en las páginas
                    // del carrito completo y del checkout.
                    if ($('#checkoutForm').length ||
                        $('#subtotal-general').length) {

                        window.location.reload();
                        return;

                    }

                    refreshCart().always(function () {

                        busy = false;

                        if (drawer.hasClass('is-open')) {
                            drawer.find('.cco-close')
                                .trigger('focus');
                        }

                    });

                },

                error: function (xhr) {

                    busy = false;

                    content.removeClass('is-loading');

                    showError(
                        xhr.responseJSON?.msg ||
                        xhr.responseJSON?.message ||
                        'Inténtalo nuevamente.'
                    );

                }

            });

        }

        /* =====================================
           MODIFICAR CANTIDADES
        ===================================== */

        $(document).on('click', '.cco-qty-btn', function () {

            if (busy) return;

            const button = $(this);

            const rowId = button.data('rowid');

            const input = button
                .closest('.cco-quantity')
                .find('.cco-qty-input');

            let qty = parseInt(input.val(), 10) || 1;

            if (button.data('action') === 'plus') {

                qty++;

            } else {

                qty = Math.max(1, qty - 1);

            }

            if (qty === parseInt(input.val(), 10)) return;

            mutateCart(drawer.data('update-url'), {

                rowId: rowId,
                qty: qty

            });

        });

        /* =====================================
           ELIMINAR PRODUCTOS
        ===================================== */

        $(document).on('click', '.cco-remove', function () {

            mutateCart(drawer.data('remove-url'), {

                rowId: $(this).data('rowid')

            });

        });

        /* =====================================
           INTERFAZ GLOBAL
        ===================================== */

        window.CompactCart = {

            open: openCart,
            close: closeCart,
            refresh: refreshCart,
            updateCount: updateCount

        };

    });

})(jQuery);