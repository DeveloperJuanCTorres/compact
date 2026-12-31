@extends('voyager::master')
@section('page_title','Lote de solicitudes | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list"></i> Solicitudes generadas</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
    @include('voyager::tygo.rfq.messages')
    <div class="trq-hero"><div><h2>{{ $records->count() }} solicitud(es) por proveedor</h2><p>Grupo de generación #{{ $group->id }} · Inventario #{{ $group->batch_id }}</p></div><a class="btn btn-default" href="{{ route('tygo.rfqs.index') }}">Historial</a></div>
    <div class="trq-panel"><p>Corte: {{ $group->source_cutoff }} · Reserva: {{ $group->reserve_percent }}%. Revisa cada documento antes de dejarlo listo para enviar.</p>
    <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Número</th><th>Proveedor</th><th>Estado</th><th>Documento</th></tr></thead><tbody>
    @foreach($records as $r)<tr><td>{{ $r->number }}</td><td>{{ $r->supplier_name }}</td><td><span class="trq-status {{ $r->status }}">{{ $labels[$r->status]??$r->status }}</span></td><td><a class="btn btn-primary btn-sm" href="{{ route('tygo.rfqs.show',$r->id) }}">Revisar solicitud</a></td></tr>@endforeach
    </tbody></table></div></div>
</div>
@stop
