@extends('voyager::master')
@section('page_title','Selecciones aprobadas | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-check"></i> Selecciones de proveedores</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>Control de selecciones internas</h2><p>Historial y seguimiento de las decisiones de abastecimiento.</p></div></div>
 @include('voyager::tygo.offers.nav')
 <section class="trq-panel">
    <form method="get" action="{{ route('tygo.responses.awards') }}" class="trq-form">
      <div class="trq-wide"><label for="rq-q">Producto, código o proveedor</label><input id="rq-q" name="q" class="form-control" maxlength="120" value="{{ $q }}"></div>
      <div><label for="rq-state">Estado</label><select name="estado" id="rq-state" class="form-control">@foreach(['aprobada'=>'Activas','cerrada'=>'Cerradas','revocada'=>'Revocadas','todos'=>'Todas'] as $k=>$label)<option value="{{ $k }}" {{ $state===$k?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
      <button class="btn btn-primary">Consultar</button>
    </form>
    <p class="trq-note">Cerrar significa que el usuario finalizó la gestión externa. Revocar significa que retiró su selección. Ninguna de estas acciones crea o anula compras en otros sistemas. Una oferta puede vencer después de aprobarse; verifica nuevamente antes de comprar.</p>
 </section>
 @forelse($rows as $a)
   <section class="trq-panel">
      <div class="trq-actions"><span class="trq-status {{ $a->status==='aprobada'?'lista':($a->status==='revocada'?'cancelada':'') }}">{{ ucfirst($a->status) }}</span><strong>#{{ $a->id }} · {{ $a->product_name }}</strong></div>
      <p class="trq-note">{{ $a->product_code }} · {{ $a->supplier_name }} · <a href="{{ route('tygo.responses.show',$a->header_id) }}">{{ $a->number }}</a></p>
      <div class="trq-metrics">
        <div><span class="trq-note">Cantidad aprobada</span><strong>{{ $a->offered_qty }} {{ $a->unit }}</strong></div>
        <div><span class="trq-note">Importe original</span><strong>{{ $a->currency }} {{ $a->total }}</strong><div>Vigencia: {{ $a->valid_until }}</div></div>
        <div><span class="trq-note">Inventario al aprobar</span><strong>Lote #{{ $a->approval_batch_id }}</strong><div>Stock {{ $a->approval_stock+0 }} · Sugerencia {{ $a->approval_suggested+0 }}</div></div>
      </div>
      <p>Motivo de aprobación: {{ $a->reason }}</p><div class="trq-note">{{ $a->created_at }} (Perú) · Usuario #{{ $a->approved_by }}</div>
      @if($a->status==='aprobada' && $a->valid_until<$today)<div class="trq-banner">La oferta venció. Comprueba condiciones antes de cualquier compra.</div>@endif
      @if($a->status==='aprobada' && (int)$a->approval_batch_id!==(int)$currentBatch)<div class="trq-banner">Hay otro lote de inventario vigente. Revisa existencias y conserva esta selección sólo si sigue siendo pertinente.</div>@endif
      @if($a->status==='aprobada' && (!$a->supplier_active || !$a->link_active))<div class="trq-banner">El proveedor o vínculo no está activo. Revisa o revoca la selección.</div>@endif
      @if($a->close_reason)<p>Motivo de cierre/revocación: {{ $a->close_reason }}</p><div class="trq-note">{{ $a->closed_at }} · Usuario #{{ $a->closed_by }}</div>@endif
      @if($a->status==='aprobada'&&$canApprove)
        <details style="margin-top:12px"><summary>Finalizar o revocar selección</summary>
          <form method="post" action="{{ route('tygo.responses.close',$a->id) }}" style="margin-top:12px">@csrf
            <div class="trq-form"><div><label for="action-{{ $a->id }}">Acción</label><select id="action-{{ $a->id }}" name="action" class="form-control" required><option value="">Seleccionar</option><option value="cerrar">Cerrar gestión externa</option><option value="revocar">Revocar selección</option></select></div>
              <div class="trq-wide"><label for="why-{{ $a->id }}">Motivo</label><input id="why-{{ $a->id }}" name="reason" required minlength="5" maxlength="500" class="form-control"></div></div>
            <label class="trq-confirm"><input type="checkbox" name="confirm" value="1" required> Confirmo que deseo liberar esta selección interna; se conserva su historial.</label>
            <button type="submit" class="btn btn-default">Registrar cambio</button>
          </form>
        </details>
      @endif
   </section>
 @empty <section class="trq-panel">No hay selecciones que coincidan con los filtros.</section> @endforelse
 <div class="trq-pager">@if($rows->previousPageUrl())<a class="btn btn-default" href="{{ $rows->previousPageUrl() }}">Anterior</a>@endif Página {{ $rows->currentPage() }} de {{ $rows->lastPage() }} @if($rows->nextPageUrl())<a class="btn btn-default" href="{{ $rows->nextPageUrl() }}">Siguiente</a>@endif</div>
</div>
@stop
