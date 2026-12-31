@extends('voyager::master')
@section('page_title','Ficha de proveedor | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-people"></i> Ficha de proveedor</h1></div>
@stop
@section('css')
@include('voyager::tygo.suppliers.style')
@stop
@section('content')
<div class="page-content container-fluid ts">
    @include('voyager::tygo.suppliers.messages')
    <div class="ts-hero"><div><span class="ts-brand">COMPACT SEGURIDAD / TYGO AI</span><h2>{{ $supplier->legal_name }}</h2><p>{{ $supplier->document_type }} {{ $supplier->document_number }} · {{ $supplier->active?'Activo':'Inactivo' }}</p></div><a class="ts-back" href="{{ route('tygo.suppliers.index') }}">Volver al directorio</a></div>
    <section class="ts-card"><h3>Datos y contacto</h3>
        <form method="post" action="{{ route('tygo.suppliers.update',$supplier->id) }}">
            @csrf @method('PUT')
            <fieldset {{ $canEdit?'':'disabled' }}>
                @include('voyager::tygo.suppliers.fields',['supplier'=>$supplier])
                @if($canEdit)<button class="btn ts-primary" type="submit">Guardar cambios</button>@endif
            </fieldset>
        </form>
    </section>
    @if($canEdit && $supplier->active)
    <section class="ts-card">
        <h3>Vincular productos del inventario externo</h3>
        <p class="ts-muted">Inventario vigente: {{ $current??'Sin carga' }} (Perú). Busca por código, nombre o marca. Selecciona el producto concreto; no se unen automáticamente códigos repetidos.</p>
        <form class="ts-filters" method="get" action="{{ route('tygo.suppliers.show',$supplier->id) }}">
            <div><label for="ts-search-product">Buscar producto</label><input id="ts-search-product" class="form-control" name="buscar" maxlength="120" value="{{ $q }}" required></div>
            <button type="submit" class="btn ts-primary">Buscar en inventario</button>
        </form>
        @if($q!=='')
            <p>{{ $resultCount }} coincidencias. Se muestran hasta 50.</p>
            @if($results->count())
            <form method="post" action="{{ route('tygo.suppliers.products.store',$supplier->id) }}">
                @csrf
                <div class="table-responsive"><table class="table ts-table"><thead><tr><th>Elegir</th><th>Producto</th><th>Marca / unidad</th><th>Stock</th><th>Mínimo</th><th>Identificación</th></tr></thead><tbody>
                @foreach($results as $p)
                    <tr><td><input type="radio" name="stock_row" value="{{ $p->id }}" aria-label="Seleccionar {{ $p->product_name }}" {{ $p->identity_matches!==1?'disabled':'required' }}></td>
                    <td class="ts-product"><strong>{{ $p->product_name }}</strong><br><span class="ts-muted">{{ $p->product_code }}</span></td>
                    <td>{{ $p->brand }} / {{ $p->unit }}</td><td>{{ $p->stock_actual+0 }}</td><td>{{ $p->stock_min+0 }}</td>
                    <td><span class="ts-status {{ $p->identity_matches!==1?'ts-danger':($p->ambiguous_code?'ts-warn':'ts-good') }}">{{ $p->identity_matches!==1?'Identidad ambigua':($p->ambiguous_code?'Código repetido':'Identificable') }}</span></td></tr>
                @endforeach</tbody></table></div>
                <h4>Condiciones del producto</h4>
                @include('voyager::tygo.suppliers.conditions',['link'=>null,'prefix'=>'new'])
                <button class="btn ts-primary" type="submit" {{ $results->where('identity_matches',1)->count()?'':'disabled' }}>Vincular producto seleccionado</button>
                <p class="ts-muted">Si el producto ya está vinculado, utiliza la ficha existente para editarlo o reactivarlo.</p>
            </form>
            @else<p>No hay resultados.</p>@endif
        @endif
    </section>
    @elseif(!$supplier->active)<section class="ts-card"><strong>Proveedor inactivo.</strong> Sus relaciones se conservan pero no se consideran para nuevas compras.</section>@endif
    <section class="ts-card">
        <div class="ts-flex"><h3>Productos asignados</h3><span class="ts-muted">{{ $links->total() }} relaciones registradas</span></div>
        <div class="table-responsive"><table class="table ts-table"><thead><tr><th>Producto</th><th>Estado de stock vigente</th><th>Precio de referencia</th><th>Compra mínima / entrega</th><th>Relación</th><th>Condiciones</th></tr></thead>
        <tbody>@forelse($links as $l)
            @php $match=$currentForLinks[$l->id]; $row=$match['row']; @endphp
            <tr><td class="ts-product"><strong>{{ $l->product_name }}</strong><br><span class="ts-muted">{{ $l->product_code }} · {{ $l->brand }} · {{ $l->unit }}</span><br><span class="ts-muted">Cód. proveedor: {{ $l->supplier_code??'—' }}</span></td>
            <td>
                @if($row)
                    <strong>{{ $row->stock_actual+0 }}</strong> / mín. {{ $row->stock_min+0 }}<br>
                    @if($row->stock_actual<0)<span class="ts-status ts-danger">Negativo</span>
                    @elseif($row->stock_actual==0)<span class="ts-status ts-danger">Agotado</span>
                    @elseif($row->stock_min>0 && $row->stock_actual<=$row->stock_min)<span class="ts-status ts-warn">Reponer</span>
                    @else<span class="ts-status ts-good">Disponible</span>@endif
                    @if($row->ambiguous_code)<div class="ts-muted">Código compartido; identidad concreta</div>@endif
                    <div class="ts-muted">Origen: {{ $row->source_status }}</div>
                @else<span class="ts-status ts-warn">{{ $match['matches']>1?'Identidad ambigua':'Sin coincidencia en lote vigente' }}</span>@endif
            </td>
            <td>@if($l->reference_price!==null){{ $l->currency }} {{ number_format((float)$l->reference_price,4) }}<br><span class="ts-muted">{{ $l->price_as_of }}</span>@else — @endif</td>
            <td>{{ $l->min_order_qty!==null?$l->min_order_qty+0:'—' }} / {{ $l->lead_days??$supplier->lead_days??'—' }} días</td>
            <td><span class="ts-status {{ $l->active&&$supplier->active?'ts-good':'' }}">{{ $l->active&&$supplier->active?'Activa':'Inactiva' }}</span></td>
            <td>@if($canEdit)
                <details><summary>Editar</summary><form class="ts-details-form" method="post" action="{{ route('tygo.suppliers.products.update',[$supplier->id,$l->id]) }}">
                    @csrf @method('PUT')
                    @include('voyager::tygo.suppliers.conditions',['link'=>$l,'prefix'=>'link-'.$l->id])
                    <button class="btn ts-primary" type="submit">Guardar</button>
                </form></details>
            @else<span class="ts-muted">{{ $l->notes }}</span>@endif</td></tr>
        @empty<tr><td colspan="6">Este proveedor aún no tiene productos relacionados.</td></tr>@endforelse</tbody>
        </table></div>
        <div class="ts-pager">@if($links->previousPageUrl())<a class="btn btn-default" href="{{ $links->previousPageUrl() }}">Anterior</a>@endif Página {{ $links->currentPage() }} de {{ $links->lastPage() }} @if($links->nextPageUrl())<a class="btn btn-default" href="{{ $links->nextPageUrl() }}">Siguiente</a>@endif</div>
    </section>
</div>
@stop
