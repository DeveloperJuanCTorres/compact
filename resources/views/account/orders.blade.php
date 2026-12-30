@extends('account.layout')
@section('title', 'Mis pedidos | Compact Seguridad')
@section('account_content')
<section class="cma-card">
    <div class="cma-section-head"><div><h2>Mis pedidos</h2><p>Consulta el historial de compras vinculadas a tu cuenta.</p></div><span class="cma-count">{{ $orders->total() }} pedidos</span></div>
    @include('account.partials.order-list', ['orderRows' => $orders])
    @if($orders->hasPages())
        <div class="cma-pagination">{{ $orders->links('vendor.pagination.bootstrap-5') }}</div>
    @endif
</section>
@endsection
