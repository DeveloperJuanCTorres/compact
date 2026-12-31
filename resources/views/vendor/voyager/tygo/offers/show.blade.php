@extends('voyager::master')
@section('page_title','Respuesta comercial | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list"></i> Respuesta de proveedor</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>{{ $rfq->number }} · {{ $rfq->supplier_name }}</h2><p>Revisión {{ $h->revision }} · {{ $h->current_slot?'Actual':'Histórica' }}</p></div>
  @if($canAdd&&$mayRevise)<a class="btn btn-primary" href="{{ route('tygo.responses.create',$rfq->id) }}">Registrar nueva revisión</a>@endif
 </div>
 @include('voyager::tygo.offers.nav')
 @if(!$eligible)<div class="trq-banner">Esta respuesta es histórica, venció o su solicitud no está activa; no participa en nuevas aprobaciones.</div>@endif
 <div class="trq-metrics">
  <section class="trq-panel"><span class="trq-note">Recepción / vigencia</span><strong>{{ $h->received_on }}</strong><div>Hasta {{ $h->valid_until }}</div></section>
  <section class="trq-panel"><span class="trq-note">Moneda / pago</span><strong>{{ $h->currency }}</strong><div>{{ $h->payment_terms }}</div></section>
  <section class="trq-panel"><span class="trq-note">Importe de productos cotizados (incluye otros costos de línea)</span><strong>{{ $h->currency }} {{ number_format((float)$lines->sum('total'),2) }}</strong><div class="trq-note">No equivale a una compra aprobada. Puede incluir cantidades diferentes.</div></section>
 </div>
 <section class="trq-panel"><h3>Detalle recibido</h3>
  <p class="trq-note">Referencia externa: {{ $h->external_reference??'—' }} · Canal: {{ $h->channel }}@if($h->notes) · {{ $h->notes }}@endif</p>
  <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Producto</th><th>Solicitado / ofrecido</th><th>Precio unit.</th><th>Neto / IGV</th><th>Otros</th><th>Total línea</th><th>Entrega</th><th></th></tr></thead><tbody>
   @foreach($lines as $l)
    @php $full=\App\Services\Tygo\RfqOfferMath::comparable($l->offered_qty,$l->requested_qty) && $l->independent_terms; @endphp
    <tr><td class="trq-product"><strong>{{ $l->product_name }}</strong><div class="trq-note">{{ $l->product_code }} · {{ $l->unit }}@if($l->notes) · {{ $l->notes }} @endif</div></td>
      <td>{{ $l->requested_qty+0 }} / {{ $l->offered_qty }}@if(!$full)<div class="trq-note">No comparable</div>@endif</td>
      <td>@if($l->unit_price!==null){{ $l->unit_price }}<div class="trq-note">{{ $l->tax_mode==='incluido'?'IGV incluido':'Sin IGV' }} · {{ $l->tax_rate+0 }}%</div>@else — @endif</td>
      <td>@if($l->net!==null){{ $l->net }} / {{ $l->tax }}@else — @endif</td><td>{{ $l->extra_cost??'—' }}</td>
      <td><strong>{{ $l->total??'—' }}</strong></td><td>{{ $l->lead_days===null?'—':$l->lead_days.' días' }}</td>
      <td>@if($awarded->has($l->id))<span class="trq-status lista">Aprobada</span>@elseif($eligible&&$full&&$canApprove)<a class="btn btn-primary btn-sm" href="{{ route('tygo.responses.review',$l->id) }}">Revisar aprobación</a>@endif
      <a class="btn btn-default btn-sm" href="{{ route('tygo.responses.compare',['identity'=>$l->product_identity]) }}">Comparar</a></td></tr>
   @endforeach
  </tbody></table></div>
 </section>
 <section class="trq-panel"><h3>Historial de revisiones</h3>
 @foreach($history as $v)<div style="padding:7px 0"><a href="{{ route('tygo.responses.show',$v->id) }}">Revisión {{ $v->revision }}</a> · {{ $v->received_on }} · {{ $v->current_slot?'Actual':'Histórica' }} · {{ $v->currency }}</div>@endforeach
 </section>
</div>
@stop
