@extends('voyager::master')
@section('page_title','Proveedores | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-people"></i> Proveedores</h1></div>
@stop
@section('css')
@include('voyager::tygo.suppliers.style')
@stop
@section('content')
<div class="page-content container-fluid ts">
    @include('voyager::tygo.suppliers.messages')
    <div class="ts-hero"><div><span class="ts-brand">COMPACT SEGURIDAD / TYGO AI</span><h2>Directorio de proveedores</h2><p>Contactos, productos suministrados y condiciones de compra.</p></div>
    @if($canAdd)<a class="btn ts-primary" href="{{ route('tygo.suppliers.create') }}">+ Nuevo proveedor</a>@endif</div>
    <div class="ts-grid">
        <div class="ts-card"><span class="ts-label">Proveedores registrados</span><div class="ts-metric">{{ $total }}</div></div>
        <div class="ts-card"><span class="ts-label">Proveedores activos</span><div class="ts-metric">{{ $activeCount }}</div></div>
        <div class="ts-card"><span class="ts-label">Relaciones activas producto-proveedor</span><div class="ts-metric">{{ $activeLinks }}</div></div>
    </div>
    <section class="ts-card">
        <h3>Buscar proveedores</h3>
        <form class="ts-filters" method="get" action="{{ route('tygo.suppliers.index') }}">
            <div><label for="ts-q">Nombre o documento</label><input class="form-control" id="ts-q" name="q" value="{{ $q }}" maxlength="120"></div>
            <div><label for="ts-state">Estado</label><select id="ts-state" class="form-control" name="estado">
                @foreach(['todos'=>'Todos','activo'=>'Activos','inactivo'=>'Inactivos'] as $k=>$label)<option value="{{ $k }}" {{ $state===$k?'selected':'' }}>{{ $label }}</option>@endforeach
            </select></div>
            <button class="btn ts-primary" type="submit">Buscar</button>
        </form>
        <div class="table-responsive"><table class="table ts-table">
            <thead><tr><th>Proveedor</th><th>Documento</th><th>Contacto</th><th>Productos activos</th><th>Estado</th><th>Acción</th></tr></thead>
            <tbody>@forelse($suppliers as $s)
                <tr><td><strong>{{ $s->legal_name }}</strong><br><span class="ts-muted">{{ $s->trade_name }}</span></td>
                <td>{{ $s->document_type }} {{ $s->document_number }}</td><td>{{ $s->contact_name }}<br><span class="ts-muted">{{ $s->phone }} {{ $s->email }}</span></td>
                <td>{{ $s->product_count }}</td><td><span class="ts-status {{ $s->active?'ts-good':'' }}">{{ $s->active?'Activo':'Inactivo' }}</span></td>
                <td><a class="btn btn-default" href="{{ route('tygo.suppliers.show',$s->id) }}">Ver ficha</a></td></tr>
            @empty<tr><td colspan="6">No se encontraron proveedores.</td></tr>@endforelse</tbody>
        </table></div>
        <div class="ts-pager">@if($suppliers->previousPageUrl())<a class="btn btn-default" href="{{ $suppliers->previousPageUrl() }}">Anterior</a>@endif
            Página {{ $suppliers->currentPage() }} de {{ $suppliers->lastPage() }}
            @if($suppliers->nextPageUrl())<a class="btn btn-default" href="{{ $suppliers->nextPageUrl() }}">Siguiente</a>@endif</div>
    </section>
</div>
@stop
