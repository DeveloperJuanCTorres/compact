@if(session('tygo_status'))<div class="alert alert-success" role="status">{{ session('tygo_status') }}</div>@endif
@if($errors->any())
<div class="alert alert-danger" role="alert"><ul style="margin:0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p>Si hubo cambios de inventario o proveedor, vuelve a seleccionar.</p></div>
@endif
