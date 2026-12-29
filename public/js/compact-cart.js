document.addEventListener('DOMContentLoaded', function () {

    const page = document.getElementById('compactCartPage');

    if (!page) return;

    const token = document
        .querySelector('meta[name="csrf-token"]')
        ?.content;

    let busy = false;

    page.addEventListener('click', async function (event) {

        const button = event.target.closest('[data-cp-qty]');

        if (!button || busy) return;

        const row = button.closest('.cp-cart-item');
        const input = row.querySelector('.cp-qty-value');

        const currentQty = Number(input.value);

        const qty = button.dataset.cpQty === 'plus'
            ? currentQty + 1
            : Math.max(1, currentQty - 1);

        if (qty === currentQty) return;

        busy = true;

        page.setAttribute('aria-busy', 'true');

        const buttons = page.querySelectorAll('[data-cp-qty]');

        buttons.forEach(button => {
            button.disabled = true;
        });

        try {

            const response = await fetch(page.dataset.updateUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token
                },

                body: JSON.stringify({
                    rowId: row.dataset.rowid,
                    qty: qty
                })

            });

            const data = await response.json();

            if (!response.ok || !data.success) {

                throw new Error(
                    data.msg ||
                    data.message ||
                    'No se pudo actualizar el carrito.'
                );

            }

            input.value = data.qty;

            row.querySelector('.cp-item-total').textContent =
                'S/ ' + data.subtotalItem;

            document.getElementById('subtotal-general').textContent =
                'S/ ' + data.subtotalGeneral;

            document.getElementById('igv').textContent =
                'S/ ' + data.igv;

            document.getElementById('cart-total').textContent =
                'S/ ' + data.total;

            document.getElementById('cpItemCount').textContent =
                data.count;

            if (window.CompactCart) {

                window.CompactCart.updateCount(data.count);

            } else {

                document.querySelectorAll('#cartCount, #cartCount1')
                    .forEach(element => {
                        element.textContent = data.count;
                    });

            }

        } catch (error) {

            Swal.fire({
                icon: 'error',
                title: 'No se pudo actualizar',
                text: error.message,
                confirmButtonColor: '#f5820b'
            });

        } finally {

            busy = false;

            page.removeAttribute('aria-busy');

            buttons.forEach(button => {

                const row = button.closest('.cp-cart-item');

                const qty = Number(
                    row.querySelector('.cp-qty-value').value
                );

                button.disabled =
                    button.dataset.cpQty === 'minus' && qty <= 1;

            });

        }

    });

    // Evitar navegación mientras se actualizan las cantidades.

    document.addEventListener('click', function (event) {

        if (
            busy &&
            event.target.closest('[data-cco-open], .cp-button')
        ) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }

    }, true);

    // Confirmación antes de eliminar o vaciar.

    page.addEventListener('submit', async function (event) {

        const form = event.target;

        if (
            !form.matches('[data-cp-remove], [data-cp-clear]')
        ) return;

        event.preventDefault();

        if (busy) return;

        const clearAll = form.hasAttribute('data-cp-clear');

        const result = await Swal.fire({

            icon: 'warning',

            title: clearAll
                ? '¿Vaciar carrito?'
                : '¿Eliminar producto?',

            text: clearAll
                ? 'Se eliminarán todos los productos.'
                : 'Este producto se retirará de tu carrito.',

            showCancelButton: true,

            confirmButtonText: 'Sí, eliminar',

            cancelButtonText: 'Cancelar',

            confirmButtonColor: '#f5820b'

        });

        if (result.isConfirmed && !busy) {

            busy = true;

            form.submit();

        }

    });

});