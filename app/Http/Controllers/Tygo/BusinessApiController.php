<?php

namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\BusinessReadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BusinessApiController extends Controller
{
    public function __construct(private BusinessReadService $service) {}

    private function result(array $data)
    {
        return response()->json([
            'ok'=>true,'api_version'=>'1','company'=>config('tygo_api.company'),
            'timezone'=>'America/Lima','data'=>$data,
        ],200,['Cache-Control'=>'no-store, private']);
    }

    private function checked(Request $request,array $rules): array
    {
        $v=Validator::make($request->query(),$rules);
        if($v->fails()) throw new ValidationException($v,response()->json([
            'ok'=>false,'error'=>'Parámetros inválidos.','fields'=>$v->errors(),
        ],422,['Cache-Control'=>'no-store, private']));
        return $v->validated();
    }

    public function status(Request $request)
    {
        $scopes=$request->attributes->get('tygo_scopes');
        $d=$request->attributes->get('tygo_device');
        return $this->result(['device_id'=>$d->id,'device_name'=>$d->name,'scopes'=>$scopes,
            'alerts_enabled'=>(bool)$d->alerts_enabled && in_array('pedidos.alertas',$scopes,true) && in_array('pedidos.read',$scopes,true) && (bool)config('tygo_api.paid_statuses'),'sources'=>$this->service->status($scopes)]);
    }

    private function docs(Request $request,string $kind)
    {
        $v=$this->checked($request,['desde'=>'required|date_format:Y-m-d','hasta'=>'required|date_format:Y-m-d']);
        try { return $this->result($this->service->documents($kind,$v['desde'],$v['hasta'])); }
        catch(\InvalidArgumentException $e) {
            return response()->json(['ok'=>false,'error'=>$e->getMessage()],422,['Cache-Control'=>'no-store, private']);
        }
    }
    public function sales(Request $request) { return $this->docs($request,'ventas'); }
    public function purchases(Request $request) { return $this->docs($request,'compras'); }

    public function topProducts(Request $request)
    {
        $v=$this->checked($request,[
            'desde'=>'required|date_format:Y-m-d','hasta'=>'required|date_format:Y-m-d',
            'metrica'=>'nullable|in:cantidad,importe','limite'=>'nullable|integer|min:1|max:20',
        ]);
        try { return $this->result($this->service->topProducts($v['desde'],$v['hasta'],
            $v['metrica']??'cantidad',(int)($v['limite']??5))); }
        catch(\InvalidArgumentException $e) {
            return response()->json(['ok'=>false,'error'=>$e->getMessage()],422,['Cache-Control'=>'no-store, private']);
        }
    }

    public function inventory(Request $request)
    {
        $v=$this->checked($request,[
            'q'=>'nullable|string|max:160','estado'=>'nullable|in:todos,alertas,negativo,agotado,bajo,minimo,normal',
            'margen'=>'nullable|integer|min:1|max:100','pagina'=>'nullable|integer|min:1|max:10000',
            'limite'=>'nullable|integer|min:1|max:50',
        ]);
        return $this->result($this->service->inventory($v['q']??'',$v['estado']??'todos',
            (int)($v['margen']??25),(int)($v['pagina']??1),(int)($v['limite']??10),
            in_array('proveedores.read',$request->attributes->get('tygo_scopes'),true)));
    }

    public function suppliers(Request $request)
    {
        $v=$this->checked($request,['q'=>'nullable|string|max:160','pagina'=>'nullable|integer|min:1|max:10000',
            'limite'=>'nullable|integer|min:1|max:50']);
        return $this->result($this->service->suppliers($v['q']??'',(int)($v['pagina']??1),(int)($v['limite']??10)));
    }

    public function orders(Request $request)
    {
        $v=$this->checked($request,[
            'desde'=>'required|date_format:Y-m-d','hasta'=>'required|date_format:Y-m-d',
            'estado'=>'nullable|string|max:100','pagina'=>'nullable|integer|min:1|max:10000',
            'limite'=>'nullable|integer|min:1|max:50',
        ]);
        try { return $this->result($this->service->orders($v['desde'],$v['hasta'],$v['estado']??'',
            (int)($v['pagina']??1),(int)($v['limite']??10))); }
        catch(\InvalidArgumentException $e) {
            return response()->json(['ok'=>false,'error'=>$e->getMessage()],422,['Cache-Control'=>'no-store, private']);
        }
    }

    private function order(Request $request,?int $id)
    {
        $v=$this->checked($request,['pagina'=>'nullable|integer|min:1|max:10000',
            'limite'=>'nullable|integer|min:1|max:50']);
        $data=$this->service->orderDetail($id,(int)($v['pagina']??1),(int)($v['limite']??10));
        if($data===null) return response()->json(['ok'=>false,'error'=>'Pedido no encontrado.'],404,['Cache-Control'=>'no-store, private']);
        return $this->result($data);
    }

    public function latestOrder(Request $request) { return $this->order($request,null); }
    public function orderById(Request $request,string $id)
    {
        if(!ctype_digit($id) || strlen($id)>10 || (float)$id<1 || (float)$id>4294967295) {
            return response()->json(['ok'=>false,'error'=>'ID inválido.'],422,['Cache-Control'=>'no-store, private']);
        }
        return $this->order($request,(int)$id);
    }

    public function alerts(Request $request)
    {
        $data=$this->service->pendingAlerts($request->attributes->get('tygo_device')->id);
        return $data===null ? response()->json(['ok'=>false,'error'=>'Alertas no autorizadas.'],403,
            ['Cache-Control'=>'no-store, private']) : $this->result($data);
    }
    public function ack(Request $request,string $id)
    {
        if(!ctype_digit($id) || strlen($id)>10 || (float)$id<1 || (float)$id>4294967295)
            return response()->json(['ok'=>false,'error'=>'ID inválido.'],422,['Cache-Control'=>'no-store, private']);
        $ok=$this->service->acknowledge($request->attributes->get('tygo_device')->id,(int)$id);
        if($ok===null) return response()->json(['ok'=>false,'error'=>'Alertas no autorizadas.'],403,['Cache-Control'=>'no-store, private']);
        if(!$ok) return response()->json(['ok'=>false,'error'=>'Pedido fuera de la ventana de alertas.'],404,['Cache-Control'=>'no-store, private']);
        return $this->result(['acknowledged'=>true,'event_id'=>'web-order:'.$id]);
    }

    public function quotations() { return $this->result($this->service->quotations()); }
}
