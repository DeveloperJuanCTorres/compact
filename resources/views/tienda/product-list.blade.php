
{{-- Resumen de resultados --}}
<div class="cst-results-summary">

    <div class="cst-results-info">

        <span class="cst-results-label">
            RESULTADOS DEL CATÁLOGO
        </span>

        <p>
            @if($products->total() > 0)

                Mostrando
                <strong>{{ $products->firstItem() }}</strong>
                -
                <strong>{{ $products->lastItem() }}</strong>
                de
                <strong>{{ $products->total() }}</strong>
                productos

            @else

                No se encontraron productos

            @endif
        </p>

    </div>

    <div class="cst-results-view">

        <i class="fas fa-th-large" aria-hidden="true"></i>

        <span>Vista catálogo</span>

    </div>

</div>

{{-- Listado de productos --}}
@if($products->count() > 0)

    <div class="chp-grid cst-product-grid">

        @foreach($products as $product)

            <x-product-card :product="$product" />

        @endforeach

    </div>

    {{-- Paginación --}}
    @if($products->hasPages())

        <div class="cst-pagination">

            {{ $products->withQueryString()->links('vendor.pagination.bootstrap-5') }}

        </div>

    @endif

@else

    {{-- Estado sin resultados --}}
    <div class="cst-empty">

        <div class="cst-empty-icon">

            <i class="fas fa-search" aria-hidden="true"></i>

        </div>

        <span class="cst-empty-label">
            COMPACT CATÁLOGO
        </span>

        <h3>No encontramos productos</h3>

        <p>
            Intenta utilizar otras palabras de búsqueda
            o modifica los filtros seleccionados.
        </p>

        <button type="button"
                class="cst-empty-button"
                data-reset-filters>

            <i class="fas fa-redo" aria-hidden="true"></i>

            Limpiar filtros

        </button>

    </div>

@endif
