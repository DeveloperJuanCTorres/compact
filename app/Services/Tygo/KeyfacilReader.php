<?php

namespace App\Services\Tygo;

use DateTimeImmutable;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use RuntimeException;
use ZipArchive;

class KeyfacilReader
{
    private const SALES = ['Nº','TIPO DE DOCUMENTO','SERIE','NUMERO','SUCURSAL','ALMACEN','CLIENTE DOC','CLIENTE NOMBRE','FECHA DE EMISION','FECHA DE VENCIMIENTO','FECHA DE CREACION','CONDICIÓN PAGO','USUARIO','CODIGO','PRODUCTO','DETALLE ADICIONAL','CATEGORIA','MARCA','LOTE','CANTIDAD','UNIDAD','MONEDA','PRECIO U.(S/)','PRECIO U.($)','DESCUENTO (S/)','VALOR VENTA (S/)','IGV (S/)','TOTAL LINEA (S/)','TOTAL COMPROBANTE (S/)','TOTAL LINEA ($)','TOTAL COMPROBANTE ($)','ESTADO SUNAT'];
    private const PURCHASES = ['Nº','SUCURSAL','COMPROBANTE','TIPO','FECHA DE EMISIÓN','RUC','PROVEEDOR','RESPONSABLE','MONEDA','CÓDIGO','PRODUCTO','CANTIDAD','P. UNITARIO','TOTAL LINEA','TOTAL','GLOSA'];
    private const STOCK = ['Nº','NOMBRE','CÓDIGO','CÓDIGO DE BARRAS','MONEDA','PRECIO VENTA','PRECIO COSTO','ESTADO','UNIDAD','CATEGORÍA','STOCK MÍNIMO','STOCK ACTUAL','MARCA','PESO','F. CREACIÓN','R. SANITARIO','OBSERVACIÓN'];

    private function norm($v): string
    {
        return strtr(mb_strtoupper(trim((string)$v)), ['Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U']);
    }
    private function s($v, int $limit, bool $required = true): string
    {
        if (!is_scalar($v) && $v !== null) throw new RuntimeException('Celda no escalar.');
        $v = trim((string)$v);
        if (($required && $v === '') || mb_strlen($v) > $limit) throw new RuntimeException('Texto obligatorio vacío o demasiado largo.');
        return $v;
    }
    private function n($v): string
    {
        if (!is_numeric($v) || !is_finite((float)$v) || abs((float)$v) >= 1e12) throw new RuntimeException('Número ausente o inválido.');
        return number_format((float)$v, 8, '.', '');
    }
    private function date($v): string
    {
        $str = $this->s($v, 20);
        foreach (['Y-m-d','d-m-Y','d/m/Y'] as $format) {
            $d = DateTimeImmutable::createFromFormat('!'.$format, $str);
            if ($d && $d->format($format) === $str) return $d->format('Y-m-d');
        }
        throw new RuntimeException('Fecha inválida.');
    }
    private function monthDate($v, string $scope, string $cutoff): string
    {
        $date = $this->date($v);
        if (substr($date,0,7) !== $scope || $date > $cutoff) throw new RuntimeException('Fecha fuera del mes o del corte declarado.');
        return $date;
    }
    private function zipCheck(string $file): void
    {
        if (!is_file($file) || filesize($file) > 10*1024*1024) throw new RuntimeException('Se exige archivo XLSX local de hasta 10 MB.');
        $z = new ZipArchive();
        if ($z->open($file) !== true) throw new RuntimeException('XLSX no válido.');
        try {
            $sum = 0;
            if ($z->numFiles > 2000) throw new RuntimeException('Demasiadas entradas en XLSX.');
            for ($i=0;$i<$z->numFiles;$i++) {
                $st = $z->statIndex($i);
                if (!$st) throw new RuntimeException('Entrada XLSX no legible.');
                $sum += $st['size'];
                if ($sum > 64*1024*1024 || preg_match('~^xl/(externalLinks/|vbaProject)~i',$st['name'])) throw new RuntimeException('XLSX excede límites o contiene enlaces externos/macros.');
            }
        } finally { $z->close(); }
    }

    public function read(string $kind, string $file, string $scope, string $cutoff): array
    {
        $this->zipCheck($file);
        $reader = new Xlsx();
        $reader->setReadDataOnly(true);
        $book = $reader->load($file);
        $docs = []; $stocks = []; $codes = []; $counts = [];
        try {
            $spec = $kind === 'ventas' ? ['COMPROBANTES'=>self::SALES, 'PROFORMA'=>self::SALES] : ['Información'=>$kind === 'compras' ? self::PURCHASES : self::STOCK];
            foreach ($spec as $sheetName=>$headers) {
                $sheet = $book->getSheetByName($sheetName);
                if (!$sheet) throw new RuntimeException('Falta hoja: '.$sheetName);
                $headerRow = $kind === 'ventas' ? 3 : 2;
                if ($sheet->getHighestRow() > 30000 || $sheet->getHighestColumn() !== \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers)) || $sheet->getHighestDataColumn() !== \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers))) throw new RuntimeException('Dimensiones no esperadas en '.$sheetName);
                if (count($book->getSheetNames()) !== count($spec)) throw new RuntimeException('El archivo contiene hojas no esperadas.');
                $rows = $sheet->toArray(null, false, false, false);
                if (array_map([$this,'norm'],$rows[$headerRow-1] ?? []) !== array_map([$this,'norm'],$headers)) throw new RuntimeException('Encabezados diferentes en '.$sheetName);
                if ($kind === 'ventas') {
                    $meta = $rows[1];
                    $end = min($scope.'-'.(new DateTimeImmutable($scope.'-01'))->format('t'),$cutoff);
                    // El ERP puede exportar mes completo aunque el corte sea anterior a fin de mes.
                    $acceptedEnd = $this->norm('Fecha Fin: '.$end);
                    $monthEnd = $this->norm('Fecha Fin: '.$scope.'-'.(new DateTimeImmutable($scope.'-01'))->format('t'));
                    $startOk = $this->norm($meta[0]??'') === $this->norm('Fecha de Inicio: '.$scope.'-01');
                    if (!$startOk || !in_array($this->norm($meta[2]??''),[$acceptedEnd,$monthEnd],true)) throw new RuntimeException('Período del encabezado de ventas no coincide.');
                    foreach ([4=>'Comprobante: TODOS',6=>'Moneda: TODAS',7=>'Sucursal: TODOS',9=>'Usuario: TODOS',11=>'Cliente: TODOS'] as $idx=>$expected) {
                        if ($this->norm($meta[$idx]??'') !== $this->norm($expected)) throw new RuntimeException('Exportación de ventas filtrada.');
                    }
                }
                for ($i=$headerRow;$i<count($rows);$i++) {
                    $r = $rows[$i];
                    if (!array_filter($r,fn($v)=>$v!==null&&$v!=='')) continue;
                    // Únicamente las fórmulas de la última fila de totales de Keyfacil.
                    if ($kind === 'ventas' && ($i+1) === (int)$sheet->getHighestDataRow()) {
                        $expected = [25=>'=SUM(Z4:Z'.$i.')',26=>'=SUM(AA4:AA'.$i.')',
                                     27=>'=SUM(AB4:AB'.$i.')',29=>'=SUM(AD4:AD'.$i.')'];
                        if (array_filter($r,fn($v)=>$v!==null&&$v!=='') === $expected) continue;
                    }
                    try {
                        foreach ($r as $v) {
                            if (is_string($v) && str_starts_with($v,'=')) throw new RuntimeException('No se permiten fórmulas.');
                        }
                        if (!is_numeric($r[0]) || (int)$r[0]<1) throw new RuntimeException('Número de fila no válido.');
                        if ($kind === 'stock') {
                            $code=$this->s($r[2],120); $norm=$this->norm($code);
                            $codes[$norm]=($codes[$norm]??0)+1;
                            $stocks[]=['row_no'=>$i+1,'product_code'=>$code,'product_name'=>$this->s($r[1],500),'brand'=>$this->s($r[12],255,false),'category'=>$this->s($r[9],255,false),'unit'=>$this->s($r[8],80),'currency'=>$this->s($r[4],30),'source_status'=>$this->s($r[7],80),'stock_min'=>$this->n($r[10]),'stock_actual'=>$this->n($r[11]),'sale_price'=>$this->n($r[5]),'cost_price'=>$this->n($r[6]),'payload'=>$this->json(array_combine($headers,$r))];
                        } else {
                            $sale=$kind==='ventas';
                            $type=$this->s($r[$sale?1:3],80);
                            $nType=$this->norm($type);
                            if ($sale) {
                                $class = match($nType) {
                                    'FACTURA ELECTRONICA','BOLETA DE VENTA ELECTRONICA'=>'comprobante',
                                    'NOTA DE VENTA'=>'nota_venta',
                                    'NOTA DE CREDITO'=>'nota_credito',
                                    'PROFORMA'=>'proforma',
                                    default=>'revisar'
                                };
                                if (($sheetName==='PROFORMA')!==($class==='proforma')) throw new RuntimeException('Tipo incoherente con hoja.');
                                $number=$this->s($r[2],50).'-'.$this->s($r[3],80);
                                $key=hash('sha256',$this->json([$nType,$this->norm($number)]));
                            } else {
                                $class=match($nType){'FACT'=>'factura_compra','ING. ALM'=>'ingreso_almacen','SAL. ALM'=>'salida_almacen','ORD. COMPRA'=>'orden_compra',default=>'revisar'};
                                $number=$this->s($r[2],150);
                                $key=hash('sha256',$this->json([$nType,$this->norm($number),$this->norm($r[5]),$this->norm($r[1])]));
                            }
                            $head=['doc_key'=>$key,'doc_type'=>$type,'doc_number'=>$number,'issued_on'=>$this->monthDate($r[$sale?8:4],$scope,$cutoff),'branch'=>$this->s($r[$sale?4:1],255),'currency'=>$this->s($r[$sale?21:8],30),'party_code'=>$this->s($r[$sale?6:5],80,false),'party_name'=>$this->s($r[$sale?7:6],255,false),'responsible'=>$this->s($r[$sale?12:7],255,false),'source_status'=>$sale?$this->s($r[31],255,false):null,'classification'=>$class,'total_source'=>$this->n($r[$sale?28:14])];
                            if (isset($docs[$key]) && $docs[$key]['header']!==$head) throw new RuntimeException('Datos de cabecera inconsistentes en un comprobante.');
                            if (!isset($docs[$key])) $docs[$key]=['header'=>$head,'lines'=>[]];
                            $docs[$key]['lines'][]=['line_no'=>count($docs[$key]['lines'])+1,'product_code'=>$this->s($r[$sale?13:9],120),'product_name'=>$this->s($r[$sale?14:10],500),'quantity'=>$this->n($r[$sale?19:11]),'unit_price_source'=>$this->n($r[$sale?23:12]),'line_total_source'=>$this->n($r[$sale?27:13]),'payload'=>$this->json(array_combine($headers,$r))];
                        }
                    } catch (RuntimeException $e) { throw new RuntimeException($sheetName.', fila '.($i+1).': '.$e->getMessage()); }
                }
            }
            foreach ($stocks as &$s) $s['ambiguous_code']=$codes[$this->norm($s['product_code'])]>1;
            unset($s);
            foreach ($docs as $doc) {
                $class=$doc['header']['classification']; $counts[$class]=($counts[$class]??0)+1;
            }
            $mismatch=0; $mismatchMovimientos=0;
            foreach ($docs as $doc) {
                $total=array_sum(array_column($doc['lines'],'line_total_source'));
                if (abs($total-(float)$doc['header']['total_source'])>0.05) {
                    if (in_array($doc['header']['classification'],['ingreso_almacen','salida_almacen'],true)) $mismatchMovimientos++;
                    else $mismatch++;
                }
            }
            if (!$stocks && !$docs) throw new RuntimeException('Archivo vacío: no se activa.');
            return ['documents'=>$docs,'stock'=>$stocks,'summary'=>['documentos'=>count($docs),'lineas'=>array_sum(array_map(fn($d)=>count($d['lines']),$docs)),'productos'=>count($stocks),'codigos_repetidos'=>count(array_filter($codes,fn($n)=>$n>1)),'filas_stock_negativo'=>count(array_filter($stocks,fn($s)=>(float)$s['stock_actual']<0)),'diferencias_total'=> $mismatch,'diferencias_movimientos'=>$mismatchMovimientos,'clasificaciones'=>$counts]];
        } finally { $book->disconnectWorksheets(); }
    }
    public function json($value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    }
}
