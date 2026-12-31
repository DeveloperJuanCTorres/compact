@extends('voyager::master')
@section('page_title','Detalle de solicitud | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list"></i> Solicitud {{ $record->number }}</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
    @include('voyager::tygo.rfq.messages')
    <div class="trq-hero"><div><h2>{{ $record->number }} · {{ $record->supplier_name }}</h2><p>Creada {{ $record->created_at }} (Perú)</p></div>
        <div class="trq-actions"><a class="btn btn-default" href="{{ route('tygo.rfqs.index') }}">Historial</a><a class="btn btn-primary" href="{{ route('tygo.rfqs.pdf',$record->id) }}">Descargar PDF</a></div>
    </div>
    <div class="trq-metrics">
        <section class="trq-panel"><span class="trq-note">Estado</span><strong><span class="trq-status {{ $record->status }}">{{ $labels[$record->status]??$record->status }}</span></strong></section>
        <section class="trq-panel"><span class="trq-note">Proveedor</span><strong>{{ $record->supplier_name }}</strong><p>{{ $record->supplier_document??'' }}</p><div class="trq-note">{{ $record->contact_name??'' }} {{ $record->contact_email??'' }} {{ $record->contact_phone??'' }}</div></section>
        <section class="trq-panel"><span class="trq-note">Inventario de origen, no en tiempo real</span><strong>Lote #{{ $group->batch_id }}</strong><p>{{ $group->source_cutoff }} (Perú)</p><div class="trq-note">Reserva {{ $group->reserve_percent }}% · Grupo <a href="{{ route('tygo.rfqs.group',$group->id) }}">#{{ $group->id }}</a></div></section>
    </div>
    @if((int)$currentBatch!==(int)$group->batch_id)
        <div class="trq-banner">El inventario vigente cambió desde que se creó este documento. Las cantidades mostradas siguen siendo históricas; verifica las existencias antes de compartir o utilizar la solicitud.</div>
    @endif
    <section class="trq-panel">
        <h3>Productos solicitados</h3>
        <p class="trq-note">Los precios y cantidades de referencia se conservan como datos internos históricos; el PDF sólo incluye el detalle necesario para que el proveedor cotice.</p>
        <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Producto</th><th>Stock / mínimo</th><th>Sugerencia inicial</th><th>Cantidad solicitada</th><th>Precio referencial</th><th>Entrega ref.</th></tr></thead><tbody>
        @foreach($lines as $line)
            <tr><td class="trq-product"><strong>{{ $line->product_name }}</strong><div class="trq-note">{{ $line->product_code }} · {{ $line->brand }} · {{ $line->unit }}</div>@if($line->supplier_code)<div class="trq-note">Código proveedor: {{ $line->supplier_code }}</div>@endif</td>
                <td>{{ $line->stock_actual+0 }} / {{ $line->stock_min+0 }}</td><td>{{ $line->suggested_qty+0 }}</td><td><strong>{{ $line->requested_qty+0 }} {{ $line->unit }}</strong>@if($line->min_order_qty!==null)<div class="trq-note">Mín. pedido inicial {{ $line->min_order_qty+0 }}</div>@endif</td>
                <td>@if($line->reference_price!==null){{ $line->currency }} {{ number_format((float)$line->reference_price,4) }}<div class="trq-note">{{ $line->price_as_of??'Sin fecha' }}</div>@else<span class="trq-note">Por cotizar</span>@endif</td>
                <td>{{ $line->lead_days!==null?$line->lead_days.' días':'Por confirmar' }}</td></tr>
        @endforeach
        </tbody></table></div>
        @if($record->notes)<p><strong>Observación interna:</strong> {{ $record->notes }}</p>@endif
        <div class="trq-note">Creada: {{ $record->created_at }} · Preparada: {{ $record->ready_at??'—' }} · Enviada (declaración manual): {{ $record->sent_at??'—' }} · Cancelada: {{ $record->cancelled_at??'—' }}</div>
        @if($record->cancel_reason)<p class="text-danger">Motivo de cancelación: {{ $record->cancel_reason }}</p>@endif
    </section>
    @if($canEdit && $record->status!=='cancelada')
        @if($record->status==='borrador')
            <section class="trq-panel">
                <h3>Revisar y preparar documento</h3>
                <p>Antes de dejar la solicitud lista para enviar, verifica los datos de proveedor, cantidades e inventario. Si se importó otro lote, crea un nuevo borrador.</p>
                <form method="post" action="{{ route('tygo.rfqs.transition',$record->id) }}">@csrf
                    <input type="hidden" name="action" value="preparar">
                    <label class="trq-confirm"><input type="checkbox" name="ack_stale" value="1" required> He revisado las existencias en Keyfacil y las cantidades solicitadas. Autorizo preparar el documento, sin enviar ni comprar.</label>
                    <button class="btn btn-primary">Dejar lista para enviar</button>
                </form>
            </section>
        @elseif($record->status==='lista')
            <section class="trq-panel"><h3>Registrar envío externo</h3>
                <p>Descarga el PDF y compártelo mediante tu canal habitual. TYGO AI no envía mensajes desde este módulo.</p>
                <form method="post" action="{{ route('tygo.rfqs.transition',$record->id) }}">@csrf
                    <input type="hidden" name="action" value="enviar_manual">
                    <label class="trq-confirm"><input type="checkbox" name="confirm_sent" value="1" required> Confirmo que ya envié este documento al proveedor de manera externa.</label>
                    <button class="btn btn-primary">Registrar como enviada</button>
                </form>
            </section>
        @endif
        <section class="trq-panel">
            <h3>Cancelar solicitud</h3>
            <p class="trq-note">La cancelación registra el estado interno. Si la solicitud se compartió, debes avisar al proveedor por separado.</p>
            <form method="post" action="{{ route('tygo.rfqs.transition',$record->id) }}">@csrf
                <input type="hidden" name="action" value="cancelar">
                <div class="form-group"><label for="rq-reason">Motivo</label><input name="reason" id="rq-reason" class="form-control" required maxlength="500"></div>
                <button class="btn btn-danger" type="submit">Cancelar solicitud</button>
            </form>
        </section>
    @endif
</div>
@stop
