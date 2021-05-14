<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Marca;
use App\Lib\Functions;

class MarcaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function newFormModal()
    {
        return view('backend.form.newMarca', ['modal'=>true]);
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
        $rules = [
            'nombre' => 'required',
        ];

        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $id = Marca::create($request)->id;
            if($id) 
            {
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }  
        }
    }

    public function select2()
    {
        $app_id = \Auth::User()->app_id;
        $modulo_id = Request::get('modulo_id');       
        $page = Request::get('page');       
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        $breeds = \DB::table('marcas AS M')
                    ->where('M.nombre', 'LIKE',  '%' . Request::get("term"). '%')                       
                        ->where('M.app_id', $app_id)
                                ->where('M.deleted_at', NULL)
                                    ->select('M.nombre AS text', 'M.id')
                                        ->orderBy('M.nombre')
                                            ->skip($offset)
                                                ->take($resultCount)
                                                    ->get();
        $count = Count(\DB::table('marcas AS M')
            ->where('M.nombre', 'LIKE',  '%' . Request::get("term"). '%')                       
                ->where('M.app_id', $app_id)
                        ->where('M.deleted_at', NULL)
                            ->select('M.nombre AS text', 'M.id')
                                ->orderBy('M.nombre')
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
