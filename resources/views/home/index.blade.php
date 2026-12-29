@extends('layouts.app')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-home.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-categories.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-products.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-corporate.css') }}?v=1.0.0">

    <link rel="stylesheet"
        href="{{ asset('css/compact-brands.css') }}?v=1.0.0">

    <link href="{{ asset('css/compact-media.css') }}?v=2.0"
        rel="stylesheet">

    <link href="{{ asset('css/compact-footer.css') }}?v=2.0"
      rel="stylesheet">


    {{-- Sistema global Full Width --}}
    <link rel="stylesheet"
          href="{{ asset('css/compact-layout.css') }}?v=1.0.0">
@endpush

@section('content')

    @include('general.navbar-premium')


    {{-- Hero Banner Premium --}}
    @include('home.hero')

    {{-- Beneficios comerciales --}}
    @include('home.benefits')


    @include('home.categories')

    
    {{-- Productos Destacados Premium --}}
    @include('home.products')

    {{-- Ventas Corporativas Premium --}}
    @include('home.corporate')


    {{-- Marcas asociadas Premium --}}
    @include('home.brands')



    @include('home.media')



    @include('general.footer')

@push('scripts')
<script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>
<script src="{{ asset('js/compact-home.js') }}?v=1.0.0"></script>
<script src="{{ asset('js/compact-categories.js') }}?v=1.0.0"></script>
<script src="{{ asset('js/compact-brands.js') }}?v=1.0.0"></script>
<script src="{{ asset('js/compact-media.js') }}?v=2.0"></script>
<script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

<script async src="https://www.tiktok.com/embed.js"></script>
<script async src="//www.instagram.com/embed.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- <script src="js/addcart.js"></script> -->
<script>
    const baseUrl = "{{ url('/product.detail') }}"; // Esto será "/producto"
</script>



@endpush

@endsection
