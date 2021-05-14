<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Lib\Functions;

class Cpago extends Model
{
    use SoftDeletes;
    protected $table = 'cpagos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'user_id', 'compra_id', 'tipopago_id', 'deuda', 'monto', 'descripcion', 'nota', 'status', 'fecha', 'fechatime'];

    public static function resumen($request=null)
    {
        $result = [];       
        if (trim($request) != '') 
        {
            $app_id = \Auth::User()->app_id;
            $cpago =  \DB::table('cpagos')->where('deleted_at', null)->where('app_id', '=', $app_id)->where('compra_id', '=', $request)->get();
            $compra = \DB::table('compras')->where('deleted_at', null)->where('app_id', '=', $app_id)->where('id', '=', $request)->get();
            $c_abonado =  $cpago->sum('monto');
            
            if($compra->first()->total<>0){
                $porce_abonado = round(($c_abonado*100)/$compra->first()->total);
            }else{
                $porce_abonado = 0;
            }           
               
            $deuda = Functions::moneda(abs($c_abonado - $compra->first()->total));
            if($compra->first()->total<>0)
            {
                $porce_deuda = round((($compra->first()->total - $c_abonado)*100)/$compra->first()->total);
            }else{
                $porce_deuda = 0;
            }
            $result = ['totalabonado'=>$c_abonado, 'porce_abonado'=>$porce_abonado, 'totaldeuda'=>$deuda, 'porce_deuda'=>$porce_deuda, 'totalcompra'=>$compra->first()->total];
            return $result;
        }else{
            return $result;
        }
    }
}
