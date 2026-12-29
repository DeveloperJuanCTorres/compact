@extends('layouts.app')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-products.css') }}?v=1.0.1">

    <link rel="stylesheet"
          href="{{ asset('css/compact-footer.css') }}?v=2.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-layout.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-offers.css') }}?v=1.0.0">

@endpush

@section('content')

    @include('general.navbar-premium')

    <main class="compact-offers-page"
          id="compactOffers"
          data-offers-url="{{ route('ofertas') }}">

        {{-- Cabecera Premium --}}
        <section class="cof-hero">

            <div class="cof-container">

                <nav class="cof-breadcrumb"
                     aria-label="Ruta de navegación">

                    <a href="{{ url('/') }}">Inicio</a>

                    <i class="fas fa-chevron-right"></i>

                    <span>Ofertas</span>

                </nav>

                <div class="cof-hero-content">

                    <div>

                        <h1>
                            Ofertas y <span>promociones.</span>
                        </h1>

                        <p>
                            Encuentra oportunidades para equipar
                            tu empresa y tus próximos proyectos.
                        </p>

                    </div>

                    <div class="cof-hero-icon" aria-hidden="true">
                        <i class="fas fa-tags"></i>
                    </div>

                </div>

            </div>

        </section>

        {{-- Banner administrable --}}
        @if(!empty($banner->image))

            <section class="cof-banner-section">

                <div class="cof-container">

                    <div class="cof-banner">

                        <img src="{{ asset('storage/'.$banner->image) }}"
                            alt="Promociones de Compact Seguridad"
                            decoding="async">

                    </div>

                </div>

            </section>

        @endif

        {{-- Catálogo de ofertas --}}
        <section class="compact-home-products cof-catalog">

            <div class="cof-container">

                <div class="cof-product-area">

                    <div id="loadingSpinner"
                         class="cof-loading"
                         role="status"
                         hidden>

                        <div class="cof-loading-circle"></div>

                        <span>Cargando productos...</span>

                    </div>

                    <div id="productContainer"
                         class="cof-products">

                        @include('tienda.oferta-list')

                    </div>

                </div>

            </div>

        </section>

    </main>

    @include('general.footer')

@endsection

@push('scripts')

    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>

    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('js/compact-offers.js') }}?v=1.0.0"></script>

@endpush