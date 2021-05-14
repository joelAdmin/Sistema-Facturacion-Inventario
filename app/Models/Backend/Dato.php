<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dato extends Model
{
    use SoftDeletes;
    protected $table = 'datos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'archivo_id', 'nombre', 'apellido', 'fechanacimiento', 'documento_id', 'documento'];

    public function archivo(){
        return $this->belongsTo('App\Models\Backend\Archivo');
    }

    public function documento(){
        return $this->belongsTo('App\Models\Backend\Documento');
    }

    public function document(){
        return $this->belongsTo('App\Models\Backend\Documento');
    }

    public function correo(){
        return $this->belongsToMany('App\Models\Backend\Correo', 'dato_correo')->withPivot('descripcion');
    }

    public function telefono(){
        return $this->belongsToMany('App\Models\Backend\Telefono', 'dato_telefono')->withPivot('descripcion');
    }

    public function direccion(){
        return $this->belongsToMany('App\Models\Backend\Direccion', 'dato_direccion')->withPivot('descripcion');
    }

    public function cliente(){
        return $this->belongsTo('App\Models\Backend\Cliente');
    }
}
