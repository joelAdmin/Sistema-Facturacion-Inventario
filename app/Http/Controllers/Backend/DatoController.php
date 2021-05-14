<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use App\Models\Backend\Documento;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Dato;
use App\Models\Backend\Archivo;
use App\Models\Backend\Cliente;
use App\Models\Backend\Correo;
use App\Models\Backend\Telefono;
use App\Models\Backend\Direccion;
use App\Lib\Functions;

class DatoController extends Controller
{
    public function newFrom()
    {
        $app_id = \Auth::User()->app_id;
        $documentos = Documento::select(\DB::raw('CONCAT(nombre, " - ", abreviacion) AS nombre'), 'id')->where('app_id', $app_id)->pluck('nombre', 'id');
        return view('backend.form.newDato', ['documentos'=>$documentos]);
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $pais_id = 1;
        $departamento_id = 1;
        $ciudad_id = 1;

        $rules = [
            'nombre'    => 'required',
            'apellido'  => 'required',
            'documento' => 'required|unique:datos',
            'documento_id' => 'required',
        ];

        if(!empty($request['correo']))
        {
            $rules = [
                'nombre'    => 'required',
                'apellido'  => 'required',
                'documento' => 'required|unique:datos',
                'documento_id' => 'required',
                'correo'    => 'email', //'required|unique:productos',
            ];
        }
        $nbr2 = Request::file('image');
        if($nbr2<>null)
        {
            $rules['image'] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
        }

        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
             return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            //dd($nbr2);
            if($nbr2<>null)
            {
                $img = Request::file('image');
                $url = '/img/dato';
                $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                $imagen         = new Archivo();
                $imagen->nombre = $filename;
                $imagen->url    = $url;
                $imagen->tipo   = 'png';
                if($imagen->save())
                {
                    $imagen_id = $imagen->id;
                    //$producto->archivo()->attach($imagen_id);
                    \Storage::disk('dato')->put($filename,  \File::get($img)); 
                    $request['archivo_id'] = $imagen_id;
                    $id = Dato::create($request)->id;
                    $dato = Dato::find($id);
                    if($id) 
                    {
                        if(!empty($request['correo']))
                        {
                            $correo_id = Correo::create(['nombre'=>$request['correo']])->id;
                            $dato->correo()->attach($correo_id);
                        }

                        if(!empty($request['telefono1']))
                        {
                            $telefono_id = Telefono::create(['nombre'=>$request['telefono1']])->id;
                            $dato->telefono()->attach($telefono_id);
                        }

                        if(!empty($request['telefono2']))
                        {
                            $telefono_id2 = Telefono::create(['nombre'=>$request['telefono2']])->id;
                            $dato->telefono()->attach($telefono_id2);
                        }

                        if((!empty($request['direccion'])) OR (!empty($request['departamento_id'])) OR (!empty($request['municipio_id'])))
                        {
                            $direccion_id = Direccion::create(['descripcion'=>$request['direccion'], 'pais_id'=> $pais_id, 'departamento_id' => $request['departamento_id'], 'ciudad_id' => $request['municipio_id']])->id;
                            $dato->direccion()->attach($direccion_id, ['descripcion'=>$request['direccion']]);
                        }
                    
                        return response()->json(['success' => true, 'color'=>'info', 'fa'=>'fa fa-ckeck', 'message' => trans('message_success')]); 
                    }                    
                }
            }else
            {
                $id = Dato::create($request)->id;
                $dato = Dato::find($id);
                if($id) 
                {
                    if(!empty($request['correo']))
                    {
                        $correo_id = Correo::create(['nombre'=>$request['correo']])->id;
                        $dato->correo()->attach($correo_id);
                    }

                    if(!empty($request['telefono1']))
                    {
                        $telefono_id = Telefono::create(['nombre'=>$request['telefono1']])->id;
                        $dato->telefono()->attach($telefono_id);
                    }

                    if(!empty($request['telefono2']))
                    {
                        $telefono_id2 = Telefono::create(['nombre'=>$request['telefono2']])->id;
                        $dato->telefono()->attach($telefono_id2);
                    }

                    if((!empty($request['direccion'])) OR (!empty($request['departamento_id'])) OR (!empty($request['municipio_id'])))
                    {
                        $direccion_id = Direccion::create(['descripcion'=>$request['direccion'], 'pais_id'=> $pais_id, 'departamento_id' => $request['departamento_id'], 'ciudad_id' => $request['municipio_id']])->id;
                        $dato->direccion()->attach($direccion_id, ['descripcion'=>$request['direccion']]);
                    }
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                }  
            }
        }
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('datos AS D')
                    ->where('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('D.app_id', $app_id)
                                ->join('documentos AS Do', 'Do.id', '=', 'D.documento_id')
                                    ->select(\DB::raw('CONCAT(D.apellido, " ", D.nombre, " - ", Do.abreviacion, " ", D.documento) AS text'), 'D.id')
                                        ->orderBy('D.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
                                                    ->get();
        $count = Count(\DB::table('datos AS D')
                    ->where('D.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('D.app_id', $app_id)
                                ->join('documentos AS Do', 'Do.id', '=', 'D.documento_id')
                                    ->select(\DB::raw('CONCAT(D.apellido, " ", D.nombre, " - ", Do.abreviacion, " ", D.documento) AS text'), 'D.id')
                                        ->orderBy('D.nombre')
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
}
