@extends('voyager::master')
@section('page_title','Comparativo de cotizaciones | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-bar-chart"></i> Comparativo de cotizaciones</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>Comparar propuestas de abastecimiento</h2><p>Importe total, impuestos, flete, entrega y pago por producto comparable.</p></div></div>
 @include('voyager::tygo.offers.nav')
 <section class="trq-panel">
   <form method="get" action="{{ route('tygo.responses.compare') }}" class="trq-form">
     @if($identity)<input type="hidden" name="identity" value="{{ $identity }}">@endif
     <div class="trq-wide"><label for="rq-q">Código, nombre o marca</label><input id="rq-q" name="q" value="{{ $q }}" maxlength="120" class="form-control" placeholder="Ej. BONCTM"></div>
     <div><label for="rq-m">Moneda</label><select id="rq-m" name="moneda" class="form-control"><option value="">Todas, separadas</option>@foreach(['PEN','USD'] as $m)<option value="{{ $m }}" {{ $currency===$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
     <button class="btn btn-primary">Comparar</button><a class="btn btn-default" href="{{ route('tygo.responses.compare') }}">Limpiar</a>
   </form>
   <p class="trq-note">Solo se incluyen las revisiones actuales, no vencidas, de solicitudes activas, con proveedor relacionado activo, por la cantidad originalmente solicitada y con condiciones confirmadas por línea. No se convierten divisas. Se destacan los menores importes de la misma cantidad y moneda, pero la mejor decisión depende también de vigencia, condiciones de pago y entrega.</p>
   @if($overLimit)<div class="trq-banner">Hay más de 300 alternativas. Precisa el código o selecciona una identidad concreta. No se muestra un ranking incompleto.</div>
   @elseif(!$searched)<p>Escribe al menos dos caracteres para buscar un producto, o entra desde el detalle de una respuesta.</p>
   @elseif($groups->isEmpty())<p>No hay propuestas vigentes y comparables para esta búsqueda.</p>@endif
 </section>
 @foreach($groups as $group)
   @php $first=$group->first();$lowest=$group->min(fn($o)=>(float)$o->total);$existing=$active->get($first->product_identity); @endphp
   <section class="trq-panel">
     <h3>{{ $first->product_name }}</h3>
     <p class="trq-note">{{ $first->product_code }} · {{ $first->brand }} · {{ $first->requested_qty+0 }} {{ $first->unit }} · {{ $first->currency }} · {{ $group->count() }} propuestas / {{ $group->pluck('supplier_id')->unique()->count() }} proveedores</p>
     @if($existing)<div class="trq-banner">Este producto ya tiene una selección activa #{{ $existing->id }}. <a href="{{ route('tygo.responses.awards',['q'=>$first->product_code]) }}">Consultar selecciones</a>.</div>@endif
     <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Proveedor / solicitud</th><th>Precio unit.</th><th>Neto</th><th>IGV</th><th>Otros</th><th>Total</th><th>Entrega / pago</th><th>Validez</th><th>Acción</th></tr></thead><tbody>
     @foreach($group as $o)
     <tr><td><strong>{{ $o->supplier_name }}</strong><div class="trq-note"><a href="{{ route('tygo.responses.show',$o->header_id) }}">{{ $o->number }} · Rev. {{ $o->revision }}</a> · Inventario origen #{{ $o->origin_batch }}</div></td>
         <td>{{ $o->unit_price }}<div class="trq-note">{{ $o->tax_mode==='incluido'?'IGV incluido':'Sin IGV' }}</div></td>
         <td>{{ $o->net }}</td><td>{{ $o->tax }}</td><td>{{ $o->extra_cost }}</td>
         <td><strong>{{ $o->currency }} {{ $o->total }}</strong>
             @if($group->count()>1&&(float)$o->total===$lowest)<div><span class="trq-status lista">Menor importe</span></div>@endif</td>
         <td>{{ $o->lead_days }} días<div class="trq-note">{{ $o->payment_terms }}</div></td>
         <td>{{ $o->valid_until }}</td><td>@if($canApprove&&!$existing)<a class="btn btn-primary btn-sm" href="{{ route('tygo.responses.review',$o->id) }}">Revisar</a>@else<a class="btn btn-default btn-sm" href="{{ route('tygo.responses.show',$o->header_id) }}">Detalle</a>@endif</td></tr>
     @endforeach
     </tbody></table></div>
     @if($group->pluck('supplier_id')->unique()->count()<2)<p class="trq-note">Sólo hay un proveedor con propuestas comparables en este grupo. No se ha contrastado con un segundo proveedor.</p>@endif
   </section>
 @endforeach
</div>
@stop
