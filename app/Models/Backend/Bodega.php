<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bodega extends Model
{
    use SoftDeletes;
    protected $table = 'bodegas';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['app_id', 'nombre', 'codigo', 'descripcion'];
    protected $guarded = ['id'];

    public function producto(){
        return $this->belongsToMany('App\Models\Backend\Producto', 'producto_bodega')->withPivot('app_id', 'cantminima', 'cantmax', 'cantidad');
    }
}
