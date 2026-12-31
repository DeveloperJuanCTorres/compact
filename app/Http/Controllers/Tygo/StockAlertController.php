<?php
namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class StockAlertController extends Controller
{
    public function index(Request $r,StockAlertService $service)
    {
        $actor=Auth::guard(app('VoyagerGuard'))->user();
        abort_unless($actor&&method_exists($actor,'hasPermission')&&$actor->hasPermission('browse_tygo_stock_alerts'),403);
        $v=$r->validate([
            'estado'=>'nullable|in:alertas,negativo,agotado,bajo,minimo,normal,sin_minimo,ambiguo,sin_proveedor,todos',
            'q'=>'nullable|string|max:120','categoria'=>'nullable|string|max:255',
            'margen'=>'nullable|integer|min:1|max:100','page'=>'nullable|integer|min:1|max:100000',
        ]);
        $status=$v['estado']??'alertas';$q=trim($v['q']??'');$category=$v['categoria']??'';
        $margin=(int)($v['margen']??25);$snap=$service->snapshot($margin);
        $filtered=$snap['rows']->filter(function($p)use($status,$q,$category){
            if($category!==''&&$p['category']!==$category)return false;
            if($q!==''&&!str_contains(mb_strtolower($p['code'].' '.$p['name'].' '.$p['brand'],'UTF-8'),mb_strtolower($q,'UTF-8')))return false;
            return match($status){
                'todos'=>true,'alertas'=>$p['alert'],'sin_minimo'=>$p['no_minimum'],
                'ambiguo'=>$p['identity_ambiguous'],'sin_proveedor'=>$p['alert']&&$p['offers']->isEmpty(),
                default=>$p['status']===$status,
            };
        })->values();
        $perPage=25; $page=min((int)($v['page']??1),max(1,(int)ceil($filtered->count()/$perPage)));
        $results=new LengthAwarePaginator($filtered->forPage($page,$perPage)->values(),$filtered->count(),$perPage,$page,[
            'path'=>$r->url(),'query'=>['estado'=>$status,'q'=>$q,'categoria'=>$category,'margen'=>$margin]
        ]);
        return view('voyager::tygo.alerts.index',[
            'snapshot'=>$snap,'results'=>$results,'status'=>$status,'q'=>$q,'category'=>$category,
            'canBrowseSuppliers'=>$actor->hasPermission('browse_tygo_suppliers'),'labels'=>StockAlertService::LABELS,
        ]);
    }
}
