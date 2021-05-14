<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Cingreso;
use App\Models\Backend\Categoria;
use App\Models\Backend\Modulo;   
use App\Models\Backend\Cuenta; 
use App\Lib\Functions;

class CingresoController extends Controller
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
        return view('backend.view.cingreso', ['categorias'=>$categorias, 'cuentas'=>$cuentas]);
    }

    public function listTable()
    {
        $app_id = \Auth::User()->app_id;
        $datos = Cingreso::where('app_id', $app_id)->get();
        //$datos = Cingreso::all();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'monto' => Functions::moneda($dato->monto),  'cuenta' => '['.$dato->cuenta->codigo.']-'.$dato->cuenta->nombre.' ['.Functions::moneda($dato->cuenta->monto).'] ', 'categoria' => $dato->categoria->nombre, 'descripcion'=>$dato->descripcion, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function select2Cuenta()
    {
        $app_id = \Auth::User()->app_id;
        //$modulo_id = Request::get('modulo_id');       
      
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('cuentas AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('C.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                            ->where('C.app_id', $app_id)
                                ->where('C.deleted_at', NULL)
                                    ->select(\DB::raw("CONCAT(C.nombre, ' / $',  C.monto) AS text")  , 'C.id') //select('C.nombre AS text', 'C.id')  
                                        ->orderBy('C.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
                                                    ->get();
        $count = Count(\DB::table('cuentas AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('C.codigo', 'LIKE',  '%' . Request::get("term"). '%')
                            ->where('C.app_id', $app_id)
                                ->where('C.deleted_at', NULL)
                                    ->select(\DB::raw("CONCAT(C.nombre, ' / $', C.monto) AS text")  , 'C.id') //->select('C.nombre AS text', 'C.id')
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

    public function select2Categoria()
    {
        $app_id = \Auth::User()->app_id;
        //$modulo_id = Request::get('modulo_id');       
      
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('categorias AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        //->where('C.modulo_id', $modulo_id)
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
                    //->where('C.modulo_id', $modulo_id)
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
        
        $rules = [
            'monto' => 'required',
            'categoria_id' => 'required',
            'cuenta_id' => 'required',
        ];
       
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $request['monto'] = Functions::decimalDB($request['monto']);
            $id = Cingreso::create($request)->id;
            if($id)
            {
                $cingreso  = Cingreso::find($id);
                $cuenta_id = $cingreso->cuenta_id;
                $cuenta = Cuenta::find($cuenta_id);
                //$total = $cuenta->sum('monto') + $cingreso->monto;
                $cuenta->increment('monto', $cingreso->monto);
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
        $app_id = \Auth::User()->app_id;
        $categorias = Categoria::where('app_id', $app_id)->pluck('nombre', 'id');
        $cuentas = Cuenta::where('app_id', $app_id)->pluck('nombre', 'id');
        $data = Cingreso::find($id);
        return view('backend.form.editCingreso', ['data' => $data, 'categorias'=>$categorias, 'cuentas'=>$cuentas]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /*
    public function update()
    {
        $request = Request::all();
        $id = (int) $request['id'];
        $rules = [
            'monto' => 'required',
            'categoria_id' => 'required',
            'cuenta_id' => 'required',
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $request['monto'] = Functions::decimalDB($request['monto']);
            $dato = Cingreso::find($id);
            if($dato->monto <> $request['monto']){
                $cuenta = Cuenta::find($dato->cuenta_id);
                $cuenta->decrement('monto', $dato->monto);       //restamos 
                $cuenta->increment('monto', $request['monto']); //sumammos el nuevo monto
            }
            $dato->fill($request);
            if($dato->save())
            {
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }
    }*/

    public function update()
    {
        $request = Request::all();
        $id = (int) $request['id'];
        $rules = [
            'monto' => 'required',
            'categoria_id' => 'required',
            'cuenta_id' => 'required',
        ];
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $request['monto'] = Functions::decimalDB($request['monto']);
            $dato = Cingreso::find($id);
            $cuenta = Cuenta::find($dato->cuenta_id);
            if($request['cuenta_id'] == $dato->cuenta_id)
            {
                if($dato->monto <> $request['monto']){
                    $cuenta->decrement('monto', $dato->monto);       //restamos 
                    $cuenta->increment('monto', $request['monto']); //sumammos el nuevo monto
                }
                $dato->fill($request);
                if($dato->save())
                {
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                }
            }else
            {
                $cuenta->decrement('monto', $dato->monto); //restauramos el valor en la cuenta anterior
                /** creo un nuevo gasto en la nueva cuenta */
                $dato->fill($request);
                if($dato->save())
                {
                    $cuentaNew = Cuenta::find($request['cuenta_id']);
                    $cuentaNew->increment('monto', $request['monto']);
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
        $cingreso = Cingreso::find($id);
        $cuenta_id = $cingreso->cuenta_id;
        $cuenta = Cuenta::find($cuenta_id);
        //$total = $cuenta->sum('monto') + $cingreso->monto;
        $cuenta->decrement('monto', $cingreso->monto);
        $delete = $cingreso->delete();
        return response()->json($delete);
    }
}
