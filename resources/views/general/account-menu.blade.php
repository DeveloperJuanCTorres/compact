@auth
    <div class="dropdown compact-account-dropdown">
        <button class="compact-action" type="button" data-toggle="dropdown" aria-expanded="false" aria-haspopup="true">
            <i class="far fa-user" aria-hidden="true"></i>
            <span><small>Mi cuenta</small><strong>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</strong></span>
        </button>
        <div class="dropdown-menu dropdown-menu-right compact-account-menu">
            <div class="cam-header">
                <span class="cam-avatar"><i class="far fa-user" aria-hidden="true"></i></span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Mi cuenta</small>
                </div>
            </div>
            @if(Route::has('account.index'))
                <a class="dropdown-item cam-item {{ request()->routeIs('account.index') ? 'cam-active' : '' }}" href="{{ route('account.index') }}"><i class="fas fa-tachometer-alt" aria-hidden="true"></i> Panel de mi cuenta</a>
                <a class="dropdown-item cam-item {{ request()->routeIs('account.profile.*') ? 'cam-active' : '' }}" href="{{ route('account.profile.edit') }}"><i class="far fa-user" aria-hidden="true"></i> Mi perfil</a>
                <a class="dropdown-item cam-item {{ request()->routeIs('account.orders.*') ? 'cam-active' : '' }}" href="{{ route('account.orders.index') }}"><i class="fas fa-box-open" aria-hidden="true"></i> Mis pedidos</a>
                <a class="dropdown-item cam-item {{ request()->routeIs('account.addresses.*') ? 'cam-active' : '' }}" href="{{ route('account.addresses.index') }}"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Mis direcciones</a>
                <a class="dropdown-item cam-item {{ request()->routeIs('account.security') ? 'cam-active' : '' }}" href="{{ route('account.security') }}"><i class="fas fa-lock" aria-hidden="true"></i> Seguridad</a>
            @endif
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dropdown-item cam-item cam-logout" type="submit"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> Cerrar sesión</button>
            </form>
        </div>
    </div>
@else
    <a class="compact-action" href="{{ route('login') }}" aria-label="Iniciar sesión">
        <i class="far fa-user" aria-hidden="true"></i>
        <span><small>Bienvenido</small><strong>Mi cuenta</strong></span>
    </a>
@endauth

@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/compact-account-menu.css') }}?v=1.0.0">
    @endpush
@endonce
