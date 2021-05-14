<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Archivo;
use App\Models\Backend\Categoria;
use App\Models\Backend\Bodega;
use App\Models\Backend\Producto;
use App\Models\Backend\Temptraslado;
use App\Models\Backend\Traslado;
use App\Models\Backend\Entrada;
use App\Models\Backend\Salida;
use App\Lib\Functions;
use App\Rules\ComparaBodega;
use App\User;

class TrasladoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $app_id = \Auth::User()->app_id;
        $bodegas = Bodega::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        //$productos = Producto::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $lib = new Functions();
        $semilla = $lib->generateRandomString();
        return view('backend.view.traslado', ['bodegas' => $bodegas,  'semilla'=>$semilla]);
    }

    public function informe()
    {
        return view('backend.informe.traslado');
    }

    public function validarTemp()
    {
        $app_id = \Auth::User()->app_id;
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $traslados = Temptraslado::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        if(!empty($traslados->count()))
        {
            return response()->json(['success' => true, 'origen_id'=>$traslados->first()->origen_id, 'message' => 'El item ya se encuentra en la lista.']);
        }
    }

    public function mostrarProducto()
    {
        $bodega_id = Request::get('origen_id');
        $codigo = Request::get('codigo');
        $app_id = \Auth::User()->app_id;

        $dato = Temptraslado::where('codigo', $codigo);
        if(count($dato->get())>0)
        {
            $delete = $dato->delete();
        }
        //$productos = Producto::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $data = \DB::table('productos AS P')->where('P.app_id', $app_id)->where('P.deleted_at', null)->where('PB.bodega_id', $bodega_id)->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->pluck('P.nombre', 'P.id');
        //$bodegas = Bodega::where('app_id', $app_id)->where('id','<>', $bodega_id)->pluck('nombre', 'id');
        if ($data->count()>0) 
    	{
            return array('dato' => json_encode($data));
        }else
        {
            return array('dato' => null);
        }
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function listTableInforme()
    {
        $traslados = Traslado::where('app_id', '=', \Auth::User()->app_id)->get();
        $arreglo =array();
        $i=0;
        foreach($traslados as $dato)
        {
            $i++;
            $origen = Bodega::find($dato->origen_id);
            $destino = Bodega::find($dato->destino_id);
            $user = User::find($dato->user_id);
            array_push($arreglo, array('contador'=>$i, 'id' => $dato->id, 'descripcion'=>$dato->descripcion,  'origen'=>$origen->nombre, 'destino'=>$destino->nombre, 'responsable' => $user->name, 'producto'=>$dato->producto, 'fecha'=>$dato->created_at->format('d-m-Y')));
        }
        return datatables()->of($arreglo)->make(true);
    }

    public function listTable()
    {
        $traslados = Traslado::where('app_id', '=', \Auth::User()->app_id)->get();
        $arreglo =array();
        $i=0;
        foreach($traslados as $dato)
        {
            $i++;
            $origen = Bodega::find($dato->origen_id);
            $destino = Bodega::find($dato->destino_id);
            $user = User::find($dato->user_id);
            array_push($arreglo, array('contador'=>$i, 'id' => $dato->id, 'descripcion'=>$dato->descripcion,  'origen'=>$origen->nombre, 'destino'=>$destino->nombre, 'responsable' => $user->name, 'producto'=>$dato->producto, 'fecha'=>$dato->created_at->format('d-m-Y')));
        }
        return datatables()->of($arreglo)->make(true);
    }

    public function listTableTemp()
    {
        $codigo = Request::get('semilla');
        //$datos = Producto::where('app_id', '=', \Auth::User()->app_id)->get();
        $traslados = Temptraslado::where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->get();
        
        $arreglo =array();
        $i=0;
        foreach($traslados as $dato)
        {  
            $i++;
            $cantidad=0; 
            $bodega = Bodega::find($dato->origen_id);
            $stock = \DB::table('producto_bodega')->where('producto_id', '=', $dato->producto->id)->where('bodega_id', '=', $dato->origen_id)->get(); 
            if($stock->first() <> null) //verifica si esta creado en el stock de no estar  quedaria en cero 
            {
                $stock_ = $stock->first()->cantidad;
            }else{
                $stock_ = 0; 
            }    
            array_push($arreglo, array('contador'=>$i, 'id' => $dato->id, 'bodega'=>$bodega->nombre, 'stock'=>$stock_, 'producto_id' => $dato->producto->id, 'cantidad'=>$dato->cantidad, 'nombre' => $dato->producto->nombre, 'codigo' => $dato->producto->codigo, 'precio'=>$dato->producto->precio, 'categoria_id'=>$dato->producto->categoria_id, 'descripcion'=>$dato->producto->descripcion, 'archivo'=>$dato->producto->archivo, 'created_at'=>$dato->created_at));  	
            
        }
        /*foreach($datos as $dato)
        {  
            $cantidad=0;
            foreach($dato->bodega as $item){
                $cantidad = $item->pivot->cantidad;
            }         
            array_push($arreglo, array('id' => $dato->id, 'cantidad'=>$cantidad, 'nombre' => $dato->nombre, 'codigo' => $dato->codigo, 'precio'=>$dato->precio, 'categoria_id'=>$dato->categoria_id, 'descripcion'=>$dato->descripcion, 'archivo'=>$dato->archivo, 'created_at'=>$dato->created_at));  	
        }*/
       return datatables()->of($arreglo)->make(true);
    }

    public function storeTemp()
    {
        $arreglo = array();
        $semilla = Request::get('semilla');

        $productos = Request::get('producto');
        $app_id = \Auth::User()->app_id;
        $arreglo['app_id'] = $app_id;
        
        $arreglo['origen_id'] = Request::get('origen_id');
        $arreglo['destino_id'] = Request::get('destino_id');
        $arreglo['cantidad'] = Request::get('cantidad');
        $arreglo['producto_id']=$productos;
        $arreglo['codigo']=$semilla;
        $id = '';
       

        $busca_producto = Temptraslado::where('producto_id',  $productos)->where('codigo', $semilla)->get();
        $row = Temptraslado::where('app_id', '=', $app_id)->get();
        //$search = array_search();
        if(count($busca_producto)>0)//
        {
            return response()->json(['error' => true, 'message' => 'El item ya se encuentra en la lista.']);
        }else
        {
            $id = Temptraslado::create($arreglo)->id;
            if($id)
            {
                return response()->json(['success' => true, 'message' => 'El item ya se encuentra en la lista.']);
            }
        }
    }

    public function storeTemp__()
    {
        $arreglo = array();
        $productos = Request::get('producto');
        $app_id = \Auth::User()->app_id;
        $arreglo['app_id'] = $app_id;
        
        $arreglo['origen_id'] = Request::get('origen_id');
        $arreglo['destino_id'] = Request::get('destino_id');
        $arreglo['cantidad'] = Request::get('cantidad');
        $id = '';
       

        $temp_delete = Temptraslado::whereIn('producto_id',  $productos)->get();
        $row = Temptraslado::where('app_id', '=', $app_id)->get();
        //$search = array_search();
        if(count($productos)==1)//si por primera
        {
            foreach($productos as $item)//agregar nuevo
            {
                $arreglo['producto_id'] = $item;
                $temp = Temptraslado::where('app_id', '=', $app_id)->where('producto_id', '=', $item)->get();
                if(count($temp)==0)
                {
                    $id = Temptraslado::create($arreglo)->id;
                }
            }
        }else
        {
            if(count($row) < count($productos))
            {
                foreach($productos as $item)//agregar nuevo
                {
                    $arreglo['producto_id'] = $item;
                    $temp = Temptraslado::where('app_id', '=', $app_id)->where('producto_id', '=', $item)->get();
                    if(count($temp)==0)
                    {
                        $id = Temptraslado::create($arreglo)->id;
                    }
                }
            }else
            {
                Temptraslado::where('app_id', '=', $app_id)->delete();
                foreach($row as $item_delet)
                {
                    $searh = array_search($item_delet->producto_id, $productos);
                    if($searh)
                    {
                        $delet = Temptraslado::find($item_delet->id);
                        $delet->delete();
                    }
                    /*foreach($productos as $item)
                    {                
                        if($item <> $item_delet->producto_id)
                        {
                            $delet = Temptraslado::find($item_delet->id);
                            return $delet->id.'-'.$delet->producto_id;
                            //$delet->delete();
                        }
                    }*/
                }
            }
        }
        
        /*foreach($productos as $item)//eliminar datos
        {
            $arreglo['producto_id'] = $item;
            $temp = Temptraslado::where('app_id', '=', $app_id)->whereIn('producto_id', '<>', $productos)->get();
            if(count($temp)>0)
            {
               $delet = Temptraslado::find($temp->first()->id);
                $id = $delet->delete();
            }
        }*/
        return count($row).'/'.count($productos);
    }

    public function destroyTemp($id)
    {
        $dato = Temptraslado::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }

    public function destroyTempAll($codigo)
    {
        $dato = Temptraslado::where('codigo', $codigo);
        $delete = $dato->delete();
        return response()->json($delete);
    }


    public function updateCant()
    {
        $cantidad = Request::get('cantidad');
        $id = (int) Request::get('id');
        $producto_id = Request::get('producto_id');
        $bodega_id = Request::get('bodega_id');

        $stock = \DB::table('producto_bodega')->where('producto_id', '=', $producto_id)->where('bodega_id', '=', $bodega_id)->get(); 
        if($stock->first() <> null) //verifica si esta creado en el stock de no estar  quedaria en cero 
        {
            $cant = (int) $stock->first()->cantidad;
            if($cant > $cantidad)
            {
                Temptraslado::where('id', '=',$id)->update(['cantidad'=>$cantidad]);
                return response()->json(['success' => true, 'message' => 'ok.']);
            }else
            {
                return response()->json(['error' => true, 'message' => 'La cantidad ['.$cantidad.'] es mayor a la cantidad en stock ['.$cant.'].', 'stock'=>$cant, 'cantidad'=>$cantidad]);
            }   
        }else{
            return response()->json(['error' => true, 'message' => 'No hay disponibilidad en stock.']);
        } 
    }

    public function store()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $user_id = \Auth::User()->id;
        $semilla = $request['codigo'];
        $origen_id = $request['origen_id'];
        $destino_id = $request['destino_id'];

        $temptraslado = Temptraslado::where('codigo', $semilla);
        $total = $temptraslado->select(\DB::raw("SUM(cantidad) as total"))->get()->first()->total;
        $temps = $temptraslado->get();
        $row = Temptraslado::where('app_id', '=', $app_id)->get();
        $messages = [];
        //$compara = new ComparaBodega($origen_id);
        if(count($temps)>0)
        {
            $rules = [
                'origen_id'  => 'required',
                'destino_id' => [
                    'required',
                    new ComparaBodega($request['origen_id']),
                ],
            ];
        }else
        {
            $rules = [
                'origen_id'        => 'required',
                'destino_id' => [
                    'required',
                    new ComparaBodega($request['origen_id']),
                ],
                'buscar' => 'required',
            ];
            $messages = [
                'buscar.required' => 'Debe seleccionar minimo 1 Item, para realizar los traslados.',
            ];
        }
        
        $validator = Validator::make($request, $rules, $messages);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $datos = [];
            $datos['app_id'] = $app_id;
            $datos['user_id'] = $user_id;
            $datos['destino_id'] = $request['destino_id'];
            $datos['origen_id'] = $request['origen_id'];
            $datos['cantidad'] = $total;
            $datos['descripcion'] = $request['descripcion'];
            $datos['status'] = 1;
            $id = Traslado::create($datos)->id; //1.REGISTRAR TRASLADO
            $origen = Bodega::find($origen_id);
            $destino = Bodega::find($destino_id);

            if($id)
            {
                $traslado = Traslado::find($id);
                $trasladoTemp = Temptraslado::where('codigo', $semilla)->get();
                if(count($trasladoTemp)>0)
                {
                    foreach($trasladoTemp AS $item)
                    {
                        /****** 2- REGISTRO DETALLES DE LOS PRODUCTOS TRASLADADOS ***********/
                        //$traslado->producto()->attach($item->producto_id, ['cantidad'=>$item->cantidad, 'user_id'=>$user_id]);

                        //resto cantidad en bodega de origen
                        $stock_origen = \DB::table('producto_bodega')->where('producto_id', '=', $item->producto_id)->where('bodega_id', '=', $item->origen_id);
                        $get_cant = $stock_origen->first()->cantidad;//cantidad en stock

                        if($get_cant > $item->cantidad) // VALIDA QUE HAY DISPONIBLE EN STOCK
                        {
                            $set_cant = $get_cant - $item->cantidad;
                            $stock_origen->update(['cantidad'=>$set_cant]);

                            //sumo cantidad en bodega destino
                            $stock_destino = \DB::table('producto_bodega')->where('producto_id', '=', $item->producto_id)->where('bodega_id', '=', $item->destino_id);

                            // 3. ACTUALIZAR INVENTARIO                           

                            if(count($stock_destino->get())>0)  // SI ESTA CREADO EN BODEGA DESTINO
                            {
                                $get_cant_destino = $stock_origen->first()->cantidad;//cantidad en stock
                                $set_cant_destino = $get_cant_destino + $item->cantidad;
                                $stock_destino->update(['cantidad'=>$set_cant_destino]);
                            }else //SE CREAR EN BODEGA DESTINO
                            {
                                $producto = Producto::find($item->producto_id);
                                $producto->bodega()->attach($item->destino_id, ['app_id'=>$app_id, 'cantminima'=>5, 'cantmax'=>200, 'cantidad'=>$item->cantidad]);
                            }

                            /** REGISTRAR INFORMACION DE TRASLADO */
                            $traslado->producto()->attach($item->producto_id, ['cantidad'=>$item->cantidad, 'user_id'=>$user_id]);
                            //$producto->traslado()->attach($id, ['user_id'=>$user_id, 'cantidad'=>$item->cantidad]);//tabla producto_traslado
                        }//else colocar accion
                        //$stock = \DB::table('producto_bodega')->where('producto_id', '=', $item->producto_id)->where('bodega_id', '=', $item->origen_id)->update('cantidad'); 
                    }

                    /** REGISTRAR SALIDA */ 
                    $row_salida = [];
                    $row_salida['movimiento_id'] = 3;
                    $row_salida['user_id'] = $user_id;
                    $row_salida['app_id'] = $app_id;
                    $row_salida['descripcion'] = 'Traslado realizado entre las bodega de ['.$origen->nombre.'] ---> ['.$destino->nombre.']';
                    $salida_id = Salida::create($row_salida)->id;
                    if($salida_id)
                    {
                        $traslado->salida()->attach($salida_id);
                    }

                    /** REGISTRAR ENTRADA */ 
                    $row_entrada = [];
                    $row_entrada['movimiento_id'] = 3;
                    $row_entrada['user_id'] = $user_id;
                    $row_entrada['app_id'] = $app_id;
                    $row_entrada['descripcion'] = 'Traslado realizado entre las bodega de ['.$origen->nombre.'] ---> ['.$destino->nombre.']';
                    $entrada_id = Entrada::create($row_entrada)->id;
                    if($entrada_id)
                    {
                        $traslado->entrada()->attach($entrada_id);
                    }
                    
                    /** ELIMINAR TEMPORALES */
                    Temptraslado::where('codigo', $semilla)->delete();
                    return response()->json(['success' => true, 'fa'=>'fa  fa-check', 'color'=>'info', 'message' => 'Guardado correctamente.']);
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
        $traslado = Traslado::where('app_id', '=', \Auth::User()->app_id)->where('id', $id)->get();
        $origen = Bodega::find($traslado->first()->origen_id);
        $destino = Bodega::find($traslado->first()->destino_id);
        $user = User::find($traslado->first()->user_id);
        return view('backend.view.trasladoShow', ['traslado'=>$traslado, 'origen'=>$origen, 'destino'=>$destino, 'responsable'=>$user->name]);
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
