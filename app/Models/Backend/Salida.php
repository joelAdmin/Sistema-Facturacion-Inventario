<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Salida extends Model
{
    use SoftDeletes;
    protected $table = 'salidas';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'movimiento_id', 'user_id', 'descripcion'];

    public function movimiento(){
        return $this->belongsTo('App\Models\Backend\Movimiento');
    }

    public function traslado(){
        return $this->belongsToMany('App\Models\Backend\Traslado', 'traslado_salida');
    }
}
