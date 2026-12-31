@extends('voyager::master')
@section('page_title','Registrar propuesta | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list-add"></i> Registrar propuesta comercial</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
<style>.trq-line{border:1px solid #d9e4ea;border-radius:8px;padding:16px;margin-bottom:12px}.trq-line h4{font-weight:650;margin:0 0 5px;color:#183040}.trq-fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:14px 0}.trq-fields .form-control{width:100%}@media(max-width:720px){.trq-fields{grid-template-columns:1fr}}</style>
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>{{ $rfq->number }} · {{ $rfq->supplier_name }}</h2><p>{{ $current?'Nueva revisión de respuesta':'Primera respuesta comercial' }}</p></div></div>
 @include('voyager::tygo.offers.nav')
 @if($locked)
   <div class="trq-banner">Hay una selección aprobada activa para esta solicitud. Debe revocarse o cerrarse antes de registrar otra revisión.</div>
 @else
 <form method="post" action="{{ route('tygo.responses.store',$rfq->id) }}">
    @csrf
    <input type="hidden" name="request_key" value="{{ $requestKey }}">
    <input type="hidden" name="previous_id" value="{{ $current->id??0 }}">
    <section class="trq-panel">
       <h3>Condiciones de la propuesta</h3>
       @if($current)<p class="trq-note">Se cargan los valores de la revisión anterior para facilitar la actualización. Al confirmar, se conserva la anterior como histórica y deja de usarse en comparaciones.</p>@endif
       <div class="trq-fields">
          <div><label for="rq-date">Fecha de recepción</label><input id="rq-date" name="received_on" type="date" value="{{ old('received_on',$today) }}" max="{{ $today }}" class="form-control" required></div>
          <div><label for="rq-until">Oferta válida hasta (inclusive)</label><input id="rq-until" name="valid_until" type="date" value="{{ old('valid_until',$current->valid_until??'') }}" class="form-control" required></div>
          <div><label for="rq-currency">Moneda de toda la respuesta</label><select id="rq-currency" name="currency" class="form-control" required><option value="">Seleccionar</option>@foreach(['PEN','USD'] as $m)<option value="{{ $m }}" {{ old('currency',$current->currency??'')===$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
          <div><label for="rq-ref">N.º de cotización proveedor</label><input id="rq-ref" name="external_reference" class="form-control" maxlength="120" value="{{ old('external_reference',$current->external_reference??'') }}"></div>
          <div><label for="rq-channel">Canal de recepción</label><select id="rq-channel" name="channel" class="form-control" required><option value="">Seleccionar</option>@foreach(['correo'=>'Correo','whatsapp'=>'WhatsApp','telefono'=>'Teléfono','presencial'=>'Presencial','otro'=>'Otro'] as $k=>$v)<option value="{{ $k }}" {{ old('channel',$current->channel??'')===$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
          <div><label for="rq-payment">Condiciones de pago</label><input id="rq-payment" name="payment_terms" class="form-control" maxlength="255" value="{{ old('payment_terms',$current->payment_terms??'') }}" required placeholder="Ej. contado / crédito 30 días"></div>
       </div>
       <label for="rq-notes">Observaciones generales internas</label><textarea id="rq-notes" class="form-control" name="notes" maxlength="2000" rows="2">{{ old('notes',$current->notes??'') }}</textarea>
    </section>
    <section class="trq-panel"><h3>Importes y disponibilidad por producto</h3>
      <p class="trq-note">Usa la moneda seleccionada. Indica si el precio unitario incluye IGV y la tasa informada por el proveedor (0 si no aplica). Registra costos adicionales por línea con impuestos incluidos; distribuye el flete total sólo una vez. Cantidad 0 significa no cotizado o no disponible. Las propuestas con cantidad distinta de la solicitada o condicionadas a una compra conjunta se conservan, pero no se comparan ni se aprueban por línea.</p>
      @foreach($lines as $l)
        @php $key='lines.'.$l->id; $o=$oldLines->get($l->id); @endphp
        <div class="trq-line">
          <h4>{{ $l->product_name }}</h4><div class="trq-note">{{ $l->product_code }} · {{ $l->brand }} · {{ $l->unit }} · Cantidad solicitada: <strong>{{ $l->requested_qty+0 }}</strong></div>
          <div class="trq-fields">
            <div><label for="q-{{ $l->id }}">Cantidad ofrecida (0 si no cotiza)</label><input id="q-{{ $l->id }}" type="number" name="lines[{{ $l->id }}][qty]" min="0" max="1000000000" step="1" class="form-control" value="{{ old($key.'.qty',$o->offered_qty??'') }}" required></div>
            <div><label for="p-{{ $l->id }}">Precio unitario (hasta 4 decimales)</label><input id="p-{{ $l->id }}" type="number" name="lines[{{ $l->id }}][price]" min="0" max="100000000" step="0.0001" class="form-control" value="{{ old($key.'.price',$o->unit_price??'') }}"></div>
            <div><label for="m-{{ $l->id }}">Precio indicado por proveedor</label><select id="m-{{ $l->id }}" name="lines[{{ $l->id }}][mode]" class="form-control"><option value="">Seleccionar</option><option value="sin" {{ old($key.'.mode',$o->tax_mode??'')==='sin'?'selected':'' }}>Sin IGV</option><option value="incluido" {{ old($key.'.mode',$o->tax_mode??'')==='incluido'?'selected':'' }}>IGV incluido</option></select></div>
            <div><label for="i-{{ $l->id }}">Tasa IGV indicada (%)</label><input id="i-{{ $l->id }}" name="lines[{{ $l->id }}][rate]" type="number" min="0" max="100" step="0.01" class="form-control" value="{{ old($key.'.rate',$o->tax_rate??'') }}"></div>
            <div><label for="e-{{ $l->id }}">Flete/otros de esta línea (total, IGV incluido)</label><input id="e-{{ $l->id }}" name="lines[{{ $l->id }}][extra]" type="number" min="0" max="100000000" step="0.01" class="form-control" value="{{ old($key.'.extra',$o->extra_cost??'') }}" placeholder="0 si no aplica"></div>
            <div><label for="d-{{ $l->id }}">Plazo de entrega (días)</label><input id="d-{{ $l->id }}" name="lines[{{ $l->id }}][lead]" type="number" min="0" max="3650" step="1" class="form-control" value="{{ old($key.'.lead',$o->lead_days??'') }}"></div>
            @php $scope=old($key.'.scope',$o && $o->offered_qty>0?($o->independent_terms?'independiente':'condicionada'):''); @endphp
            <div><label for="scope-{{ $l->id }}">¿Se mantienen precio y cargos al comprar solo esta línea?</label><select id="scope-{{ $l->id }}" name="lines[{{ $l->id }}][scope]" class="form-control"><option value="">Seleccionar</option><option value="independiente" {{ $scope==='independiente'?'selected':'' }}>Sí, confirmado</option><option value="condicionada" {{ $scope==='condicionada'?'selected':'' }}>No / por confirmar</option></select></div>
          </div>
          <label for="n-{{ $l->id }}">Observación del producto</label><input id="n-{{ $l->id }}" name="lines[{{ $l->id }}][notes]" class="form-control" maxlength="500" value="{{ old($key.'.notes',$o->notes??'') }}">
        </div>
      @endforeach
      <label class="trq-confirm"><input type="checkbox" name="confirm_received" value="1" required> Confirmo que transcribí los datos de la propuesta recibida y revisé que no se dupliquen impuestos ni costos adicionales.</label>
      <div class="trq-actions"><button type="submit" class="btn btn-primary">Registrar respuesta</button><a class="btn btn-default" href="{{ route('tygo.responses.index') }}">Cancelar</a></div>
    </section>
 </form>
 @endif
</div>
@stop
