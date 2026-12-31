<!doctype html><html lang="es"><head><meta charset="UTF-8"><title>Solicitud {{ $record->number }}</title>
<style>
@page{margin:32pt 35pt 38pt}body{font-family:DejaVu Sans,sans-serif;font-size:10pt;color:#183040;margin:0}
.header{border-bottom:2pt solid #146b83;padding-bottom:14pt;margin-bottom:18pt;width:100%}.header td{vertical-align:middle}.company{font-size:18pt;font-weight:bold;color:#142c3f}.title{font-size:19pt;font-weight:bold;color:#142c3f;margin:0 0 5pt}.sub{font-size:10pt;color:#536a7a}
.banner{padding:10pt;background:#f5eee1;color:#825310;border:1pt solid #e4d5b9;margin:0 0 16pt;font-weight:bold}
.info{background:#f0f5f7;padding:12pt;margin:12pt 0 18pt;line-height:1.5}.info strong{font-size:11pt}
.items{border-collapse:collapse;width:100%;margin-top:15pt;table-layout:fixed}.items th{background:#183040;color:white;font-size:9pt;text-align:left;padding:8pt 6pt}.items td{border-bottom:0.7pt solid #d5e0e6;padding:8pt 6pt;vertical-align:top;word-wrap:break-word}.items thead{display:table-header-group}.items tr{page-break-inside:avoid}
.small{font-size:8pt;color:#526878}.end{margin-top:20pt;line-height:1.6;border-top:1pt solid #d9e4ea;padding-top:12pt}.right{text-align:right}
</style></head><body>
<table class="header"><tr><td>
    @if($logo)<img src="{{ $logo }}" style="max-width:140pt;max-height:50pt;margin-bottom:5pt" alt="">@endif
    <div class="company">{{ $company }}</div><div class="sub">Solicitud de cotización a proveedor</div>
</td><td class="right"><strong>{{ $record->number }}</strong><br><span class="small">Fecha: {{ substr($record->created_at,0,10) }} · Perú</span></td></tr></table>
@if(in_array($record->status,['borrador','cancelada'],true))<div class="banner">{{ $record->status==='cancelada'?'CANCELADA · Documento sin vigencia':'BORRADOR · Revisar antes de enviar' }}</div>@endif
<div class="title">Solicitud de cotización</div>
<div class="info"><strong>Proveedor: {{ $record->supplier_name }}</strong><br>
    @if($record->supplier_document)Documento: {{ $record->supplier_document }}<br>@endif
    @if($record->contact_name)Atención: {{ $record->contact_name }}<br>@endif
    @if($record->contact_email)Correo: {{ $record->contact_email }}<br>@endif
    @if($record->contact_phone)Teléfono: {{ $record->contact_phone }}@endif
</div>
<p>Solicitamos su propuesta comercial para los siguientes productos, indicando moneda, precio unitario, tratamiento del IGV, disponibilidad y plazo de entrega.</p>
<table class="items"><thead><tr><th style="width:7%">N°</th><th style="width:16%">Código</th><th style="width:49%">Descripción</th><th style="width:14%">Unidad</th><th style="width:14%;text-align:right">Cantidad</th></tr></thead><tbody>
@foreach($lines as $i=>$line)
<tr><td>{{ $i+1 }}</td><td>{{ $line->supplier_code?:$line->product_code }}</td><td>{{ $line->product_name }}@if($line->brand)<div class="small">Marca: {{ $line->brand }}</div>@endif @if($line->supplier_code)<div class="small">Referencia cliente: {{ $line->product_code }}</div>@endif</td><td>{{ $line->unit }}</td><td class="right">{{ rtrim(rtrim(number_format((float)$line->requested_qty,4,'.',''),'0'),'.') }}</td></tr>
@endforeach
</tbody></table>
<div class="end"><strong>Por favor indicar:</strong><br>Vigencia de la oferta · Condiciones de pago · Entrega · Costos adicionales, si aplica.<br><span class="small">La presente solicitud no constituye una orden de compra ni un compromiso de adquisición.</span></div>
</body></html>
