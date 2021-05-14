<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Traslado extends Model
{
    use SoftDeletes;
    protected $table = 'traslados';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'origen_id', 'destino_id', 'user_id', 'cantidad', 'descripcion', 'status'];

    public function producto(){
        return $this->belongsToMany('App\Models\Backend\Producto', 'traslado_producto')->withPivot('user_id', 'cantidad');
    }

    public function entrada(){
        return $this->belongsToMany('App\Models\Backend\Entrada', 'traslado_entrada');
    }

    public function salida(){
        return $this->belongsToMany('App\Models\Backend\Salida', 'traslado_salida');
    }
}
