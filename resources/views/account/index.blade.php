@extends('account.layout')
@section('title', 'Mi cuenta | Compact Seguridad')
@section('account_content')
<section class="cma-welcome cma-card">
    <h2>Hola, {{ $accountUser->name }}</h2>
    <p>Consulta tus compras y mantén tus datos actualizados.</p>
    <a class="cma-btn cma-btn-primary" href="{{ route('store') }}">Continuar comprando <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
</section>
<div class="cma-stats">
    <a class="cma-stat cma-card" href="{{ route('account.orders.index') }}">
        <i class="fas fa-box-open cma-stat-icon" aria-hidden="true"></i><strong>{{ $totalOrders }}</strong><span>Mis pedidos</span>
    </a>
    <a class="cma-stat cma-card" href="{{ route('account.orders.index') }}">
        <i class="fas fa-truck cma-stat-icon" aria-hidden="true"></i><strong>{{ $inTransit }}</strong><span>Pedidos en camino</span>
    </a>
    <a class="cma-stat cma-card" href="{{ route('account.addresses.index') }}">
        <i class="fas fa-map-marker-alt cma-stat-icon" aria-hidden="true"></i><strong>{{ $totalAddresses }}</strong><span>Direcciones guardadas</span>
    </a>
</div>
<section class="cma-card">
    <div class="cma-section-head"><h2>Pedidos recientes</h2><a class="cma-link" href="{{ route('account.orders.index') }}">Ver todos <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    @include('account.partials.order-list', ['orderRows' => $recentOrders])
</section>
@endsection
