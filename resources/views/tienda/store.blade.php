<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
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
          href="{{ asset('css/compact-store.css') }}?v=1.0.1">

    <link rel="stylesheet"
        href="{{ asset('css/compact-filters.css') }}?v=1.0.0">
@endpush

@section('content')

@include('general.navbar-premium')

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="/">Inicio</a>
                <span class="breadcrumb-item active">Tienda</span>                
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<div class="compact-store-layout">

    {{-- Filtros Premium --}}
    @include('tienda.partials.store-filters')

    {{-- Catálogo de productos --}}
    <main class="compact-store-main">

        <div id="loadingSpinner"
             class="cs-store-loading"
             hidden>

            <div class="cs-loading-circle"></div>
            <span>Cargando productos...</span>

        </div>

        <div id="productContainer"
             class="compact-store-products">

            @include('tienda.product-list')

        </div>

    </main>

</div>


@include('general.footer')


@push('scripts')

<script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>

<script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="{{ asset('js/compact-store.js') }}?v=1.0.0"></script>

@endpush

@endsection