@extends('voyager::master')
@section('page_title','Respuestas de cotización | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-list"></i> Respuestas de cotización</h1></div>
@stop
@section('css')
@include('voyager::tygo.rfq.style')
@stop
@section('content')
<div class="page-content container-fluid trq">
 @include('voyager::tygo.rfq.messages')
 <div class="trq-hero"><div><h2>Evaluación de proveedores</h2><p>Registra las propuestas comerciales recibidas y compara sus condiciones.</p></div></div>
 @include('voyager::tygo.offers.nav')
 <section class="trq-panel">
   <form method="get" class="trq-form" action="{{ route('tygo.responses.index') }}">
      <div class="trq-wide"><label for="rq-q">Solicitud o proveedor</label><input id="rq-q" name="q" class="form-control" value="{{ $q }}" maxlength="120"></div>
      <div><label for="rq-state">Respuesta</label><select name="estado" id="rq-state" class="form-control">
        @foreach(['todos'=>'Todas','pendiente'=>'Sin respuesta','recibida'=>'Con respuesta'] as $key=>$label)<option value="{{ $key }}" {{ $state===$key?'selected':'' }}>{{ $label }}</option>@endforeach
      </select></div><button class="btn btn-primary">Consultar</button>
   </form>
   <p class="trq-note">Aparecen solicitudes listas para enviar, enviadas y solicitudes con respuestas históricas. Registrar una propuesta no implica que TYGO AI haya enviado la solicitud.</p>
   <div class="table-responsive"><table class="table trq-table"><thead><tr><th>Solicitud</th><th>Proveedor</th><th>Estado de solicitud</th><th>Respuesta</th><th>Vigencia</th><th>Acción</th></tr></thead><tbody>
   @forelse($rows as $r)
      <tr><td><a href="{{ route('tygo.rfqs.show',$r->id) }}"><strong>{{ $r->number }}</strong></a></td><td>{{ $r->supplier_name }}</td>
      <td><span class="trq-status {{ $r->status }}">{{ $labels[$r->status]??$r->status }}</span></td>
      <td>@if($r->response_id)<strong>Revisión {{ $r->revision }}</strong><div class="trq-note">{{ $r->received_on }} · {{ $r->currency }}</div>@else Sin respuesta @endif</td>
      <td>{{ $r->valid_until??'—' }}</td>
      <td>@if($r->response_id)<a class="btn btn-default btn-sm" href="{{ route('tygo.responses.show',$r->response_id) }}">Ver respuesta</a>
      @elseif($canAdd && in_array($r->status,['lista','enviada'],true))<a class="btn btn-primary btn-sm" href="{{ route('tygo.responses.create',$r->id) }}">Registrar respuesta</a>@endif</td></tr>
   @empty <tr><td colspan="6">No hay solicitudes disponibles. Prepara primero una solicitud de cotización.</td></tr>@endforelse
   </tbody></table></div>
   <div class="trq-pager">@if($rows->previousPageUrl())<a class="btn btn-default" href="{{ $rows->previousPageUrl() }}">Anterior</a>@endif Página {{ $rows->currentPage() }} de {{ $rows->lastPage() }} @if($rows->nextPageUrl())<a class="btn btn-default" href="{{ $rows->nextPageUrl() }}">Siguiente</a>@endif</div>
 </section>
</div>
@stop
