<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tempventa extends Model
{
    use SoftDeletes;
    protected $table = 'tempventas';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'producto_id', 'bodega_id', 'impuesto_id', 'descuento', 'cantidad', 'precio', 'subtotal', 'total', 'descripcion', 'codigo'];

    public function producto(){
        return $this->belongsTo('App\Models\Backend\Producto');
    }

    public function impuesto(){
        return $this->belongsTo('App\Models\Backend\Impuesto');
    }

    public static function resumen($request=null)
    {
        $arreglo = [];
        if (trim($request) != '') 
        {
            $codigo = $request;
            //$codigo = 'u86KAUyce1';
            $total =  \DB::table('tempventas')->where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('total');
            $cantidad = \DB::table('tempventas')->where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('cantidad');
            $subtotal = \DB::table('tempventas')->where('app_id', \Auth::User()->app_id)->where('codigo', $codigo)->sum('subtotal');
            $total_descuento = \DB::table('tempventas AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', $codigo)
                        ->selectRaw('(T.precio * T.descuento)/100 as total_descuento')
                            ->get('total_descuento');
            
            $total_impuesto = \DB::table('tempventas AS T')
                ->where('T.app_id', \Auth::User()->app_id)
                    ->where('T.codigo', '=', ''.$codigo.'')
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

}
