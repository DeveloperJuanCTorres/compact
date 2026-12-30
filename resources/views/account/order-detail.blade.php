@extends('account.layout')
@section('title', 'Detalle del pedido | Compact Seguridad')
@section('account_content')
@php
    $payment = \App\Support\CompactOrderStatus::payment($order->status);
    $shipment = \App\Support\CompactOrderStatus::fulfillment($order->fulfillment_status);
    $shipCode = strtolower(trim((string) $order->fulfillment_status));
@endphp
<a class="cma-back cma-link" href="{{ route('account.orders.index') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a mis pedidos</a>
<section class="cma-card">
    <div class="cma-section-head">
        <div><h2>Pedido #{{ $order->id }}</h2><p>{{ $order->created_at ? 'Realizado el '.$order->created_at->format('d/m/Y') : 'Fecha no registrada' }}</p></div>
        <span class="cma-badge cma-{{ $payment['class'] }}">{{ $payment['label'] }}</span>
    </div>
    <div class="cma-order-summary"><span>Total de la compra</span><strong>{{ $order->total === null ? '—' : 'S/ '.number_format((float)$order->total, 2, '.', ',') }}</strong></div>
</section>
<section class="cma-card">
    <div class="cma-section-head"><div><h2>Seguimiento del pedido</h2><p>Estado informado por Compact Seguridad.</p></div><span class="cma-badge cma-{{ $shipment['class'] }}">{{ $shipment['label'] }}</span></div>
    @if(in_array($shipCode, ['pending', 'preparing', 'shipped', 'delivered'], true))
        <ol class="cma-tracking">
            @foreach([1 => ['fas fa-box','Preparación'], 2 => ['fas fa-truck','Enviado'], 3 => ['fas fa-check','Entregado']] as $step => $stage)
                <li class="{{ $shipment['step'] >= $step ? 'is-reached' : '' }}" @if($shipment['step'] === $step) aria-current="step" @endif>
                    <span class="cma-step-icon"><i class="{{ $stage[0] }}" aria-hidden="true"></i></span><strong>{{ $stage[1] }}</strong>
                </li>
            @endforeach
        </ol>
    @elseif($shipCode === 'cancelled')
        <p class="cma-notice">El envío figura como cancelado. Contáctanos si necesitas más información.</p>
    @else
        <p class="cma-notice">Todavía no se ha registrado el progreso del envío.</p>
    @endif
    @if($order->shipping_carrier || $order->tracking_number)
        <dl class="cma-details">
            @if($order->shipping_carrier)<div><dt>Transportista</dt><dd>{{ $order->shipping_carrier }}</dd></div>@endif
            @if($order->tracking_number)<div><dt>Código de seguimiento</dt><dd>{{ $order->tracking_number }}</dd></div>@endif
        </dl>
    @endif
</section>
<section class="cma-card">
    <div class="cma-section-head"><h2>Productos del pedido</h2></div>
    <div class="cma-table-wrap">
        <table class="cma-table">
            <thead><tr><th scope="col">Producto</th><th scope="col">Cantidad</th><th scope="col">Precio</th><th scope="col">Subtotal</th></tr></thead>
            <tbody>
                @forelse($order->items as $item)
                <tr><td>{{ $item->product_name ?? 'Producto' }}</td><td>{{ $item->quantity ?? '—' }}</td><td>{{ $item->product_price === null ? '—' : 'S/ '.number_format((float)$item->product_price, 2, '.', ',') }}</td><td>{{ $item->subtotal === null ? '—' : 'S/ '.number_format((float)$item->subtotal, 2, '.', ',') }}</td></tr>
                @empty
                <tr><td colspan="4">No hay productos registrados para este pedido.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="cma-card">
    <div class="cma-section-head"><h2>Datos de entrega</h2><a class="cma-link" href="{{ route('contact') }}">Necesito ayuda <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    <dl class="cma-details">
        <div><dt>Destinatario</dt><dd>{{ trim($order->customer_name.' '.$order->customer_lastname) ?: '—' }}</dd></div>
        <div><dt>Correo</dt><dd>{{ $order->customer_email ?? '—' }}</dd></div>
        <div><dt>Teléfono</dt><dd>{{ $order->customer_phone ?? '—' }}</dd></div>
        <div><dt>Dirección</dt><dd>{{ $order->customer_address ?? '—' }}</dd></div>
    </dl>
</section>
@endsection
