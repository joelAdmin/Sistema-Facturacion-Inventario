<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Archivo;
use App\Models\Backend\Categoria;
use App\Lib\Functions;


class CategoriaController extends Controller
{
    
    public function index()
    {
        return view('backend.view.categoria');
    }

    public function newForm()
    {
        $app_id = \Auth::User()->app_id;
        return view('backend.form.newCategoria', ['modal'=>true]);
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $modulo_id = Request::get('modulo_id');       
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('categorias AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('C.modulo_id', $modulo_id)
                            ->where('C.app_id', $app_id)
                                ->where('C.deleted_at', NULL)
                                    ->join('modulos AS M', 'M.id', '=', 'C.modulo_id')
                                        ->where('M.deleted_at', NULL)
                                            ->select('C.nombre AS text', 'C.id')
                                                ->orderBy('C.nombre')
                                                    ->skip($offset)
                                                        ->take($resultCount)
                                                        ->get();
        $count = Count(\DB::table('categorias AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                    ->where('C.modulo_id', $modulo_id)
                        ->where('C.app_id', $app_id)
                            ->where('C.deleted_at', NULL)
                                ->join('modulos AS M', 'M.id', '=', 'C.modulo_id')
                                    ->where('M.deleted_at', NULL)
                                        ->select('C.nombre AS text', 'C.id')
                                            ->orderBy('C.nombre')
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

    public function create()
    {
        //
    }

    public function listTable()
    {
        $app_id = \Auth::User()->app_id;
        $datos = Categoria::where('app_id', $app_id)->get();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'nombre' => $dato->nombre, 'descripcion'=>$dato->descripcion, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $request['modulo_id'] = 2; //categorias de productos

        $rules = [
            'nombre' => 'required',
        ];
        $i=0;
        $nbr2 = Request::file('image');
        if($nbr2<>null)
        {
            $rules['image'] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
        }

        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            //dd($nbr2);
            if($nbr2<>null)
            {
                $img = Request::file('image');
                $url = '/img/categoria';
                $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                $imagen         = new Archivo();
                $imagen->nombre = $filename;
                $imagen->url    = $url;
                $imagen->tipo   = 'png';
                if($imagen->save())
                {
                    $imagen_id = $imagen->id;
                    //$producto->archivo()->attach($imagen_id);
                    \Storage::disk('categoria')->put($filename,  \File::get($img)); 
                    $request['archivo_id'] = $imagen_id;
                    $id = Categoria::create($request)->id;
                    if($id) 
                    {
                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                    }                    
                }
                /*foreach($images as $image)
                {
                    $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                    $imagen         = new Archivo();
                    $imagen->nombre = $filename;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';
                    if($imagen->save())
                    {
                        $imagen_id = $imagen->id;
                        //$producto->archivo()->attach($imagen_id);
                        \Storage::disk('categoria')->put($filename,  \File::get($image)); 
                        $request['archivo_id'] = $imagen_id;
                        $id = Categoria::create($request)->id;
                        if($id) 
                        {
                            return response()->json(['success' => true, 'message' => trans('message_success')]);
                        }                    
                    }
                }*/
            }else
            {
                $id = Categoria::create($request)->id;
                if($id) 
                {
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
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
        $data = Categoria::find($id);
        return view('backend.form.editarCategoria', ['data' => $data]);
    }

    
    public function update(Request $request, $id)
    {
        //
    }

   
    public function destroy($id)
    {
        //
    }
}
