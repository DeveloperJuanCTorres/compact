
/* =====================================================
   COMPACT SEARCH PREMIUM V1.0
   Grupo TyG Ingenieros
===================================================== */

$(function () {

    const $form = $('#compactSearchForm');
    const $input = $('#buscar');
    const $dropdown = $('#compactSearchDropdown');
    const $results = $('#resultados');
    const $count = $('#compactSearchCount');
    const $footer = $('#compactSearchFooter');
    const $viewAll = $('#compactSearchViewAll');

    if (!$form.length) return;

    const searchUrl = $form.attr('data-search-url');
    const productUrl = $form.attr('data-product-url');
    const storageUrl = $form.attr('data-storage-url');

    let searchTimer = null;
    let activeRequest = null;
    let searchVersion = 0;

    const SEARCH_DELAY = 300;
    const MIN_CHARACTERS = 2;

    /* ---------------------------------------------
       Calcular espacio disponible en pantalla
    --------------------------------------------- */

    function updateDropdownHeight() {

        const formRect = $form[0].getBoundingClientRect();

        const viewportBottom = window.visualViewport
            ? window.visualViewport.offsetTop +
              window.visualViewport.height
            : window.innerHeight;

        const availableHeight = Math.floor(
            viewportBottom - formRect.bottom - 24
        );

        $dropdown[0].style.setProperty(
            '--search-available-height',
            Math.max(0, availableHeight) + 'px'
        );

        return availableHeight;
    }

    /* ---------------------------------------------
       Abrir y cerrar desplegable
    --------------------------------------------- */

    function openDropdown() {

        const availableHeight = updateDropdownHeight();

        if (availableHeight < 130) {
            $dropdown.prop('hidden', true);
            $input.attr('aria-expanded', 'false');
            return;
        }

        $dropdown.prop('hidden', false);
        $input.attr('aria-expanded', 'true');
    }

    function closeDropdown() {

        $dropdown.prop('hidden', true);
        $input.attr('aria-expanded', 'false');
    }

    function cancelPendingSearch() {

        clearTimeout(searchTimer);

        searchVersion++;

        if (activeRequest) {
            activeRequest.abort();
            activeRequest = null;
        }
    }

    /* ---------------------------------------------
       Mostrar estados del buscador
    --------------------------------------------- */

    function showState(icon, title, description) {

        $results.empty();
        $count.text('');
        $footer.prop('hidden', true);

        const $state = $('<li>', {
            class: 'compact-search-state'
        });

        const $icon = $('<div>', {
            class: 'compact-search-state-icon'
        }).append(
            $('<i>', { class: icon })
        );

        $state.append(
            $icon,
            $('<strong>').text(title),
            $('<small>').text(description)
        );

        $results.append($state);

        openDropdown();
    }

    /* ---------------------------------------------
       Obtener primera imagen del producto
    --------------------------------------------- */

    function getProductImage(product) {

        let images = product.images;

        try {

            if (typeof images === 'string') {
                images = JSON.parse(images);
            }

            if (
                Array.isArray(images) &&
                images.length > 0 &&
                typeof images[0] === 'string' &&
                images[0].trim()
            ) {
                return storageUrl + '/' +
                    images[0].replace(/^\/+/, '');
            }

        } catch (error) {
            console.warn(
                'Imagen de producto no válida:',
                product.id
            );
        }

        return null;
    }

    /* ---------------------------------------------
       Formatear precio
    --------------------------------------------- */

    function formatPrice(value) {

        if (
            value === null ||
            value === undefined ||
            String(value).trim() === ''
        ) {
            return null;
        }

        const price = Number(value);

        if (!Number.isFinite(price)) {
            return null;
        }

        return 'S/ ' + price.toLocaleString('es-PE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    /* ---------------------------------------------
       Construir producto
    --------------------------------------------- */

    function createProductItem(product) {

        const $item = $('<li>', {
            class: 'compact-search-item'
        });

        const $link = $('<a>', {
            class: 'compact-search-product',
            href: productUrl + '/' +
                encodeURIComponent(product.slug)
        });

        const $image = $('<div>', {
            class: 'compact-search-image'
        });

        const imageUrl = getProductImage(product);

        function showImagePlaceholder() {

            $image.empty().append(
                $('<i>', {
                    class: 'fas fa-box-open'
                })
            );
        }

        if (imageUrl) {

            const $img = $('<img>', {
                alt: product.name || 'Producto',
                loading: 'lazy'
            });

            $img.one('error', showImagePlaceholder);
            $img.attr('src', imageUrl);

            $image.append($img);

        } else {

            showImagePlaceholder();
        }

        const $info = $('<div>', {
            class: 'compact-search-product-info'
        });

        $info.append(
            $('<span>', {
                class: 'compact-search-product-name'
            }).text(product.name || 'Producto')
        );

        $info.append(
            $('<span>', {
                class: 'compact-search-product-label'
            }).text('Ver detalle del producto')
        );

        /*
         * Precio opcional.
         * Verificar que product.price corresponda
         * al precio de venta de la tienda.
         */

        const price = formatPrice(product.price);

        if (price !== null) {

            $info.append(
                $('<span>', {
                    class: 'compact-search-product-price'
                }).text(price)
            );
        }

        const $arrow = $('<span>', {
            class: 'compact-search-arrow'
        }).append(
            $('<i>', {
                class: 'fas fa-arrow-right'
            })
        );

        $link.append($image, $info, $arrow);
        $item.append($link);

        return $item;
    }

    /* ---------------------------------------------
       Renderizar resultados
    --------------------------------------------- */

    function renderResults(data, query) {

        $results.empty();

        if (!Array.isArray(data)) {

            showState(
                'fas fa-exclamation-circle',
                'Respuesta no válida',
                'Intenta realizar la búsqueda nuevamente.'
            );

            return;
        }

        const products = data.filter(function (product) {
            return product && product.slug;
        });

        if (!products.length) {

            showState(
                'fas fa-search',
                'No encontramos productos',
                'Prueba con otro nombre o palabra clave.'
            );

            return;
        }

        $count.text(
            products.length +
            (products.length === 1
                ? ' producto'
                : ' productos')
        );

        products.forEach(function (product) {
            $results.append(createProductItem(product));
        });

        $results.scrollTop(0);

        const storeUrl = new URL(
            $form.attr('action'),
            window.location.href
        );

        storeUrl.searchParams.set('search', query);

        $viewAll.attr('href', storeUrl.toString());

        $footer.prop('hidden', false);

        openDropdown();
    }

    /* ---------------------------------------------
       Ejecutar búsqueda AJAX
    --------------------------------------------- */

    function searchProducts(query, version) {

        if (version !== searchVersion) return;

        activeRequest = $.ajax({

            url: searchUrl,
            type: 'GET',
            dataType: 'json',
            timeout: 10000,

            data: {
                nombre: query
            },

            success: function (data) {

                if (
                    version !== searchVersion ||
                    $input.val().trim() !== query
                ) {
                    return;
                }

                renderResults(data, query);
            },

            error: function (xhr, status) {

                if (
                    status === 'abort' ||
                    version !== searchVersion
                ) {
                    return;
                }

                showState(
                    'fas fa-exclamation-triangle',
                    'No pudimos realizar la búsqueda',
                    'Intenta nuevamente en unos segundos.'
                );
            },

            complete: function () {

                if (version === searchVersion) {
                    activeRequest = null;
                }
            }
        });
    }

    /* ---------------------------------------------
       Detectar escritura
    --------------------------------------------- */

    $input.on('input.compactSearch', function () {

        const query = $(this).val().trim();

        cancelPendingSearch();

        if (query.length < MIN_CHARACTERS) {

            $results.empty();
            $count.text('');
            $footer.prop('hidden', true);

            closeDropdown();

            return;
        }

        showState(
            'fas fa-spinner fa-spin',
            'Buscando productos...',
            'Estamos consultando nuestro catálogo.'
        );

        const version = searchVersion;

        searchTimer = setTimeout(function () {

            searchProducts(query, version);

        }, SEARCH_DELAY);
    });

    /* ---------------------------------------------
       Cerrar al hacer clic fuera
    --------------------------------------------- */

    $(document).on('click.compactSearch', function (event) {

        if (!$(event.target).closest('#compactSearchForm').length) {

            cancelPendingSearch();
            closeDropdown();
        }
    });

    /* ---------------------------------------------
       Cerrar con tecla Escape
    --------------------------------------------- */

    $(document).on('keydown.compactSearch', function (event) {

        if (
            event.key === 'Escape' &&
            !$dropdown.prop('hidden')
        ) {

            cancelPendingSearch();
            closeDropdown();

            $input.trigger('focus');

            event.preventDefault();
        }
    });

    /* ---------------------------------------------
       Enviar búsqueda completa
    --------------------------------------------- */

    $form.on('submit.compactSearch', function () {

        cancelPendingSearch();
        closeDropdown();
    });

    /* ---------------------------------------------
       Ajustar altura al cambiar la pantalla
    --------------------------------------------- */

    function handleViewportChange() {

        if (!$dropdown.prop('hidden')) {

            if (updateDropdownHeight() < 130) {
                cancelPendingSearch();
                closeDropdown();
            }
        }
    }

    $(window).on(
        'resize.compactSearch scroll.compactSearch',
        handleViewportChange
    );

    if (window.visualViewport) {

        window.visualViewport.addEventListener(
            'resize',
            handleViewportChange
        );

        window.visualViewport.addEventListener(
            'scroll',
            handleViewportChange
        );
    }

});
