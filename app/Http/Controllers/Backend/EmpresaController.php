<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Documento;
use App\Models\Backend\Responsabilidad;
use App\Models\Backend\Persona;
use App\Models\Backend\Moneda;
use App\Models\Backend\Empresa;
use App\Models\Backend\Archivo;
use App\Models\Backend\Telefono;
use App\Models\Backend\Correo;
use App\Models\Backend\Direccion;
use App\Lib\Functions;
use App\User;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $app_id = \Auth::User()->app_id;
        $documentos = Documento::select(\DB::raw('CONCAT(nombre, " - ", abreviacion) AS nombre'), 'id')->where('app_id', $app_id)->pluck('nombre', 'id');
        $monedas = Moneda::select(\DB::raw('CONCAT(nombre, " - ", abreviacion) AS nombre'), 'id')->where('app_id', $app_id)->pluck('nombre', 'id');
        $personas = Persona::where('app_id', $app_id)->pluck('nombre', 'id');
        $responsabilidads = Responsabilidad::where('app_id', $app_id)->pluck('nombre', 'id');
        $empresa = Empresa::where('app_id', $app_id)->get();
        if(count($empresa) > 0)
        {
            $data = Empresa::find($empresa->first()->id);
        }else
        {
            $data = [];
        }
       
        
        return view('backend.view.empresa', ['documentos' => $documentos, 'monedas'=>$monedas, 'responsabilidads'=>$responsabilidads, 'personas'=>$personas, 'empresa'=>$empresa, 'data'=>$data]);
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
    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $request['user_id'] = \Auth::User()->id;
        $pais_id = 1;
        $departamento_id = 1;
        $ciudad_id = 1;

        $rules = [
            'nombre'    => 'required',            
            'documento' => 'required|unique:datos',
            'documento_id' => 'required',
            'responsabilidad_id' => 'required',
            'persona_id' => 'required',
            'moneda_id' => 'required',
        ];

        $correo = $request['count_correo']; 
        foreach(range(0, $correo) as $index) {
            if($index > 0)
            {
                $rules['correo.' . $index] = 'required';
            }
        }

        $telefono = $request['count_telefono']; 
        foreach(range(0, $telefono) as $index) {
            if($index > 0)
            {
                $rules['telefono.' . $index] = 'required';
            }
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
            if($nbr2<>null)
            {
                $img = Request::file('image');
                $url = '/img/app';
                $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                $imagen         = new Archivo();
                $imagen->nombre = $filename;
                $imagen->url    = $url;
                $imagen->tipo   = 'png';
                if($imagen->save())
                {
                    $imagen_id = $imagen->id;
                    \Storage::disk('app')->put($filename,  \File::get($img)); 
                    $request['archivo_id'] = $imagen_id;
                    $id = Empresa::create($request)->id;
                    $empresa = Empresa::find($id);
                    if($id) 
                    {
                        foreach ($request['correo'] as $correo) {
                            if(!empty($correo)){
                                $correo_id = Correo::create(['nombre'=>$correo])->id;
                                $empresa->correo()->attach($correo_id);
                            }
                        }

                        foreach ($request['telefono'] as $telefono) {
                            if(!empty($telefono)){
                                $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                $empresa->telefono()->attach($telefono_id);
                            }
                        }

                        if((!empty($request['direccion'])) OR (!empty($request['departamento_id'])) OR (!empty($request['municipio_id'])))
                        {
                            $direccion_id = Direccion::create(['descripcion'=>$request['direccion'], 'pais_id'=> $pais_id, 'departamento_id' => $request['departamento_id'], 'ciudad_id' => $request['municipio_id']])->id;
                            $empresa->direccion()->attach($direccion_id, ['descripcion'=>$request['direccion']]);
                        }
                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                    }
                }
            }else
            {
                $id = Empresa::create($request)->id;
                $empresa = Empresa::find($id);
                if($id) 
                {
                        foreach ($request['correo'] as $correo) {
                            if(!empty($correo)){
                                $correo_id = Correo::create(['nombre'=>$correo])->id;
                                $empresa->correo()->attach($correo_id);
                            }
                        }

                        foreach ($request['telefono'] as $telefono) {
                            if(!empty($telefono)){
                                $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                $empresa->telefono()->attach($telefono_id);
                            }
                        }
                        if((!empty($request['direccion'])) OR (!empty($request['departamento_id'])) OR (!empty($request['municipio_id'])))
                        {
                            $direccion_id = Direccion::create(['descripcion'=>$request['direccion'], 'pais_id'=> $pais_id, 'departamento_id' => $request['departamento_id'], 'ciudad_id' => $request['municipio_id']])->id;
                            $empresa->direccion()->attach($direccion_id, ['descripcion'=>$request['direccion']]);
                        }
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
        //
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
        
        $id = $request['id'];
        $empresa = Empresa::find($id);
        $request['app_id'] = \Auth::User()->app_id;
        $request['user_id'] = \Auth::User()->id;
        $pais_id = 1;
        $departamento_id = 1;
        $ciudad_id = 1;

        $rules = [
            'nombre'    => 'required',            
            'documento' => 'required|unique:datos',
            'documento_id' => 'required',
            'responsabilidad_id' => 'required',
            'persona_id' => 'required',
            'moneda_id' => 'required',
        ];

        if (count($empresa->correo) < 1)
        {
            $correo = $request['count_correo']; 
            foreach(range(0, $correo) as $index) {
                if($index > 0)
                {
                    $rules['correo.' . $index] = 'required';
                }
            }
        }

        if (count($empresa->telefono) < 1)
        {
            $telefono = $request['count_telefono']; 
            foreach(range(0, $telefono) as $index) {
                if($index > 0)
                {
                    $rules['telefono.' . $index] = 'required';
                }
            }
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
            if($nbr2<>null)  //imagen
            {
                $img = Request::file('image');
                $url = '/img/app';
                if(!empty($empresa->archivo_id))
                {
                    $filename = $empresa->archivo->nombre;
                    $imagen = Archivo::find($empresa->archivo->id);
                    $imagen->nombre = $filename;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';
                    
                }else
                {
                    $filename = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                    $imagen         = new Archivo();
                    $imagen->nombre = $filename;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';
                }                
               
                if($imagen->save())
                {
                    $imagen_id = $imagen->id;
                    \Storage::disk('app')->put($filename,  \File::get($img)); 
                    $request['archivo_id'] = $imagen_id;
                    
                    $empresa->fill($request); 
                    if($empresa->save())
                    {
                        if (count($empresa->correo) > 0)//cambiar correo
                        {
                            //ELMINAR TODOS
                            foreach($empresa->correo AS $item)
                            {
                                $correo = Correo::find($item->id);
                                $delete = $correo->delete();
                                $empresa->correo()->detach($item->id);
                            }
    
                            //AGREGAR NUEVOS
                            foreach ($request['correo'] as $correo) {
                                if(!empty($correo)){
                                    $correo_id = Correo::create(['nombre'=>$correo])->id;
                                    $empresa->correo()->attach($correo_id);
                                }
                            }
                        }else //CREAR
                        {
                            foreach ($request['correo'] as $correo) {
                                if(!empty($correo)){
                                    $correo_id = Correo::create(['nombre'=>$correo])->id;
                                    $empresa->correo()->attach($correo_id);
                                }
                            }
                        }
    
                        //TELEFONO
                        if (count($empresa->telefono) > 0)//cambiar correo
                        {
                            //ELMINAR TODOS
                            foreach($empresa->telefono AS $item)
                            {
                                $telefono = Telefono::find($item->id);
                                $delete = $telefono->delete();
                                $empresa->telefono()->detach($item->id);
                            }
    
                            //AGREGAR NUEVOS
                            foreach ($request['telefono'] as $telefono) {
                                if(!empty($telefono)){
                                    $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                    $empresa->telefono()->attach($telefono_id);
                                }
                            }
                        }else //CREAR
                        {
                            foreach ($request['telefono'] as $telefono) {
                                if(!empty($telefono)){
                                    $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                    $empresa->telefono()->attach($telefono_id);
                                }
                            }
                        }
                        return response()->json(['success' => true, 'message' => 'Guardando datos']);
                    }
                }
            }else
            {
                $empresa->fill($request); 
                if($empresa->save())
                {
                    if (count($empresa->correo) > 0)//cambiar correo
                    {
                        //ELMINAR TODOS
                        foreach($empresa->correo AS $item)
                        {
                            $correo = Correo::find($item->id);
                            $delete = $correo->delete();
                            $empresa->correo()->detach($item->id);
                        }

                        //AGREGAR NUEVOS
                        foreach ($request['correo'] as $correo) {
                            if(!empty($correo)){
                                $correo_id = Correo::create(['nombre'=>$correo])->id;
                                $empresa->correo()->attach($correo_id);
                            }
                        }
                    }else //CREAR
                    {
                        foreach ($request['correo'] as $correo) {
                            if(!empty($correo)){
                                $correo_id = Correo::create(['nombre'=>$correo])->id;
                                $empresa->correo()->attach($correo_id);
                            }
                        }
                    }

                    //TELEFONO
                    if (count($empresa->telefono) > 0)//cambiar correo
                    {
                        //ELMINAR TODOS
                        foreach($empresa->telefono AS $item)
                        {
                            $telefono = Telefono::find($item->id);
                            $delete = $telefono->delete();
                            $empresa->telefono()->detach($item->id);
                        }

                        //AGREGAR NUEVOS
                        foreach ($request['telefono'] as $telefono) {
                            if(!empty($telefono)){
                                $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                $empresa->telefono()->attach($telefono_id);
                            }
                        }
                    }else //CREAR
                    {
                        foreach ($request['telefono'] as $telefono) {
                            if(!empty($telefono)){
                                $telefono_id = Telefono::create(['nombre'=>$telefono])->id;
                                $empresa->telefono()->attach($telefono_id);
                            }
                        }
                    }
                    return response()->json(['success' => true, 'message' => 'Guardando información ...']);
                }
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
        //
    }
}
