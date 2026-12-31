@php $prefix=$prefix??'new'; @endphp
<div class="ts-form">
    <div><label for="{{ $prefix }}-code">Código propio del proveedor</label><input class="form-control" id="{{ $prefix }}-code" name="supplier_code" maxlength="120" value="{{ $link->supplier_code??'' }}"></div>
    <div><label for="{{ $prefix }}-price">Precio de referencia</label><input class="form-control" id="{{ $prefix }}-price" name="reference_price" type="number" min="0" step="0.0001" value="{{ $link->reference_price??'' }}"></div>
    <div><label for="{{ $prefix }}-currency">Moneda</label><select class="form-control" id="{{ $prefix }}-currency" name="currency">
        <option value="">Sin indicar</option>
        @foreach(['PEN'=>'Soles (PEN)','USD'=>'Dólares (USD)'] as $cc=>$label)<option value="{{ $cc }}" {{ ($link->currency??'')===$cc?'selected':'' }}>{{ $label }}</option>@endforeach
    </select></div>
    <div><label for="{{ $prefix }}-date">Fecha del precio</label><input class="form-control" id="{{ $prefix }}-date" name="price_as_of" type="date" max="{{ now('America/Lima')->format('Y-m-d') }}" value="{{ $link->price_as_of??'' }}"></div>
    <div><label for="{{ $prefix }}-min">Cantidad mínima de compra</label><input class="form-control" id="{{ $prefix }}-min" name="min_order_qty" type="number" min="0.0001" step="0.0001" value="{{ $link->min_order_qty??'' }}"></div>
    <div><label for="{{ $prefix }}-lead">Entrega específica (días)</label><input class="form-control" id="{{ $prefix }}-lead" name="lead_days" type="number" min="0" max="3650" step="1" value="{{ $link->lead_days??'' }}"></div>
    <div class="ts-full"><label for="{{ $prefix }}-notes">Observaciones de compra</label><textarea id="{{ $prefix }}-notes" class="form-control" name="notes" maxlength="5000">{{ $link->notes??'' }}</textarea></div>
    <div class="ts-full"><input type="hidden" name="active" value="0"><label><input name="active" type="checkbox" value="1" {{ ($link->active??1)?'checked':'' }}> Oferta activa</label></div>
</div>
