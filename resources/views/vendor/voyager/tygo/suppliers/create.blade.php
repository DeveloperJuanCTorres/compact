@extends('voyager::master')
@section('page_title','Nuevo proveedor | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-people"></i> Nuevo proveedor</h1></div>
@stop
@section('css')
@include('voyager::tygo.suppliers.style')
@stop
@section('content')
<div class="page-content container-fluid ts">
    @include('voyager::tygo.suppliers.messages')
    <div class="ts-hero"><div><span class="ts-brand">COMPACT SEGURIDAD / TYGO AI</span><h2>Registrar proveedor</h2><p>Los productos se vinculan después de guardar sus datos.</p></div>
        <a class="ts-back" href="{{ route('tygo.suppliers.index') }}">Volver al directorio</a></div>
    <section class="ts-card">
        <h3>Datos y condiciones comerciales</h3>
        <form method="post" action="{{ route('tygo.suppliers.store') }}">
            @csrf
            @include('voyager::tygo.suppliers.fields',['supplier'=>null])
            <button class="btn ts-primary" type="submit">Guardar proveedor</button>
        </form>
    </section>
</div>
@stop
