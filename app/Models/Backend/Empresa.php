<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $fillable = ['app_id', 'user_id', 'responsabilidad_id', 'persona_id', 'moneda_id',  'archivo_id', 'nombre', 'documento_id', 'documento', 'web', 'decimales', 'separador', 'descripcion', 'piefactura'];

    public function correo(){
        return $this->belongsToMany('App\Models\Backend\Correo', 'empresa_correo')->withPivot('descripcion');
    }

    public function telefono(){
        return $this->belongsToMany('App\Models\Backend\Telefono', 'empresa_telefono')->withPivot('descripcion');
    }

    public function direccion(){
        return $this->belongsToMany('App\Models\Backend\Direccion', 'empresa_direccion')->withPivot('descripcion');
    }

    public function archivo(){
        return $this->belongsTo('App\Models\Backend\Archivo');
    }

    public function responsabilidad(){
        return $this->belongsTo('App\Models\Backend\Responsabilidad');
    }

    public function app(){
        return $this->belongsTo('App\Models\Backend\App');
    }
}
