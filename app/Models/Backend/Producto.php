<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;
    protected $table = 'productos';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['app_id', 'categoria_id', 'subcategoria_id', 'marca_id', 'modelo_id', 'color', 'size_id', 'nombre', 'codigo', 'precio', 'preciocompra', 'descripcion', 'descuento', 'valdescuento', 'fechavence', 'status'];
    protected $guarded = ['id'];

    public function archivo(){
        return $this->belongsToMany('App\Models\Backend\Archivo', 'producto_archivo');
    }

    public function bodega(){
        return $this->belongsToMany('App\Models\Backend\Bodega', 'producto_bodega')->withPivot('app_id', 'cantminima', 'cantmax', 'cantidad');
    }

    public function traslado(){
        return $this->belongsToMany('App\Models\Backend\Traslado', 'traslado_producto')->withPivot('user_id', 'cantidad');
    }

    public function compra(){
        return $this->belongsToMany('App\Models\Backend\Compra', 'compra_producto')->withPivot('user_id', 'app_id', 'producto_id', 'bodega_id', 'user_id', 'impuesto_id', 'descuento', 'cantidad', 'precio', 'subtotal', 'total', 'descripcion', 'cantidad');
    }

    public function venta(){
        return $this->belongsToMany('App\Models\Backend\Venta', 'venta_producto')->withPivot('user_id', 'app_id', 'producto_id', 'bodega_id', 'user_id', 'impuesto_id', 'descuento', 'cantidad', 'precio', 'subtotal', 'total', 'descripcion', 'cantidad');
    }

    public static function stockTotal($request=null)
    {
        $stock_total = 0;
        if (trim($request) != '') 
        {
            $stock_total = \DB::table('producto_bodega')->where('app_id', $request)->sum('cantidad'); 
            return $stock_total;
        }else{
            return $stock_total;
        }
    }

    public static function totalPrecioVenta($request=null)
    {
        $total = 0;
        if (trim($request) != '') 
        {
            $total = \DB::table('productos AS P')->join('producto_bodega AS PB', 'PB.producto_id', '=', 'P.id')->where('P.app_id', $request)->where('P.deleted_at', null)->where('PB.app_id', $request)->sum('P.precio'); 
            return $total;
        }else{
            return $total;
        }
    }

    public static function totalPrecioCompra($request=null)
    {
        $total = 0;
        if (trim($request) != '') 
        {
            $total = \DB::table('productos')->where('app_id', $request)->where('deleted_at', null)->sum('preciocompra'); 
            return $total;
        }else{
            return $total;
        }
    }
}
