<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Tipoimpuesto;
use App\Models\Backend\Impuesto;

class ImpuestoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }

    public function newForm()
    {
        $app_id = \Auth::User()->app_id;
        $tipoimpuestos = Tipoimpuesto::where('app_id', '=', $app_id)->pluck('nombre', 'id');
       return view('backend.form.newImpuesto', ['tipoimpuestos' => $tipoimpuestos]);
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
        if(isset($request['descripcion_impuesto']))
        {
            $request['descripcion'] = $request['descripcion_impuesto'];
        }
        $request['app_id'] = \Auth::User()->app_id;

        $rules = [
            'nombre'       => 'required|unique:impuestos',
            'tipoimpuesto_id' => 'required',
            'porcentaje'       => 'required'
        ];  

        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
             return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Impuesto::create($request);
            if($id)
            {
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }

    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('impuestos AS I')
                    ->where('I.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('I.app_id', $app_id)
                            ->where('deleted_at', null)
                                ->join('tipoimpuestos AS T', 'T.id', '=', 'I.tipoimpuesto_id')                               
                                    ->select(\DB::raw('CONCAT(I.nombre, " (", I.porcentaje, " % )") AS text'), 'I.id')
                                        ->orderBy('I.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
                                                    ->get();
        $count = Count(\DB::table('impuestos AS I')
                    ->where('I.nombre', 'LIKE',  '%' . Request::get("term"). '%')
                        ->where('I.app_id', $app_id)
                            ->where('deleted_at', null)
                                ->join('tipoimpuestos AS T', 'T.id', '=', 'I.tipoimpuesto_id')                               
                                    ->select(\DB::raw('CONCAT(I.nombre, " (", I.porcentaje, " % )") AS text'), 'I.id')
                                        ->orderBy('I.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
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
    public function update(Request $request, $id)
    {
        //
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
