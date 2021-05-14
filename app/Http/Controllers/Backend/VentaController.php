<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Bodega;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Tipoplazo;
use App\Models\Backend\Tempventa;
use App\Models\Backend\Producto;
use App\Models\Backend\Impuesto;
use App\Models\Backend\Venta;
use App\Models\Backend\Vpago;
use App\Models\Backend\Cliente;
use App\Models\Backend\Salida;
use App\Models\Backend\Ventadetalle;
use App\Rules\VentaItem;
use App\Lib\Functions;
use App\User;
//imprimir ticket
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\Printer;



class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   
    public function imprimirTicket()
    {
        $nombreImpresora = "PDFPrinter1";
        $connector = new FilePrintConnector($nombreImpresora);
        $impresora = new Printer($connector);
        dd($impresora);
        $impresora->setJustification(Printer::JUSTIFY_CENTER);
        $impresora->setTextSize(2, 2);
        $impresora->text("Imprimiendo\n");
        $impresora->text("ticket\n");
        $impresora->text("desde\n");
        $impresora->text("Laravel\n");
        $impresora->setTextSize(1, 1);
        $impresora->text("https://parzibyte.me");
        $impresora->feed(5);
        $impresora->close();
    }

    public function index()
    {
        $lib = new Functions();
        $app_id = \Auth::User()->app_id;
       
        $num_fact = \DB::table('ventas')->where('app_id', $app_id)->where('deleted_at', NULL);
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
        return view('backend.view.venta', ['semilla'=>$semilla, 'bodegas'=>$bodegas, 'tipopagos'=>$tipopagos, 'tipoplazos'=>$tipoplazos, 'codigo'=>$num_factura]);
    }

    public function informe()
    {
        return view('backend.informe.venta');
    }

    public function modalFactura($id)
    {
        $venta = Venta::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        return view('backend.view.facturaVenta', ['venta'=>$venta, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);
    }

    public function showFactura($id)
    {
        $venta = Venta::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        return view('backend.view.showFacturaVenta', ['venta'=>$venta, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);
    }

    public function pdfBoleta($id)
    {
        $venta = Venta::find($id);
        $impuestos = Impuesto::where('app_id', \Auth::User()->app_id)->select('id', 'porcentaje')->get();
        $resumen = $this->resumen($id);
        $view = view('backend.pdf.facturaVenta', ['venta'=>$venta, 'resumen'=>$resumen, 'impuestos'=>$impuestos]);

        $pdf = \App::make('dompdf.wrapper');
       
        $pdf->loadHTML($view);
        return $pdf->download('venta_'.$venta->codigo);
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('ventas AS V')
                    ->where('V.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('V.deleted_at', null)
                       /* ->orWhere('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                            ->orWhere('D.apellido', 'LIKE',  '%' . Request::get("term"). '%')
                                ->orWhere('V.fecha', 'LIKE',  '%' . Request::get("term"). '%')
                                    ->orWhere('V.total', 'LIKE',  '%' . Request::get("term"). '%')*/
                                        ->where('V.app_id', $app_id)
                                            
                                                ->join('clientes AS C', 'C.id', '=', 'V.cliente_id')    
                                                    ->join('datos AS D', 'D.id', '=', 'C.dato_id')   
                                                    ->where('V.status', 0)->where('V.anulada', 0)                        
                                                        ->select(\DB::raw('"[", CONCAT(V.codigo, "] - ", D.nombre, "D.apellido", " / ", V.fecha, " / $ ", V.total) AS text'), 'V.id')
                                                            ->orderBy('V.codigo')
                                                                ->skip($offset)
                                                                    ->take($resultCount)
                                                                        ->get();
        $count = Count(\DB::table('ventas AS V')
                ->where('V.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                    ->where('V.deleted_at', null)
                   /* ->orWhere('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->orWhere('D.apellido', 'LIKE',  '%' . Request::get("term"). '%')
                            ->orWhere('V.fecha', 'LIKE',  '%' . Request::get("term"). '%')
                                ->orWhere('V.total', 'LIKE',  '%' . Request::get("term"). '%')*/
                                    ->where('V.app_id', $app_id)
                                       
                                            ->join('clientes AS C', 'C.id', '=', 'V.cliente_id')    
                                                ->join('datos AS D', 'D.id', '=', 'C.dato_id')  
                                                ->where('V.status', 0)->where('V.anulada', 0)                          
                                                    ->select(\DB::raw('"[", CONCAT(V.codigo, "] - ", D.nombre, "D.apellido", " / ", V.fecha, " / $ ", V.total) AS text'), 'V.id')
                                                        ->orderBy('V.codigo')
                                                            ->skip($offset)
                                                                ->take($resultCount)
                                                                    ->get());
        
        $endCount = $offset + $resultCount;
        $morePages = $count > $endCount;

        $results = array(
                "results" => $breeds,
                "pagination" => array(
                    "more" => $morePages
                )
        );

        return response()->json($results);
    }

    public function storeTemp()
    {
        $id = '';
        $app_id  = \Auth::User()->app_id;
        $producto_id = Request::get('producto');
        $semilla  = Request::get('semilla');
        $producto = Producto::find($producto_id);
        $cantidad = Request::get('cantidad');
        $arreglo  = ['app_id' => \Auth::User()->app_id,
                        'producto_id' => $producto_id, 
                            'bodega_id' => Request::get('bodega_id'), 
                                'impuesto_id' => 3, 
                                    'descuento' => 0, 
                                        'cantidad' => Request::get('cantidad'), 
                                            'precio' => $producto->precio, 
                                                'subtotal' => $producto->precio, 
                                                    'total' => $producto->precio, 
                                                        'descripcion' => '', 
                                                            'codigo' => $semilla];

        $stock = \DB::table('producto_bodega')->where('producto_id', $producto_id)->where('app_id', $app_id)->where('bodega_id', Request::get('bodega_id'))->get();
        $stock_cant = $stock->first()->cantidad;//cantidad en stock
                                        
        if($cantidad > $stock_cant) // VALIDA QUE HAY DISPONIBLE EN STOCK
        {
            return response()->json(['error' => true, 'message' => 'No, hay disponibilidad de este item en el stock de bodega seleccionada, Gracias']);
        }       

        $busca_producto = Tempventa::where('producto_id',  $producto_id)->where('codigo', $semilla);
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
            $id = Tempventa::create($arreglo)->id;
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
        if($producto->count()>0)
        {        
            $stock = \DB::table('producto_bodega')->where('producto_id', '=', $producto->first()->id)->where('bodega_id', '=', $bodega_id); 
            if(count($stock->get())>0)
            {
                if($stock->first()->cantidad < 1)
                {
                    return response()->json(['error' => true, 'message' => 'No, hay disponibilidad de este item en el stock de bodega seleccionada, Gracias.']);
                }
            }else
            {
                return response()->json(['error' => true, 'message' => 'El item no, esta creado en la bodega seleccionada, debe realizar un  ingreso a la respectiva bodega ya sea por traslado o compras, Gracias.']);
            }
        }else
        {
            return response()->json(['error' => true, 'message' => 'El item no esta creado, Gracias.']);
        }
       
        if(count($producto->get())>0)
        {
            $arreglo = ['app_id' => \Auth::User()->app_id,
                            'producto_id' => $producto->first()->id, 
                                'bodega_id' => Request::get('bodega_id'), 
                                    'impuesto_id' => 3, 
                                        'descuento' => 0, 
                                            'cantidad' => Request::get('cantidad'), 
                                                'precio' => $producto->first()->precio, 
                                                    'subtotal' => $producto->first()->precio, 
                                                        'total' => $producto->first()->precio, 
                                                            'descripcion' => '', 
                                                                'codigo' => $semilla];
        

            $busca_producto = Tempventa::where('producto_id',  $producto->first()->id)->where('codigo', $semilla);
            if(count($busca_producto->get())>0)//
            {
                $cantidad = (int) $busca_producto->first()->cantidad + 1;
                $tempventa = Tempventa::find($busca_producto->first()->id);
               
                if($stock->first()->cantidad > $cantidad) //comprobar disponibilida
                {
                    $impuesto = Impuesto::find($tempventa->impuesto_id);
                    $porcentaj = (int) $impuesto->porcentaje;
                    $descuento = ($tempventa->descuento * $tempventa->precio)/100;
                    $impuest = (round($impuesto->porcentaje) * $tempventa->precio)/100;  
                    
                    $total = (($cantidad* $tempventa->precio) - $descuento - $impuest);
                    $subtotal = (($cantidad* $tempventa->precio) - $descuento);
                    //Tempventa::where('id', '=',$id)->update(['cantidad'=>$cantidad]);
                    $tempventa->update(['cantidad'=>$cantidad, 'total'=>$total, 'subtotal'=>$subtotal]);
                    return response()->json(['success' => true, 'message' => 'ok.']);
                }else
                {
                    return response()->json(['error' => true, 'message' => 'La cantidad es mayor a la cantidad en stock.']);
                } 
            }else
            {
                $id = Tempventa::create($arreglo)->id;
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

    public function listTableResumen()
    {
        /*****
            select `I`.`nombre` as `titulo`, `T`.`impuesto_id`, ROUND((T.precio * I.porcentaje)/100) as total_impuesto, ROUND(T.precio * I.porcentaje) as total_x,
            precio, subtotal, ROUND(I.porcentaje) from `tempventas` as `T` inner join `impuestos` as `I` on `I`.`id` = `T`.`impuesto_id` where `T`.`app_id` = 1 
            and `T`.`codigo` = 'u86KAUyce1'
        *******/
       if(!empty(Request::get('semilla')))
        {
            $codigo = Request::get('semilla');
            //$codigo = 'u86KAUyce1';
            $total = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('total');
            $subtotal = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('subtotal');
            $total_descuento = \DB::table('tempventas AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', $codigo)
                        ->selectRaw('(T.precio * T.descuento)/100 as total_descuento')
                            ->get('total_descuento');
            
            $total_impuesto = \DB::table('tempventas AS T')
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

    public function listTableInforme()
    {
        $from_date = Request::get('from_date');
        $to_date = Request::get('to_date');
        if(!empty($from_date) && !empty($to_date))
         {
            $ventas = Venta::where('app_id', \Auth::User()->app_id)->whereBetween('fecha', [$from_date, $to_date])->get(); 
         }else
         {
            $ventas = Venta::where('app_id', \Auth::User()->app_id)->get();
         }  
        $arreglo =array();
        $sumatotal = 0;
        foreach($ventas as $dato)
        {
           // $bodega = Bodega::find($dato->bodega_id);
           $sumatotal += $dato->total;
            $cliente = Cliente::find($dato->cliente_id);
            $resumen = $this->resumen($dato->id);
            $user = User::find($dato->user_id);
            array_push($arreglo, array('id' => $dato->id, 
                                            'cliente'=> $cliente->dato->apellido.' '.$cliente->dato->nombre,
                                                'codigo'=>$dato->codigo, 
                                                    'total'=> Functions::moneda($dato->total), 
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
            'cliente'=> '',
                'codigo'=>'', 
                    'total'=> Functions::moneda($ventas->sum('total')), 
                        'sumatotal'=> '',
                            'responsable' => '', 
                                'producto'=>'', 
                                    'status' => '',
                                        'anulada' => '',
                                            'cantidad' => '',
                                                'impuesto' => Functions::moneda($ventas->sum('impuesto')),
                                                    'descuento' => Functions::moneda($ventas->sum('descuento')),
                                                        'subtotal' => Functions::moneda($ventas->sum('subtotal')),
                                                            'fecha'=>'TOTAL'));
        return datatables()->of($arreglo)->make(true);
    }

    public function listTable()
    {
        $from_date = Request::get('from_date');
        $to_date = Request::get('to_date');
        if(!empty($from_date) && !empty($to_date))
         {
            $ventas = Venta::where('app_id', \Auth::User()->app_id)->whereBetween('fecha', [$from_date, $to_date])->get(); 
         }else
         {
            $ventas = Venta::where('app_id', \Auth::User()->app_id)->get();
         }  
        $arreglo =array();
        $sumatotal = 0;
        $sumaabono = 0;
        foreach($ventas as $dato)
        {
           // $bodega = Bodega::find($dato->bodega_id);
            $sumatotal += $dato->total;
            $cliente = Cliente::find($dato->cliente_id);
            $resumen = $this->resumen($dato->id);
            $user = User::find($dato->user_id);
            /**
             * deuda
             */
            $vpago = Vpago::where('app_id', \Auth::User()->app_id)->where('venta_id', $dato->id)->get();
            foreach($vpago as $item)
            {
                $sumaabono += $item->monto;
            }
            $resumenVpago = Vpago::resumen($dato->id);
            array_push($arreglo, array('id' => $dato->id, 
            'porce_deuda'=>$resumenVpago['porce_deuda'],
                'porce_abonado'=>$resumenVpago['porce_abonado'],
                    'sumaabono'=> Functions::moneda($sumaabono),
                        'sumaabonoporce'=> round(($sumaabono)*100/$sumatotal),
                            'sumapendiente'=> Functions::moneda(($sumatotal-$sumaabono)),
                                'sumapendienteporce'=> round((($sumatotal-$sumaabono))*100/$sumatotal),
                                            'cliente'=> $cliente->dato->apellido.' '.$cliente->dato->nombre,
                                                'codigo'=>$dato->codigo, 
                                                    'total'=> Functions::moneda($dato->total), 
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

    public function listTableTemp()
    {
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $ventas = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        
        $arreglo =array();
        foreach($ventas as $dato)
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

    /*public function impuestoSelect2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('impuestos AS I')
                    ->where('I.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('I.app_id', $app_id)
                            ->join('tipoimpuestos AS T', 'T.id', '=', 'I.tipoimpuesto_id')                               
                                ->select(\DB::raw('CONCAT(I.nombre, " (", I.porcentaje, " % )") AS text'), 'I.id')
                                    ->orderBy('I.nombre')
                                        ->skip($offset)
                                            ->take($resultCount)
                                                ->get();
        $count = Count(\DB::table('impuestos AS I')
                    ->where('I.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('I.app_id', $app_id)
                            ->join('tipoimpuestos AS T', 'T.id', '=', 'I.tipoimpuesto_id')                               
                                ->select(\DB::raw('CONCAT(I.nombre, " (", I.porcentaje, " % )") AS text'), 'I.id')
                                    ->orderBy('I.nombre')
                                        ->skip($offset)
                                            ->take($resultCount)
                                                ->get());
        
        $endCount = $offset + $resultCount;
        $morePages = $count > $endCount;

        $results = array(
                "results" => $breeds,
                "pagination" => array(
                    "more" => $morePages
                )
        );

        return response()->json($results);
    }*/

    public function updatePrecio()
    {
        $valor =   Functions::decimalDB(Request::get('valor'));
        if($valor==0)
        {
            return response()->json(['error' => true, 'message' => 'Por favor, verificar los montos de factura no puede estar en cero, gracias.']);
        }
        $id = (int) Request::get('id');
        $tempventa = Tempventa::find($id);
        
        $impuesto = Impuesto::find($tempventa->impuesto_id);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($tempventa->descuento * $valor)/100;        
        $impuest = (round($impuesto->porcentaje) * $valor)/100;                        

        $total = (($tempventa->cantidad * $valor) - $descuento + $impuest);
        $subtotal = (($tempventa->cantidad* $valor) - $descuento);
        $tempventa->update(['precio'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateDescuento()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        $tempventa = Tempventa::find($id);

        $impuesto = Impuesto::find($tempventa->impuesto_id);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($valor * $tempventa->precio)/100;
        $impuest = (round($impuesto->porcentaje) * $tempventa->precio)/100;          

        $total = (($tempventa->cantidad * $tempventa->precio) - $descuento + $impuest);  
        $subtotal = (($tempventa->cantidad* $tempventa->precio) - $descuento);
        $tempventa->update(['descuento'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateDetalle()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        Tempventa::where('id', '=',$id)->update(['descripcion'=>$valor]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateImpuesto()
    {
        $valor =   Request::get('valor');
        $id = (int) Request::get('id');
        $tempventa = Tempventa::find($id);

        $impuesto = Impuesto::find($valor);
        $porcentaj = (int) $impuesto->porcentaje;
        $descuento = ($tempventa->descuento * $tempventa->precio)/100;
        $impuest = (round($impuesto->porcentaje) * $tempventa->precio)/100;  
         
        $total = (($tempventa->cantidad * $tempventa->precio) - $descuento + $impuest);  
        $subtotal = (($tempventa->cantidad* $tempventa->precio) - $descuento);
        $tempventa->update(['impuesto_id'=>$valor, 'total'=>$total, 'subtotal'=>$subtotal]);
        return response()->json(['success' => true, 'message' => 'ok.']);
    }

    public function updateCant()
    {
        $cantidad = Request::get('cantidad');
        $id = (int) Request::get('id');
        $producto_id = Request::get('producto_id');
        $bodega_id = Request::get('bodega_id');
        $tempventa = Tempventa::find($id);
        $app_id = \Auth::User()->app_id;

        $stock = \DB::table('producto_bodega')->where('producto_id', '=', $producto_id)->where('app_id', $app_id)->where('bodega_id', $bodega_id)->get(); 
        if($stock->first() <> null) //verifica si esta creado en el stock de no estar  quedaria en cero 
        {
            $cant = $stock->first()->cantidad;
           
            if($cant >= $cantidad)//vericar esta logica
            {
                $impuesto = Impuesto::find($tempventa->impuesto_id);
                $porcentaj = (int) $impuesto->porcentaje;
                $descuento = ($tempventa->descuento * $tempventa->precio)/100;
                $impuest = (round($impuesto->porcentaje) * $tempventa->precio)/100;  
                
                $total = (($cantidad* $tempventa->precio) - $descuento - $impuest);
                $subtotal = (($cantidad* $tempventa->precio) - $descuento);
                //Tempventa::where('id', '=',$id)->update(['cantidad'=>$cantidad]);
                $tempventa->update(['cantidad'=>$cantidad, 'total'=>$total, 'subtotal'=>$subtotal]);
                //return response()->json(['error' => true, 'message' => 'La '.$cant.' > '.$cantidad.' cantidad es mayor a la cantidad en stock.']);
                return response()->json(['success' => true, 'message' => 'ok.']);
            }else
            {
                return response()->json(['error' => true, 'message' => 'La cantidad ('.$cant.') es mayor a la cantidad en stock ('.$cantidad.').']);
            }   
        }else{
            return response()->json(['error' => true, 'message' => 'No hay disponibilidad en stock.']);
        } 
    }

    public function destroyTemp($id)
    {
        $dato = Tempventa::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }

    public function validarTemp()
    {
        $app_id = \Auth::User()->app_id;
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $ventas = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        if(!empty($ventas->count()))
        {
            return response()->json(['success' => true, 'bodega_id'=>$ventas->first()->bodega_id, 'message' => 'Eliminando datos temporales.']);
        }
    }

    public function destroyTempAll($codigo)
    {
        $dato = Tempventa::where('codigo', $codigo);
        $delete = $dato->delete();
        return response()->json($delete);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function resumen_temp()
    {       
        $data = Tempventa::resumen(2);   
        dd($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function resumen($id)
    {    
        return Venta::resumen($id);    
        /*
            $codigo = $semilla;
            //$codigo = 'u86KAUyce1';
            $total = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('total');
            $cantidad = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('cantidad');
            $subtotal = Tempventa::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('subtotal');
            $total_descuento = \DB::table('tempventas AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', $codigo)
                        ->selectRaw('(T.precio * T.descuento)/100 as total_descuento')
                            ->get('total_descuento');
            
            $total_impuesto = \DB::table('tempventas AS T')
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
                    $impuestos += $impuesto->total_impuesto;
                }
            }

            $descuento=0;
            foreach($total_descuento as $item){$descuento += $item->total_descuento;}

            //array_push($arreglo, ['decuento' => $descuento, 'subtotal' => $subtotal, 'total' => $total, 'impuesto' => $impuestos]);
            $arreglo = ['cantidad'=>$cantidad, 'descuento' => $descuento, 'subtotal' => $subtotal, 'total' => $total, 'impuesto' => $impuestos];
            return $arreglo;
        */
    }

    public function store()
    {
        $request = Request::all();
        $bandera = false;
        $app_id  = \Auth::User()->app_id;
        $user_id =\Auth::User()->id;
        $semilla = $request['semilla'];
        $rules = [
            'cliente_id'   => 'required',
            'bodega'       => 'required',
            'medio'        => 'required',
            'plazo'        => 'required',
            //'buscar' => [new VentaItem($semilla)],
        ];
        
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $data = Tempventa::where('codigo', $semilla);
            if($data->count()<1)
            {
                return response()->json(['error' => true, 'message' => 'Por favor, debe seleccionar al menos un ítem para realizar la venta, gracias.']);
            }
            $totales = Tempventa::resumen($semilla);  //$this->resumen($semilla);
            if($totales['total']==0)
            {
                return response()->json(['error' => true, 'message' => 'Por favor, verificar campos el total de factura no puede estar en cero, gracias.']);
            }
            $arry_venta['app_id']       =  $app_id;
            $arry_venta['user_id']      =  $user_id;
            $arry_venta['codigo']       =  $request['codigo'];
            $arry_venta['cliente_id']   =  $request['cliente_id'];
            $arry_venta['tipoventa_id'] =  1;
            $arry_venta['tipoplazo_id'] =  $request['plazo'];
            $arry_venta['tipopago_id']  =  $request['medio'];

            $arry_venta['impuesto']     =  $totales['impuesto'];        
            $arry_venta['descuento']    =  $totales['descuento'];
            $arry_venta['subtotal']     =  $totales['subtotal'];
            $arry_venta['cantidad']     =  $totales['cantidad'];
            $arry_venta['total']        =  $totales['total'];

            $tipoplazo = Tipoplazo::find($request['plazo']);
            if($tipoplazo->code <> 1)
            {
                $arry_venta['status'] =  0; //1:pago, 0:pendiente
            }else
            {
                $arry_venta['status'] =  1; //1:pago, 0:pendiente
            } 
            if(empty($request['fecha']))
            {
                
                $arry_venta['fecha']  =   date("y-m-d");
            }else
            {
                $arry_venta['fecha']  =   $request['fecha'];
            }        
           
            $arry_venta['vencimiento']  =   $request['vencimiento'];
            $arry_venta['descripcion']  =   $request['descripcion'];       
           
            $id = Venta::create($arry_venta)->id;//dd($id);
            $tempventa = Tempventa::where('codigo', $semilla)->get();
            if($tempventa->count()>0)
            {
                $totales = $this->resumen($semilla);
                //dd($totales->descuento);
                $venta = Venta::find($id);
                foreach($tempventa AS $item)
                {
                    $stock = \DB::table('producto_bodega')->where('producto_id', '=', $item->producto_id)->where('app_id', $app_id)->where('bodega_id', '=', $item->bodega_id);
                    $get_cant = $stock->first()->cantidad;//cantidad en stock

                    if($get_cant >= $item->cantidad) // VALIDA QUE HAY DISPONIBLE EN STOCK
                    {
                            $venta->producto()->attach($item->producto_id, [
                                'app_id'      => $item->app_id,
                                'producto_id' => $item->producto_id,
                                'bodega_id'   => $item->bodega_id,
                                'user_id'     => $user_id,
                                'venta_id'    => $id,
                                'impuesto_id' => $item->impuesto_id,
                                'descuento'   => $item->descuento,
                                'descripcion' => $item->descripcion,
                                'cantidad'    => $item->cantidad,
                                'precio'      => $item->precio,
                                'subtotal'    => $item->subtotal,
                                'total'       => $item->total,                                
                            ]);
                            $set_cant = $get_cant - $item->cantidad;
                            $stock->update(['cantidad'=>$set_cant]);     //resto cantidad de stop
                        
                    }//colocar una logica cuando se producca esta excesion de producto en stock 0
                }
                    
                /** REGISTRAR SALIDA */               
                $row_salida = [];
                $row_salida['movimiento_id'] = 2;//ventas
                $row_salida['user_id'] = $user_id;
                $row_salida['app_id'] = $app_id;
                $row_salida['descripcion'] = 'Venta realizada ';
                $salida_id = Salida::create($row_salida)->id;
                if($salida_id)
                {
                    $venta->salida()->attach($salida_id);
                    Tempventa::where('codigo', $semilla)->delete();
                    return response()->json(['success' => true, 'message' => 'Guardado correctamente.', 'id'=>$id]);
                }               
                
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function anular($id)
    {
        $app_id  = \Auth::User()->app_id;
        $dato = Venta::find($id);
        $dato->anulada = 1;
        if($dato->save())
        {
            $dato = Venta::find($id);
            foreach($dato->producto AS $item)//detalle de compra
            {
                //stock en bodega
                $stock = \DB::table('producto_bodega')->where('producto_id', $item->pivot->producto_id)->where('app_id', $app_id)->where('bodega_id', $item->pivot->bodega_id);
                $cant_stock = $stock->first()->cantidad;//cantidad en stock
                $set_cant = abs($item->pivot->cantidad + $cant_stock);
                $stock->update(['cantidad'=>$set_cant]); //SUMO cantidad de stop
            }
            return response()->json($dato);
        }
    }

    public function destroy($id)
    {
        //
    }
}
