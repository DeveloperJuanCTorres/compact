@extends('account.layout')
@section('title', 'Editar dirección | Compact Seguridad')
@section('account_content')
<a class="cma-back cma-link" href="{{ route('account.addresses.index') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a mis direcciones</a>
<section class="cma-card">
    <div class="cma-section-head"><h2>Editar dirección</h2></div>
    <form class="cma-form" method="POST" action="{{ route('account.addresses.update', $address->id) }}">
        @csrf
        @method('PATCH')
        @include('account.partials.address-form')
        <div class="cma-form-actions"><button class="cma-btn cma-btn-primary" type="submit"><i class="fas fa-save" aria-hidden="true"></i> Guardar cambios</button></div>
    </form>
</section>
@endsection
