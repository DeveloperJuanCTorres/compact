<?php
namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\RfqResponseService;
use App\Services\Tygo\RfqOfferMath;
use App\Services\Tygo\RfqRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RfqResponseController extends Controller {
    private function actor(?string $action=null) {
        $u=Auth::guard(app('VoyagerGuard'))->user();
        abort_unless($u&&method_exists($u,'hasPermission')&&$u->hasPermission('browse_tygo_rfqs')
            &&$u->hasPermission('browse_tygo_rfq_responses')&&(!$action||$u->hasPermission($action.'_tygo_rfq_responses')),403);
        return $u;
    }
    private function rfq(int $id) {
        $r=DB::table('tygo_rfqs')->where('id',$id)->first();abort_unless($r,404);return $r;
    }
    private function current(int $rfq) {
        return DB::table('tygo_rfq_responses')->where('rfq_id',$rfq)->where('current_slot',1)->first();
    }
    public function index(Request $r) {
        $u=$this->actor();
        $v=$r->validate(['q'=>'nullable|string|max:120','estado'=>'nullable|in:todos,pendiente,recibida']);
        $q=trim($v['q']??'');$state=$v['estado']??'todos';
        $sql=DB::table('tygo_rfqs as r')->leftJoin('tygo_rfq_responses as h',function($j){
            $j->on('h.rfq_id','=','r.id')->where('h.current_slot',1);
        })->select('r.*','h.id as response_id','h.revision','h.received_on','h.valid_until','h.currency')
            ->where(fn($b)=>$b->whereIn('r.status',['lista','enviada'])->orWhereNotNull('h.id'));
        if($q!=='')$sql->where(fn($b)=>$b->where('r.number','like','%'.$q.'%')->orWhere('r.supplier_name','like','%'.$q.'%'));
        if($state==='pendiente')$sql->whereNull('h.id');
        if($state==='recibida')$sql->whereNotNull('h.id');
        return view('voyager::tygo.offers.index',[
            'rows'=>$sql->orderByDesc('r.id')->paginate(20)->appends(['q'=>$q,'estado'=>$state]),
            'q'=>$q,'state'=>$state,'labels'=>RfqRules::STATUS,'canAdd'=>$u->hasPermission('add_tygo_rfq_responses'),
        ]);
    }
    public function create(int $rfq) {
        $this->actor('add');$r=$this->rfq($rfq);
        abort_unless(RfqResponseService::validStatus($r),409,'Prepara primero la solicitud o genera otra si fue cancelada.');
        $current=$this->current($rfq);
        return view('voyager::tygo.offers.create',[
            'rfq'=>$r,'lines'=>DB::table('tygo_rfq_lines')->where('rfq_id',$rfq)->orderBy('id')->get(),
            'current'=>$current,'requestKey'=>(string)Str::uuid(),'today'=>now('America/Lima')->format('Y-m-d'),
            'oldLines'=>$current?DB::table('tygo_rfq_response_lines')->where('response_id',$current->id)->get()->keyBy('rfq_line_id'):collect(),
            'locked'=>DB::table('tygo_rfq_awards')->where('rfq_id',$rfq)->where('status','aprobada')->exists(),
        ]);
    }
    public function store(Request $r,int $rfq,RfqResponseService $service) {
        $u=$this->actor('add');
        $v=$r->validate([
            'request_key'=>'required|uuid','previous_id'=>'required|integer|min:0',
            'received_on'=>'required|date_format:Y-m-d|before_or_equal:'.now('America/Lima')->format('Y-m-d'),
            'valid_until'=>'required|date_format:Y-m-d|after_or_equal:received_on',
            'currency'=>'required|in:PEN,USD','external_reference'=>'nullable|string|max:120','payment_terms'=>'required|string|max:255',
            'channel'=>'required|in:correo,whatsapp,telefono,presencial,otro','notes'=>'nullable|string|max:2000',
            'confirm_received'=>'required|accepted',
            'lines'=>'required|array|min:1|max:25','lines.*.qty'=>'required|integer|min:0|max:1000000000',
            'lines.*.price'=>['nullable','string','regex:/^\d{1,9}(?:\.\d{1,4})?$/D'],
            'lines.*.mode'=>'nullable|in:sin,incluido',
            'lines.*.rate'=>['nullable','string','regex:/^\d{1,3}(?:\.\d{1,2})?$/D'],
            'lines.*.extra'=>['nullable','string','regex:/^\d{1,9}(?:\.\d{1,2})?$/D'],
            'lines.*.lead'=>'nullable|integer|min:0|max:3650','lines.*.scope'=>'nullable|in:independiente,condicionada','lines.*.notes'=>'nullable|string|max:500',
        ]);
        $id=$service->record($rfq,$v,(int)$u->getAuthIdentifier());
        return redirect()->route('tygo.responses.show',$id)->with('tygo_status','Respuesta registrada. No se generó ninguna compra.');
    }
    public function show(int $response) {
        $u=$this->actor();$h=DB::table('tygo_rfq_responses')->where('id',$response)->first();
        abort_unless($h,404);$r=$this->rfq((int)$h->rfq_id);
        $lines=DB::table('tygo_rfq_response_lines as o')->join('tygo_rfq_lines as l','l.id','=','o.rfq_line_id')
            ->where('o.response_id',$response)->where('l.rfq_id',$r->id)
            ->select('o.*','l.product_identity','l.product_code','l.product_name','l.brand','l.unit','l.requested_qty')->orderBy('o.id')->get();
        $eligible=(int)$h->current_slot===1&&$h->valid_until>=now('America/Lima')->format('Y-m-d')&&RfqResponseService::validStatus($r);
        return view('voyager::tygo.offers.show',[
            'h'=>$h,'rfq'=>$r,'lines'=>$lines,'eligible'=>$eligible,'canAdd'=>$u->hasPermission('add_tygo_rfq_responses'),
            'canApprove'=>$u->hasPermission('approve_tygo_rfq_responses'),
            'mayRevise'=>RfqResponseService::validStatus($r),
            'history'=>DB::table('tygo_rfq_responses')->where('rfq_id',$r->id)->orderByDesc('revision')->get(),
            'awarded'=>DB::table('tygo_rfq_awards')->whereIn('response_line_id',$lines->pluck('id'))->where('status','aprobada')->get()->keyBy('response_line_id'),
        ]);
    }
    public function compare(Request $r) {
        $u=$this->actor();
        $v=$r->validate(['q'=>'nullable|string|max:120','identity'=>['nullable','string','regex:/^[a-f0-9]{64}$/D'],'moneda'=>'nullable|in:PEN,USD']);
        $q=trim($v['q']??'');$identity=$v['identity']??'';$currency=$v['moneda']??'';
        $results=collect();$overLimit=false;$searched=mb_strlen($q)>=2||$identity!=='';
        if($searched) {
            $query=DB::table('tygo_rfq_response_lines as o')
                ->join('tygo_rfq_responses as h','h.id','=','o.response_id')
                ->join('tygo_rfq_lines as l','l.id','=','o.rfq_line_id')
                ->join('tygo_rfqs as r','r.id','=','h.rfq_id')
                ->join('tygo_rfq_groups as g','g.id','=','r.group_id')
                ->join('tygo_supplier_products as p','p.id','=','l.supplier_link_id')
                ->join('tygo_suppliers as s','s.id','=','r.supplier_id')
                ->whereColumn('l.rfq_id','r.id')->whereColumn('p.supplier_id','s.id')->whereColumn('p.product_identity','l.product_identity')
                ->where('p.active',1)->where('s.active',1)
                ->where('h.current_slot',1)->whereIn('r.status',['lista','enviada'])
                ->where('h.valid_until','>=',now('America/Lima')->format('Y-m-d'))
                ->whereColumn('o.offered_qty','l.requested_qty')->where('o.offered_qty','>',0)->where('o.independent_terms',1)->whereNotNull('o.total')
                ->whereRaw('o.offered_qty >= COALESCE(p.min_order_qty, 0)')
                ->select('o.*','h.id as header_id','h.currency','h.valid_until','h.received_on','h.payment_terms','h.revision',
                    'r.number','r.supplier_name','r.supplier_id','l.product_identity','l.product_code','l.product_name','l.unit','l.brand','l.requested_qty',
                    'g.batch_id as origin_batch');
            if($identity!=='')$query->where('l.product_identity',$identity);
            if($q!=='')$query->where(fn($b)=>$b->where('l.product_code','like','%'.$q.'%')->orWhere('l.product_name','like','%'.$q.'%')->orWhere('l.brand','like','%'.$q.'%'));
            if($currency!=='')$query->where('h.currency',$currency);
            $results=$query->orderBy('l.product_name')->orderBy('l.product_identity')->orderBy('l.requested_qty')->orderBy('h.currency')->orderBy('o.total')->orderBy('o.id')->limit(301)->get();
            if($results->count()>300){$overLimit=true;$results=collect();}
        }
        $groups=$results->groupBy(fn($o)=>$o->product_identity.'|'.$o->requested_qty.'|'.$o->currency);
        $active=DB::table('tygo_rfq_awards')->whereIn('active_key',$results->pluck('product_identity')->unique()->values()->all())->get()->keyBy('active_key');
        return view('voyager::tygo.offers.compare',[
            'groups'=>$groups,'q'=>$q,'identity'=>$identity,'currency'=>$currency,'overLimit'=>$overLimit,'searched'=>$searched,
            'active'=>$active,'canApprove'=>$u->hasPermission('approve_tygo_rfq_responses'),
        ]);
    }
    public function review(int $line,RfqResponseService $service) {
        $this->actor('approve');
        return view('voyager::tygo.offers.review',$service->review($line));
    }
    public function approve(Request $r,int $line,RfqResponseService $service) {
        $u=$this->actor('approve');
        $v=$r->validate(['batch_id'=>'required|integer|min:1','confirm'=>'required|accepted','reason'=>'required|string|min:5|max:500']);
        $id=$service->approve($line,$v,(int)$u->getAuthIdentifier());
        return redirect()->route('tygo.responses.awards')->with('tygo_status','Selección interna #'.$id.' aprobada. No se generó orden de compra ni se envió un mensaje.');
    }
    public function awards(Request $r) {
        $u=$this->actor();
        $v=$r->validate(['q'=>'nullable|string|max:120','estado'=>'nullable|in:todos,aprobada,cerrada,revocada']);
        $q=trim($v['q']??'');$state=$v['estado']??'aprobada';
        $query=DB::table('tygo_rfq_awards as a')->join('tygo_rfq_response_lines as o','o.id','=','a.response_line_id')
            ->join('tygo_rfq_responses as h','h.id','=','o.response_id')->join('tygo_rfq_lines as l','l.id','=','o.rfq_line_id')
            ->join('tygo_rfqs as r','r.id','=','a.rfq_id')
            ->leftJoin('tygo_suppliers as s','r.supplier_id','=','s.id')
            ->leftJoin('tygo_supplier_products as p','l.supplier_link_id','=','p.id')
            ->select('a.*','o.offered_qty','o.total','h.currency','h.valid_until','h.id as header_id','r.number','r.supplier_name',
                'l.product_code','l.product_name','l.unit','s.active as supplier_active','p.active as link_active');
        if($q!=='')$query->where(fn($b)=>$b->where('l.product_code','like','%'.$q.'%')->orWhere('l.product_name','like','%'.$q.'%')->orWhere('r.supplier_name','like','%'.$q.'%'));
        if($state!=='todos')$query->where('a.status',$state);
        return view('voyager::tygo.offers.awards',[
            'rows'=>$query->orderByDesc('a.id')->paginate(15)->appends(['q'=>$q,'estado'=>$state]),
            'q'=>$q,'state'=>$state,'canApprove'=>$u->hasPermission('approve_tygo_rfq_responses'),
            'today'=>now('America/Lima')->format('Y-m-d'),
            'currentBatch'=>DB::table('tygo_import_heads')->where('kind','stock')->where('scope','actual')->value('batch_id'),
        ]);
    }
    public function close(Request $r,int $award,RfqResponseService $service) {
        $u=$this->actor('approve');$v=$r->validate(['action'=>'required|in:cerrar,revocar','reason'=>'required|string|min:5|max:500','confirm'=>'required|accepted']);
        $service->close($award,$v,(int)$u->getAuthIdentifier());
        return redirect()->route('tygo.responses.awards')->with('tygo_status','Selección actualizada. El documento y su historial se conservan.');
    }
}
