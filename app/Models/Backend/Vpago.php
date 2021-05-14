<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Lib\Functions;

class Vpago extends Model
{
    use SoftDeletes;
    protected $table = 'vpagos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'user_id', 'venta_id', 'tipopago_id', 'deuda', 'monto', 'descripcion', 'nota', 'status', 'fecha', 'fechatime'];

    public static function resumen($request=null)
    {
        $result = [];       
        if (trim($request) != '') 
        {
            $app_id = \Auth::User()->app_id;
            $vpago =  \DB::table('vpagos')->where('deleted_at', null)->where('app_id', '=', $app_id)->where('venta_id', '=', $request)->get();
            $venta = \DB::table('ventas')->where('deleted_at', null)->where('app_id', '=', $app_id)->where('id', '=', $request)->get();
            $v_abonado =  $vpago->sum('monto');
            
            if($venta->first()->total<>0)
            {
                $porce_abonado = round(($v_abonado*100)/$venta->first()->total);
            }else
            {
                $porce_abonado = 0;
            }           
                            
            $deuda = Functions::moneda(abs($v_abonado - $venta->first()->total));
             
            if($venta->first()->total<>0)
            {
                $porce_deuda = round((($venta->first()->total - $v_abonado)*100)/$venta->first()->total);
            }else
            {
                $porce_deuda = 0;
            }
            $result = ['totalabonado'=>$v_abonado, 'porce_abonado'=>$porce_abonado, 'totaldeuda'=>$deuda, 'porce_deuda'=>$porce_deuda, 'totalventa'=>$venta->first()->total];
            return $result;
        }else{
            return $result;
        }
    }
}
