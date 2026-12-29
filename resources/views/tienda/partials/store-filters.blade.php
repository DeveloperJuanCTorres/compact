<div class="cs-filter-wrapper">

    <button type="button"
            class="cs-filter-toggle"
            id="openStoreFilters"
            aria-controls="storeFilters"
            aria-expanded="false">
        <i class="fas fa-sliders-h"></i>
        Filtrar productos
        <i class="fas fa-chevron-right"></i>
    </button>

    <div class="cs-filter-overlay" id="filterOverlay"></div>

    <aside class="cs-filter-panel" id="storeFilters">

        <div class="cs-filter-header">
            <div class="cs-filter-icon">
                <i class="fas fa-sliders-h"></i>
            </div>

            <div>
                <h3>Filtros</h3>
                <p>Personaliza tu búsqueda</p>
            </div>

            <button type="button"
                    class="cs-filter-close"
                    id="closeStoreFilters"
                    aria-label="Cerrar filtros">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="filterForm"
            data-store-url="{{ route('store') }}"
            data-subcategory-url="{{ url('/get-subcategories') }}">

            <div class="cs-filter-search">
                <i class="fas fa-search"></i>

                <input type="text"
                       name="search"
                       id="searchInput"
                       placeholder="Buscar producto..."
                       value="{{ request('search') }}">

                <button type="button"
                        id="clearSearch"
                        aria-label="Limpiar búsqueda">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="cs-filter-toolbar">
                <span>FILTRAR POR</span>

                <button type="button" id="resetFilters">
                    <i class="fas fa-redo-alt"></i>
                    Limpiar todo
                </button>
            </div>

            {{-- Categorías --}}
            <details class="cs-filter-group" open>
                <summary>
                    <i class="fas fa-layer-group"></i>
                    <span>Categorías</span>
                    <i class="fas fa-chevron-down cs-chevron"></i>
                </summary>

                <div class="cs-filter-options">

                    @foreach($categories as $category)

                        <label class="cs-filter-option">
                            <input type="radio"
                                   name="categories[]"
                                   value="{{ $category->id }}"
                                   {{ in_array($category->id, (array) request('categories', [])) ? 'checked' : '' }}>

                            <span class="cs-option-name">
                                {{ $category->name }}
                            </span>

                            <span class="cs-option-count">
                                {{ $category->productsInStock->count() }}
                            </span>
                        </label>

                    @endforeach

                </div>
            </details>

            {{-- Subcategorías --}}
            <details class="cs-filter-group"
                     id="subcategoryGroup">

                <summary>
                    <i class="fas fa-th-large"></i>
                    <span>Subcategorías</span>
                    <i class="fas fa-chevron-down cs-chevron"></i>
                </summary>

                <div class="cs-filter-options"
                     id="subcategories-container">

                    @foreach($subcategories as $subcategory)

                        <label class="cs-filter-option">
                            <input type="radio"
                                   name="subcategories[]"
                                   value="{{ $subcategory->id }}"
                                   {{ in_array($subcategory->id, (array) request('subcategories', [])) ? 'checked' : '' }}>

                            <span class="cs-option-name">
                                {{ $subcategory->name }}
                            </span>

                            <span class="cs-option-count">
                                {{ $subcategory->productsInStock->count() }}
                            </span>
                        </label>

                    @endforeach

                </div>
            </details>

            {{-- Marcas --}}
            <details class="cs-filter-group">
                <summary>
                    <i class="fas fa-tag"></i>
                    <span>Marcas</span>
                    <i class="fas fa-chevron-down cs-chevron"></i>
                </summary>

                <div class="cs-filter-options">

                    @foreach($brands as $brand)

                        <label class="cs-filter-option">
                            <input type="radio"
                                   name="brands[]"
                                   value="{{ $brand->id }}"
                                   {{ in_array($brand->id, (array) request('brands', [])) ? 'checked' : '' }}>

                            <span class="cs-option-name">
                                {{ $brand->name }}
                            </span>

                            <span class="cs-option-count">
                                {{ $brand->productsInStock->count() }}
                            </span>
                        </label>

                    @endforeach

                </div>
            </details>

        </form>

        <div class="cs-filter-help">
            <div class="cs-help-icon">
                <i class="fas fa-headset"></i>
            </div>

            <h4>¿Necesitas ayuda?</h4>

            <p>
                Te asesoramos para encontrar el
                equipamiento adecuado.
            </p>

            <a href="{{ url('/contact') }}">
                Contactar con un asesor
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <button type="button"
                class="cs-filter-apply"
                id="applyStoreFilters">
            Ver productos
            <i class="fas fa-arrow-right"></i>
        </button>

    </aside>

</div>