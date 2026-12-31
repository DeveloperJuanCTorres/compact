@extends('voyager::master')
@section('page_title','Nueva solicitud de cotización | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list-add"></i> Nueva solicitud de cotización</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
    @include('voyager::tygo.rfq.messages')
    <div class="trq-hero"><div><h2>Preparar reposición</h2><p>Marca productos, elige un proveedor por producto y confirma las cantidades.</p></div>
        <a class="btn btn-default" href="{{ route('tygo.rfqs.index') }}">Ver historial</a>
    </div>
    @if($snap['batch'])
        <div class="trq-panel" style="padding:12px 17px"><strong>Lote vigente #{{ $snap['batch']->id }}</strong> · Corte: {{ $snap['batch']->source_cutoff }} (Perú) · {{ number_format($records->total()) }} resultados elegibles con los filtros actuales.</div>
        @if($snap['stale'])<div class="trq-banner"><strong>Inventario no actualizado.</strong> El corte tiene {{ $snap['age_hours'] }} horas de antigüedad o fecha futura incorrecta. Puedes preparar un borrador tras reconocer esta situación; verifica existencias antes de emitir.</div>@endif
    @else<div class="trq-banner">Aún no hay un inventario vigente. Importa primero un reporte de stock.</div>@endif
    <section class="trq-panel">
        <form method="get" action="{{ route('tygo.rfqs.create') }}" class="trq-form">
            <div class="trq-wide"><label for="rq-q">Código, producto o marca</label><input id="rq-q" name="q" value="{{ $q }}" class="form-control" maxlength="120"></div>
            <div><label for="rq-supplier">Proveedor activo</label><select name="proveedor" class="form-control" id="rq-supplier">
                <option value="">Todos</option>@foreach($supplierOptions as $s)<option value="{{ $s->supplier_id }}" {{ $supplier===(int)$s->supplier_id?'selected':'' }}>{{ $s->legal_name }}</option>@endforeach
            </select></div>
            <div style="flex:0 1 120px;min-width:105px"><label for="rq-margin">Reserva %</label><input type="number" name="margen" class="form-control" min="1" max="100" id="rq-margin" value="{{ $snap['margin'] }}" required></div>
            <button class="btn btn-primary">Consultar</button>
        </form>
        @if($records->count())
        <form method="post" action="{{ route('tygo.rfqs.store') }}" id="rfq-create">
            @csrf
            <input type="hidden" name="request_key" value="{{ $requestKey }}">
            <input type="hidden" name="batch_id" value="{{ $snap['batch']->id }}">
            <input type="hidden" name="margen" value="{{ $snap['margin'] }}">
            <div class="trq-note" style="margin-bottom:12px">Sólo se muestran alertas con cantidad calculable y proveedor activo. Selecciona hasta 25 productos de esta página. Cambiar la búsqueda o página reinicia la selección. Las cantidades pueden ajustarse; respeta el mínimo de pedido.</div>
            <div class="trq-actions" style="margin-bottom:10px"><button type="button" class="btn btn-default btn-sm" id="rq-select-all">Marcar todos de esta página</button><strong id="rq-selected-count">0 seleccionados</strong></div>
            <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Elegir</th><th>Producto</th><th>Stock / mínimo</th><th>Sugerido</th><th>Proveedor</th><th>Cantidad</th></tr></thead><tbody>
            @foreach($records as $a)
                @php
                    $offers=$a['offers']->filter(fn($o)=>!$supplier||(int)$o->supplier_id===$supplier)->values();
                    $single=$offers->count()===1?$offers->first():null;
                    $default=min(1000000000,max(1,(int)ceil($a['suggested']),(int)ceil($single->min_order_qty??0)));
                @endphp
                <tr>
                    <td><input type="checkbox" name="selected[]" value="{{ $a['id'] }}" aria-label="Seleccionar {{ $a['name'] }}" class="rq-check"></td>
                    <td class="trq-product"><strong>{{ $a['name'] }}</strong><div class="trq-note">{{ $a['code'] }} · {{ $a['brand'] }} · {{ $a['unit'] }}</div></td>
                    <td>{{ $a['stock']+0 }} / {{ $a['minimum']+0 }}</td><td><strong>{{ $a['suggested']+0 }}</strong></td>
                    <td><select class="form-control rq-offer" name="links[{{ $a['id'] }}]" aria-label="Proveedor para {{ $a['name'] }}">
                        @if(!$single)<option value="">Selecciona proveedor</option>@endif
                        @foreach($offers as $o)
                            <option value="{{ $o->link_id }}" data-min="{{ max(1,ceil($o->min_order_qty??0)) }}">{{ $o->legal_name }}@if($o->min_order_qty !== null) · Mín. {{ $o->min_order_qty+0 }}@endif</option>
                        @endforeach
                    </select><div class="trq-note rq-min">{{ $single?'Pedido mínimo: '.max(1,ceil($single->min_order_qty??0)):'El precio se solicita al proveedor.' }}</div></td>
                    <td><input type="number" min="1" max="1000000000" step="1" class="form-control rq-qty" name="quantities[{{ $a['id'] }}]" value="{{ $default }}" aria-label="Cantidad de {{ $a['name'] }}"><div class="trq-note">{{ $a['unit'] }}</div></td>
                </tr>
            @endforeach
            </tbody></table></div>
            <div class="form-group"><label for="rq-notes">Observación interna (no se imprime)</label><textarea name="notes" id="rq-notes" class="form-control" rows="2" maxlength="2000">{{ old('notes') }}</textarea></div>
            @if($snap['stale'])<label class="trq-confirm"><input type="checkbox" name="ack_stale" value="1" required> Reconozco que el inventario está desactualizado. Se guardará un borrador, no una compra.</label>@endif
            <div class="trq-actions">
                <button type="submit" class="btn btn-primary">Crear borradores por proveedor</button>
                <a href="{{ route('tygo.rfqs.index') }}" class="btn btn-default">Cancelar selección</a>
                <span class="trq-note">No se envían mensajes ni se alteran existencias.</span>
            </div>
        </form>
        <div class="trq-pager" style="margin-top:20px">@if($records->previousPageUrl())<a class="btn btn-default" href="{{ $records->previousPageUrl() }}">Anterior</a>@endif
            Página {{ $records->currentPage() }} de {{ $records->lastPage() }}
            @if($records->nextPageUrl())<a class="btn btn-default" href="{{ $records->nextPageUrl() }}">Siguiente</a>@endif
        </div>
        @else<p>No hay alertas elegibles con proveedor activo en esta búsqueda. Comprueba los vínculos y mínimos en los módulos anteriores.</p>
        <a class="btn btn-default" href="{{ route('tygo.stock.alerts.index') }}">Ir a alertas de inventario</a>@endif
    </section>
</div>
@stop
@section('javascript')
<script>
(function(){
    const form=document.getElementById('rfq-create'); if(!form)return;
    const checks=Array.from(form.querySelectorAll('.rq-check'));
    const count=document.getElementById('rq-selected-count');
    const toggle=document.getElementById('rq-select-all');
    function refresh(){
        count.textContent=checks.filter(x=>x.checked).length+' seleccionados';
        toggle.textContent=checks.every(x=>x.checked)?'Desmarcar todos':'Marcar todos de esta página';
    }
    checks.forEach(x=>x.addEventListener('change',refresh));
    toggle.addEventListener('click',()=>{const all=checks.every(x=>x.checked);checks.forEach(x=>x.checked=!all);refresh();});
    form.querySelectorAll('.rq-offer').forEach(s=>s.addEventListener('change',()=>{
        const tr=s.closest('tr'), opt=s.options[s.selectedIndex], min=Number(opt.dataset.min||1), qty=tr.querySelector('.rq-qty');
        tr.querySelector('.rq-min').textContent=s.value?'Pedido mínimo: '+min:'Selecciona proveedor.';
        qty.min=String(min);if(Number(qty.value)<min)qty.value=String(min);
    }));
    form.addEventListener('submit',e=>{
        const chosen=checks.filter(x=>x.checked);
        if(!chosen.length){e.preventDefault();window.alert('Selecciona al menos un producto.');return;}
        if(chosen.some(x=>!x.closest('tr').querySelector('.rq-offer').value)){e.preventDefault();window.alert('Selecciona proveedor para todos los productos marcados.');return;}
        form.querySelector('button[type=submit]').disabled=true;
    });
    window.addEventListener('pageshow',()=>{form.querySelector('button[type=submit]').disabled=false;refresh();});
    refresh();
})();
</script>
@stop
