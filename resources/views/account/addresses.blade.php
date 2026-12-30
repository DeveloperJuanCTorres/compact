@extends('account.layout')
@section('title', 'Mis direcciones | Compact Seguridad')
@section('account_content')
<section class="cma-card">
    <div class="cma-section-head"><div><h2>Mis direcciones</h2><p>Guarda y administra tus direcciones de entrega.</p></div><span class="cma-count">{{ $addresses->count() }}</span></div>
    <div class="cma-address-grid">
        @forelse($addresses as $saved)
            <article class="cma-address">
                <div class="cma-address-title"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><h3>{{ $saved->label }}</h3></div>
                <strong>{{ $saved->recipient_name }}</strong>
                <p>{{ $saved->address }}</p>
                @if($saved->district || $saved->province || $saved->department)
                    <p>{{ implode(', ', array_filter([$saved->district, $saved->province, $saved->department])) }}</p>
                @endif
                <p>{{ $saved->phone }}</p>
                @if($saved->reference)<p>Referencia: {{ $saved->reference }}</p>@endif
                <div class="cma-address-actions">
                    <a class="cma-btn cma-btn-outline" href="{{ route('account.addresses.edit', $saved->id) }}"><i class="far fa-edit" aria-hidden="true"></i> Editar</a>
                    <form method="POST" action="{{ route('account.addresses.destroy', $saved->id) }}" onsubmit="return confirm('¿Eliminar esta dirección?');">
                        @csrf
                        @method('DELETE')
                        <button class="cma-btn cma-btn-danger" type="submit"><i class="far fa-trash-alt" aria-hidden="true"></i> Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="cma-notice cma-full">Todavía no tienes direcciones guardadas.</p>
        @endforelse
    </div>
</section>
<section class="cma-card">
    <div class="cma-section-head"><h2>Agregar dirección</h2></div>
    <form class="cma-form" method="POST" action="{{ route('account.addresses.store') }}">
        @csrf
        @include('account.partials.address-form')
        <div class="cma-form-actions"><button class="cma-btn cma-btn-primary" type="submit"><i class="fas fa-plus" aria-hidden="true"></i> Guardar dirección</button></div>
    </form>
</section>
@endsection
