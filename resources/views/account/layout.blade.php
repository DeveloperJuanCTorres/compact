@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-footer.css') }}?v=2.0">
    <link rel="stylesheet" href="{{ asset('css/compact-layout.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-account.css') }}?v=1.0.0">
@endpush

@section('content')
@include('general.navbar-premium')

<main class="compact-myaccount">
    <header class="cma-hero">
        <div class="cma-shell">
            <nav class="cma-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ url('/') }}">Inicio</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span>Mi cuenta</span>
            </nav>
            <div class="cma-hero-row">
                <div>
                    <h1>Mi <span>cuenta.</span></h1>
                    <p>Administra tus datos y consulta el estado de tus compras.</p>
                </div>
                <i class="far fa-user-circle cma-hero-icon" aria-hidden="true"></i>
            </div>
        </div>
    </header>
    <div class="cma-shell cma-layout">
        <aside class="cma-sidebar">
            <div class="cma-user">
                <span class="cma-avatar"><i class="far fa-user" aria-hidden="true"></i></span>
                <div><strong>{{ $accountUser->name }}</strong><small>{{ $accountUser->email }}</small></div>
            </div>
            <nav class="cma-nav" aria-label="Opciones de mi cuenta">
                @foreach([
                    ['account.index','account.index','fas fa-tachometer-alt','Resumen'],
                    ['account.profile.edit','account.profile.*','far fa-user','Mi perfil'],
                    ['account.orders.index','account.orders.*','fas fa-box-open','Mis pedidos'],
                    ['account.addresses.index','account.addresses.*','fas fa-map-marker-alt','Mis direcciones'],
                    ['account.security','account.security','fas fa-lock','Seguridad'],
                ] as $link)
                    <a href="{{ route($link[0]) }}" class="{{ request()->routeIs($link[1]) ? 'is-active' : '' }}" @if(request()->routeIs($link[1])) aria-current="page" @endif>
                        <i class="{{ $link[2] }}" aria-hidden="true"></i><span>{{ $link[3] }}</span><i class="fas fa-chevron-right cma-nav-arrow" aria-hidden="true"></i>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="cma-logout" type="submit"><i class="fas fa-sign-out-alt" aria-hidden="true"></i><span>Cerrar sesión</span></button>
                </form>
            </nav>
        </aside>
        <div class="cma-content">
            @if(session('success'))
                <div class="cma-alert" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}</div>
            @endif
            @yield('account_content')
        </div>
    </div>
</main>
@include('general.footer')
@endsection

@push('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>
<script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>
@endpush
