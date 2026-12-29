@php
    $products->withPath(route('ofertas'))->withQueryString();

    $totalOffers = method_exists($products, 'total')
        ? $products->total()
        : null;
@endphp

<div class="cof-list" data-cof-list>

    {{-- Encabezado de resultados --}}
    <header class="cof-catalog-header">

        <div>

            <span class="cof-eyebrow">
                <i class="fas fa-tags"></i>
                Promociones
            </span>

            <h2>Productos en oferta</h2>

            <p>Explora nuestras promociones disponibles.</p>

        </div>

        <div class="cof-results" aria-live="polite">

            <i class="fas fa-th-large"></i>

            <span>

                @if($totalOffers !== null)

                    <strong>{{ $totalOffers }}</strong>
                    productos disponibles

                @else

                    <strong>{{ $products->count() }}</strong>
                    productos en esta página

                @endif

            </span>

        </div>

    </header>

    @if($products->count() > 0)

        <div class="chp-grid cof-grid">

            @foreach($products as $product)

                @php
                    $hasVariants =
                        $product->colors->count() > 0 ||
                        $product->sizes->count() > 0;

                    $requiresDetail =
                        $hasVariants || (int) $product->stock < 1;
                @endphp

                <div class="cof-product"
                     @if($requiresDetail)
                         data-cof-detail="{{ route('product.detail', $product) }}"
                         data-cof-label="{{ (int) $product->stock > 0
                             ? 'Elegir opciones'
                             : 'Ver detalle' }}"
                     @endif>

                    <x-product-card :product="$product" />

                </div>

            @endforeach

        </div>

        {{-- Paginación Premium --}}
        @if($products->hasPages())

            <nav class="cof-pagination"
                 aria-label="Páginas de ofertas">

                @if($products->onFirstPage())

                    <span class="cof-page is-disabled">
                        <i class="fas fa-chevron-left"></i>
                        <span>Anterior</span>
                    </span>

                @else

                    <a class="cof-page"
                       href="{{ $products->previousPageUrl() }}">

                        <i class="fas fa-chevron-left"></i>
                        <span>Anterior</span>

                    </a>

                @endif

                @if(method_exists($products, 'lastPage'))

                    @php
                        $currentPage = $products->currentPage();
                        $lastPage = $products->lastPage();

                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($lastPage, $currentPage + 2);
                    @endphp

                    @if($startPage > 1)

                        <a class="cof-page"
                           href="{{ $products->url(1) }}">
                            1
                        </a>

                        @if($startPage > 2)
                            <span class="cof-pagination-dots">...</span>
                        @endif

                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)

                        @if($currentPage === $page)

                            <span class="cof-page is-active"
                                  aria-current="page">

                                {{ $page }}

                            </span>

                        @else

                            <a class="cof-page"
                               href="{{ $products->url($page) }}">

                                {{ $page }}

                            </a>

                        @endif

                    @endfor

                    @if($endPage < $lastPage)

                        @if($endPage < $lastPage - 1)
                            <span class="cof-pagination-dots">...</span>
                        @endif

                        <a class="cof-page"
                           href="{{ $products->url($lastPage) }}">

                            {{ $lastPage }}

                        </a>

                    @endif

                @else

                    <span class="cof-page is-active">
                        {{ $products->currentPage() }}
                    </span>

                @endif

                @if($products->hasMorePages())

                    <a class="cof-page"
                       href="{{ $products->nextPageUrl() }}">

                        <span>Siguiente</span>

                        <i class="fas fa-chevron-right"></i>

                    </a>

                @else

                    <span class="cof-page is-disabled">

                        <span>Siguiente</span>

                        <i class="fas fa-chevron-right"></i>

                    </span>

                @endif

            </nav>

        @endif

    @else

        {{-- Estado sin ofertas --}}
        <div class="cof-empty">

            <div class="cof-empty-icon">

                <i class="fas fa-tags"></i>

            </div>

            <h3>Próximamente nuevas ofertas</h3>

            <p>
                Por el momento no tenemos promociones disponibles.
                Puedes explorar nuestro catálogo de productos.
            </p>

            <a href="{{ route('store') }}"
               class="cof-empty-button">

                Explorar productos

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    @endif

</div>