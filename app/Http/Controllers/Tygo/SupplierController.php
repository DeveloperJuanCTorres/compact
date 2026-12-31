<?php
namespace App\Http\Controllers\Tygo;

use App\Http\Controllers\Controller;
use App\Services\Tygo\SupplierStockCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    private function actor(?string $action=null)
    {
        $user=Auth::guard(app('VoyagerGuard'))->user();
        abort_unless($user && method_exists($user,'hasPermission') && $user->hasPermission('browse_tygo_suppliers')
            && (!$action||$user->hasPermission($action.'_tygo_suppliers')),403);
        return $user;
    }

    private function supplier(int $id)
    {
        $s=DB::table('tygo_suppliers')->where('id',$id)->first();
        abort_unless($s,404); return $s;
    }

    public function index(Request $request)
    {
        $actor=$this->actor();
        $v=$request->validate(['q'=>'nullable|string|max:120','estado'=>'nullable|in:activo,inactivo,todos']);
        $q=trim($v['q']??''); $state=$v['estado']??'todos';
        $sql=DB::table('tygo_suppliers as s')->select('s.*')->selectSub(
            DB::table('tygo_supplier_products as p')->selectRaw('COUNT(*)')->whereColumn('p.supplier_id','s.id')->where('p.active',1),'product_count');
        if ($q!=='') $sql->where(function($b)use($q){$b->where('s.legal_name','like','%'.$q.'%')->orWhere('s.trade_name','like','%'.$q.'%')->orWhere('s.document_number','like','%'.$q.'%');});
        if ($state!=='todos') $sql->where('s.active',$state==='activo'?1:0);
        return view('voyager::tygo.suppliers.index',[
            'suppliers'=>$sql->orderByDesc('s.active')->orderBy('s.legal_name')->paginate(20)->appends(['q'=>$q,'estado'=>$state]),
            'q'=>$q,'state'=>$state,'canAdd'=>$actor->hasPermission('add_tygo_suppliers'),
            'total'=>DB::table('tygo_suppliers')->count(),'activeCount'=>DB::table('tygo_suppliers')->where('active',1)->count(),
            'activeLinks'=>DB::table('tygo_supplier_products as p')->join('tygo_suppliers as s','s.id','=','p.supplier_id')->where('p.active',1)->where('s.active',1)->count(),
        ]);
    }

    public function create()
    {
        $this->actor('add');
        return view('voyager::tygo.suppliers.create');
    }

    private function supplierData(Request $r,?int $id=null): array
    {
        $type=$r->input('document_type');
        if ($type==='SIN_DOC') $r->merge(['document_number'=>null]);
        $unique=Rule::unique('tygo_suppliers','document_number')->where(fn($q)=>$q->where('document_type',is_string($type)?$type:''));
        if ($id!==null) $unique->ignore($id,'id');
        $v=$r->validate([
            'document_type'=>'required|in:RUC,DNI,OTRO,SIN_DOC',
            'document_number'=>['nullable','required_unless:document_type,SIN_DOC','string','max:40','regex:/^[A-Za-z0-9-]+$/D',$unique],
            'legal_name'=>'required|string|max:255','trade_name'=>'nullable|string|max:255','contact_name'=>'nullable|string|max:255',
            'phone'=>'nullable|string|max:60','email'=>'nullable|email|max:255','address'=>'nullable|string|max:500',
            'payment_terms'=>'nullable|string|max:255','lead_days'=>'nullable|integer|min:0|max:3650',
            'notes'=>'nullable|string|max:5000','active'=>'required|boolean',
        ]);
        $doc=$v['document_number']??null;
        if ($type==='RUC'&&!preg_match('/^\d{11}$/D',(string)$doc)) throw ValidationException::withMessages(['document_number'=>'El RUC debe tener 11 dígitos.']);
        if ($type==='DNI'&&!preg_match('/^\d{8}$/D',(string)$doc)) throw ValidationException::withMessages(['document_number'=>'El DNI debe tener 8 dígitos.']);
        if ($type==='SIN_DOC') $v['document_number']=null;
        $v['legal_name']=trim($v['legal_name']);
        return $v;
    }

    public function store(Request $r)
    {
        $this->actor('add'); $data=$this->supplierData($r);
        $id=DB::table('tygo_suppliers')->insertGetId($data+['created_at'=>now(),'updated_at'=>now()]);
        return redirect()->route('tygo.suppliers.show',$id)->with('tygo_status','Proveedor registrado.');
    }

    public function update(Request $r,int $supplier)
    {
        $this->actor('edit'); $this->supplier($supplier);
        DB::table('tygo_suppliers')->where('id',$supplier)->update($this->supplierData($r,$supplier)+['updated_at'=>now()]);
        return redirect()->route('tygo.suppliers.show',$supplier)->with('tygo_status','Proveedor actualizado.');
    }

    public function show(Request $r,int $supplier,SupplierStockCatalog $catalog)
    {
        $actor=$this->actor(); $s=$this->supplier($supplier);
        $v=$r->validate(['buscar'=>'nullable|string|max:120']);
        $q=trim($v['buscar']??'');
        $current=$catalog->current();
        $links=DB::table('tygo_supplier_products')->where('supplier_id',$supplier)->orderByDesc('active')->orderBy('product_name')->paginate(25)->appends(['buscar'=>$q]);
        $currentForLinks=[];
        foreach($links as $link) {
            $found=$current['index']->get($link->product_identity,collect());
            $currentForLinks[$link->id]=['matches'=>$found->count(),'row'=>$found->count()===1?$found->first():null];
        }
        $results=collect(); $resultCount=0;
        if ($q!=='') {
            $query=mb_strtolower($q,'UTF-8');
            $filtered=$current['rows']->filter(fn($p)=>str_contains(mb_strtolower($p->product_code.' '.$p->product_name.' '.$p->brand,'UTF-8'),$query));
            $resultCount=$filtered->count();
            $results=$filtered->take(50)->values()->map(function($p)use($catalog,$current){
                $p->identity_matches=$current['index']->get($catalog->identity($p))->count();return $p;
            });
        }
        return view('voyager::tygo.suppliers.show',[
            'supplier'=>$s,'links'=>$links,'currentForLinks'=>$currentForLinks,'results'=>$results,'resultCount'=>$resultCount,
            'q'=>$q,'current'=>$current['cutoff'],'canEdit'=>$actor->hasPermission('edit_tygo_suppliers'),
        ]);
    }

    private function productData(Request $r): array
    {
        $v=$r->validate([
            'supplier_code'=>'nullable|string|max:120',
            'reference_price'=>['nullable','numeric','min:0','max:9999999999999','regex:/^\d+(\.\d{1,4})?$/D'],
            'currency'=>'nullable|required_with:reference_price|in:PEN,USD',
            'price_as_of'=>'nullable|required_with:reference_price|date_format:Y-m-d|before_or_equal:'.now('America/Lima')->format('Y-m-d'),
            'min_order_qty'=>['nullable','numeric','gt:0','max:9999999999999','regex:/^\d+(\.\d{1,4})?$/D'],
            'lead_days'=>'nullable|integer|min:0|max:3650','notes'=>'nullable|string|max:5000','active'=>'required|boolean',
        ]);
        if (($v['reference_price']??null)===null) {$v['currency']=null;$v['price_as_of']=null;}
        return $v;
    }

    public function attach(Request $r,int $supplier,SupplierStockCatalog $catalog)
    {
        $this->actor('edit'); $this->supplier($supplier);
        $id=(int)$r->validate(['stock_row'=>'required|integer|min:1'])['stock_row'];
        $data=$this->productData($r);
        DB::transaction(function()use($supplier,$catalog,$id,$data){
            $s=DB::table('tygo_suppliers')->where('id',$supplier)->lockForUpdate()->first();
            abort_unless($s,404);
            if (!$s->active) throw ValidationException::withMessages(['stock_row'=>'Activa el proveedor antes de vincular productos.']);
            $current=$catalog->current(true); $row=$current['rows']->firstWhere('id',$id);
            if (!$row) throw ValidationException::withMessages(['stock_row'=>'El inventario cambió. Repite la búsqueda.']);
            $key=$catalog->identity($row);
            if ($current['index']->get($key)->count()!==1) throw ValidationException::withMessages(['stock_row'=>'Identidad ambigua: corrige la duplicidad en Keyfacil antes de asignar.']);
            if (DB::table('tygo_supplier_products')->where('supplier_id',$supplier)->where('product_identity',$key)->exists()) throw ValidationException::withMessages(['stock_row'=>'El producto ya está relacionado. Edita o reactiva su vínculo existente.']);
            DB::table('tygo_supplier_products')->insert($data+[
                'supplier_id'=>$supplier,'product_identity'=>$key,'product_code'=>$row->product_code,'product_name'=>$row->product_name,'brand'=>$row->brand,'unit'=>$row->unit,
                'created_at'=>now(),'updated_at'=>now()
            ]);
        },3);
        return redirect()->route('tygo.suppliers.show',$supplier)->with('tygo_status','Producto vinculado.');
    }

    public function updateProduct(Request $r,int $supplier,int $link)
    {
        $this->actor('edit'); $this->supplier($supplier);
        $data=$this->productData($r);
        $q=DB::table('tygo_supplier_products')->where('supplier_id',$supplier)->where('id',$link);
        abort_unless($q->exists(),404);
        $q->update($data+['updated_at'=>now()]);
        return redirect()->route('tygo.suppliers.show',$supplier)->with('tygo_status','Condiciones del producto actualizadas.');
    }
}
