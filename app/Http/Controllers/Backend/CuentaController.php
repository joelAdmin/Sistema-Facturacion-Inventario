<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Cuenta;
use App\Lib\Functions;

class CuentaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.view.cuenta');
    }

    public function newForm()
    {
        return view('backend.form.newCuenta', ['modal'=>true]);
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
        $datos = Cuenta::where('app_id', $app_id)->get();
        //$datos = Cuenta::all();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'nombre' => $dato->nombre, 'codigo' => $dato->codigo, 'monto'=>Functions::moneda($dato->monto), 'descripcion'=>$dato->descripcion, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
        $request['user_id'] = \Auth::User()->id;
        $rules = [
            'nombre' => 'required',
            'codigo' => 'required|unique:cuentas',
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Cuenta::create($request)->id;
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
        $data = Cuenta::find($id);
        return view('backend.form.editCuenta', ['data' => $data]);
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
            'codigo' => 'required|unique:cuentas,codigo,'.$id.'',
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $bodega = Cuenta::find($id);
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
        $dato = Cuenta::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }
}
