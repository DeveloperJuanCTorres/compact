document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('filterForm');
    const container = document.getElementById('productContainer');
    const spinner = document.getElementById('loadingSpinner');
    const search = document.getElementById('searchInput');
    const subcategories = document.getElementById('subcategories-container');

    if (!form || !container) return;

    let debounce;
    let productRequest;
    let subcategoryRequest;

    const storeUrl = form.dataset.storeUrl;
    const subcategoryUrl = form.dataset.subcategoryUrl;

    // =====================================
    // PANEL RESPONSIVE
    // =====================================

    const panel = document.getElementById('storeFilters');
    const overlay = document.getElementById('filterOverlay');
    const openButton = document.getElementById('openStoreFilters');

    function openFilters() {
        panel.classList.add('is-open');
        overlay.classList.add('is-open');
        document.body.classList.add('cs-filters-open');
        openButton.setAttribute('aria-expanded', 'true');
        document.getElementById('closeStoreFilters').focus();
    }

    function closeFilters() {
        const wasOpen = panel.classList.contains('is-open');

        panel.classList.remove('is-open');
        overlay.classList.remove('is-open');
        document.body.classList.remove('cs-filters-open');
        openButton.setAttribute('aria-expanded', 'false');

        if (wasOpen && window.innerWidth <= 991) {
            openButton.focus();
        }
    }

    openButton.addEventListener('click', openFilters);

    document.getElementById('closeStoreFilters')
        .addEventListener('click', closeFilters);

    document.getElementById('applyStoreFilters')
        .addEventListener('click', closeFilters);

    overlay.addEventListener('click', closeFilters);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeFilters();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) closeFilters();
    });

    // =====================================
    // CARGAR PRODUCTOS
    // =====================================

    async function fetchProducts(page = 1) {

        if (productRequest) productRequest.abort();

        const controller = new AbortController();
        productRequest = controller;

        const params = new URLSearchParams(new FormData(form));

        if (!search.value.trim()) {
            params.delete('search');
        }

        if (Number(page) > 1) {
            params.set('page', page);
        }

        const query = params.toString();

        const url = storeUrl + (query ? '?' + query : '');

        spinner.hidden = false;
        container.setAttribute('aria-busy', 'true');

        try {

            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Error al cargar productos');
            }

            const html = await response.text();

            if (controller.signal.aborted) return;

            container.innerHTML = html;

            window.history.replaceState({}, '', url);

        } catch (error) {

            if (error.name !== 'AbortError') {
                console.error(error);

                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'No se pudo cargar el catálogo',
                        text: 'Inténtalo nuevamente.',
                        confirmButtonColor: '#ef8000'
                    });
                }
            }

        } finally {

            if (productRequest === controller) {
                spinner.hidden = true;
                container.setAttribute('aria-busy', 'false');
            }
        }
    }

    // =====================================
    // BUSCADOR
    // =====================================

    search.addEventListener('input', function () {

        clearTimeout(debounce);

        debounce = setTimeout(function () {
            fetchProducts();
        }, 350);

    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounce);
        fetchProducts();
    });

    document.getElementById('clearSearch')
        .addEventListener('click', function () {

            clearTimeout(debounce);
            search.value = '';

            const navbarSearch = document.getElementById('buscar');

            if (navbarSearch) navbarSearch.value = '';

            fetchProducts();
        });

    // =====================================
    // SUBCATEGORÍAS DINÁMICAS
    // =====================================

    async function loadSubcategories(categoryId = 'all') {

        if (subcategoryRequest) {
            subcategoryRequest.abort();
        }

        const controller = new AbortController();
        subcategoryRequest = controller;

        subcategories.textContent = 'Cargando subcategorías...';

        try {

            const response = await fetch(
                subcategoryUrl + '/' + encodeURIComponent(categoryId),
                { signal: controller.signal }
            );

            if (!response.ok) {
                throw new Error('Error al cargar subcategorías');
            }

            const data = await response.json();

            if (controller.signal.aborted) return;

            subcategories.replaceChildren();

            if (!data.length) {
                subcategories.textContent =
                    'No hay subcategorías disponibles.';
                return;
            }

            data.forEach(function (sub) {

                const label = document.createElement('label');
                label.className = 'cs-filter-option';

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'subcategories[]';
                input.value = sub.id;

                const name = document.createElement('span');
                name.className = 'cs-option-name';
                name.textContent = sub.name;

                const count = document.createElement('span');
                count.className = 'cs-option-count';
                count.textContent = sub.products_in_stock_count ?? 0;

                label.append(input, name, count);
                subcategories.appendChild(label);

            });

        } catch (error) {

            if (error.name !== 'AbortError') {
                subcategories.textContent =
                    'No se pudieron cargar las subcategorías.';
            }

        }
    }

    // =====================================
    // CAMBIO DE FILTROS
    // =====================================

    form.addEventListener('change', function (e) {

        if (e.target.type !== 'radio') return;

        clearTimeout(debounce);

        if (e.target.name === 'categories[]') {

            form.querySelectorAll('input[name="subcategories[]"]')
                .forEach(input => input.checked = false);

            loadSubcategories(e.target.value);

            document.getElementById('subcategoryGroup').open = true;
        }

        fetchProducts();

    });

    // =====================================
    // LIMPIAR FILTROS
    // =====================================

    document.getElementById('resetFilters')
        .addEventListener('click', function () {

            clearTimeout(debounce);

            form.reset();

            search.value = '';

            form.querySelectorAll('input[type="radio"]')
                .forEach(input => input.checked = false);

            const navbarSearch = document.getElementById('buscar');

            if (navbarSearch) navbarSearch.value = '';

            loadSubcategories('all');

            fetchProducts();

        });

    // =====================================
    // PAGINACIÓN AJAX
    // =====================================

    container.addEventListener('click', function (e) {

        const link = e.target.closest('.pagination a');

        if (!link) return;

        e.preventDefault();

        const url = new URL(link.href, window.location.origin);
        const page = url.searchParams.get('page') || 1;

        clearTimeout(debounce);

        fetchProducts(page);

        container.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

    });

});