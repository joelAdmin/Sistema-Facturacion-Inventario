<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Vpago;
use App\Models\Backend\Venta;
use App\Models\Backend\Cliente;
use App\Lib\Functions;
use App\Rules\MontoVpago;
use App\User;

class VpagoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        return view('backend.view.vpago', ['tipopagos'=>$tipopagos]);
    }

    public function newForm($id)
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $vpago = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $id)->get();
        $venta = Venta::where('app_id', '=', $app_id)->where('id', '=', $id)->get();
        $v_abonado =  $vpago->sum('monto');
       
        return view('backend.form.newVpagoModal', ['tipopagos'=>$tipopagos, 'vpago'=>$vpago, 'v_abonado'=>$v_abonado, 'venta'=>$venta]);
    }

    public function create()
    {
       
    }

    public function listTable(){
        $ventas = Venta::where('app_id', \Auth::User()->app_id)->where('tipoplazo_id', '<>', 1)->get();
        $arreglo =array();
        $sumatotal = 0;
        $sumaabono = 0;
        foreach($ventas as $dato)
        {
           // $bodega = Bodega::find($dato->bodega_id);
           $sumatotal += $dato->total;
            $cliente = Cliente::find($dato->cliente_id);
            $resumen = Venta::resumen($dato->id); 
            $user = User::find($dato->user_id);
            $vpago = Vpago::where('app_id', \Auth::User()->app_id)->where('venta_id', $dato->id)->get();
            /*$suma_abonado =  $vpago->sum('monto');
            $porce_abonado = round(($suma_abonado*100)/$dato->first()->total);
            $porce_deuda = round((($dato->first()->total - $suma_abonado)*100)/$dato->first()->total);*/
            foreach($vpago as $item)
            {
                $sumaabono += $item->monto;
            }
            $resumenVpago = Vpago::resumen($dato->id);
            array_push($arreglo, array('id' => $dato->id, 
                            'porce_deuda'=>$resumenVpago['porce_deuda'],
                                'porce_abonado'=>$resumenVpago['porce_abonado'],
                                    'dato'=>$dato,
                                        'vpago'=>$vpago,
                                            'vpagoCount'=>$vpago->count(),
                                                'cliente'=> $cliente->dato->apellido.' '.$cliente->dato->nombre,
                                                    'codigo'=>$dato->codigo, 
                                                        'total'=> Functions::moneda($dato->total), 
                                                            'sumatotal'=> Functions::moneda($sumatotal),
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

    public function store()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $user_id = \Auth::User()->id;
        $venta_id = $request['factura'];
        if(!empty($request['monto'] )){
            $request['monto'] = Functions::decimalDB($request['monto']);
        }
        $rules = [
            'monto'       => [
                'required',
                new MontoVpago($venta_id, $request['monto']),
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
            $request['venta_id'] = $venta_id;
            $request['app_id'] = $app_id;
            $request['tipopago_id'] = $request['medio'];
            $request['user_id'] = $user_id;
            $request['status'] = 1;
            $id = Vpago::create($request)->id;
            if(!empty($id))
            {
                $venta = Venta::find($venta_id);
                $vpago = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $venta->id)->get();
                $v_abonado =  $vpago->sum('monto');
                if($venta->total == $v_abonado)
                {
                    $venta->status = 1;
                    $venta->save();
                }
                return response()->json(['success' => true, 'message' => 'El abono fue se registro de manera exitosa.']);
            } 
        }
    }
    public function storeModal()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $user_id = \Auth::User()->id;
        $venta_id = $request['id'];
        if(!empty($request['monto'] )){
            $request['monto'] = Functions::decimalDB($request['monto']);
        }
        $rules = [
            'monto'       => [
                'required',
                new MontoVpago($venta_id, $request['monto']),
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
            $request['venta_id'] = $venta_id;
            $request['app_id'] = $app_id;
            $request['tipopago_id'] = $request['medio'];
            $request['user_id'] = $user_id;
            $request['status'] = 1;
            $id = Vpago::create($request)->id;
            if(!empty($id))
            {
                $venta = Venta::find($venta_id);
                $vpago = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $venta->id)->get();
                $v_abonado =  $vpago->sum('monto');
                if($venta->total == $v_abonado)
                {
                    $venta->status = 1;
                    $venta->save();
                }
                return response()->json(['success' => true, 'message' => 'El abono fue se registro de manera exitosa.']);
            } 
        }
    }

    public function show($id)
    {
        $app_id = \Auth::User()->app_id;
        $tipopagos = Tipopago::where('app_id', '=', $app_id)->pluck('nombre', 'id');
        $vpago = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $id)->get();
        $venta = Venta::where('app_id', '=', $app_id)->where('id', '=', $id)->get();
        $v_abonado =  $vpago->sum('monto');
        $porce_abonado = round(($v_abonado*100)/$venta->first()->total);

        $deuda = Functions::moneda(abs($v_abonado - $venta->first()->total));
        $porce_deuda = round((($venta->first()->total - $v_abonado)*100)/$venta->first()->total);
       
        return response()->json(['success'=>true, 'abonado'=>Functions::moneda($v_abonado), 'porce_abonado'=>$porce_abonado, 'deuda'=>$deuda, 'porce_deuda'=>$porce_deuda, 'total'=>Functions::moneda($venta->first()->total)]);
    }

    public function showModal($id)
    {
        $app_id = \Auth::User()->app_id;
        $vpago = Vpago::find($id);
        $venta = Venta::where('app_id', '=', $app_id)->where('id', '=', $vpago->venta_id)->get();
        $vpagos = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $vpago->venta_id)->get();
       
        $v_suma =  $vpagos->sum('monto');
       /* $porce_abonado = round(($v_suma*100)/$venta->first()->total);

        $deuda = Functions::moneda(abs($v_suma - $venta->first()->total));
        $porce_deuda = round((($venta->first()->total - $v_suma)*100)/$venta->first()->total);*/
       
       return view('backend.view.showModalVpago', ['vpago'=>$vpago, 'venta'=>$venta, 'v_suma'=>$v_suma]);
    }

   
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
        $vpago = Vpago::find($id);
        $venta = Venta::find($vpago->venta_id);
        if($venta->status==1)
        {
            $venta->status = 0;
            $venta->save();
        }
        $vpago->delete();
        return response()->json(true);
    }
}
