document.addEventListener('DOMContentLoaded', function () {

    const offers = document.getElementById('compactOffers');
    const container = document.getElementById('productContainer');
    const spinner = document.getElementById('loadingSpinner');

    if (!offers || !container || !spinner) return;

    const offersUrl = new URL(
        offers.dataset.offersUrl,
        window.location.href
    );

    let activeRequest = null;

    /* =====================================
       PRODUCTOS CON VARIANTES
    ===================================== */

    function prepareProductCards() {

        container.querySelectorAll('[data-cof-detail]')
            .forEach(function (card) {

                const button = card.querySelector('.addcart');

                if (!button) return;

                button.textContent =
                    card.dataset.cofLabel || 'Ver detalle';

                button.setAttribute(
                    'aria-label',
                    button.textContent
                );

            });

    }

    prepareProductCards();

    // Interceptar antes del evento global de addcart.js.

    container.addEventListener('click', function (event) {

        const button = event.target.closest('.addcart');

        if (!button) return;

        const card = button.closest('[data-cof-detail]');

        if (!card) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        window.location.href = card.dataset.cofDetail;

    }, true);

    /* =====================================
       PAGINACIÓN AJAX
    ===================================== */

    async function fetchProducts(url, pushHistory = true) {

        if (activeRequest) {

            activeRequest.abort();

        }

        const controller = new AbortController();

        activeRequest = controller;

        spinner.hidden = false;

        container.setAttribute('aria-busy', 'true');

        try {

            const response = await fetch(url, {

                headers: {
                    'Accept': 'text/html'
                },

                signal: controller.signal

            });

            if (!response.ok) {

                throw new Error('Error al cargar las ofertas.');

            }

            const html = await response.text();

            if (controller.signal.aborted) return;

            const parser = new DOMParser();

            const documentResponse = parser.parseFromString(
                html,
                'text/html'
            );

            const updatedContainer =
                documentResponse.getElementById('productContainer');

            const partial =
                documentResponse.querySelector('[data-cof-list]');

            if (updatedContainer) {

                container.innerHTML =
                    updatedContainer.innerHTML;

            } else if (partial) {

                container.innerHTML =
                    partial.outerHTML;

            } else {

                throw new Error('Respuesta inesperada.');

            }

            prepareProductCards();

            if (pushHistory) {

                window.history.pushState(
                    { compactOffers: true },
                    '',
                    url
                );

            }

            container.scrollIntoView({

                behavior: 'smooth',

                block: 'start'

            });

        } catch (error) {

            if (error.name !== 'AbortError') {

                // Si falla AJAX, usar navegación normal.

                if (window.location.href === url) {

                    window.location.reload();

                } else {

                    window.location.assign(url);

                }

            }

        } finally {

            if (activeRequest === controller) {

                activeRequest = null;

                spinner.hidden = true;

                container.setAttribute('aria-busy', 'false');

            }

        }

    }

    /* =====================================
       ENLACES DE PAGINACIÓN
    ===================================== */

    container.addEventListener('click', function (event) {

        const link = event.target.closest('.cof-pagination a');

        if (!link) return;

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) return;

        const url = new URL(link.href);

        if (
            url.origin !== offersUrl.origin ||
            url.pathname !== offersUrl.pathname
        ) return;

        event.preventDefault();

        fetchProducts(url.href);

    });

    /* =====================================
       BOTONES ATRÁS Y ADELANTE
    ===================================== */

    window.addEventListener('popstate', function () {

        const currentUrl = new URL(window.location.href);

        if (currentUrl.pathname === offersUrl.pathname) {

            fetchProducts(currentUrl.href, false);

        }

    });

});