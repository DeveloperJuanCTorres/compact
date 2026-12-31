@extends('voyager::master')
@section('page_title','Solicitudes de cotización | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list"></i> Solicitudes de cotización</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
    @include('voyager::tygo.rfq.messages')
    <div class="trq-hero"><div><h2>Solicitudes a proveedores</h2><p>Historial de documentos de abastecimiento y estado de envío.</p></div>
        @if($canAdd)<a class="btn btn-primary" href="{{ route('tygo.rfqs.create') }}">+ Nueva solicitud</a>@endif
    </div>
    <section class="trq-panel">
        <form method="get" action="{{ route('tygo.rfqs.index') }}" class="trq-form">
            <div class="trq-wide"><label for="rq-q">Número o proveedor</label><input id="rq-q" class="form-control" name="q" value="{{ $q }}" maxlength="120"></div>
            <div><label for="rq-status">Estado</label><select id="rq-status" name="estado" class="form-control">
                <option value="todos">Todos</option>@foreach($labels as $key=>$label)<option value="{{ $key }}" {{ $status===$key?'selected':'' }}>{{ $label }}</option>@endforeach
            </select></div><button class="btn btn-primary">Buscar</button>
        </form>
        <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Solicitud</th><th>Proveedor</th><th>Productos</th><th>Inventario de origen</th><th>Creación (Perú)</th><th>Estado</th><th></th></tr></thead><tbody>
        @forelse($records as $r)
            <tr><td><strong>{{ $r->number }}</strong></td><td>{{ $r->supplier_name }}</td><td>{{ $r->line_count }}</td>
                <td>#{{ $r->batch_id }}<div class="trq-note">{{ $r->source_cutoff }}</div></td><td>{{ $r->created_at }}</td>
                <td><span class="trq-status {{ $r->status }}">{{ $labels[$r->status]??$r->status }}</span></td>
                <td><a href="{{ route('tygo.rfqs.show',$r->id) }}" class="btn btn-default btn-sm">Ver detalle</a></td></tr>
        @empty<tr><td colspan="7">No hay solicitudes que coincidan con la búsqueda.</td></tr>@endforelse
        </tbody></table></div>
        <div class="trq-pager">@if($records->previousPageUrl())<a class="btn btn-default" href="{{ $records->previousPageUrl() }}">Anterior</a>@endif
        Página {{ $records->currentPage() }} de {{ $records->lastPage() }}
        @if($records->nextPageUrl())<a class="btn btn-default" href="{{ $records->nextPageUrl() }}">Siguiente</a>@endif</div>
    </section>
</div>
@stop
