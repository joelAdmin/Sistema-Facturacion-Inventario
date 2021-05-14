<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Cpago;
use App\Models\Backend\Compra;
use App\Models\Backend\Proveedore;
use App\Lib\Functions;
use App\Rules\MontoCpago;
use App\User;


class CpagoController extends Controller
{
    
    public function index()
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        return view('backend.view.cpago', ['tipopagos'=>$tipopagos]);
    }

    public function newForm($id)
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $cpago = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $id)->get();
        $compra = Compra::where('app_id', '=', $app_id)->where('id', '=', $id)->get();
        $c_abonado =  $cpago->sum('monto');
       
        return view('backend.form.newCpagoModal', ['tipopagos'=>$tipopagos, 'cpago'=>$cpago, 'c_abonado'=>$c_abonado, 'compra'=>$compra]);
    }
    
    public function listTable(){
        $compras = Compra::where('app_id', \Auth::User()->app_id)->where('tipoplazo_id', '<>', 1)->get();
        $arreglo =array();
        $sumatotal = 0;
        $sumaabono = 0;
        foreach($compras as $dato)
        {
           $sumatotal += $dato->total;
            $proveedore = Proveedore::find($dato->proveedore_id);
            $resumen = Compra::resumen($dato->id); 
            $user = User::find($dato->user_id);
            $cpago = Cpago::where('app_id', \Auth::User()->app_id)->where('compra_id', $dato->id)->get();
            foreach($cpago as $item)
            {
                $sumaabono += $item->monto;
            }
            //$sumaabono += $cpago->first()->monto;
            //$totalabonado = Cpago::where('app_id', \Auth::User()->app_id)->sum('monto');
           
            $resumenCpago = Cpago::resumen($dato->id);
            array_push($arreglo, array('id' => $dato->id, 
                            'porce_deuda'=>$resumenCpago['porce_deuda'],
                                'porce_abonado'=>$resumenCpago['porce_abonado'],
                                    'dato'=>$dato,
                                        'cpago'=>$cpago,
                                            'cpagoCount'=>$cpago->count(),
                                                'proveedore'=> $proveedore->dato->apellido.' '.$proveedore->dato->nombre,
                                                    'codigo'=>$dato->codigo, 
                                                        'total'=> Functions::moneda($dato->total), 
                                                            'sumatotal'=> Functions::moneda($sumatotal),
                                                                //'totalabonado'=> Functions::moneda($totalabonado),
                                                                    'sumaabono'=> Functions::moneda($sumaabono),
                                                                    'sumaabonoporce'=> round(($sumaabono)*100/$sumatotal),
                                                                    'sumapendiente'=> Functions::moneda(($sumatotal-$sumaabono)),
                                                                    'sumapendienteporce'=> round((($sumatotal-$sumaabono))*100/$sumatotal),
                                                                    'responsable' => $user->name, 
                                                                        'producto'=>$dato->producto, 
                                                                            'status' => $dato->status,
                                                                                'anulada' => $dato->anulada,
                                                                                    'cantidad' => $resumen['cantidad'],
                                                                                        'impuesto' => Functions::moneda($resumen['impuesto']),
                                                                                            'descuento' => Functions::moneda($resumen['descuento']),
                                                                                                'subtotal' => Functions::moneda($resumen['subtotal']),
                                                                                                    'fecha'=>$dato->fecha));
        }
        return datatables()->of($arreglo)->make(true);
    }

    public function create()
    {
        //
    }

    
    public function storeModal()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $user_id = \Auth::User()->id;
        $compra_id = $request['id'];
        if(!empty($request['monto'] )){
            $request['monto'] = Functions::decimalDB($request['monto']);
        }
        $rules = [
            'monto'       => [
                'required',
                new MontoCpago($compra_id, $request['monto']),
            ],
            'medio'       => 'required',
            'descripcion' => 'required',
        ];
        
         
        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            if(empty($request['fecha']))
            {                
                $request['fecha']  =   date("y-m-d");
                //$request['fechatime']  =   date("y-m-d");
            }else
            {
                $request['fecha']  =   $request['fecha'];
                //$request['fechatime']  =   $request['fecha'];
            } 
            $request['compra_id'] = $compra_id;
            $request['app_id'] = $app_id;
            $request['tipopago_id'] = $request['medio'];
            $request['user_id'] = $user_id;
            $request['status'] = 1;
            $id = Cpago::create($request)->id;
            if(!empty($id))
            {
                $compra = Compra::find($compra_id);
                $cpago = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $compra->id)->get();
                $c_abonado =  $cpago->sum('monto');
                if($compra->total == $c_abonado)
                {
                    $compra->status = 1;
                    $compra->save();
                }
                return response()->json(['success' => true, 'message' => 'El item se agrego correctamente.']);
            } 
        }
    }

    public function store()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $user_id = \Auth::User()->id;
        $compra_id = $request['factura'];
        if(!empty($request['monto'] )){
            $request['monto'] = Functions::decimalDB($request['monto']);
        }
        $rules = [
            'monto'       => [
                'required',
                new MontoCpago($compra_id, $request['monto']),
            ],
            'medio'       => 'required',
            'descripcion' => 'required',
            'factura' => 'required',
        ];
        
         
        $validator = Validator::make($request, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails())
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            if(empty($request['fecha']))
            {                
                $request['fecha']  =   date("y-m-d");
                //$request['fechatime']  =   date("y-m-d");
            }else
            {
                $request['fecha']  =   $request['fecha'];
                //$request['fechatime']  =   $request['fecha'];
            } 
            $request['compra_id'] = $compra_id;
            $request['app_id'] = $app_id;
            $request['tipopago_id'] = $request['medio'];
            $request['user_id'] = $user_id;
            $request['status'] = 1;
            $id = Cpago::create($request)->id;
            if(!empty($id))
            {
                $compra = Compra::find($compra_id);
                $cpago = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $compra->id)->get();
                $c_abonado =  $cpago->sum('monto');
                if($compra->total == $c_abonado)
                {
                    $compra->status = 1;
                    $compra->save();
                }
                return response()->json(['success' => true, 'message' => 'El abono fue se registro de manera exitosa.']);
            } 
        }
    }

    public function show($id)
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $cpago = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $id)->get();
        $compra = Compra::where('app_id', '=', $app_id)->where('id', '=', $id)->get();
        $c_abonado =  $cpago->sum('monto');
        $porce_abonado = round(($c_abonado*100)/$compra->first()->total);

        $deuda = Functions::moneda(abs($c_abonado - $compra->first()->total));
        $porce_deuda = round((($compra->first()->total - $c_abonado)*100)/$compra->first()->total);
       
        return response()->json(['success'=>true, 'abonado'=>Functions::moneda($c_abonado), 'porce_abonado'=>$porce_abonado, 'deuda'=>$deuda, 'porce_deuda'=>$porce_deuda, 'total'=>Functions::moneda($compra->first()->total)]);
    }
    
    public function showModal($id)
    {
        $app_id = \Auth::User()->app_id;
        $cpago = Cpago::find($id);
        $compra = Compra::where('app_id', '=', $app_id)->where('id', '=', $cpago->compra_id)->get();
        $cpagos = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $cpago->compra_id)->get();
       
        $c_suma =  $cpagos->sum('monto');
       
       return view('backend.view.showModalCpago', ['vpago'=>$cpago, 'venta'=>$compra, 'v_suma'=>$c_suma]);
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        $cpago = Cpago::find($id);
        $compra = Compra::find($cpago->compra_id);
        if($compra->status==1)
        {
            $compra->status = 0;
            $compra->save();
        }
        $cpago->delete();
        return response()->json(true);
    }
}
