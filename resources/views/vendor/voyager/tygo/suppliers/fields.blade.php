@php $supplierValue=fn($field,$fallback='')=>$supplier?($supplier->$field??$fallback):old($field,$fallback); @endphp
<div class="ts-form">
    <div><label for="ts-doc-type">Tipo de documento</label><select name="document_type" id="ts-doc-type" class="form-control" required>
    @foreach(['RUC'=>'RUC','DNI'=>'DNI','OTRO'=>'Otro','SIN_DOC'=>'Sin documento'] as $key=>$label)
    <option value="{{ $key }}" {{ $supplierValue('document_type','RUC')===$key?'selected':'' }}>{{ $label }}</option>
    @endforeach
    </select></div>
    <div><label for="ts-doc">N.º de documento</label><input id="ts-doc" name="document_number" maxlength="40" class="form-control" value="{{ $supplierValue('document_number') }}"></div>
    @foreach(['legal_name'=>'Razón social / nombre legal','trade_name'=>'Nombre comercial','contact_name'=>'Persona de contacto','phone'=>'Teléfono / WhatsApp','email'=>'Correo electrónico','address'=>'Dirección','payment_terms'=>'Condiciones de pago','lead_days'=>'Plazo habitual de entrega (días)'] as $field=>$label)
    <div><label for="ts-{{ $field }}">{{ $label }}{{ $field==='legal_name'?' *':'' }}</label><input id="ts-{{ $field }}" name="{{ $field }}" class="form-control" type="{{ $field==='email'?'email':($field==='lead_days'?'number':'text') }}" value="{{ $supplierValue($field) }}" @if($field==='legal_name') required @endif @if($field==='lead_days') min="0" max="3650" step="1" @else maxlength="{{ $field==='phone'?60:($field==='address'?500:255) }}" @endif></div>
    @endforeach
    <div class="ts-full"><label for="ts-notes">Observaciones</label><textarea name="notes" id="ts-notes" class="form-control" maxlength="5000">{{ $supplierValue('notes') }}</textarea></div>
    <div class="ts-full"><input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" {{ $supplierValue('active',1)?'checked':'' }}> Proveedor activo</label></div>
</div>
