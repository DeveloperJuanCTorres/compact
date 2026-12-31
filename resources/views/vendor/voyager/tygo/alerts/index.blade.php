@extends('voyager::master')
@section('page_title','Alertas de stock | TYGO AI')
@section('page_header')
<div class="container-fluid"><h1 class="page-title"><i class="voyager-warning"></i> Alertas de inventario</h1></div>
@stop
@section('css')
<style>
.ta{--ink:#183040;--sub:#536a7a;--line:#d9e4ea;--accent:#146b83;color:var(--ink);padding-bottom:28px}
.ta-hero{background:#142c3f;color:white;border-radius:12px;padding:24px 27px;margin:8px 0 18px;display:flex;justify-content:space-between;align-items:flex-start;gap:20px}
.ta-hero h2{font-size:28px;color:white;font-weight:650;margin:5px 0}.ta-hero p{color:#c3d9e4;margin:0}.ta-brand{font-size:11px;letter-spacing:1.2px;color:#b4d5e3;font-weight:700}
.ta-cut{background:#243e51;border:1px solid #4c687b;padding:10px 13px;border-radius:7px;font-size:12px;color:#e4f1f7;max-width:290px}
.ta-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px}
.ta-card{background:white;border:1px solid var(--line);border-radius:10px;padding:18px;box-shadow:0 2px 5px #152e4008}.ta-kpi{display:block;color:var(--ink);text-decoration:none!important}.ta-kpi:hover{border-color:#146b83;color:var(--ink)}
.ta-kpi-label{color:var(--sub);font-size:13px;font-weight:600}.ta-number{font-size:32px;font-weight:720;line-height:1.4;font-variant-numeric:tabular-nums}.ta-kpi p{margin:3px 0 0;color:var(--sub);font-size:12px}
.ta-red{color:#aa3030}.ta-gold{color:#93630f}.ta-blue{color:#146b83}
.ta-banner{padding:12px 16px;border:1px solid #ecd7b0;background:#fff6e4;color:#815313;border-radius:8px;margin:0 0 16px;line-height:1.55}
.ta-panel{padding:20px;margin-bottom:18px}.ta-panel h3{font-size:20px;font-weight:650;margin:0 0 12px;color:var(--ink)}
.ta-note{font-size:12px;color:var(--sub);line-height:1.5}.ta-meta{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:18px}.ta-meta a{padding:8px 11px;border-radius:6px;border:1px solid #d3dfe5;color:var(--ink);background:white;text-decoration:none}.ta-meta a:hover{border-color:var(--accent)}.ta-meta strong{color:var(--accent)}
.ta-form{display:grid;grid-template-columns:minmax(200px,2fr) minmax(150px,1.2fr) minmax(150px,1.1fr) 100px auto;gap:12px;align-items:end;margin:13px 0 18px}
.ta-form label{display:block;color:var(--ink);font-size:12px;font-weight:600}.ta .form-control{height:40px;border:1px solid #bacbd5;border-radius:6px;color:var(--ink);background:white}
.ta-button{background:var(--accent);border:1px solid var(--accent);color:white;padding:9px 15px;height:40px;border-radius:6px;font-weight:600}.ta-button:hover{background:#0b5368;color:white}
.ta-table{font-size:12px;margin-bottom:12px}.ta-table th{background:#eef4f7;color:#4b6476;white-space:nowrap;font-size:11px;border-bottom:1px solid #d2e3e9!important}.ta-table td{vertical-align:top!important;border-top:1px solid #e6eef1!important;padding:11px 9px!important}
.ta-product{min-width:220px;max-width:410px;overflow-wrap:anywhere}.ta-numeric{white-space:nowrap;font-variant-numeric:tabular-nums;text-align:right;font-size:14px;font-weight:650}
.ta-badge{display:inline-block;border-radius:5px;padding:4px 8px;font-size:11px;font-weight:650;white-space:nowrap;background:#e8f2e9;color:#286147}.ta-badge.negativo,.ta-badge.agotado{background:#fbe6e6;color:#a62f2f}.ta-badge.bajo,.ta-badge.minimo{background:#fff0d3;color:#8d5f11}.ta-reasons{color:#815313;font-size:11px;line-height:1.4;margin-top:5px;max-width:190px}
.ta-sup{min-width:180px;max-width:360px}.ta-sup summary{cursor:pointer;color:#0c6983;font-weight:650}.ta-offer{border-top:1px solid #e0eaee;padding-top:7px;margin-top:7px}.ta-offer p{margin:2px 0}.ta-pager{display:flex;justify-content:center;gap:13px;align-items:center;color:var(--sub)}
@media(max-width:1050px){.ta-form{grid-template-columns:repeat(2,minmax(0,1fr))}.ta-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.ta-grid,.ta-form{grid-template-columns:1fr}.ta-hero{flex-direction:column;padding:18px}.ta-panel{padding:14px}}
</style>
@stop
@section('content')
<div class="page-content container-fluid ta">
    @php
       $c=$snapshot['counts'];
       $filters=['alertas'=>'Todas las alertas','negativo'=>'Stock negativo','agotado'=>'Agotado','bajo'=>'Bajo mínimo','minimo'=>'En el mínimo','sin_minimo'=>'Sin mínimo','ambiguo'=>'Identidad ambigua','sin_proveedor'=>'Alerta sin proveedor activo','normal'=>'Sin alerta','todos'=>'Todos los registros'];
       $cards=['negativo'=>['Stock negativo','Requiere conciliar','ta-red'],'agotado'=>['Agotados','Sin existencias','ta-red'],'bajo'=>['Bajo stock mínimo','Por debajo del umbral','ta-gold'],'minimo'=>['En stock mínimo','En el umbral','ta-gold']];
       $num=fn($v)=>rtrim(rtrim(number_format((float)$v,8,'.',','),'0'),'.');
       $filterUrl=fn($state)=>route('tygo.stock.alerts.index',['estado'=>$state,'margen'=>$snapshot['margin']]);
    @endphp
    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <div class="ta-hero">
        <div><span class="ta-brand">COMPACT SEGURIDAD / TYGO AI</span><h2>Control de inventario y reposición</h2><p>Existencias externas de Keyfacil, proveedores y cantidades orientativas.</p></div>
        <div class="ta-cut">@if($snapshot['batch'])<strong>Lote vigente #{{ $snapshot['batch']->id }}</strong><br>Corte: {{ $snapshot['batch']->source_cutoff }}<br>Hora de Perú @else Sin inventario vigente @endif</div>
    </div>
    @if($snapshot['stale'])
        <div class="ta-banner" role="status"><strong>Inventario requiere actualización.</strong> Corte con {{ $snapshot['age_hours'] }} horas de antigüedad (o un corte futuro incorrecto). Verifica el stock antes de cotizar. El panel sigue mostrando el último corte disponible.</div>
    @elseif(!$snapshot['batch'])
        <div class="ta-banner">Importa primero un listado completo de productos desde el centro de importaciones.</div>
    @endif
    <div class="ta-grid">
        @foreach($cards as $key=>$info)
        <a class="ta-card ta-kpi" href="{{ $filterUrl($key) }}"><div class="ta-kpi-label">{{ $info[0] }}</div><div class="ta-number {{ $info[2] }}">{{ number_format($c[$key]) }}</div><p>{{ $info[1] }}</p></a>
        @endforeach
    </div>
    <div class="ta-meta">
        <a href="{{ $filterUrl('alertas') }}">Alertas: <strong>{{ number_format($c['alertas']) }}</strong> de {{ number_format($c['total']) }} registros</a>
        <a href="{{ $filterUrl('sin_minimo') }}">Sin mínimo: <strong>{{ number_format($c['sin_minimo']) }}</strong> ({{ number_format($c['alertas_sin_minimo']) }} con alerta)</a>
        <a href="{{ $filterUrl('ambiguo') }}">Identidad ambigua: <strong>{{ $c['identidad_ambigua'] }}</strong></a>
        <a href="{{ $filterUrl('sin_proveedor') }}">Alertas sin proveedor activo: <strong>{{ number_format($c['alertas_sin_proveedor']) }}</strong></a>
    </div>
    <section class="ta-card ta-panel">
        <h3>Productos y sugerencias de reposición</h3>
        <p class="ta-note">Objetivo inicial: mínimo + {{ $snapshot['margin'] }}% de reserva, con al menos una unidad de medida adicional, redondeado hacia arriba. Se calcula la diferencia respecto al stock. Sin mínimo positivo, inventario negativo o identidad ambigua: no se propone una cantidad. Se muestran {{ number_format($c['sugeribles']) }} registros con sugerencia en el lote completo; no se generan pedidos automáticamente.</p>
        <form method="get" action="{{ route('tygo.stock.alerts.index') }}" class="ta-form">
            <div><label for="ta-q">Código, producto o marca</label><input name="q" id="ta-q" class="form-control" maxlength="120" value="{{ $q }}"></div>
            <div><label for="ta-status">Estado</label><select name="estado" id="ta-status" class="form-control">@foreach($filters as $key=>$label)<option value="{{ $key }}" {{ $status===$key?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
            <div><label for="ta-cat">Categoría</label><select name="categoria" id="ta-cat" class="form-control"><option value="">Todas</option>@foreach($snapshot['categories'] as $cat)<option value="{{ $cat }}" {{ $category===$cat?'selected':'' }}>{{ $cat }}</option>@endforeach</select></div>
            <div><label for="ta-margin">Reserva %</label><input name="margen" id="ta-margin" class="form-control" type="number" min="1" max="100" value="{{ $snapshot['margin'] }}" required></div>
            <button type="submit" class="btn ta-button">Consultar</button>
        </form>
        <div class="ta-note">{{ number_format($results->total()) }} resultados · Los precios de proveedores son referenciales y no confirman disponibilidad.</div>
        <div class="table-responsive">
            <table class="table ta-table">
                <thead><tr><th>Producto</th><th>Estado</th><th class="text-right">Stock</th><th class="text-right">Mínimo</th><th class="text-right">Objetivo</th><th class="text-right">Sugerido</th><th>Proveedores activos</th></tr></thead>
                <tbody>@forelse($results as $p)
                    <tr>
                        <td class="ta-product"><strong>{{ $p['name'] }}</strong><div class="ta-note">{{ $p['code'] }} · {{ $p['brand'] }} · {{ $p['unit'] }} @if($p['category']) · {{ $p['category'] }} @endif</div>
                            @if($p['identity_ambiguous'])<div class="ta-reasons">Identidad ambigua: no se vinculan proveedores ni se recomienda compra.</div>
                            @elseif($p['code_repeated'])<div class="ta-note">Código compartido; identidad concreta</div>@endif
                        </td>
                        <td><span class="ta-badge {{ $p['status'] }}">{{ $labels[$p['status']] }}</span>
                            @if($p['no_minimum'])<div class="ta-note">Sin mínimo positivo</div>@endif
                            <div class="ta-note">Origen: {{ $p['source_status'] }}</div>
                        </td>
                        <td class="ta-numeric {{ $p['stock']<0?'ta-red':'' }}">{{ $num($p['stock']) }}</td>
                        <td class="ta-numeric">{{ $num($p['minimum']) }}</td>
                        <td class="ta-numeric">{{ $p['target']!==null?$num($p['target']):'—' }}</td>
                        <td class="ta-numeric ta-blue">{{ $p['suggested']!==null?$num($p['suggested']):'—' }}
                            @if($p['reason'])<div class="ta-reasons" style="white-space:normal;text-align:left;font-weight:400">{{ $p['reason'] }}</div>@endif
                        </td>
                        <td class="ta-sup">
                            @if($p['offers']->isEmpty())
                                <span class="ta-note">{{ $p['identity_ambiguous']?'Identidad sin resolver':'Sin proveedor activo vinculado' }}</span>
                            @else
                            <details><summary>{{ $p['offers']->count() }} proveedor(es)</summary>
                                @foreach($p['offers'] as $offer)
                                    <div class="ta-offer">
                                        @if($canBrowseSuppliers)<a href="{{ route('tygo.suppliers.show',$offer->supplier_id) }}">{{ $offer->trade_name?:$offer->legal_name }}</a>
                                        @else<strong>{{ $offer->trade_name?:$offer->legal_name }}</strong>@endif
                                        @if($offer->reference_price!==null)<p>{{ $offer->currency }} {{ number_format((float)$offer->reference_price,4) }} <span class="ta-note">· {{ $offer->price_as_of??'Sin fecha' }}</span></p>
                                        @else<p class="ta-note">Precio por solicitar</p>@endif
                                        <p class="ta-note">Mín. pedido: {{ $offer->min_order_qty!==null?$num($offer->min_order_qty):'—' }} · Entrega: {{ $offer->lead_days??$offer->supplier_lead_days??'—' }} días</p>
                                    </div>
                                @endforeach
                            </details>
                            @endif
                        </td>
                    </tr>
                @empty<tr><td colspan="7">No hay registros que coincidan con los filtros.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="ta-pager">
            @if($results->previousPageUrl())<a class="btn btn-default" href="{{ $results->previousPageUrl() }}">Anterior</a>@endif
            Página {{ $results->currentPage() }} de {{ $results->lastPage() }}
            @if($results->nextPageUrl())<a class="btn btn-default" href="{{ $results->nextPageUrl() }}">Siguiente</a>@endif
        </div>
    </section>
</div>
@stop
