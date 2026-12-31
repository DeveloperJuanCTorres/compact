<?php
namespace App\Console\Commands;

use App\Services\Tygo\KeyfacilImporter;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class TygoImportarKeyfacil extends Command
{
    protected $signature='tygo:importar
        {tipo : ventas, compras o stock}
        {archivo : Ruta local al XLSX}
        {--mes= : YYYY-MM para ventas o compras}
        {--corte= : Fecha y hora Lima YYYY-MM-DD HH:MM:SS}
        {--confirmar : Guardar y activar después de validar}
        {--completo : Confirmar exportación completa sin filtros}
        {--aceptar-ausentes : Autorizar registros ausentes respecto a la carga anterior, solo después de revisión}';
    protected $description='Valida e importa reportes Keyfacil a tablas independientes de TYGO AI';

    public function handle(KeyfacilImporter $importer): int
    {
        if ($this->option('confirmar')&&!$this->option('completo')) {
            $this->error('Requiere --completo: exportación de todo el mes/inventario, sin filtros.'); return 1;
        }
        try {
            $path=(string)$this->argument('archivo');
            $p=$importer->prepare((string)$this->argument('tipo'),$path,basename($path),(string)$this->option('mes'),(string)$this->option('corte'));
            $this->line(json_encode($p['data']['summary'],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
            if (!$this->option('confirmar')) {
                $this->info('[OK] Vista previa. No hubo escrituras en la base de datos.'); return 0;
            }
            $check=$importer->preview($p);
            $r=$importer->commit($p,$check['previous_id'],(bool)$this->option('aceptar-ausentes'));
            $this->info($r==='sin_cambios'?'[OK] Archivo idéntico al vigente: no se duplicó ni cambió el corte.':'[OK] Lote activo: '.$r);
            return 0;
        } catch (\Illuminate\Database\QueryException $e) {
            $this->error('Error SQL; transacción revertida. SQLSTATE: '.($e->errorInfo[0]??'desconocido'));
        } catch (RuntimeException $e) {
            $this->error(get_class($e)===RuntimeException::class?$e->getMessage():'Error de lectura: '.get_class($e));
        } catch (Throwable $e) { $this->error('Error: '.get_class($e).'. No se completó la importación.'); }
        return 1;
    }
}
