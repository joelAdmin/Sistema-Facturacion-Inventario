<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venta extends Model
{
    use SoftDeletes;
    protected $table = 'ventas';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'user_id', 'cliente_id', 'tipoventa_id', 'tipoplazo_id', 'tipopago_id', 'codigo', 'impuesto', 'descuento', 'subtotal', 'cantidad', 'total', 'fecha', 'vencimiento', 'descripcion', 'status', 'anulada'];

    public function cliente(){
        return $this->belongsTo('App\Models\Backend\Cliente');
    }

    public function salida(){
        return $this->belongsToMany('App\Models\Backend\Salida', 'venta_salida');
    }

    public function producto(){
        return $this->belongsToMany('App\Models\Backend\Producto', 'venta_producto')->withPivot('user_id', 'app_id', 'producto_id', 'bodega_id', 'user_id', 'impuesto_id', 'descuento', 'cantidad', 'precio', 'subtotal', 'total', 'descripcion', 'cantidad');
    }

    public static function resumen($request=null)
    {
        $arreglo = [];
        if (trim($request) != '') 
        {
            $venta_id = $request;
            //$codigo = 'u86KAUyce1';
            $total =  \DB::table('venta_producto')->where('app_id', \Auth::User()->app_id)->where('venta_id', $venta_id)->sum('total');
            $cantidad = \DB::table('venta_producto')->where('app_id', \Auth::User()->app_id)->where('venta_id', $venta_id)->sum('cantidad');
            $subtotal = \DB::table('venta_producto')->where('app_id', \Auth::User()->app_id)->where('venta_id', $venta_id)->sum('subtotal');
            $total_descuento = \DB::table('venta_producto AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.venta_id', $venta_id)
                        ->selectRaw('(T.precio * T.descuento)/100 as total_descuento')
                            ->get('total_descuento');
            
            $total_impuesto = \DB::table('venta_producto AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.venta_id', '=', ''.$venta_id.'')
                        ->join('impuestos AS I', 'I.id', '=', 'T.impuesto_id')
                            //->selectRaw('(T.precio * I.porcentaje)/100 as total_impuesto')
                            //->select('I.nombre AS titulo', 'T.impuesto_id',  \DB::raw('SUM((T.precio * I.porcentaje)/100) as total_impuesto'))
                            ->select('I.nombre AS titulo', 'T.impuesto_id', \DB::raw('ROUND(I.porcentaje) AS porcentaje'), \DB::raw('ROUND(SUM((T.precio * ROUND(I.porcentaje))/100)) AS total_impuesto'))
                                ->groupBy('T.impuesto_id')
                                ->get();
            
            $impuestos =  0;
            
            foreach($total_impuesto AS $impuesto)
            {
                if(round($impuesto->total_impuesto) <> 0)
                {
                    $impuestos += $impuesto->total_impuesto;
                }
            }

            $descuento=0;
            foreach($total_descuento as $item){$descuento += $item->total_descuento;}

            //array_push($arreglo, ['decuento' => $descuento, 'subtotal' => $subtotal, 'total' => $total, 'impuesto' => $impuestos]);
            $arreglo = ['cantidad'=>$cantidad, 'descuento' => $descuento, 'subtotal' => $subtotal, 'total' => $total, 'impuesto' => $impuestos];
            return $arreglo;
           // $query = DB::table('notices')->join('images_notices', 'notices.id_Not', '=', 'images_notices.id_not')->join('images', 'images.id_Img', '=', 'images_notices.id_img')->leftjoin('commits_notices_users', 'notices.id_Not', '=', 'commits_notices_users.id_not')->where('notices.id_Not', "=", $request)->where('notices.deleted_at', "=", null);
        }else
        {
            return $arreglo;
        }
    }

    public static function totalVenta($request=null, $anio=null)
    {
        $total = [];
        if (trim($request) != '') 
        {
            if(is_null($anio))
            {
                $anio  = date('Y');
            }else
            {
                $anio  = $anio;
            }
            $result = \DB::table('ventas')
                ->select(\DB::raw('COUNT(cantidad) AS cantidad'), \DB::raw('SUM(total) AS total'))
                    ->where('app_id', $request)
                        ->where('deleted_at', null)
                            ->where('anulada', 0)
                                ->whereYear('fecha', $anio)
                                    ->get(); 
            return $result;
        }else{
            return $total;
        }
    }

    public static function totalVentaHoy($request=null)
    {
        $total = [];
        $fecha = date('Y-m-d');
        if (trim($request) != '') 
        {
            $result = \DB::table('ventas')
                ->select(\DB::raw('COUNT(cantidad) AS cantidad'), \DB::raw('SUM(total) AS total'))
                    ->where('app_id', $request)
                        ->whereDate('fecha', $fecha)
                            ->where('deleted_at', null)
                                ->where('anulada', 0)
                                    ->get(); 
            return $result;
        }else{
            return $total;
        }
    }

    public static function totalVentaDate($request=null, $fecha=null)
    {
        $total = [];
       
        if (trim($request) != '') 
        {
            if(is_null($fecha))
            {
                $fecha = date('Y-m-d');
            }else
            {
                $fecha  = $fecha;
            }
            $result = \DB::table('ventas')
                ->select(\DB::raw('COUNT(cantidad) AS cantidad'), \DB::raw('SUM(total) AS total'))
                    ->where('app_id', $request)
                        ->whereDate('fecha', $fecha)
                            ->where('deleted_at', null)
                                ->where('anulada', 0)
                                    ->get(); 
            return $result;
        }else{
            return $total;
        }
    }
}
