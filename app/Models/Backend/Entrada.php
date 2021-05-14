<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrada extends Model
{
    use SoftDeletes;
    protected $table = 'entradas';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['app_id', 'movimiento_id', 'user_id', 'descripcion'];
    protected $guarded = ['id'];

    public function movimiento(){
        return $this->belongsTo('App\Models\Backend\Movimiento');
    }

    public function traslado(){
        return $this->belongsToMany('App\Models\Backend\Traslado', 'traslado_entrada');
    }
}
