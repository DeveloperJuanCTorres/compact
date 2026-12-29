@extends('layouts.app')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-footer.css') }}?v=2.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-about.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-layout.css') }}?v=1.0.0">

    <link rel="stylesheet"
        href="{{ asset('css/compact-why.css') }}?v=1.0.0">

@endpush

@section('content')

    @include('general.navbar-premium')

    <main class="compact-about">

        {{-- Presentación corporativa --}}
        @include('about.hero')

        {{-- Sobre nuestra empresa --}}
        @include('about.company')

        {{-- Misión, visión y valores --}}
        @include('about.identity')

        {{-- Ventajas comerciales Premium --}}
        @include('about.why-compact')

    </main>

    @include('general.footer')

@endsection

@push('scripts')

    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>

    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

@endpush