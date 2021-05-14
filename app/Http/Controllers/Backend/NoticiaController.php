<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Noticia;
use App\Models\Backend\Categoria;
use App\Models\Backend\Ambito;
use App\Models\Backend\Archivo;
use App\Lib\Functions;

class NoticiaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ambitos    = Ambito::all()->pluck('nombre', 'id');
        $categorias = Categoria::all()->pluck('nombre', 'id');
        return view('backend.view.noticia', ['ambitos' => $ambitos, 'categorias' => $categorias]);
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
        $noticias = Noticia::all();
        $arreglo =array();
        foreach($noticias as $noticia)
        {           
            array_push($arreglo, array('id' => $noticia->id, 'autor' => $noticia->autor, 'fuente' => $noticia->fuente, 'url'=>$noticia->url, 'entradilla'=>$noticia->entradilla, 'cuerpo'=>$noticia->cuerpo, 'archivo'=>$noticia->archivo, 'created_at'=>$noticia->created_at, 'titular' => $noticia->titular));  	
        }
       return datatables()->of($arreglo)->make(true);
    }
    public function store()
    {
        $request = Request::all();
        $rules = [
            'autor'        => 'required',
            'categoria_id' => 'required',
            'ambito_id'    => 'required',
            'interes'      => 'required',
            'antetitulo'   => 'required',
            'titular'      => 'required',
            'subtitulo'    => 'required',
            'entradilla'   => 'required',
            'cuerpo'       => 'required',

        ];

        if(isset($request['activo']))
        {
            $request['activo'] = 1;
        }else
        {
            $request['activo'] = 0;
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
            $id = Noticia::create($request)->id;
			if ($id) 
			{
                $noticia = Noticia::find($id);
                $images = Request::file('image');
                $url = '/img/noticia';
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
                        $noticia->archivo()->attach($imagen_id);
                        \Storage::disk('noticia')->put($filename,  \File::get($image));                     
                    }
                }
                return response()->json(['success' => true, 'message' => trans('message_success')]);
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
        $ambitos    = Ambito::all()->pluck('nombre', 'id');
        $categorias = Categoria::all()->pluck('nombre', 'id');
        $noticia = Noticia::find($id);
        return view('backend.form.editarNoticia', ['data' => $noticia, 'ambitos' => $ambitos, 'categorias' => $categorias]);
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
        $rules = [
            'autor'        => 'required',
            'categoria_id' => 'required',
            'ambito_id'    => 'required',
            'interes'      => 'required',
            'antetitulo'   => 'required',
            'titular'      => 'required',
            'subtitulo'    => 'required',
            'entradilla'   => 'required',
            'cuerpo'       => 'required',

        ];

        if(isset($request['activo']))
        {
            $request['activo'] = 1;
        }else
        {
            $request['activo'] = 0;
        }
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
            $noticia = Noticia::find($id);
            $noticia->fill($request); 
            if($noticia->save())
            {
                if($nbr2<>null)
                {
                    $images = Request::file('image_');
                    $url = '/img/noticia';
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
                            $noticia->archivo()->attach($imagen_id);
                            \Storage::disk('noticia')->put($filename,  \File::get($image));                     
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
        $dato = Noticia::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }
}
