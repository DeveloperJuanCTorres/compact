<div class="cma-order-list">
    @forelse($orderRows as $row)
        @php
            $payment = \App\Support\CompactOrderStatus::payment($row->status);
            $shipment = \App\Support\CompactOrderStatus::fulfillment($row->fulfillment_status);
        @endphp
        <article class="cma-order-row">
            <span class="cma-order-icon"><i class="fas fa-box" aria-hidden="true"></i></span>
            <div class="cma-order-id"><strong>Pedido #{{ $row->id }}</strong><small>{{ $row->created_at ? $row->created_at->format('d/m/Y') : 'Sin fecha' }}</small></div>
            <div class="cma-order-status">
                <span class="cma-badge cma-{{ $payment['class'] }}">{{ $payment['label'] }}</span>
                <span class="cma-badge cma-{{ $shipment['class'] }}">{{ $shipment['label'] }}</span>
            </div>
            <strong class="cma-order-total">{{ $row->total === null ? '—' : 'S/ '.number_format((float) $row->total, 2, '.', ',') }}</strong>
            <a class="cma-btn cma-btn-outline" href="{{ route('account.orders.show', $row->id) }}">Ver detalle <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </article>
    @empty
        <div class="cma-empty">
            <span><i class="fas fa-box-open" aria-hidden="true"></i></span>
            <h3>Aún no tienes pedidos vinculados</h3>
            <p>Las nuevas compras registradas con tu cuenta aparecerán aquí.</p>
            <a href="{{ route('store') }}" class="cma-btn cma-btn-primary">Explorar productos <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    @endforelse
</div>
