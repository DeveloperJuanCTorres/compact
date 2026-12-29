@extends('layouts.app')

@section('title', 'Políticas de Cambio y Devoluciones')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-footer.css') }}?v=2.0">
    <link rel="stylesheet" href="{{ asset('css/compact-layout.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-terms.css') }}?v=1.0.0">
@endpush

@section('content')
    @include('general.navbar-premium')

    <main class="compact-terms">
        <section class="ctm-hero" aria-labelledby="ctm-title">
            <div class="ctm-container">
                <nav class="ctm-breadcrumb" aria-label="Ruta de navegación">
                    <a href="{{ url('/') }}">Inicio</a>
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Políticas de cambio y devoluciones</span>
                </nav>

                <div class="ctm-hero-row">
                    <div class="ctm-hero-copy">
                        <h1 id="ctm-title">Políticas de <span>cambio y devoluciones.</span></h1>
                        <p>Consulta las condiciones y procedimientos aplicables a los cambios y devoluciones de tus compras en Compact Seguridad.</p>
                        <div class="ctm-date">
                            <i class="far fa-calendar-alt" aria-hidden="true"></i>
                            Última actualización: <time datetime="2026-08">agosto de 2026</time>
                        </div>
                    </div>
                    <div class="ctm-hero-icon" aria-hidden="true">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                </div>
            </div>
        </section>

        <div class="ctm-container ctm-main">
            <div class="ctm-layout">
                <article class="ctm-card">
                    <div class="ctm-notice">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <p><strong>Antes de solicitar un cambio o devolución</strong>, revisa las condiciones y los procedimientos descritos en esta página.</p>
                    </div>

                    {{-- Contenido de políticas administrado desde el panel. --}}
                    <div class="ctm-content">
                        {!! $business->politicas !!}
                    </div>
                </article>

                <aside class="ctm-sidebar" aria-label="Información relacionada">
                    <section class="ctm-related">
                        <h2>Información relacionada</h2>
                        <a href="{{ route('terminos') }}">
                            <i class="far fa-file-alt" aria-hidden="true"></i>
                            <span>Términos y condiciones</span>
                            <i class="fas fa-chevron-right ctm-arrow" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('libro-reclamaciones') }}">
                            <i class="fas fa-book-open" aria-hidden="true"></i>
                            <span>Libro de reclamaciones</span>
                            <i class="fas fa-chevron-right ctm-arrow" aria-hidden="true"></i>
                        </a>
                    </section>

                    <section class="ctm-help">
                        <div class="ctm-help-icon">
                            <i class="fas fa-headset" aria-hidden="true"></i>
                        </div>
                        <h2>¿Necesitas ayuda?</h2>
                        <p>Comunícate con nuestro equipo si tienes dudas sobre un cambio o devolución.</p>

                        @if(!empty($business->phone))
                            <a class="ctm-contact" href="tel:{{ $business->phone }}">
                                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                <span>{{ $business->phone }}</span>
                            </a>
                        @endif
                        @if(!empty($business->email))
                            <a class="ctm-contact" href="mailto:{{ $business->email }}">
                                <i class="far fa-envelope" aria-hidden="true"></i>
                                <span>{{ $business->email }}</span>
                            </a>
                        @endif

                        <a class="ctm-button" href="{{ route('contact') }}">
                            Contactarnos <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </section>
                </aside>
            </div>
        </div>
    </main>

    @include('general.footer')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>
    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>
@endpush
