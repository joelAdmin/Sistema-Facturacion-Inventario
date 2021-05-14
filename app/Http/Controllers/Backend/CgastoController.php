<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Cgasto;
use App\Models\Backend\Categoria;
use App\Models\Backend\Modulo;   
use App\Models\Backend\Cuenta; 
use App\Rules\MontoCgasto;
use App\Lib\Functions;

class CgastoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $app_id = \Auth::User()->app_id;
        $categorias = Categoria::where('app_id', $app_id)->pluck('id', 'nombre');
        $cuentas = Cuenta::where('app_id', $app_id)->pluck('id', 'nombre');
        return view('backend.view.cgasto', ['categorias'=>$categorias, 'cuentas'=>$cuentas]);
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
        $monto = Functions::decimalDB($request['monto']);
        
        $rules = [
            'cuenta_id' => ['required', new MontoCgasto($request['cuenta_id'], $monto),],
            'categoria_id' => 'required',
            'monto'=>'required',
            //'cuenta_id' => 'required',
        ];
       
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $request['monto'] = Functions::decimalDB($request['monto']);
            $id = Cgasto::create($request)->id;
            if($id)
            {
                $cgasto  = Cgasto::find($id);
                $cuenta_id = $request['cuenta_id'];//$cgasto->cuenta_id;
                $cuenta = Cuenta::find($cuenta_id);
                //$total = $cuenta->sum('monto') + $cingreso->monto;
                $cuenta->decrement('monto', $cgasto->monto);
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }
    }

    public function listTable()
    {
        $app_id = \Auth::User()->app_id;
        $datos = Cgasto::where('app_id', $app_id)->get();
        //$datos = Cgasto::all();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'monto' => Functions::moneda($dato->monto), 'cuenta' => '['.$dato->cuenta->codigo.']-'.$dato->cuenta->nombre.' ['.Functions::moneda($dato->cuenta->monto).'] ', 'categoria' => $dato->categoria->nombre, 'descripcion'=>$dato->descripcion, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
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
        $categorias = Categoria::where('app_id', $app_id)->pluck('nombre', 'id');
        $cuentas = Cuenta::where('app_id', $app_id)->pluck('nombre', 'id');
        $data = Cgasto::find($id);
        return view('backend.form.editCgasto', ['data' => $data, 'categorias'=>$categorias, 'cuentas'=>$cuentas]);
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
        $monto = Functions::decimalDB($request['monto']);
        $rules = [
            'monto'        => 'required',
            'categoria_id' => 'required',
            'descripcion'  => 'required',
            'cuenta_id'    => ['required', new MontoCgasto($request['cuenta_id'], $monto),],
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $request['monto'] = $monto;
            $dato = Cgasto::find($id);
            $cuenta = Cuenta::find($dato->cuenta_id); //cuenta del registro

            if($dato->cuenta_id == $request['cuenta_id']){            //sila cuenta es la misma  
                if($dato->monto <>  $monto){            
                    $cuenta->increment('monto', $dato->monto);      //restauramos el valor
                    $cuenta->decrement('monto', $monto);      //sumammos el nuevo monto
                }

                $dato->fill($request);
                if($dato->save())
                {
                    return response()->json(['success' => true, 'message' => 'Actulizando la misma']);
                }
            }else{ //sila cuenta es otra
                $cuenta->increment('monto', $dato->monto); //restauramos el valor en la cuenta anterior
                /** creo un nuevo gasto en la nueva cuenta */
                $dato->fill($request);
                if($dato->save())
                {
                    $cuentaNew = Cuenta::find($request['cuenta_id']);
                    $cuentaNew->decrement('monto', $monto);
                    return response()->json(['success' => true, 'message' => 'Actulizando otra']);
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
        $cgasto = Cgasto::find($id);
        $cuenta_id = $cgasto->cuenta_id;
        $cuenta = Cuenta::find($cuenta_id);
        //$total = $cuenta->sum('monto') + $cingreso->monto;
        $cuenta->increment('monto', $cgasto->monto);
        $delete = $cgasto->delete();
        return response()->json($delete);
    }
}
