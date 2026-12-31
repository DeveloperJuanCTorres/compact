@extends('voyager::master')
@section('page_title','Importaciones empresariales | TYGO AI')

@section('page_header')
<div class="container-fluid">
    <h1 class="page-title"><i class="voyager-data"></i> Importaciones empresariales</h1>
</div>
@stop

@section('content')
<div class="page-content container-fluid tygo-wrap">
    @php
        $labels=['ventas'=>'Ventas','compras'=>'Compras','stock'=>'Inventario'];
        $metrics=['documentos'=>'Documentos','lineas'=>'Líneas de detalle','productos'=>'Productos','codigos_repetidos'=>'Códigos repetidos (grupos)','filas_stock_negativo'=>'Stock negativo (filas)','diferencias_total'=>'Diferencias documentales','diferencias_movimientos'=>'Diferencias en movimientos','ausentes_autorizados'=>'Ausentes autorizados'];
        $classes=['comprobante'=>'Facturas y boletas','nota_venta'=>'Notas de venta','nota_credito'=>'Notas de crédito','proforma'=>'Proformas','factura_compra'=>'Facturas de compra','orden_compra'=>'Órdenes de compra','ingreso_almacen'=>'Ingresos de almacén','salida_almacen'=>'Salidas de almacén','revisar'=>'Por revisar'];
    @endphp
    <div class="tygo-hero">
        <div><span class="tygo-brand">COMPACT SEGURIDAD / TYGO AI</span><h2>Centro de importaciones</h2><p>Datos de Keyfacil · Control de la información vigente</p></div>
        <span class="tygo-time">Hora de Perú</span>
    </div>
    <div class="tygo-grid">
        @foreach($labels as $kind=>$label)
            @php
                $current=$active->get($kind);
                $s=$current?(json_decode($current->summary,true)?:[]):[];
                $count=$current?($s[$kind==='stock'?'productos':'documentos']??0):0;
            @endphp
            <section class="tygo-card tygo-metric">
                <div class="tygo-metric-head"><span>{{ $label }}</span><span class="tygo-chip {{ $current?'tygo-green':'tygo-muted' }}">{{ $current?'Vigente':'Sin carga' }}</span></div>
                <div class="tygo-big">{{ number_format($count,0,'.',',') }}</div>
                <p>{{ $kind==='stock'?'Registros de inventario':'Documentos del período' }} @if($current && $kind!=='stock') · {{ $current->scope }} @endif</p>
                @if($current)
                    <div class="tygo-cut">Corte: {{ $current->source_cutoff }}</div>
                    @if($kind==='stock')
                        <div class="tygo-note">{{ $s['filas_stock_negativo']??0 }} filas negativas · {{ $s['codigos_repetidos']??0 }} grupos repetidos</div>
                    @else
                        <div class="tygo-note">{{ number_format($s['lineas']??0) }} líneas registradas</div>
                    @endif
                @endif
            </section>
        @endforeach
    </div>
    @if($canImport)
    <section class="tygo-card tygo-upload">
        <h3>Nueva importación</h3>
        <p>Selecciona el reporte completo, sin filtros. Se validará antes de habilitar la confirmación.</p>
        <form id="tygo-form" method="post" enctype="multipart/form-data" action="{{ route('tygo.imports.preview') }}">
            @csrf
            <div class="tygo-form-grid">
                <div><label for="tygo-type">Tipo de reporte</label>
                    <select class="form-control" name="tipo" id="tygo-type">
                        <option value="ventas">Ventas detalladas (incluye proformas)</option>
                        <option value="compras">Compras detalladas</option>
                        <option value="stock">Listado de productos / stock</option>
                    </select>
                </div>
                <div id="tygo-month-wrap"><label for="tygo-month">Mes del reporte</label><input class="form-control" name="mes" id="tygo-month" type="month" value="{{ $month }}" required></div>
                <div><label for="tygo-cut">Fecha y hora real de exportación</label><input class="form-control" name="corte_local" id="tygo-cut" type="datetime-local" step="1" required></div>
                <div><label for="tygo-file">Archivo XLSX (máx. 10 MB)</label><input class="form-control" name="archivo" id="tygo-file" type="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required></div>
            </div>
            <div class="tygo-actions"><button class="btn tygo-primary" type="submit" id="tygo-preview-btn"><i class="voyager-check"></i> Validar archivo</button></div>
        </form>
        <div id="tygo-message" role="status" aria-live="polite" hidden></div>
        <div id="tygo-preview" class="tygo-preview" hidden>
            <h4>Resultado de validación</h4>
            <div id="tygo-preview-metrics" class="tygo-preview-grid"></div>
            <div id="tygo-preview-classes" class="tygo-note"></div>
            <div id="tygo-previous" class="tygo-note"></div>
            <div id="tygo-confirm-region" hidden>
                <label class="tygo-consent"><input id="tygo-complete" type="checkbox"> Confirmo que es la exportación completa, sin filtros, y que el corte indicado es correcto.</label>
                <button type="button" class="btn tygo-primary" id="tygo-confirm" disabled>Confirmar y activar</button>
                <p class="tygo-note">El histórico se conserva. La tienda virtual no cambia su stock ni sus pedidos.</p>
            </div>
        </div>
    </section>
    @else
        <section class="tygo-card"><strong>Modo consulta.</strong> Tu rol no tiene permiso para cargar archivos.</section>
    @endif
    <section class="tygo-card tygo-history">
        <div class="tygo-section-head"><h3>Historial de importaciones</h3><span>{{ $history->total() }} lotes almacenados</span></div>
        <div class="table-responsive">
            <table class="table tygo-table">
                <thead><tr><th>Lote</th><th>Reporte</th><th>Período</th><th>Archivo</th><th>Corte de origen (Perú)</th><th>Carga (Perú)</th><th>Usuario</th><th>Detalle</th><th>Estado</th></tr></thead>
                <tbody>
                @forelse($history as $batch)
                    @php $s=json_decode($batch->summary,true)?:[]; @endphp
                    <tr><td>#{{ $batch->id }}</td><td>{{ $labels[$batch->kind]??$batch->kind }}</td><td>{{ $batch->scope }}</td><td class="tygo-filename">{{ $batch->filename }}</td><td>{{ $batch->source_cutoff }}</td><td>{{ $batch->imported_at }}</td><td>{{ $batch->imported_by?'ID '.$batch->imported_by:'Consola' }}</td>
                    <td><details><summary>{{ $batch->kind==='stock'?($s['productos']??0).' productos':($s['documentos']??0).' documentos' }}</summary>
                        @foreach($metrics as $key=>$label)
                            @if(isset($s[$key]) && $s[$key]>0)<div>{{ $label }}: {{ $s[$key] }}</div>@endif
                        @endforeach
                        @if(!empty($s['clasificaciones']))
                            @foreach($s['clasificaciones'] as $key=>$n)<div>{{ $classes[$key]??$key }}: {{ $n }}</div>@endforeach
                        @endif
                    </details></td><td><span class="tygo-chip {{ $batch->active_id?'tygo-green':'tygo-muted' }}">{{ $batch->active_id?'Vigente':'Histórico' }}</span></td></tr>
                @empty
                    <tr><td colspan="9">Todavía no hay importaciones confirmadas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="tygo-pager">
            @if($history->previousPageUrl())<a class="btn btn-default" href="{{ $history->previousPageUrl() }}">Anterior</a>@endif
            <span>Página {{ $history->currentPage() }} de {{ $history->lastPage() }}</span>
            @if($history->nextPageUrl())<a class="btn btn-default" href="{{ $history->nextPageUrl() }}">Siguiente</a>@endif
        </div>
    </section>
</div>
@stop

@section('css')
<style>
.tygo-wrap{--ink:#172737;--sub:#526679;--border:#dce4e9;--blue:#0c6983;color:var(--ink);font-family:inherit;padding-bottom:30px}
.tygo-wrap [hidden]{display:none!important}
.tygo-hero{background:#142c3f;color:#fff;padding:26px 30px;border-radius:13px;display:flex;justify-content:space-between;align-items:start;gap:20px;margin:4px 0 20px}
.tygo-brand{font-size:11px;font-weight:700;letter-spacing:1.4px;color:#a7cdd8}.tygo-hero h2{margin:8px 0 6px;font-size:30px;font-weight:650;color:#fff}.tygo-hero p{margin:0;color:#c6dae4}.tygo-time{border:1px solid #547085;padding:7px 12px;border-radius:6px;white-space:nowrap;color:#e5f2f6;font-size:12px}
.tygo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:20px}
.tygo-card{background:white;border:1px solid var(--border);border-radius:12px;padding:22px;box-shadow:0 2px 8px rgba(20,44,63,.04)}
.tygo-metric-head,.tygo-section-head{display:flex;justify-content:space-between;align-items:center;gap:10px;font-weight:600}.tygo-metric-head{font-size:15px}
.tygo-big{font-size:38px;font-weight:700;line-height:1.2;margin:14px 0 4px;color:var(--ink);font-variant-numeric:tabular-nums}
.tygo-metric p,.tygo-upload>p{color:var(--sub);margin:0 0 13px}.tygo-cut{padding-top:10px;border-top:1px solid var(--border);font-size:12px;color:var(--ink)}
.tygo-note{font-size:12px;color:var(--sub);margin-top:8px}.tygo-chip{display:inline-block;border-radius:5px;padding:4px 8px;font-weight:600;font-size:11px;white-space:nowrap}
.tygo-green{color:#235d48;background:#e4f4eb}.tygo-muted{color:#546374;background:#edf1f4}
.tygo-upload{margin-bottom:20px}.tygo-card h3{font-size:20px;margin:0 0 8px;font-weight:650;color:var(--ink)}
.tygo-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 22px;margin-top:20px}.tygo-form-grid label{display:block;font-size:13px;color:var(--ink);font-weight:600}
.tygo-form-grid .form-control{height:42px;border:1px solid #bacbd5;padding:8px 10px;color:var(--ink);border-radius:6px;background:white}.tygo-form-grid input[type=file]{padding:8px}
.tygo-actions{margin-top:18px}.tygo-primary{background:var(--blue);color:white;border-radius:6px;padding:10px 18px;font-weight:600;border:1px solid var(--blue)}.tygo-primary:hover,.tygo-primary:focus{background:#07566e;color:white}.tygo-primary:disabled{opacity:.48}
#tygo-message{margin-top:16px;padding:11px 13px;border-radius:6px;background:#e7f1f7;color:#16445e;white-space:pre-wrap}.tygo-wrap #tygo-message.tygo-error{background:#fdebeb;color:#a02626}
.tygo-preview{border-top:1px solid var(--border);padding-top:16px;margin-top:20px}.tygo-preview h4{font-weight:650;color:var(--ink)}
.tygo-preview-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:8px}.tygo-result{background:#f3f7f9;padding:12px;border-radius:8px}.tygo-result strong{display:block;font-size:23px;color:var(--ink)}.tygo-result span{color:var(--sub);font-size:12px}
.tygo-consent{display:block;margin:16px 0 12px;font-weight:500;line-height:1.5}.tygo-consent input{vertical-align:middle;margin-right:6px}
.tygo-history{padding:20px}.tygo-section-head span{font-size:12px;color:var(--sub);font-weight:400}.tygo-table{margin:12px 0;font-size:12px}.tygo-table thead th{background:#f2f6f8;border-bottom:1px solid #d6e0e6;color:#405c6e;font-size:11px;white-space:nowrap}.tygo-table td{vertical-align:middle!important;color:var(--ink);border-top:1px solid #e7edf1!important}
.tygo-filename{max-width:190px;overflow-wrap:anywhere}.tygo-table details{min-width:120px}.tygo-table summary{cursor:pointer;color:#0c6983}.tygo-table details div{margin-top:3px;color:var(--sub)}
.tygo-pager{display:flex;justify-content:center;gap:12px;align-items:center;color:var(--sub)}
@media(max-width:760px){.tygo-grid,.tygo-form-grid{grid-template-columns:1fr}.tygo-hero{flex-direction:column;padding:20px}.tygo-hero h2{font-size:25px}.tygo-card{padding:16px}.tygo-section-head{align-items:start;flex-direction:column}}
</style>
@stop

@section('javascript')
@if($canImport)
<script>
(function(){
    'use strict';
    const form=document.getElementById('tygo-form');
    const type=document.getElementById('tygo-type'),month=document.getElementById('tygo-month'),cut=document.getElementById('tygo-cut');
    const monthWrap=document.getElementById('tygo-month-wrap'),file=document.getElementById('tygo-file');
    const msg=document.getElementById('tygo-message'),preview=document.getElementById('tygo-preview'),metrics=document.getElementById('tygo-preview-metrics');
    const classes=document.getElementById('tygo-preview-classes'),previous=document.getElementById('tygo-previous');
    const controls=document.getElementById('tygo-confirm-region'),complete=document.getElementById('tygo-complete');
    const submit=document.getElementById('tygo-preview-btn'),confirm=document.getElementById('tygo-confirm');
    const confirmUrl=@json(route('tygo.imports.confirm'));
    const labels=@json($metrics);
    const classLabels=@json($classes);
    let saved=null,ticket=null,busy=false;
    function note(text,error=false){msg.textContent=text;msg.classList.toggle('tygo-error',error);msg.hidden=false;}
    function reset(){saved=null;ticket=null;preview.hidden=true;controls.hidden=true;complete.checked=false;confirm.disabled=true;msg.hidden=true;}
    function sync(){const stock=type.value==='stock';monthWrap.hidden=stock;month.required=!stock;month.disabled=stock;}
    function lock(value){busy=value;type.disabled=value;month.disabled=value||type.value==='stock';cut.disabled=value;file.disabled=value;submit.disabled=value;complete.disabled=value;confirm.disabled=value||!ticket||!complete.checked;}
    function appendMetric(label,val){const card=document.createElement('div');card.className='tygo-result';const strong=document.createElement('strong');strong.textContent=Number(val).toLocaleString('es-PE');const span=document.createElement('span');span.textContent=label;card.append(strong,span);metrics.append(card);}
    async function post(url,data){
        const res=await fetch(url,{method:'POST',body:data,credentials:'same-origin',headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});
        if(!res.headers.get('content-type')?.includes('application/json')) throw new Error('La sesión puede haber vencido o el servidor rechazó la carga. Recarga la página.');
        const body=await res.json();
        if(!res.ok){const errors=body.errors?Object.values(body.errors).flat().join('\n'):'';throw new Error(errors||body.message||'No se completó la solicitud.');}
        return body;
    }
    form.addEventListener('input',()=>{if(!busy){reset();sync();}});
    form.addEventListener('change',()=>{if(!busy){reset();sync();}});
    complete.addEventListener('change',()=>confirm.disabled=busy||!ticket||!complete.checked);
    form.addEventListener('submit',async(e)=>{
        e.preventDefault();if(busy)return;reset();if(!form.reportValidity())return;
        if(!file.files.length||file.files[0].size>10*1024*1024){note('El archivo debe ser XLSX y no superar 10 MB.',true);return;}
        const fd=new FormData(form);let stamp=cut.value.replace('T',' ');if(stamp.length===16)stamp+=':00';fd.set('corte',stamp);fd.delete('corte_local');
        lock(true);note('Validando archivo. Espera unos segundos…');
        try{
            const body=await post(form.action,fd);metrics.replaceChildren();
            const keys=type.value==='stock'?['productos','codigos_repetidos','filas_stock_negativo']:['documentos','lineas','diferencias_total','diferencias_movimientos'];
            keys.forEach(k=>appendMetric(labels[k]||k,body.summary[k]??0));
            classes.textContent=Object.entries(body.summary.clasificaciones||{}).map(([k,n])=>(classLabels[k]||k)+': '+n).join(' · ');
            previous.textContent=body.check.previous_id?'Lote vigente anterior: #'+body.check.previous_id+' · '+body.check.previous_cutoff:'Primera carga de este período.';
            preview.hidden=false;
            if(body.check.duplicate)note('Archivo idéntico al vigente. No se necesita importar.');
            else if(body.check.issues.length)note(body.check.issues.join(' '),true);
            else if(body.check.missing)note('No se puede activar: faltan '+body.check.missing+' registros del lote vigente. Verifica la exportación completa.',true);
            else if(body.ticket){ticket=body.ticket;saved=fd;controls.hidden=false;note('Validación correcta. Revisa el resumen antes de confirmar.');}
            else note('No se generó una autorización de importación.',true);
        }catch(err){note(err.message,true);}
        finally{lock(false);}
    });
    confirm.addEventListener('click',async()=>{
        if(busy||!saved||!ticket||!complete.checked)return;
        if(!window.confirm('¿Activar este corte de información conservando el histórico?'))return;
        const fd=new FormData();for(const [k,v] of saved.entries())fd.append(k,v);
        fd.set('ticket',ticket);fd.set('completo','1');lock(true);note('Guardando lote y verificando el corte vigente…');
        try{
            const body=await post(confirmUrl,fd);ticket=null;saved=null;controls.hidden=true;note(body.message);
            const reload=document.createElement('button');reload.type='button';reload.className='btn btn-default';reload.textContent='Actualizar historial';reload.style.marginLeft='12px';reload.addEventListener('click',()=>location.reload());msg.append(reload);
        }catch(err){ticket=null;saved=null;controls.hidden=true;note(err.message+' Vuelve a validar el archivo.',true);}
        finally{lock(false);}
    });
    sync();
})();
</script>
@endif
@stop
