<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ventadetalle extends Model
{
    use SoftDeletes;
    protected $table = 'ventadetalles';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'user_id', 'producto_id', 'venta_id', 'impuesto_id', 'descuento', 'descripcion', 'cantidad', 'precio', 'subtotal', 'total'];
}
