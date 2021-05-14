<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Archivo;
use App\Models\Backend\Bodega;
use App\Lib\Functions;
use App\Rules\CodigoBodega;

class BodegaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.view.bodega');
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
        $datos = Bodega::where('app_id', $app_id)->get();
        //$datos = Bodega::all();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'nombre' => $dato->nombre, 'codigo' => $dato->codigo, 'descripcion'=>$dato->descripcion, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $rules = [
            'nombre' => 'required',
            'codigo'       => ['required', new CodigoBodega($request['codigo'], \Auth::User()->app_id, null)],
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Bodega::create($request)->id;
            if($id)
            {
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
        $data = Bodega::find($id);
        return view('backend.form.editarBodega', ['data' => $data]);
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
            'nombre' => 'required',
            'codigo' => ['required', new CodigoBodega($request['codigo'], \Auth::User()->app_id, $id)],
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $bodega = Bodega::find($id);
            $bodega->fill($request);
            if($bodega->save())
            {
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
        $dato = Bodega::find($id);
        if(!empty($dato->producto()->count()))
        {
           return response()->json(['error'=>true, 'color'=>'red', 'fa'=>'fa fa-exclamation-triangle', 'title'=>'Operación fallida', 'theme'=>'material', 'message'=>'El Item no puede ser eliminado debido a que se encuentra en uso en el sistema, por favor contacte su administrador de sistema, gracias.']); 
        }else
        {
            $delete = $dato->delete();
            return response()->json($delete);
        }
    }
}
