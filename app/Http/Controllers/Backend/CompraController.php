<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Bodega;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Tipoplazo;
use App\Models\Backend\Tempcompra;
use App\Models\Backend\Producto;
use App\Models\Backend\Impuesto;
use App\Models\Backend\Compra;
use App\Models\Backend\Cpago;
use App\Models\Backend\Entrada;
use App\Models\Backend\Proveedore;
use App\Lib\Functions;
use App\User;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lib = new Functions();
        $app_id = \Auth::User()->app_id;
       
        $num_fact = \DB::table('compras')->where('app_id', $app_id)->where('deleted_at', NULL);
        if(count($num_fact->get())>0)
        {
            $num_factura = $num_fact->max('codigo');
            $num_fact = $num_factura + 1;
        }else
        {
            $num_fact = 1;
        }        
        
        $num_factura = $lib->num_factura($num_fact, 10);

        $semilla = $lib->generateRandomString();
        
        $bodegas = Bodega::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $tipoplazos = Tipoplazo::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        return view('backend.view.compra', ['semilla'=>$semilla, 'bodegas'=>$bodegas, 'tipopagos'=>$tipopagos, 'tipoplazos'=>$tipoplazos, 'codigo'=>$num_factura]);
    }

    public function informe()
    {
        return view('backend.informe.compra');
    }

    public function resumen($id)
    {    
        return Compra::resumen($id);    
    }

    public function modalFactura($id)
    {
        $compra = Compra::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        return view('backend.view.facturaCompra', ['compra'=>$compra, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);
    }

    public function showFactura($id)
    {
        $compra = Compra::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        return view('backend.view.showFacturaCompra', ['compra'=>$compra, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);
    }

    public function storeTemp()
    {
        $id = '';
        $producto_id = Request::get('producto');
        $semilla = Request::get('semilla');
        $producto = Producto::find($producto_id);
        $arreglo = ['app_id' => \Auth::User()->app_id,
                        'producto_id' => $producto_id, 
                            'bodega_id' => Request::get('bodega_id'), 
                                'impuesto_id' => 3, //default
                                    'descuento' => 0, 
                                        'cantidad' => Request::get('cantidad'), 
                                            'precio' => $producto->preciocompra, 
                                                'subtotal' => $producto->preciocompra, 
                                                    'total' => $producto->preciocompra, 
                                                        'descripcion' => '', 
                                                            'codigo' => $semilla];
       

        $busca_producto = Tempcompra::where('producto_id',  $producto_id)->where('codigo', $semilla);
        if(count($busca_producto->get())>0)//
        {
            $cantidad = $busca_producto->first()->cantidad + 1;
            
            $total = $cantidad * $busca_producto->first()->total;
            $subtotal = $cantidad * $busca_producto->first()->subtotal;
            $busca_producto->update(['cantidad'=>$cantidad, 'subtotal'=>$subtotal, 'total'=>$total]);
            return response()->json(['success' => true, 'message' => 'El item se sumo correctamente.']);
            //return response()->json(['error' => true, 'message' => 'El item ya se encuentra en la lista.']);
        }else
        {
            $id = Tempcompra::create($arreglo)->id;
            if($id)
            {
                return response()->json(['success' => true, 'message' => 'El item se agrego correctamente.']);
            }
        }
    }

    public function storeCodigoTemp()
    {
        $id = '';
        $codigo = Request::get('codigo');
        $bodega_id = Request::get('bodega_id');
        $semilla = Request::get('semilla');
        $producto = Producto::where('codigo', $codigo)->where('app_id', \Auth::User()->app_id);
        $cant_minima =0;
       
        if(count($producto->get())>0)
        {
            $arreglo = ['app_id' => \Auth::User()->app_id,
                            'producto_id' => $producto->first()->id, 
                                'bodega_id' => Request::get('bodega_id'), 
                                    'impuesto_id' => 3, 
                                        'descuento' => 0, 
                                            'cantidad' => Request::get('cantidad'), 
                                                'precio' => $producto->first()->preciocompra, 
                                                    'subtotal' => $producto->first()->precio, 
                                                        'total' => $producto->first()->precio, 
                                                            'descripcion' => '', 
                                                                'codigo' => $semilla];
        

            $busca_producto = Tempcompra::where('producto_id',  $producto->first()->id)->where('codigo', $semilla);
            if(count($busca_producto->get())>0)//
            {
                $cantidad = (int) $busca_producto->first()->cantidad + 1;
                $tempcompra = Tempcompra::find($busca_producto->first()->id);
               
                $impuesto = Impuesto::find($tempcompra->impuesto_id);
                $porcentaj = (int) $impuesto->porcentaje;
                $descuento = ($tempcompra->descuento * $tempcompra->precio)/100;
                $impuest = (round($impuesto->porcentaje) * $tempcompra->precio)/100;  
                    
                $total = (($cantidad* $tempcompra->precio) - $descuento - $impuest);
                $subtotal = (($cantidad* $tempcompra->precio) - $descuento);
                    //tempcompra::where('id', '=',$id)->update(['cantidad'=>$cantidad]);
                $tempcompra->update(['cantidad'=>$cantidad, 'total'=>$total, 'subtotal'=>$subtotal]);
                return response()->json(['success' => true, 'message' => 'ok.']); 
            }else
            {
                $id = Tempcompra::create($arreglo)->id;
                if($id)
                {
                    return response()->json(['success' => true, 'message' => 'El item se agrego correctamente.']);
                }
            }
        }else
        {
            return response()->json(['error' => true, 'message' => 'El código item que intenta ingresar no esta registrado.']);
        }
    }

    public function listTableTemp()
    {
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $compras = Tempcompra::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        
        $arreglo =array();
        foreach($compras as $dato)
        {  
            $cantidad=0; 
            $bodega = Bodega::find($dato->bodega_id);
            $impuesto = Impuesto::find($dato->impuesto_id);
            $stock = \DB::table('producto_bodega')->where('producto_id', '=', $dato->producto->id)->where('bodega_id', '=', $dato->bodega_id)->get(); 
            if($stock->first() <> null) //verifica si esta creado en el stock de no estar  quedaria en cero 
            {
                $stock_ = $stock->first()->cantidad;
            }else{
                $stock_ = 0; 
            } 
             
            array_push($arreglo, array('id' => $dato->id, 
                                        'bodega'=>$bodega->nombre, 
                                            'stock'=>$stock_, 
                                                'producto_id' => $dato->producto->id, 
                                                    'cantidad'=> $dato->cantidad, 
                                                        'descuento'=> $dato->descuento, 
                                                            'nombre' => $dato->producto->nombre, 
                                                                'codigo' => $dato->producto->codigo, 
                                                                    'precio'=>$dato->precio, 
                                                                        'categoria_id'=>$dato->producto->categoria_id, 
                                                                            'descripcion'=>$dato->descripcion, 
                                                                                'archivo'=>$dato->producto->archivo, 
                                                                                    'impuesto_id' => $dato->impuesto_id,
                                                                                        'total' => $dato->total,
                                                                                            'text'=>$impuesto->nombre.' '.round($impuesto->porcentaje).' (%)',
                                                                                                'created_at'=>$dato->producto->created_at));  	
            
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function updateImpuesto()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        $tempcompra = Tempcompra::find($id);

        $impuesto = Impuesto::find($valor);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($tempcompra->descuento * $tempcompra->precio)/100;
        $impuest = (round($impuesto->porcentaje) * $tempcompra->precio)/100;  
         
        $total = (($tempcompra->cantidad * $tempcompra->precio) - $descuento + $impuest);  
        $subtotal = (($tempcompra->cantidad* $tempcompra->precio) - $descuento);
        $tempcompra->update(['impuesto_id'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateDescuento()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        $tempcompra = Tempcompra::find($id);

        $impuesto = Impuesto::find($tempcompra->impuesto_id);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($valor * $tempcompra->precio)/100;
        $impuest = (round($impuesto->porcentaje) * $tempcompra->precio)/100;          

        $total = (($tempcompra->cantidad * $tempcompra->precio) - $descuento + $impuest);  
        $subtotal = (($tempcompra->cantidad* $tempcompra->precio) - $descuento);
        $tempcompra->update(['descuento'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updatePrecio()
    {
        $valor =   Functions::decimalDB(Request::get('valor'));
        if($valor==0)
        {
            return response()->json(['error' => true, 'message' => 'Por favor, verificar los montos de factura no puede estar en cero, gracias.']);
        }
        $id = (int) Request::get('id');
        $tempcompra = Tempcompra::find($id);
        
        $impuesto = Impuesto::find($tempcompra->impuesto_id);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($tempcompra->descuento * $valor)/100;        
        $impuest = (round($impuesto->porcentaje) * $valor)/100;                        

        $total = (($tempcompra->cantidad * $valor) - $descuento + $impuest);
        $subtotal = (($tempcompra->cantidad* $valor) - $descuento);
        $tempcompra->update(['precio'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateCant()
    {
        $cantidad = Request::get('cantidad');
        $id = (int) Request::get('id');
        $producto_id = Request::get('producto_id');
        $bodega_id = Request::get('bodega_id');
        $tempcompra = Tempcompra::find($id);

        $impuesto = Impuesto::find($tempcompra->impuesto_id);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($tempcompra->descuento * $tempcompra->precio)/100;
        $impuest = (round($impuesto->porcentaje) * $tempcompra->precio)/100;  
                
        $total = (($cantidad* $tempcompra->precio) - $descuento - $impuest);
        $subtotal = (($cantidad* $tempcompra->precio) - $descuento);
        //tempcompra::where('id', '=',$id)->update(['cantidad'=>$cantidad]);
        $tempcompra->update(['cantidad'=>$cantidad, 'total'=>$total, 'subtotal'=>$subtotal]);
        return response()->json(['success' => true, 'message' => 'ok.']); 
    }

    public function updateDetalle()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        Tempcompra::where('id', '=',$id)->update(['descripcion'=>$valor]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('compras AS C')
                    ->where('C.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('C.deleted_at', null)
                       /* ->orWhere('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                            ->orWhere('D.apellido', 'LIKE',  '%' . Request::get("term"). '%')
                                ->orWhere('V.fecha', 'LIKE',  '%' . Request::get("term"). '%')
                                    ->orWhere('V.total', 'LIKE',  '%' . Request::get("term"). '%')*/
                                        ->where('C.app_id', $app_id)                                            
                                            ->join('proveedores AS P', 'P.id', '=', 'C.proveedore_id')    
                                                ->join('datos AS D', 'D.id', '=', 'P.dato_id')   
                                                    ->where('C.status', 0)->where('C.anulada', 0)                         
                                                        ->select(\DB::raw('"[", CONCAT(C.codigo, "] - ", D.nombre, "D.apellido", " / ", C.fecha, " / $ ", C.total) AS text'), 'C.id')
                                                            ->orderBy('C.codigo')
                                                                ->skip($offset)
                                                                    ->take($resultCount)
                                                                        ->get();
        $count = Count(\DB::table('compras AS C')
                ->where('C.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                    ->where('C.deleted_at', null)
                   /* ->orWhere('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->orWhere('D.apellido', 'LIKE',  '%' . Request::get("term"). '%')
                            ->orWhere('V.fecha', 'LIKE',  '%' . Request::get("term"). '%')
                                ->orWhere('V.total', 'LIKE',  '%' . Request::get("term"). '%')*/
                                    ->where('C.app_id', $app_id)
                                        ->join('proveedores AS P', 'P.id', '=', 'C.proveedore_id')    
                                            ->join('datos AS D', 'D.id', '=', 'P.dato_id')  
                                                ->where('P.status', 0)->where('C.anulada', 0)                        
                                                    ->select(\DB::raw('"[", CONCAT(C.codigo, "] - ", D.nombre, "D.apellido", " / ", C.fecha, " / $ ", C.total) AS text'), 'C.id')
                                                        ->orderBy('C.codigo')
                                                            ->skip($offset)
                                                                ->take($resultCount)
                                                                    ->get());
        $endCount = $offset + $resultCount;
        $morePages = $count > $endCount;

        $results = array(
            "results" => $breeds,
                "pagination" => array("more" => $morePages)
        );
        return response()->json($results);
    }

    public function listTableInforme()
    {
        $from_date = Request::get('from_date');
        $to_date = Request::get('to_date');
        if(!empty($from_date) && !empty($to_date))
        {
            $compras = Compra::where('app_id', \Auth::User()->app_id)->whereBetween('fecha', [$from_date, $to_date])->get(); 
        }else
        {
            $compras = Compra::where('app_id', \Auth::User()->app_id)->get();
        }  
        $arreglo =array();
        $sumatotal=0;
        foreach($compras as $dato)
        {
            // $bodega = Bodega::find($dato->bodega_id);
            $sumatotal += $dato->total;
            $proveedor = Proveedore::find($dato->proveedore_id);
            $resumen = $this->resumen($dato->id);
            $user = User::find($dato->user_id);
            array_push($arreglo, array('id' => $dato->id, 
                                        'proveedor'=> $proveedor->dato->apellido.' '.$proveedor->dato->nombre,
                                            'codigo'=>$dato->codigo, 
                                                'total'=>  Functions::moneda($dato->total),  
                                                    'sumatotal'=> Functions::moneda($sumatotal),
                                                        'responsable' => $user->name, 
                                                            'producto'=>$dato->producto, 
                                                                'status' => $dato->status,
                                                                    'anulada' => $dato->anulada,
                                                                        'cantidad' => $resumen['cantidad'],
                                                                            'impuesto' => Functions::moneda($resumen['impuesto']),
                                                                                'descuento' => Functions::moneda($resumen['descuento']),
                                                                                    'subtotal' => Functions::moneda($resumen['subtotal']),
                                                                                        'fecha'=>$dato->fecha));
        }

        array_push($arreglo, array('id' => '', 
            'proveedor'=> '',
                'codigo'=>'', 
                    'total'=>  Functions::moneda($compras->sum('total')),  
                        'sumatotal'=> '',
                            'responsable' => '', 
                                'producto'=> '', 
                                    'status' =>'',
                                        'anulada' => '',
                                            'cantidad' => '',
                                                'impuesto' => Functions::moneda($compras->sum('impuesto')),
                                                    'descuento' => Functions::moneda($compras->sum('descuento')),
                                                        'subtotal' => Functions::moneda($compras->sum('subtotal')),
                                                            'fecha'=>'TOTAL'));
        return datatables()->of($arreglo)->make(true);
    }

    public function listTable()
    {
        //$compras = Compra::where('app_id', \Auth::User()->app_id)->get();
        $from_date = Request::get('from_date');
        $to_date = Request::get('to_date');
        if(!empty($from_date) && !empty($to_date))
        {
            $compras = Compra::where('app_id', \Auth::User()->app_id)->whereBetween('fecha', [$from_date, $to_date])->get(); 
        }else
        {
            $compras = Compra::where('app_id', \Auth::User()->app_id)->get();
        }  
        $arreglo =array();
        $sumatotal=0;
        $sumaabono = 0;
        foreach($compras as $dato)
        {
            // $bodega = Bodega::find($dato->bodega_id);
            $sumatotal += $dato->total;
            $proveedor = Proveedore::find($dato->proveedore_id);
            $resumen = $this->resumen($dato->id);
            $user = User::find($dato->user_id);
             /**
             * deuda
             */
            $cpago = Cpago::where('app_id', \Auth::User()->app_id)->where('compra_id', $dato->id)->get();
            foreach($cpago as $item)
            {
                $sumaabono += $item->monto;
            }
            $resumenCpago = Cpago::resumen($dato->id);
            array_push($arreglo, array('id' => $dato->id, 
                'porce_deuda'=>$resumenCpago['porce_deuda'],
                    'porce_abonado'=>$resumenCpago['porce_abonado'],
                        'sumaabono'=> Functions::moneda($sumaabono),
                            'sumaabonoporce'=> round(($sumaabono)*100/$sumatotal),
                                'sumapendiente'=> Functions::moneda(($sumatotal-$sumaabono)),
                                    'sumapendienteporce'=> round((($sumatotal-$sumaabono))*100/$sumatotal),
                                        'proveedor'=> $proveedor->dato->apellido.' '.$proveedor->dato->nombre,
                                            'codigo'=>$dato->codigo, 
                                                'total'=>  Functions::moneda($dato->total),  
                                                    'sumatotal'=> Functions::moneda($sumatotal),
                                                        'responsable' => $user->name, 
                                                            'producto'=>$dato->producto, 
                                                                'status' => $dato->status,
                                                                    'anulada' => $dato->anulada,
                                                                        'cantidad' => $resumen['cantidad'],
                                                                            'impuesto' => Functions::moneda($resumen['impuesto']),
                                                                                'descuento' => Functions::moneda($resumen['descuento']),
                                                                                    'subtotal' => Functions::moneda($resumen['subtotal']),
                                                                                        'fecha'=>$dato->fecha));
        }

        return datatables()->of($arreglo)->make(true);
    }

    /*
    public function listTable()
    {
        $compras = Compra::where('app_id', \Auth::User()->app_id)->get();
        $arreglo =array();
        $sumatotal=0;
        foreach($compras as $dato)
        {
           // $bodega = Bodega::find($dato->bodega_id);
           $sumatotal += $dato->total;
           $proveedor = Proveedore::find($dato->proveedore_id);
            $resumen = $this->resumen($dato->id);
            $user = User::find($dato->user_id);
            array_push($arreglo, array('id' => $dato->id, 
                                        'proveedor'=> $proveedor->dato->apellido.' '.$proveedor->dato->nombre,
                                            'codigo'=>$dato->codigo, 
                                                'total'=>  Functions::moneda($dato->total),  
                                                    'sumatotal'=> Functions::moneda($sumatotal),
                                                        'responsable' => $user->name, 
                                                            'producto'=>$dato->producto, 
                                                                'status' => $dato->status,
                                                                    'anulada' => $dato->anulada,
                                                                        'cantidad' => $resumen['cantidad'],
                                                                            'impuesto' => Functions::moneda($resumen['impuesto']),
                                                                                'descuento' => Functions::moneda($resumen['descuento']),
                                                                                    'subtotal' => Functions::moneda($resumen['subtotal']),
                                                                                        'fecha'=>$dato->fecha));
        }
        return datatables()->of($arreglo)->make(true);
    }    
    */
    public function listTableResumen()
    {
       if(!empty(Request::get('semilla')))
        {
            $codigo = Request::get('semilla');
            //$codigo = 'u86KAUyce1';
            $total = Tempcompra::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('total');
            $subtotal = Tempcompra::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('subtotal');
            $total_descuento = \DB::table('tempcompras AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', $codigo)
                        ->selectRaw('(T.precio * T.descuento)/100 as total_descuento')
                            ->get('total_descuento');
            
            $total_impuesto = \DB::table('tempcompras AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', '=', ''.$codigo.'')
                        ->join('impuestos AS I', 'I.id', '=', 'T.impuesto_id')
                            //->selectRaw('(T.precio * I.porcentaje)/100 as total_impuesto')
                            //->select('I.nombre AS titulo', 'T.impuesto_id',  \DB::raw('SUM((T.precio * I.porcentaje)/100) as total_impuesto'))
                            ->select('I.nombre AS titulo', 'T.impuesto_id', \DB::raw('ROUND(I.porcentaje) AS porcentaje'), \DB::raw('ROUND(SUM((T.precio * ROUND(I.porcentaje))/100)) AS total_impuesto'))
                                ->groupBy('T.impuesto_id')
                                ->get();
            
            $impuestos =  0;
            $arreglo = [];
            foreach($total_impuesto AS $impuesto)
            {
                if(round($impuesto->total_impuesto) <> 0)
                {
                    array_push($arreglo, ['titulo'=>''.$impuesto->titulo.' ['.$impuesto->porcentaje.' %]', 'valor'=>$impuesto->total_impuesto.'.00']);
                    /*$impuestos += $impuesto->total_impuesto;
                    array_push($arreglo, ['titulo'=>$impuesto->titulo, 'valor'=>$impuestos.'.00']);*/
                }
            }

            $descuento=0;
            foreach($total_descuento as $item){$descuento += $item->total_descuento;}

            
            array_push($arreglo, ['titulo'=>'Subtotal', 'valor'=>$subtotal]);
            array_push($arreglo, ['titulo'=>'Descuento', 'valor'=>$descuento.'.00']);
            //array_push($arreglo, ['titulo'=>'Impuesto', 'valor'=>$impuestos.'.00']);
            array_push($arreglo, ['titulo'=>'Total', 'valor'=>$total]);
        }else
        {
            $total=0;
            $descuento=0;
            $subtotal=0;
            $arreglo = [];
            array_push($arreglo, ['titulo'=>'Subtotal', 'valor'=>$subtotal]);
            array_push($arreglo, ['titulo'=>'Descuento', 'valor'=>$descuento]);
            array_push($arreglo, ['titulo'=>'Total', 'valor'=>$total]);
        }
        
        return datatables()->of($arreglo)->make(true);
        
    }

    public function pdfBoleta($id)
    {
        $compra = Compra::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        $view = view('backend.pdf.facturaCompra', ['compra'=>$compra, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);

        $pdf = \App::make('dompdf.wrapper');
       
        $pdf->loadHTML($view);
        return $pdf->download('compra_'.$compra->codigo);
    }

   
    public function create()
    {
        //
    }

    
    public function store()
    {
        $request = Request::all();
        $bandera = false;
        $app_id  = \Auth::User()->app_id;
        $user_id =\Auth::User()->id;
        $semilla = $request['semilla'];
        $rules = [
            'proveedore_id'   => 'required',
            'bodega'         => 'required',
            'medio'          => 'required',
            'plazo'          => 'required',
            //'buscar' => [new VentaItem($semilla)],
        ];
        
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $data = Tempcompra::where('codigo', $semilla);
            if($data->count()<1)
            {
                return response()->json(['error' => true, 'message' => 'Por favor, debe seleccionar al menos un ítem para realizar la venta, gracias.']);
            }
            $totales = Tempcompra::resumen($semilla);  //$this->resumen($semilla);

            if($totales['total']==0)
            {
                return response()->json(['error' => true, 'message' => 'Por favor, verificar campos el total de factura no puede estar en cero, gracias.']);
            }
            $array_compra['app_id']           =  $app_id;
            $array_compra['user_id']          =  $user_id;
            $array_compra['codigo']           =  $request['codigo'];
            $array_compra['proveedore_id']    =  $request['proveedore_id'];
            $array_compra['tipocompra_id']     =  1;
            $array_compra['tipoplazo_id']     =  $request['plazo'];
            $array_compra['tipopago_id']      =  $request['medio'];

            $array_compra['impuesto']         =  $totales['impuesto'];        
            $array_compra['descuento']        =  $totales['descuento'];
            $array_compra['subtotal']         =  $totales['subtotal'];
            $array_compra['cantidad']         =  $totales['cantidad'];
            $array_compra['total']            =  $totales['total'];
            
            $tipoplazo = Tipoplazo::find($request['plazo']);
            if($tipoplazo->code <> 1)
            {
                $array_compra['status'] =  0; //1:pago, 0:pendiente
            }else
            {
                $array_compra['status'] =  1; //1:pago, 0:pendiente
            } 
            if(empty($request['fecha']))
            {
                $array_compra['fecha']  =   date("y-m-d");
            }else
            {
                $array_compra['fecha']  =   $request['fecha'];
            }        
           
            $array_compra['vencimiento']  =   $request['vencimiento'];
            $array_compra['descripcion']  =   $request['descripcion'];       
           
            $id = Compra::create($array_compra)->id;//regitro la compra
            $tempcompra = Tempcompra::where('codigo', $semilla)->get();
            if($tempcompra->count()>0) //REGISTRAR PRODUCTO
            {
                $compra = Compra::find($id);
                foreach($tempcompra AS $item)
                {
                    //if($request['plazo'] == 1){ //SI ES AL DECONTADO SE ACTUALIZA EL STOCK
                    
                        $stock = \DB::table('producto_bodega')->where('producto_id', '=', $item->producto_id)->where('app_id', $app_id)->where('bodega_id', '=', $item->bodega_id);
                        if($stock->get()->count() > 0) //actualizar existencia
                        {
                            $get_cant = $stock->first()->cantidad;//cantidad en stock
                            $set_cant = $get_cant + $item->cantidad;
                            $stock->update(['cantidad'=>$set_cant]); //SUMO cantidad de stop
                        }else //crear existencia en bodega 
                        {
                            $producto = Producto::find($item->producto_id);
                            $producto->bodega()->attach($item->bodega_id, ['app_id'=>$app_id, 'cantminima'=>5, 'cantmax'=>1000, 'cantidad'=>$item->cantidad]);
                        }
                   // }
                   
                    $compra->producto()->attach($item->producto_id, [
                        'app_id'      => $item->app_id,
                        'producto_id' => $item->producto_id,
                        'bodega_id'   => $item->bodega_id,
                        'user_id'     => $user_id,
                        'compra_id'   => $id,
                        'impuesto_id' => $item->impuesto_id,
                        'descuento'   => $item->descuento,
                        'descripcion' => $item->descripcion,
                        'cantidad'    => $item->cantidad,
                        'precio'      => $item->precio,
                        'subtotal'    => $item->subtotal,
                        'total'       => $item->total,                                
                    ]);
                    
                } 
                /** REGISTRAR ENTRADA */               
                $row_entrada = [];
                $row_entrada['movimiento_id'] = 1;//COMPRAS
                $row_entrada['user_id'] = $user_id;
                $row_entrada['app_id'] = $app_id;
                if($request['plazo'] == 1) //SI ES AL DECONTADO SE ACTUALIZA EL STOCK
                {
                    $row_entrada['descripcion'] = 'Compra realizada sin plazos';
                }else
                {
                    $row_entrada['descripcion'] = 'Compra realizada a plazos';
                }
                $entra_id = Entrada::create($row_entrada)->id;
                if($entra_id)
                {
                    $compra->entrada()->attach($entra_id);
                    Tempcompra::where('codigo', $semilla)->delete();
                    return response()->json(['success' => true, 'message' => 'Guardado correctamente.', 'id'=>$id]);
                }               
                
            }
        }
    }

   
    public function show($id)
    {
        //
    }

    
    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    
    public function destroyTemp($id)
    {
        $dato = Tempcompra::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }

    public function destroyTempAll($codigo)
    {
        $dato = Tempcompra::where('codigo', $codigo);
        $delete = $dato->delete();
        return response()->json($delete);
    }

    public function validarTemp()
    {
        $app_id = \Auth::User()->app_id;
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $compras = Tempcompra::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        if(!empty($compras->count()))
        {
            return response()->json(['success' => true, 'bodega_id'=>$compras->first()->bodega_id, 'message' => 'Eliminando datos temporales.']);
        }
    }

    public function anular($id)
    {
        $bandera = true;
        $app_id  = \Auth::User()->app_id;
        $dato = Compra::find($id);
        $dato->anulada = 1;
        if($dato->save())
        {
            $dato = Compra::find($id);
            foreach($dato->producto AS $item)//detalle de compra
            {
                //stock en bodega               
                $stock = \DB::table('producto_bodega')->where('producto_id', $item->pivot->producto_id)->where('app_id', $app_id)->where('bodega_id', $item->pivot->bodega_id);
                if($stock->get()->count() > 0) //actualizar existencia
                {
                    $cant_stock = $stock->first()->cantidad;//cantidad en stock
                    if($item->pivot->cantidad <= $cant_stock)//si hay existencia
                    {
                        $set_cant = abs($item->pivot->cantidad - $cant_stock);
                        $stock->update(['cantidad'=>$set_cant]); //SUMO cantidad de stop
                    }else //sino hay paro el proceso
                    {
                        $bandera = false;
                    }
                }
            }
            if($bandera==true)//si hay existencia
            {
                return response()->json(true);
            }else 
            {
                foreach($dato->producto AS $item)//detalle de compra
                {
                    //stock en bodega
                    $stock = \DB::table('producto_bodega')->where('producto_id', '=', $item->pivot->producto_id)->where('app_id', $app_id)->where('bodega_id', '=', $item->pivot->bodega_id);
                    if($stock->get()->count() > 0) //actualizar existencia
                    {
                        $cant_stock = $stock->first()->cantidad;//cantidad en stock
                        if($item->pivot->cantidad < $cant_stock)
                        {
                            $set_cant = abs($item->pivot->cantidad + $cant_stock);
                            $stock->update(['cantidad'=>$set_cant]); //SUMO cantidad de stop
                        }
                    }
                }

                $dato = Compra::find($id);
                $dato->anulada = 0;
                if($dato->save())
                {
                    $bodega = Bodega::find($dato->producto->first()->pivot->bodega_id);
                    return response()->json(['error' => true, 'fa'=>'fa fa-warning', 'color'=>'orange', 'title'=>'Error', 'message' => 'La factura [<b>'.$dato->codigo.'</b>] Asociada a la Bodega [<b>'.$bodega->nombre.'</b>], no puede ser anulada debido a que no hay existencia de los item en la factura, es decir ya fuero descontado de bodega, gracias.']);
                }
            }
        }
    }

    public function destroy($id)
    {
        //
    }
}
