@if(session('tygo_status'))
  <div class="alert alert-success">{{ session('tygo_status') }}</div>
@endif
@if($errors->any())
  <div class="alert alert-danger"><strong>No se guardó el cambio.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
