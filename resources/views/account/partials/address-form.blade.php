@php
    $fields = [
        ['label','Nombre de la dirección','Casa, oficina, almacén','text','off',60,true,false],
        ['recipient_name','Nombre del destinatario','Nombre y apellidos','text','name',255,true,false],
        ['phone','Teléfono de contacto','999 999 999','tel','tel',50,true,false],
        ['department','Departamento','Lambayeque','text','address-level1',100,false,false],
        ['province','Provincia','Chiclayo','text','address-level2',100,false,false],
        ['district','Distrito','Chiclayo','text','address-level3',100,false,false],
        ['address','Dirección','Calle, avenida, número','text','street-address',255,true,true],
        ['reference','Referencia','Punto de referencia (opcional)','text','off',255,false,true],
    ];
@endphp
<div class="cma-form-grid">
    @foreach($fields as $field)
        <div class="cma-field {{ $field[7] ? 'cma-full' : '' }}">
            <label for="addr-{{ $field[0] }}">{{ $field[1] }}@unless($field[6]) (opcional)@endunless</label>
            <input id="addr-{{ $field[0] }}" name="{{ $field[0] }}" type="{{ $field[3] }}" autocomplete="{{ $field[4] }}" maxlength="{{ $field[5] }}" placeholder="{{ $field[2] }}" value="{{ old($field[0], $address->{$field[0]}) }}" @if($field[6]) required @endif @error($field[0]) aria-invalid="true" @enderror>
            @error($field[0])<small class="cma-error">{{ $message }}</small>@enderror
        </div>
    @endforeach
</div>
