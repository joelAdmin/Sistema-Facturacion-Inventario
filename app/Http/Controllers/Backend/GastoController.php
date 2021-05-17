<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Tipogasto;
use App\Models\Backend\Gasto;
use App\Lib\Functions;

class GastoController extends Controller
{
    
    public function index()
    {
        return view('backend.view.gasto');
    }

    public function newFormTipogasto()
    {
        return view('backend.form.newTipogasto', ['modal'=>true]);
    }

    public function storeTipogasto(){
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;

        $rules = [
            'nombre' => 'required',
        ];
        

        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Tipogasto::create($request)->id;
            if($id) 
            {
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            } 
        }
    }

    public function tipogastoSelect2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('tipogastos AS C')
                        ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                                ->where('C.app_id', $app_id)                                    
                                   ->select('C.nombre AS text', 'C.id')
                                        ->orderBy('C.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
                                                    ->get();

        $count = Count(\DB::table('tipogastos AS C')
                    ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('C.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                            ->where('C.app_id', $app_id)                                    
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

    public function responsableSelect2()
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
    
    public function create()
    {
        //
    }

    public function store()
    {
        $request = Request::all();
        $request['app_id'] = \Auth::User()->app_id;
           
        $rules = [
            'nombre'       => 'required',
            'tipogasto_id' => 'required',
            'monto'        => 'required',
        ];
        if(!empty($request['monto'] )){
            $request['monto'] = Functions::decimalDB($request['monto']);
        }
         
        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Gasto::create($request)->id;
            if($id) 
            {
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            } 
        }
    }

    public function listTable(){
        $gastos = Gasto::where('app_id', \Auth::User()->app_id)->get();
        $arreglo =array();
        $responsable='';
        $sumatotal=0;
        foreach($gastos as $dato)
        {
            if($dato->status == 1)
            {
                $sumatotal += $dato->monto;
            }
            if(!is_null($dato->dato_id ))
            {
                $responsable = $dato->dato->nombre;
            }
            array_push($arreglo, array('id' => $dato->id, 
                    'nombre'=>$dato->nombre, 
                        'monto'=> Functions::moneda($dato->monto),
                            'sumatotal'=> Functions::moneda($sumatotal),  
                                'responsable' => $responsable,
                                    'tipogasto' =>$dato->tipogasto->nombre ,
                                        'fecha'=>$dato->created_at, 
                                            'status' => $dato->status));                               
        }
        return datatables()->of($arreglo)->make(true);
    }

    public function show($id)
    {
        //
    }

    
    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function anular($id)
    {
        $dato = Gasto::find($id);
        $dato->status = 0;
        if($dato->save())
        {
            return response()->json($dato);
        }
    }
   
    public function destroy($id)
    {
        $dato = Gasto::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }

}
