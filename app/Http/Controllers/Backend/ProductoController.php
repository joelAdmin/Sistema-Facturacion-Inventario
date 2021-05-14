<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Archivo;
use App\Lib\Functions;
use App\Models\Backend\Categoria;
use App\Models\Backend\Subcategoria;
use App\Models\Backend\Marca;
use App\Models\Backend\Modelo;
use App\Models\Backend\Colore;
use App\Models\Backend\Size;
use App\Models\Backend\Magnitude;
use App\Models\Backend\Bodega;
use App\Models\Backend\Producto;
use App\Models\Backend\Entrada;
use App\Models\Backend\Entradadetalle;
use App\Rules\CodigoProducto;
//use Intervention\Image\ImageManager;
use Image;
//use Intervention\Image\Facades\Image;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        /** FILTRO POR CATEGORIAS DE PRODUCTO**/
        $app_id = \Auth::User()->app_id;
        $categorias = Categoria::where('modulo_id', '=', 2)->where('app_id', $app_id)->pluck('nombre', 'id');
        $marcas = Marca::where('app_id', $app_id)->pluck('nombre', 'id');
        $sizes = Size::all()->pluck('nombre', 'id');
        $magnitudes = Magnitude::all()->where('app_id', $app_id)->pluck('nombre', 'id');
        $bodegas = Bodega::where('app_id', $app_id)->pluck('nombre', 'id');
        $stock_total = \DB::table('producto_bodega')->where('app_id', $app_id)->sum('cantidad'); 
        return view('backend.view.producto', ['stock_total'=>$stock_total, 'categorias' => $categorias, 'marcas' => $marcas, 'sizes'=>$sizes, 'magnitudes'=>$magnitudes, 'bodegas'=>$bodegas]);
    }

    public function stockTotal()
    {
        return Producto::stockTotal(\Auth::User()->app_id);
    }

    public function newFormModal()
    {
        /** FILTRO POR CATEGORIAS DE PRODUCTO**/
        $app_id = \Auth::User()->app_id;
        $categorias = Categoria::where('modulo_id', '=', 2)->where('app_id', $app_id)->pluck('nombre', 'id');
        $marcas = Marca::where('app_id', $app_id)->pluck('nombre', 'id');
        $sizes = Size::all()->pluck('nombre', 'id');
        $magnitudes = Magnitude::where('app_id', $app_id)->pluck('nombre', 'id');
        $bodegas = Bodega::where('app_id', $app_id)->pluck('nombre', 'id');
        return view('backend.form.newProducto', ['categorias' => $categorias, 'marcas' => $marcas, 'sizes'=>$sizes, 'magnitudes'=>$magnitudes, 'bodegas'=>$bodegas, 'modal'=>true]);
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');
        $bodega_id = Request::get('bodega');
        $resultCount = 25;

        $offset = ($page - 1) * $resultCount;
        //$breeds = Producto::where('nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('app_id', $app_id)->orderBy('nombre')->skip($offset)->take($resultCount)->get(['id',\DB::raw('nombre as text')]);
        //$count = Count(Producto::where('nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('app_id', $app_id)->orderBy('nombre')->get(['id',\DB::raw('nombre as text')]));

        $breeds = \DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->where('PB.bodega_id', $bodega_id)->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, " (", cantidad, ")", " - $ ", P.precio) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->skip($offset)->take($resultCount)->get();
        $count = Count(\DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->where('PB.bodega_id', $bodega_id)->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, " (", cantidad, ")", " - $ ", P.precio) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->get());
        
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

    public function select2All()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');
        $resultCount = 25;

        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, "- $", P.precio) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->skip($offset)->take($resultCount)->get();
        $count = Count(\DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, "- $", P.precio) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->get());
        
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

    public function select2AllCompra()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');
        $resultCount = 25;

        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, "- $", P.preciocompra) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->skip($offset)->take($resultCount)->get();
        $count = Count(\DB::table('productos AS P')->where('P.deleted_at', null)->where('P.nombre', 'LIKE',  '%' . Request::get("term"). '%')->where('P.app_id', $app_id)->select(\DB::raw('CONCAT("[", P.codigo, "] ", P.nombre, "- $", P.preciocompra) AS text'), 'P.id AS id')->where('P.app_id', $app_id)->orderBy('P.nombre')->get());
        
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

    public function select2___() //se quedo aqui  https://select2.org/data-sources/ajax
    {
        $app_id = \Auth::User()->app_id;
        /*$bodega_id = Request::get('origen_id');
        $codigo = Request::get('codigo');
        

        $dato = Temptraslado::where('codigo', $codigo);
        if(count($dato->get())>0)
        {
            $delete = $dato->delete();
        }*/
        $productos = Producto::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $valid_tags = [];
        foreach ($productos as $id => $tag) {
            $valid_tags[] = ['id' => $id, 'text' => $tag];
        }
        return response()->json($valid_tags);


       /* $data = \DB::table('productos AS P')->where('P.app_id', $app_id)->where('PB.bodega_id', $bodega_id)->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->pluck('P.nombre', 'P.id');
        //$bodegas = Bodega::where('app_id', $app_id)->where('id','<>', $bodega_id)->pluck('nombre', 'id');
        if ($data->count()>0) 
    	{
            return array('dato' => json_encode($data));
        }else
        {
            return array('dato' => null);
        }*/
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

    public function listTable()
    {
        $app_id = \Auth::User()->app_id;
        $arreglo =array();
        $archivo = [];
        /*$datos = \DB::table('productos AS P')->where('P.app_id', $app_id)->where('P.deleted_at', null)->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->select('P.id AS p_id', 'P.precio AS precio', 'P.categoria_id', 'PB.cantidad AS stock', 'P.nombre AS p_nombre', 'P.codigo AS p_codigo', 'P.descripcion AS p_descripcion', 'P.created_at AS p_fecha', 'PB.bodega_id')->get();
       
        foreach($datos as $dato)
        {  
            $cantidad=0;    
            $producto = Producto::find($dato->p_id);     
            $bodega = Bodega::find($dato->bodega_id); 
            
            if($producto <> null)//para verificar las elminaciones logicas
            {
                $archivo = $producto->archivo;
            }else
            {
                $archivo = [];
            }
            array_push($arreglo, array('id' => $dato->p_id, 'cantidad'=>$dato->stock, 'bodega'=>$bodega->nombre, 'nombre' => $dato->p_nombre, 'codigo' => $dato->p_codigo, 'precio'=>$dato->precio, 'categoria_id'=>$dato->categoria_id, 'descripcion'=>$dato->p_descripcion, 'archivo'=>$archivo, 'created_at'=>$dato->p_fecha));  	
        }*/
        $datos = Producto::where('app_id', $app_id)->get();
       
        if($datos->count()>0)
        {
            $precioVenta = 0;
            $precioCompra = 0;

            foreach($datos as $dato)
            {
                $cantidad=0;                 
                $archivo = $dato->archivo;  
                $total_stock = \DB::table('producto_bodega')->where('producto_id', $dato->id)->where('app_id', $app_id)->sum('cantidad');
                $precioVenta += $dato->precio * $total_stock; 
               /* $stock = \DB::table('producto_bodega AS PB')                            
                            ->join('bodegas AS B', 'B.id', '=', 'PB.bodega_id')
                                ->where('PB.producto_id', $dato->id)
                                    ->where('PB.app_id', $app_id)
                                        ->select('B.nombre AS nombre', \DB::raw('SUM(PB.cantidad) AS cantidad'))
                                            ->groupBy('PB.bodega_id')
                                                ->get(); */
                $stock = \DB::table('producto_bodega AS PB')->join('bodegas AS B', 'B.id', '=', 'PB.bodega_id')->where('PB.producto_id', $dato->id)->where('PB.app_id', $app_id)->get();
                array_push($arreglo, 
                    array('id' => $dato->id, 
                        'cantidad'=> $total_stock, 
                            'precioVenta'=>Functions::moneda($precioVenta),
                           
                                'stock'=> $stock, 
                                        'nombre' => $dato->nombre, 
                                            'codigo' => $dato->codigo, 
                                                'precio'=>$dato->precio, 
                                                    'categoria_id'=>$dato->categoria_id, 
                                                        'descripcion'=>$dato->descripcion, 
                                                            'archivo'=>$archivo, 
                                                                'created_at'=>$dato->created_at)); 
            }
        }else
        {
            $arreglo =array();
        }

       return datatables()->of($arreglo)->make(true);
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $request['status'] = 1;
        $request['precio'] = Functions::decimalDB($request['precio']);
        $request['preciocompra'] = Functions::decimalDB($request['preciocompra']);        
        
        if(!empty($request['bodega_id'])){
            $rules = [
                'nombre'       => 'required',
                'codigo'       => ['required', new CodigoProducto($request['codigo'], $request['app_id'], null)],
                'categoria_id' => 'required',
                'precio'       => 'required',
                'marca_id'     => 'required',
                'descripcion'  => 'required',
                'cantidad'     => 'required', 
                'cantmax'      => 'required', 
                'cantminima'   => 'required'
            ];  
        }else
        {
            $rules = [
                'nombre'       => 'required',
                'codigo'       => ['required', new CodigoProducto($request['codigo'], $request['app_id'], null)], 
                'categoria_id' => 'required',
                'precio'       => 'required',
                'marca_id'     => 'required',
                'descripcion'  => 'required',
            ];
        }        
        
        $nbr2 = $request['count_image']; 
        foreach(range(0, $nbr2) as $index) {
            $rules['image.' . $index] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
        }

        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Producto::create($request)->id;
			if($id) 
			{
                $producto = Producto::find($id);
                $images = Request::file('image');
                $url = '/img/producto';
                foreach($images as $image)
                {
                    //$filename = $evidencia->getClientOriginalName();
                    $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                    $imagen         = new Archivo();
                    $imagen->nombre = $filename;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';
                    if($imagen->save())
                    {
                        $imagen_id = $imagen->id;
                        $producto->archivo()->attach($imagen_id);
                        //\Storage::disk('producto')->put($filename,  \File::get($image));  
                        /*$img = Image::make(\File::get($image))->resize(300, 200);
                        \Storage::disk('producto')->put($filename,  $img->response('png')); */
                        $img = Image::make($image)->resize(null, 200, function($e){
                            $e->aspectRatio();
                        });
                        //$originalPath = @public_path().'/img/producto/'.$filename;
                        $originalPath = 'img/producto/'.$filename;
                        $img->save($originalPath); 
                        //echo ''.$img->response('png');exit();
                                          
                    }
                }

                //guardar el stock
                if(!empty($request['bodega_id']))
                {
                    $req = array();
                    $bodega_id = $request['bodega_id'];
                    $req['movimiento_id'] = 4;
                    $req['app_id'] = \Auth::User()->app_id;
                    $req['user_id'] = \Auth::User()->id;
                    $req['descripcion'] = $request['descripcion_stock'];

                    $entrada_id = Entrada::create($req)->id;
                    if($entrada_id)
                    {
                        $req_detalle = array();
                        $req_detalle['entrada_id'] = $entrada_id;
                        $req_detalle['producto_id'] = $id;
                        $req_detalle['user_id'] = \Auth::User()->id;
                        $req_detalle['cantidad'] = $request['cantidad'];
                        $req_detalle['descripcion'] = 'Intem cargado en stock cuando se creo por primera vez.';
                        $entradadetalle_id = Entradadetalle::create($req_detalle)->id;
                        if($entradadetalle_id)
                        {
                            //esta faltado consultar si existe y actualizar la cantidad
                             //sumo cantidad en bodega destino
                            /*$stock_bodega = \DB::table('producto_bodega')->where('producto_id', '=', $producto->id)->where('bodega_id', '=', $bodega_id);
                            if(count($stock_bodega->get())<1){}*/
                            $producto->bodega()->attach($bodega_id, ['cantidad'=>$request['cantidad'], 'cantminima'=>$request['cantminima'], 'cantmax'=>$request['cantmax'], 'app_id'=>\Auth::User()->app_id]);
                            return response()->json(['success' => true, 'message' => trans('message_success')]);
                        }
                    }
                }else
                {
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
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
        $app_id = \Auth::User()->app_id;
        $categorias = Categoria::where('app_id', '=', $app_id)->where('modulo_id', '=', 2)->pluck('nombre', 'id');
        $marcas = Marca::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $sizes = Size::all()->pluck('nombre', 'id');
        $magnitudes = Magnitude::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $bodegas = Bodega::where('app_id', '=', $app_id)->pluck('nombre', 'id');

        $producto = Producto::find($id);
        $subcategorias = Subcategoria::where('categoria_id', '=', $producto->categoria_id)->pluck('nombre', 'id');
        $modelos = Modelo::where('marca_id', '=', $producto->marca_id)->pluck('nombre', 'id');
        return view('backend.form.editarProducto', ['data' => $producto, 'categorias' => $categorias, 'subcategorias' => $subcategorias, 'marcas' => $marcas, 'modelos' => $modelos, 'sizes'=>$sizes, 'magnitudes'=>$magnitudes, 'bodegas'=>$bodegas]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $request = Request::all();
        $id = (int) $request['id'];
        $request['precio'] = Functions::decimalDB($request['precio']);
        $request['preciocompra'] = Functions::decimalDB($request['preciocompra']);
        $rules = [
            'nombre'       => 'required',
            //'codigo'       => 'required|unique:productos,codigo,'.$id.'',
            'codigo'       => ['required', new CodigoProducto($request['codigo'], \Auth::User()->app_id, $id)],
            'categoria_id' => 'required',
            'precio'       => 'required',
            'marca_id'     => 'required',
            'descripcion'  => 'required',
        ];

       
        $i=0;
        $nbr2 = Request::file('image_');

        if($nbr2<>null)
        {
            $nbr2 = $request['count_image_']; 
            foreach(range(0, $nbr2) as $index) 
            {
                $i++;
                $rules['image_.' . $index] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
            }
        }

        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $producto = Producto::find($id);
            $producto->fill($request); 
            if($producto->save())
            {
                if($nbr2<>null)
                {
                    $images = Request::file('image_');
                    $url = '/img/producto';
                    foreach($images as $image)
                    {
                        $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                        $imagen         = new Archivo();
                        $imagen->nombre = $filename;
                        $imagen->url    = $url;
                        $imagen->tipo   = 'png';
                        if($imagen->save())
                        {
                            $imagen_id = $imagen->id;
                            $producto->archivo()->attach($imagen_id);
                            //\Storage::disk('producto')->put($filename,  \File::get($image));
                            $img = Image::make($image)->resize(null, 200, function($e){
                                $e->aspectRatio();
                            });
                            //$originalPath = @public_path().'/img/producto/'.$filename;
                            $originalPath = 'img/producto/'.$filename;
                            $img->save($originalPath);                      
                        }
                    }
                }
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dato = Producto::find($id);
        //VERIFICAR QUE LE ITEM NO ESTE EN USO
        if( (!empty($dato->compra()->count())) || (!empty($dato->venta()->count())) || (!empty($dato->traslado()->count())) || (!empty($dato->bodega()->count())) )
        {
           return response()->json(['error'=>true, 'color'=>'red', 'fa'=>'fa fa-exclamation-triangle', 'title'=>'Operación fallida', 'theme'=>'material', 'message'=>'El Item no puede ser eliminado debido a que se encuentra en uso en el sistema, por favor contacte su administrador de sistema, gracias.']); 
        }else
        {
            foreach($dato->archivo AS $item)
            {
                $archivo = Archivo::find($item->id);
                $delete = $archivo->delete();
                $dato->archivo()->detach($item->id);
            }
            $delete = $dato->delete();
            return response()->json(1);
        }
        
    }
}
