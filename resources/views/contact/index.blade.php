@extends('layouts.app')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-contact.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-footer.css') }}?v=2.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-layout.css') }}?v=1.0.0">

@endpush

@section('content')

    {{-- Navbar Premium --}}
    @include('general.navbar-premium')

    <main class="compact-contact">

        {{-- Hero --}}
        @include('contact.hero')

        {{-- Canales de atención --}}
        @include('contact.channels')

        {{-- Formulario y ubicación --}}
        <section class="cc-contact-section">

            <div class="cc-container">

                <div class="cc-contact-grid">

                    @include('contact.form')

                    @include('contact.location')

                </div>

            </div>

        </section>

    </main>

    {{-- Footer Premium --}}
    @include('general.footer')

    @push('scripts')

        <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>

        <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="{{ asset('js/compact-contact.js') }}?v=1.0.0"></script>

    @endpush

@endsection