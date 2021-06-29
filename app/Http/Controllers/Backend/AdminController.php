<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Producto;
use App\Models\Backend\Compra;
use App\Models\Backend\Venta;
use App\Models\Backend\App;
use App\Models\Backend\Tipoimpuesto;
use App\Models\Backend\Impuesto;
use App\Models\Backend\Categoria;
use App\Models\Backend\Bodega;
use App\Models\Backend\Moneda;
use App\Models\Backend\Documento;
use App\Models\Backend\Tipoventa;
use App\Models\Backend\Tipocompra;
use App\Models\Backend\Magnitude;
use App\Models\Backend\Marca;
use App\Models\Backend\Responsabilidad;
use App\Models\Backend\Persona;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Tipoplazo;
use App\User;
use App\Models\Empresa;
use App\Lib\Functions;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.view.login');
    }

    public function storeNewApp()
    {
        $request = Request::all();
        $rules = 
        [
            'name'   => 'required',
            'email' => 'required|min:4|max:40|email|unique:users',
            'namecompany' => 'required'
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
             return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $code = rand(0,100000);
            //$email = Functions::sendMessageEmail($request['name'], 'NEWEQWE12', $request['email']);
            if($email=true)
            {
                /**registrar app***/
                $app = new App();
                $app->codigo = rand(1000, 99999);
                $app->nombre = 'Invitado - '.$request['name'];
                $app->descripcion = 'Cuenta creada desde la web en tipo prueba.';
                $app->sms = $code;
                $app->status = true;
                $app->fechafin = Functions::getSumarDia();
                $user = new User();
                if($app->save())
                {
                    $user->name = $request['email'];
                    $user->email = $request['email'];
                    $user->password = \Hash::make('prueba');
                    $user->app_id   = $app->id;
                    if($user->save())
                    {
                        /**tipo de impuesto**/
                        $tipoimpuesto = new Tipoimpuesto();
                        $tipoimpuesto->app_id = $app->id;
                        $tipoimpuesto->nombre = 'IVA';
                        $tipoimpuesto->descripcion = '.....';
                        if($tipoimpuesto->save())
                        {
                            /** impuestos**/
                            $impuesto = new Impuesto();
                            $impuesto->app_id = $app->id;
                            $impuesto->tipoimpuesto_id = $tipoimpuesto->id;
                            $impuesto->nombre = 'IVA';
                            $impuesto->porcentaje = 19.00;
                            $impuesto->descripcion = ".........";
                            $impuesto->save();
                        }

                        $tipoimpuesto = new Tipoimpuesto();
                        $tipoimpuesto->app_id = $app->id;
                        $tipoimpuesto->nombre = 'OTROS';
                        $tipoimpuesto->descripcion = '.....';                        
                        if($tipoimpuesto->save())
                        {
                            /** impuestos**/
                            $impuesto = new Impuesto();
                            $impuesto->app_id = $app->id;
                            $impuesto->tipoimpuesto_id = $tipoimpuesto->id;
                            $impuesto->nombre = 'OTROS';
                            $impuesto->porcentaje = 0.00;
                            $impuesto->descripcion = ".........";
                            $impuesto->save();
                        }
                        /**CATEGORIA **/
                        $categoria = new Categoria();
                        $categoria->modulo_id = 2;
                        //$categoria->archovo_id = '';
                        $categoria->app_id = $app->id;
                        $categoria->nombre = 'computación';
                        $categoria->descripcion = '......';
                        $categoria->save();

                        $categoria = new Categoria();
                        $categoria->modulo_id = 2;
                        //$categoria->archovo_id = '';
                        $categoria->app_id = $app->id;
                        $categoria->nombre = 'Hogar';
                        $categoria->descripcion = '......';
                        $categoria->save();

                        /**BODEGA **/
                        $bodega = new Bodega();
                        $bodega->app_id = $app->id;
                        $bodega->nombre = 'PRINCIPAL';
                        $bodega->codigo = rand(1000, 99999);
                        $bodega->descripcion = 'Bodega principal donde son almacenados los productos por primera vez cuando no se especifica una bodega.';
                        if($bodega->save())
                        {
                            /**MONEDA **/
                            $moneda = new Moneda();
                            $moneda->app_id = $app->id;
                            $moneda->nombre = 'United States Dollar';
                            $moneda->abreviacion = 'USD';
                            $moneda->icono = '$';
                            $moneda->descripcion = '....';
                            $moneda->save();

                            $moneda = new Moneda();
                            $moneda->app_id = $app->id;
                            $moneda->nombre = 'Pesos colombianos';
                            $moneda->abreviacion = 'COP';
                            $moneda->icono = '$';
                            $moneda->descripcion = '....';
                            $moneda->save();

                            $tipoventa = new Tipoventa();
                            $tipoventa->app_id = $app->id;
                            $tipoventa->nombre = 'web';
                            $tipoventa->descripcion = '.....';
                            if($tipoventa->save())
                            {
                                /** tipo de compra **/
                                $tipocompra = new Tipocompra();
                                $tipocompra->app_id = $app->id;
                                $tipocompra->nombre = 'web';
                                $tipocompra->descripcion = '.....';
                                if($tipocompra->save())
                                {
                                    /** Documentos **/
                                    $documento = new Documento();
                                    $documento->app_id = $app->id;
                                    $documento->nombre = 'Cédula de Ciudadanía';
                                    $documento->abreviacion = 'CC';
                                    $documento->save();

                                    $documento = new Documento();
                                    $documento->app_id = $app->id;
                                    $documento->nombre = 'Cédula de Extranjería';
                                    $documento->abreviacion = 'CE';
                                    $documento->save();


                                    $documento = new Documento();
                                    $documento->app_id = $app->id;
                                    $documento->nombre = 'Tarjeta de Identidad';
                                    $documento->abreviacion = 'TI';
                                    $documento->save();

                                    $documento = new Documento();
                                    $documento->app_id = $app->id;
                                    $documento->nombre = 'NIT';
                                    $documento->abreviacion = 'NIT';
                                    $documento->save();

                                    $documento = new Documento();
                                    $documento->app_id = $app->id;
                                    $documento->nombre = 'Pasaporte';
                                    $documento->abreviacion = 'PP';
                                    $documento->save();

                                    /** Magnitude **/
                                    $magnitude = new Magnitude();
                                    $magnitude->app_id = $app->id;
                                    $magnitude->nombre = 'Masa';
                                    $magnitude->descripcion = '.....';
                                    $magnitude->save();

                                    $magnitude = new Magnitude();
                                    $magnitude->app_id = $app->id;
                                    $magnitude->nombre = 'Volumen';
                                    $magnitude->descripcion = '.....';
                                    $magnitude->save();

                                    $magnitude = new Magnitude();
                                    $magnitude->app_id = $app->id;
                                    $magnitude->nombre = 'Longitud';
                                    $magnitude->descripcion = '.....';
                                    $magnitude->save();

                                    /*** marcas **/
                                    $marca = new Marca();
                                    $marca->app_id = $app->id;
                                    $marca->nombre = 'HP';
                                    $marca->descripcion = '....';
                                    $marca->save();

                                    $marca = new Marca();
                                    $marca->app_id = $app->id;
                                    $marca->nombre = 'LG';
                                    $marca->descripcion = '....';
                                    $marca->save();

                                    /** personas **/
                                    $persona = new Persona();
                                    $persona->app_id = $app->id;
                                    $persona->nombre = 'Persona jurídica';
                                    $persona->descripcion = '....';
                                    $persona->save();

                                    $persona = new Persona();
                                    $persona->app_id = $app->id;
                                    $persona->nombre = 'Persona natural';
                                    $persona->descripcion = '....';
                                    $persona->save();

                                    $persona = new Persona();
                                    $persona->app_id = $app->id;
                                    $persona->nombre = 'Otro tipo de obligado';
                                    $persona->descripcion = '....';
                                    $persona->save();

                                    /** responsabilidades **/
                                    $responsabilidad = new Responsabilidad();
                                    $responsabilidad->app_id = $app->id;
                                    $responsabilidad->nombre = 'Responsable del IVA';
                                    $responsabilidad->descripcion = '....';
                                    $responsabilidad->save();

                                    $responsabilidad = new Responsabilidad();
                                    $responsabilidad->app_id = $app->id;
                                    $responsabilidad->nombre = 'No responsable del IVA';
                                    $responsabilidad->descripcion = '....';
                                    $responsabilidad->save();

                                    $responsabilidad = new Responsabilidad();
                                    $responsabilidad->app_id = $app->id;
                                    $responsabilidad->nombre = 'Régimen simple de tributación';
                                    $responsabilidad->descripcion = '....';
                                    $responsabilidad->save();

                                    $responsabilidad = new Responsabilidad();
                                    $responsabilidad->app_id = $app->id;
                                    $responsabilidad->nombre = 'No responsable del consumo';
                                    $responsabilidad->descripcion = '....';
                                    $responsabilidad->save();

                                    $responsabilidad = new Responsabilidad();
                                    $responsabilidad->app_id = $app->id;
                                    $responsabilidad->nombre = 'Régimen especial';
                                    $responsabilidad->descripcion = '....';
                                    $responsabilidad->save();

                                    /** tipo pago **/
                                    $tipopago = new Tipopago();
                                    $tipopago->app_id = $app->id;
                                    $tipopago->nombre = 'Efectivo';
                                    $tipopago->descripcion = '....';
                                    $tipopago->save();

                                    $tipopago = new Tipopago();
                                    $tipopago->app_id = $app->id;
                                    $tipopago->nombre = 'Tarjeta Bancaria';
                                    $tipopago->descripcion = '....';
                                    $tipopago->save();

                                    $tipopago = new Tipopago();
                                    $tipopago->app_id = $app->id;
                                    $tipopago->nombre = 'Transferencia Bancaria';
                                    $tipopago->descripcion = '....';
                                    $tipopago->save();

                                    $tipopago = new Tipopago();
                                    $tipopago->app_id = $app->id;
                                    $tipopago->nombre = 'Domiciliación Bancaria';
                                    $tipopago->descripcion = '....';
                                    $tipopago->save();

                                    /** tipo de plazo **/
                                    $tipoplazo = new Tipoplazo();
                                    $tipoplazo->app_id = $app->id;
                                    $tipoplazo->code = 1;
                                    $tipoplazo->nombre = 'De contado';
                                    $tipoplazo->descripcion = '....';
                                    $tipoplazo->save();

                                    $tipoplazo = new Tipoplazo();
                                    $tipoplazo->app_id = $app->id;
                                    $tipoplazo->code = 2;
                                    $tipoplazo->nombre = '8 dias';
                                    $tipoplazo->descripcion = '....';
                                    $tipoplazo->save();

                                    $tipoplazo = new Tipoplazo();
                                    $tipoplazo->app_id = $app->id;
                                    $tipoplazo->code = 3;
                                    $tipoplazo->nombre = '15 dias';
                                    $tipoplazo->descripcion = '....';
                                    $tipoplazo->save();

                                    $tipoplazo = new Tipoplazo();
                                    $tipoplazo->app_id = $app->id;
                                    $tipoplazo->code = 4;
                                    $tipoplazo->nombre = '60 dias';
                                    $tipoplazo->descripcion = '....';
                                    $tipoplazo->save();

                                    $tipoplazo = new Tipoplazo();
                                    $tipoplazo->app_id = $app->id;
                                    $tipoplazo->code = 5;
                                    $tipoplazo->nombre = 'Vencimiento manual';
                                    $tipoplazo->descripcion = '....';
                                    $tipoplazo->save();

                                }
                            }

                        }

                    }
                }
                return response()->json(['success' => true, 'message' => trans('message_success'), 'app_id'=>$app->id, 'user_id'=>$user->id]);
            }else
            {
                return response()->json(['error' => true, 'message' => 'Email no se pudo enviar']);
            }
            
        }
    }

    public function fechaBox($fecha=null)
    {
        $app_id = \Auth::User()->app_id; 
        if(is_null($fecha))
        {
            $fecha = date('Y-d-m');
        }else
        {
            $fecha  = $fecha;
        }
        $totalCompraDate = Compra::totalCompraDate($app_id, $fecha);
        $totalVentaDate = Venta::totalVentaDate($app_id, $fecha);
        $ganancia = $totalVentaDate->first()->total - $totalCompraDate->first()->total;
        return response()->json(['compraTotal'=>Functions::moneda($totalCompraDate->first()->total), 
                                    'ventaTotal'=>Functions::moneda($totalVentaDate->first()->total),
                                    'dividendo'=>Functions::moneda($ganancia)
                                    ]);
    }

    public function inicio($anio=null)
    {
        $app_id = \Auth::User()->app_id; 
        $fecha = date('Y-d-m');
        if(is_null($anio))
        {
            $anio  = date('Y');
        }else
        {
            $anio  = $anio;
        }
        $ventas =[];
        $ventas_count =[];
        $ventas_porce =[];

        $compras =[];
        $compras_count =[];
        $compras_porce =[];

        $stock_total = Producto::stockTotal($app_id);
        $total_precio_venta = Producto::totalPrecioVenta($app_id);
        $total_precio_compra = Producto::totalPrecioCompra($app_id);
        $result_compra = Compra::totalCompra($app_id, $anio);
        $totalCompraHoy = Compra::totalCompraHoy($app_id);
        $result_venta = Venta::totalVenta($app_id, $anio);
        $totalVentaHoy = Venta::totalVentaHoy($app_id);
        $ventadata = Venta::where('app_id', $app_id)->latest()->take(7)->get();
        $compradata = Compra::where('app_id', $app_id)->latest()->take(7)->get();
        $productodata = Producto::where('app_id', $app_id)->latest()->take(4)->get();
        $ganancia = $result_venta->first()->total - $result_compra->first()->total;
        $ganancia_hoy = $totalVentaHoy->first()->total - $totalCompraHoy->first()->total;
        $total_operaciones= $result_compra->first()->cantidad + $result_venta->first()->cantidad;
        $color1='success';
        $color2='success';
        if($ganancia_hoy<0)
        {
            $color1 = 'danger';
        }

        if($ganancia<0)
        {
            $color2 = 'danger';
        }
        
        for($i=1; $i<13; $i++)
        {
            $venta = Venta::select(\DB::raw("SUM(total) as suma"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->whereYear('fecha', '=', $anio)
                            ->orderBy("fecha")
                                ->groupBy(\DB::raw("month(fecha)")) 
                                    ->groupBy(\DB::raw("year(fecha)"))
                                        ->get();
            $venta_count = Venta::select(\DB::raw("COUNT(*) as count"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->whereYear('fecha', '=', $anio)
                            ->orderBy("fecha")
                                ->groupBy(\DB::raw("month(fecha)")) 
                                    ->groupBy(\DB::raw("year(fecha)"))
                                        ->get();
            $compra = Compra::select(\DB::raw("SUM(total) as suma"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->whereYear('fecha', '=', $anio)
                            ->orderBy("fecha")
                                ->groupBy(\DB::raw("month(fecha)")) 
                                    ->groupBy(\DB::raw("year(fecha)"))
                                        ->get();
            $compra_count = Compra::select(\DB::raw("COUNT(*) as count"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->whereYear('fecha', '=', $anio)
                            ->orderBy("fecha")
                                ->groupBy(\DB::raw("month(fecha)")) 
                                    ->groupBy(\DB::raw("year(fecha)"))
                                        ->get();
            //VENTAS                      
            if($venta->count()>0)
            {
                array_push($ventas, array('suma' => $venta->first()->suma));
                array_push($ventas_porce, array('porce' => (($venta->first()->suma * 100)/$total_precio_venta) ));
            }else
            {
                array_push($ventas, array('suma' => 0));
                array_push($ventas_porce, array('porce' => 0));
            }

            if($venta_count->count()>0)
            {
                array_push($ventas_count, array('count' => $venta_count->first()->count));
            }else
            {
                array_push($ventas_count, array('count' => 0));
            }

            //COMPRAS            
            if($compra->count()>0)
            {
                array_push($compras, array('suma' => $compra->first()->suma));
                array_push($compras_porce, array('porce' => 0));
                //array_push($compras_porce, array('porce' => (($compra->first()->suma * 100)/$total_precio_compra) ));
            }else
            {
                array_push($compras, array('suma' => 0));
                array_push($compras_porce, array('porce' => 0));
            }

            if($compra_count->count()>0)
            {
                array_push($compras_count, array('count' => $compra_count->first()->count));
            }else
            {
                array_push($compras_count, array('count' => 0));
            }
        }
        
        $ventas = array_column($ventas, 'suma');
        $ventas_count = array_column($ventas_count, 'count');
        $ventas_porce = array_column($ventas_porce, 'porce');
      
        $compras = array_column($compras, 'suma');
        $compras_count = array_column($compras_count, 'count');
        $compras_porce = array_column($compras_porce, 'porce');

        
        return view('backend.index', 
        [
            'ganancia'=> Functions::moneda($ganancia),
                'total_compra'=>Functions::moneda($result_compra->first()->total), 
                    'cantidad_compra'=>$result_compra->first()->cantidad, 
                        'total_venta'=>Functions::moneda($result_venta->first()->total), 
                            'cantidad_venta'=>$result_venta->first()->cantidad, 
                                'stock_total'=>$stock_total, 'total_precio_venta'=>Functions::moneda($total_precio_venta), 
                                    'total_precio_compra'=>Functions::moneda($total_precio_compra),
                                        'total_operaciones'=>$total_operaciones,
                                            'ventas'=>json_encode($ventas,JSON_NUMERIC_CHECK),
                                                'compras'=>json_encode($compras,JSON_NUMERIC_CHECK),
                                                    'ventas_count'=>json_encode($ventas_count,JSON_NUMERIC_CHECK),
                                                        'compras_count'=>json_encode($compras_count,JSON_NUMERIC_CHECK),
                                                            'ventas_porce'=>json_encode($ventas_porce,JSON_NUMERIC_CHECK),
                                                                'compras_porce'=>json_encode($compras_porce,JSON_NUMERIC_CHECK),
                                                                    'ventadata'=>$ventadata,
                                                                        'compradata'=>$compradata,
                                                                            'productodata'=>$productodata,
                                                                                'totalCantCompraHoy'=>$totalCompraHoy->first()->cantidad,
                                                                                    'totalMontoCompraHoy'=>Functions::moneda($totalCompraHoy->first()->total),
                                                                                        'totalCantVentaHoy'=>$totalVentaHoy->first()->cantidad,
                                                                                            'totalMontoVentaHoy'=>Functions::moneda($totalVentaHoy->first()->total),
                                                                                                'ganancia_hoy'=>Functions::moneda($ganancia_hoy),
                                                                                                    'color1'=>$color1,
                                                                                                        'color2'=>$color2,
                                                                                                            'anio'=>$anio
                                                ]);
    }

    public function pageLicencia()
    {
        if(Request::ajax())
        {
            return view('backend.view.licencia');
        }else
        {
            return $this->inicio();
            /*session()->flash('messageError', '');
            //return redirect()->to('/');
            return Redirect::intended('/index');*/
        }
    }

    /*public function inicio()
    {
        $app_id = \Auth::User()->app_id; 
        $fecha = date('Y-d-m');
        $anio  = date('Y');
        $ventas =[];
        $ventas_count =[];
        $ventas_porce =[];

        $compras =[];
        $compras_count =[];
        $compras_porce =[];

        $stock_total = Producto::stockTotal($app_id);
        $total_precio_venta = Producto::totalPrecioVenta($app_id);
        $total_precio_compra = Producto::totalPrecioCompra($app_id);
        $result_compra = Compra::totalCompra($app_id);
        $totalCompraHoy = Compra::totalCompraHoy($app_id);
        $result_venta = Venta::totalVenta($app_id);
        $totalVentaHoy = Venta::totalVentaHoy($app_id);
        $ventadata = Venta::where('app_id', $app_id)->latest()->take(6)->get();
        $compradata = Compra::where('app_id', $app_id)->latest()->take(6)->get();
        $productodata = Producto::where('app_id', $app_id)->latest()->take(4)->get();
        $ganancia = $result_venta->first()->total - $result_compra->first()->total;
        $ganancia_hoy = $totalVentaHoy->first()->total - $totalCompraHoy->first()->total;
        $total_operaciones= $result_compra->first()->cantidad + $result_venta->first()->cantidad;
        $color1='success';
        $color2='success';
        if($ganancia_hoy<0)
        {
            $color1 = 'danger';
        }

        if($ganancia<0)
        {
            $color2 = 'danger';
        }
        
        for($i=1; $i<13; $i++)
        {
            $venta = Venta::select(\DB::raw("SUM(total) as suma"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->orderBy("fecha")
                            ->groupBy(\DB::raw("month(fecha)")) 
                                ->groupBy(\DB::raw("year(".$fecha.")"))
                                    ->get();
            $venta_count = Venta::select(\DB::raw("COUNT(*) as count"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->orderBy("fecha")
                            ->groupBy(\DB::raw("month(fecha)")) 
                                ->groupBy(\DB::raw("year(".$fecha.")"))
                                    ->get();
            $compra = Compra::select(\DB::raw("SUM(total) as suma"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->orderBy("fecha")
                            ->groupBy(\DB::raw("month(fecha)")) 
                                ->groupBy(\DB::raw("year(".$fecha.")"))
                                    ->get();
            $compra_count = Compra::select(\DB::raw("COUNT(*) as count"))
                ->where('app_id', $app_id)
                    ->whereMonth('fecha', '=', $i)
                        ->orderBy("fecha")
                            ->groupBy(\DB::raw("month(fecha)")) 
                                ->groupBy(\DB::raw("year(".$fecha.")"))
                                    ->get();
            //VENTAS                      
            if($venta->count()>0)
            {
                array_push($ventas, array('suma' => $venta->first()->suma));
                array_push($ventas_porce, array('porce' => (($venta->first()->suma * 100)/$total_precio_venta) ));
            }else
            {
                array_push($ventas, array('suma' => 0));
                array_push($ventas_porce, array('porce' => 0));
            }

            if($venta_count->count()>0)
            {
                array_push($ventas_count, array('count' => $venta_count->first()->count));
            }else
            {
                array_push($ventas_count, array('count' => 0));
            }

            //COMPRAS            
            if($compra->count()>0)
            {
                array_push($compras, array('suma' => $compra->first()->suma));
                array_push($compras_porce, array('porce' => 0));
                //array_push($compras_porce, array('porce' => (($compra->first()->suma * 100)/$total_precio_compra) ));
            }else
            {
                array_push($compras, array('suma' => 0));
                array_push($compras_porce, array('porce' => 0));
            }

            if($compra_count->count()>0)
            {
                array_push($compras_count, array('count' => $compra_count->first()->count));
            }else
            {
                array_push($compras_count, array('count' => 0));
            }
        }
        
        $ventas = array_column($ventas, 'suma');
        $ventas_count = array_column($ventas_count, 'count');
        $ventas_porce = array_column($ventas_porce, 'porce');
      
        $compras = array_column($compras, 'suma');
        $compras_count = array_column($compras_count, 'count');
        $compras_porce = array_column($compras_porce, 'porce');

        
        return view('backend.index', 
        [
            'ganancia'=> Functions::moneda($ganancia),
                'total_compra'=>Functions::moneda($result_compra->first()->total), 
                    'cantidad_compra'=>$result_compra->first()->cantidad, 
                        'total_venta'=>Functions::moneda($result_venta->first()->total), 
                            'cantidad_venta'=>$result_venta->first()->cantidad, 
                                'stock_total'=>$stock_total, 'total_precio_venta'=>Functions::moneda($total_precio_venta), 
                                    'total_precio_compra'=>Functions::moneda($total_precio_compra),
                                        'total_operaciones'=>$total_operaciones,
                                            'ventas'=>json_encode($ventas,JSON_NUMERIC_CHECK),
                                                'compras'=>json_encode($compras,JSON_NUMERIC_CHECK),
                                                    'ventas_count'=>json_encode($ventas_count,JSON_NUMERIC_CHECK),
                                                        'compras_count'=>json_encode($compras_count,JSON_NUMERIC_CHECK),
                                                            'ventas_porce'=>json_encode($ventas_porce,JSON_NUMERIC_CHECK),
                                                                'compras_porce'=>json_encode($compras_porce,JSON_NUMERIC_CHECK),
                                                                    'ventadata'=>$ventadata,
                                                                        'compradata'=>$compradata,
                                                                            'productodata'=>$productodata,
                                                                                'totalCantCompraHoy'=>$totalCompraHoy->first()->cantidad,
                                                                                    'totalMontoCompraHoy'=>Functions::moneda($totalCompraHoy->first()->total),
                                                                                        'totalCantVentaHoy'=>$totalVentaHoy->first()->cantidad,
                                                                                            'totalMontoVentaHoy'=>Functions::moneda($totalVentaHoy->first()->total),
                                                                                                'ganancia_hoy'=>Functions::moneda($ganancia_hoy),
                                                                                                    'color1'=>$color1,
                                                                                                        'color2'=>$color2,
                                                                                                            'anio'=>$anio
                                                ]);
    }*/
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function destroy($id)
    {
        //
    }
}
