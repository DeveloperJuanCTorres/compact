<?php
namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\RfqRules;
use App\Services\Tygo\RfqService;
use App\Services\Tygo\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RfqController extends Controller
{
    private function actor(?string $action=null) {
        $u=Auth::guard(app('VoyagerGuard'))->user();
        abort_unless($u && method_exists($u,'hasPermission') && $u->hasPermission('browse_tygo_rfqs')
            && (!$action||$u->hasPermission($action.'_tygo_rfqs')),403);
        return $u;
    }
    private function record(int $id) {
        $r=DB::table('tygo_rfqs')->where('id',$id)->first();
        abort_unless($r,404);
        return $r;
    }
    public function index(Request $r) {
        $actor=$this->actor();
        $v=$r->validate(['q'=>'nullable|string|max:120','estado'=>'nullable|in:todos,borrador,lista,enviada,cancelada']);
        $q=trim($v['q']??'');$status=$v['estado']??'todos';
        $sql=DB::table('tygo_rfqs as r')->join('tygo_rfq_groups as g','r.group_id','=','g.id')
            ->select('r.*','g.batch_id','g.source_cutoff')
            ->selectSub(DB::table('tygo_rfq_lines as l')->selectRaw('COUNT(*)')->whereColumn('l.rfq_id','r.id'),'line_count');
        if($q!=='')$sql->where(fn($b)=>$b->where('r.number','like','%'.$q.'%')->orWhere('r.supplier_name','like','%'.$q.'%'));
        if($status!=='todos')$sql->where('r.status',$status);
        return view('voyager::tygo.rfq.index',[
            'records'=>$sql->orderByDesc('r.id')->paginate(20)->appends(['q'=>$q,'estado'=>$status]),
            'q'=>$q,'status'=>$status,'labels'=>RfqRules::STATUS,'canAdd'=>$actor->hasPermission('add_tygo_rfqs'),
        ]);
    }
    public function create(Request $r,StockAlertService $service) {
        $this->actor('add');
        $v=$r->validate(['q'=>'nullable|string|max:120','margen'=>'nullable|integer|min:1|max:100',
            'page'=>'nullable|integer|min:1|max:100000','proveedor'=>'nullable|integer|min:1']);
        $q=trim($v['q']??'');$margin=(int)($v['margen']??25);$supplier=(int)($v['proveedor']??0);
        $snap=$service->snapshot($margin);
        $list=$snap['rows']->map(function($a){
            $a['offers']=$a['offers']->filter(fn($o)=>(float)($o->min_order_qty??0)<=1000000000)->values();
            return $a;
        })->filter(fn($a)=>RfqRules::eligible($a)&&$a['offers']->isNotEmpty());
        // Sólo proveedores activos presentes en las relaciones elegibles.
        $supplierOptions=$list->flatMap(fn($a)=>$a['offers'])->unique('supplier_id')->sortBy('legal_name')->values();
        $filtered=$list->filter(function($a)use($q,$supplier){
            return ($q===''||str_contains(mb_strtolower($a['code'].' '.$a['name'].' '.$a['brand'],'UTF-8'),mb_strtolower($q,'UTF-8')))
                && (!$supplier||$a['offers']->contains(fn($o)=>(int)$o->supplier_id===$supplier));
        })->values();
        $page=min((int)($v['page']??1),max(1,(int)ceil($filtered->count()/25)));
        $records=new LengthAwarePaginator($filtered->forPage($page,25)->values(),$filtered->count(),25,$page,[
            'path'=>$r->url(),'query'=>['q'=>$q,'margen'=>$margin,'proveedor'=>$supplier?:null]
        ]);
        return view('voyager::tygo.rfq.create',[
            'snap'=>$snap,'records'=>$records,'q'=>$q,'supplier'=>$supplier,'supplierOptions'=>$supplierOptions,
            'requestKey'=>(string)Str::uuid(),
        ]);
    }
    public function store(Request $r,RfqService $s) {
        $actor=$this->actor('add');
        $v=$r->validate([
            'request_key'=>'required|uuid','batch_id'=>'required|integer|min:1','margen'=>'required|integer|min:1|max:100',
            'selected'=>'required|array|min:1|max:25','selected.*'=>'required|integer|min:1|distinct',
            'links'=>'required|array|max:25','links.*'=>'nullable|integer|min:1',
            'quantities'=>'required|array|max:25','quantities.*'=>'nullable|integer|min:1|max:1000000000',
            'notes'=>'nullable|string|max:2000','ack_stale'=>'sometimes|accepted',
        ]);
        $id=$s->create($v,(int)$actor->getAuthIdentifier());
        return redirect()->route('tygo.rfqs.group',$id)->with('tygo_status','Borradores guardados. No se enviaron mensajes ni se generaron compras.');
    }
    public function group(int $group) {
        $this->actor();
        $g=DB::table('tygo_rfq_groups')->where('id',$group)->first();
        abort_unless($g,404);
        return view('voyager::tygo.rfq.group',[
            'group'=>$g,'records'=>DB::table('tygo_rfqs')->where('group_id',$group)->orderBy('id')->get(),
            'labels'=>RfqRules::STATUS,
        ]);
    }
    public function show(int $rfq) {
        $actor=$this->actor();$record=$this->record($rfq);
        return view('voyager::tygo.rfq.show',[
            'record'=>$record,'group'=>DB::table('tygo_rfq_groups')->where('id',$record->group_id)->first(),
            'lines'=>DB::table('tygo_rfq_lines')->where('rfq_id',$rfq)->orderBy('id')->get(),
            'labels'=>RfqRules::STATUS,'canEdit'=>$actor->hasPermission('edit_tygo_rfqs'),
            'currentBatch'=>DB::table('tygo_import_heads')->where('kind','stock')->where('scope','actual')->value('batch_id'),
        ]);
    }
    public function transition(Request $r,int $rfq,RfqService $s) {
        $actor=$this->actor('edit');
        $v=$r->validate(['action'=>'required|in:preparar,enviar_manual,cancelar',
            'ack_stale'=>'sometimes|accepted','confirm_sent'=>'sometimes|accepted',
            'reason'=>'nullable|string|max:500']);
        $s->transition($rfq,$v,(int)$actor->getAuthIdentifier());
        return redirect()->route('tygo.rfqs.show',$rfq)->with('tygo_status','Estado registrado. TYGO AI no envió correos ni generó compras.');
    }

    private function logo(): ?string {
        $relative=config('tygo_rfq.logo_path');
        if(!is_string($relative)||$relative==='')return null;
        $f=realpath(public_path($relative));$base=realpath(public_path());
        if(!$f||!$base||!str_starts_with($f,$base.DIRECTORY_SEPARATOR)||!is_file($f)||filesize($f)>1048576)return null;
        $info=@getimagesize($f);
        if(!$info||!in_array($info['mime'],['image/png','image/jpeg'],true))return null;
        $bytes=file_get_contents($f);
        return $bytes===false?null:'data:'.$info['mime'].';base64,'.base64_encode($bytes);
    }
    public function pdf(int $rfq) {
        $this->actor();
        $record=$this->record($rfq);
        abort_unless(app()->bound('dompdf.wrapper'),503,'El generador PDF Dompdf no está disponible.');
        // Nunca se incluyen precios referenciales, stock, ni notas internas.
        $response=app('dompdf.wrapper')->loadView('voyager::tygo.rfq.pdf',[
            'record'=>$record,'lines'=>DB::table('tygo_rfq_lines')->where('rfq_id',$rfq)->orderBy('id')->get(),
            'company'=>(string)config('tygo_rfq.company_name','Compact Seguridad'),'logo'=>$this->logo(),
        ])->setPaper('a4','portrait')->download($record->number.'.pdf');
        $response->headers->set('Cache-Control','private, no-store');
        return $response;
    }
}
