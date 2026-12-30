@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/compact-auth.css') }}?v=1.0.0">
@endpush

@section('content')
<main class="compact-auth">
    <header class="cau-header">
        <div class="cau-header-inner">
            <a href="{{ url('/') }}" class="cau-logo" aria-label="Compact Seguridad, inicio">
                <img src="{{ asset('img/logo.png') }}" alt="Compact Seguridad y Construcción">
            </a>
            <a href="{{ url('/') }}" class="cau-back">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                Volver al inicio
            </a>
        </div>
    </header>

    <div class="cau-container">
        <div class="cau-layout">
            <section class="cau-visual" style="--cau-photo: url('{{ asset('img/industrial-team.webp') }}')" aria-labelledby="cau-visual-heading">
                <div class="cau-visual-text">
                    <h2 id="cau-visual-heading">Equipamiento para<br> cada <span>jornada.</span></h2>
                    <p>Seguridad y construcción para profesionales, empresas y tus próximos proyectos.</p>
                    <div class="cau-visual-line">
                        <i class="fas fa-truck" aria-hidden="true"></i>
                        Envíos a todo el Perú
                    </div>
                </div>
            </section>

            <section class="cau-form-panel" aria-labelledby="cau-title">
                @if (session('status'))
                    <div class="cau-alert cau-alert-success" role="status">{{ session('status') }}</div>
                @endif

                @yield('auth_form')
            </section>
        </div>
    </div>

    <footer class="cau-footer">
        <span>&copy; {{ date('Y') }} Compact Seguridad y Construcción</span>
        <nav aria-label="Información de la tienda">
            @if (Route::has('terminos'))
                <a href="{{ route('terminos') }}">Términos y condiciones</a>
            @endif
            @if (Route::has('contact'))
                <a href="{{ route('contact') }}">Contacto</a>
            @endif
        </nav>
    </footer>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/compact-auth.js') }}?v=1.0.0" defer></script>
@endpush
