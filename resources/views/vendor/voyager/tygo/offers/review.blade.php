@extends('voyager::master')
@section('page_title','Revisar selección | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-check"></i> Revisar selección interna</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>{{ $candidate->product_name }}</h2><p>{{ $candidate->product_code }} · {{ $candidate->supplier_name }} · {{ $candidate->number }}</p></div></div>
 @include('voyager::tygo.offers.nav')
 <div class="trq-metrics">
   <section class="trq-panel"><span class="trq-note">Cantidad ofrecida / solicitada</span><strong>{{ $candidate->offered_qty }} / {{ $candidate->requested_qty+0 }} {{ $candidate->unit }}</strong><div>Entrega: {{ $candidate->lead_days??'—' }} días</div></section>
   <section class="trq-panel"><span class="trq-note">Total de la propuesta</span><strong>{{ $candidate->currency }} {{ $candidate->total??'—' }}</strong><div>Vigencia hasta: {{ $candidate->valid_until }}</div><div class="trq-note">Pago: {{ $candidate->payment_terms }}</div></section>
   <section class="trq-panel"><span class="trq-note">Inventario vigente</span><strong>@if($snap['batch']) Lote #{{ $snap['batch']->id }} @else Sin lote @endif</strong>
     @if($stock)<div>Stock: {{ $stock['stock']+0 }} · Mínimo: {{ $stock['minimum']+0 }}</div><div>Reposición orientativa: {{ $stock['suggested']??'—' }}</div>@endif
     @if($snap['batch'])<div class="trq-note">{{ $snap['batch']->source_cutoff }} (Perú)</div>@endif
   </section>
 </div>
 @if($problems)
   <div class="trq-banner"><strong>No se puede aprobar esta propuesta.</strong><ul>@foreach($problems as $p)<li>{{ $p }}</li>@endforeach</ul></div>
 @else
   @if($snap['stale'])<div class="trq-banner">El inventario tiene {{ $snap['age_hours'] }} horas de antigüedad o corte futuro incorrecto. Verifica existencias reales en Keyfacil antes de confirmar.</div>@endif
   @if((float)$candidate->offered_qty!==(float)$stock['suggested'])<div class="trq-banner">La cantidad ofrecida difiere de la sugerencia actual. Explica en el motivo por qué seleccionas esta cantidad.</div>@endif
   <section class="trq-panel"><h3>Confirmación de selección interna</h3>
     <p>Esta aprobación registra el proveedor seleccionado para el producto. No emite orden de compra, no modifica stock, no envía dinero ni notifica al proveedor. Sólo una selección por producto puede estar activa, incluso entre distintos cortes.</p>
     <form method="post" action="{{ route('tygo.responses.approve',$candidate->id) }}">@csrf
       <input type="hidden" name="batch_id" value="{{ $snap['batch']->id }}">
       <div class="form-group"><label for="rq-reason">Motivo de selección (precio, entrega, disponibilidad u otros)</label><textarea id="rq-reason" class="form-control" name="reason" required minlength="5" maxlength="500" rows="3">{{ old('reason') }}</textarea></div>
       <label class="trq-confirm"><input type="checkbox" name="confirm" value="1" required> Verifiqué existencias en Keyfacil, disponibilidad, precio, términos y vigencia de la propuesta. Apruebo esta selección interna.</label>
       <div class="trq-actions"><button class="btn btn-primary" type="submit">Confirmar selección</button><a class="btn btn-default" href="{{ route('tygo.responses.compare',['identity'=>$candidate->product_identity]) }}">Volver a comparar</a></div>
     </form>
   </section>
 @endif
</div>
@stop
