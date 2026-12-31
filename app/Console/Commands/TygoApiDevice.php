<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TygoApiDevice extends Command
{
    protected $signature = 'tygo:api-device {action : create|list|rotate|revoke|alerts-enable|alerts-disable} {--id=} {--name=} {--scopes=} {--days=180}';
    protected $description = 'Gestiona credenciales de equipos TYGO AI, sin utilizar cuentas de clientes.';

    public function handle(): int
    {
        $action = $this->argument('action');
        if ($action === 'list') {
            $rows = DB::table('tygo_api_devices')->orderBy('name')
                ->get(['id','name','active','scopes','expires_at','alerts_enabled']);
            $this->table(['ID','Equipo','Activo','Permisos','Vence (UTC)','Alertas'], $rows->map(fn($r) => [
                $r->id, $r->name, $r->active ? 'Sí':'No', $r->scopes, $r->expires_at,$r->alerts_enabled?'Sí':'No',
            ])->all());
            return 0;
        }
        if (!in_array($action, ['create','rotate','revoke','alerts-enable','alerts-disable'], true)) {
            $this->error('Acción inválida.'); return 1;
        }
        $id = (string)$this->option('id');
        if ($action !== 'create' && !Str::isUuid($id)) {
            $this->error('Indica --id con el UUID del equipo.'); return 1;
        }
        if ($action === 'revoke') {
            $n = DB::table('tygo_api_devices')->where('id',$id)->update([
                'active'=>false,'alerts_enabled'=>false,'updated_at'=>now(),
            ]);
            if (!$n) {$this->error('Equipo no encontrado.'); return 1;}
            $this->info('Acceso revocado.'); return 0;
        }
        if (in_array($action,['alerts-enable','alerts-disable'],true)) {
            $result=DB::transaction(function()use($id,$action){
                $d=DB::table('tygo_api_devices')->where('id',$id)->lockForUpdate()->first();
                if(!$d || !$d->active || $d->expires_at<=gmdate('Y-m-d H:i:s')) return false;
                $scopes=json_decode($d->scopes,true);
                if ($action==='alerts-enable') {
                    if(!is_array($scopes) || !in_array('pedidos.alertas',$scopes,true) ||
                        !in_array('pedidos.read',$scopes,true) || !config('tygo_api.paid_statuses')) return false;
                    // Repeated enable must not skip pending deliveries.
                    if(!$d->alerts_enabled) DB::table('tygo_api_devices')->where('id',$id)->update([
                        'alerts_enabled'=>true,'alerts_from_order_id'=>(int)DB::table('orders')->max('id'),'updated_at'=>now(),
                    ]);
                } else {
                    DB::table('tygo_api_devices')->where('id',$id)->update(['alerts_enabled'=>false,'updated_at'=>now()]);
                }
                return true;
            },3);
            if(!$result){$this->error('Equipo inválido, vencido o sin permisos de alertas.');return 1;}
            $this->info($action==='alerts-enable' ? 'Alertas habilitadas desde el alta actual; no se reproducirán pedidos anteriores.' : 'Alertas deshabilitadas.');
            return 0;
        }
        $days = filter_var($this->option('days'), FILTER_VALIDATE_INT);
        if ($days === false || $days < 1 || $days > config('tygo_api.max_token_days',365)) {
            $this->error('Vigencia fuera de rango.'); return 1;
        }
        $token = 'tygoc_'.bin2hex(random_bytes(32));
        $values = ['token_hash'=>hash('sha256',$token),
            'expires_at'=>gmdate('Y-m-d H:i:s', time()+86400*$days), 'updated_at'=>now()];
        if ($action === 'create') {
            $name = trim((string)$this->option('name'));
            $scopes = array_values(array_unique(array_filter(array_map('trim',explode(',',(string)$this->option('scopes'))))));
            if ($name === '' || mb_strlen($name)>120 || !$scopes ||
                array_diff($scopes,config('tygo_api.scopes',[])) ||
                (in_array('pedidos.alertas',$scopes,true) && !in_array('pedidos.read',$scopes,true))) {
                $this->error('Nombre o permisos inválidos; especifica --name y --scopes.');
                return 1;
            }
            $id = (string)Str::uuid();
            DB::table('tygo_api_devices')->insert($values + [
                'id'=>$id,'name'=>$name,'active'=>true,'scopes'=>json_encode($scopes,JSON_THROW_ON_ERROR),
                'created_at'=>now(),
            ]);
        } else {
            // Rotation invalidates previous token immediately; does not reactivate revoked devices.
            if (!DB::table('tygo_api_devices')->where('id',$id)->where('active',true)->update($values)) {
                $this->error('Equipo inexistente o revocado.'); return 1;
            }
        }
        $this->info('Equipo: '.$id);
        $this->warn('Copia la clave ahora en un lugar seguro; no se puede recuperar posteriormente.');
        $this->line($token);
        return 0;
    }
}
