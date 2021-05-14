<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Impuesto extends Model
{
    use SoftDeletes;
    protected $date = ['deleted_at'];
    protected $table = 'impuestos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $fillable = ['app_id', 'tipoimpuesto_id', 'nombre', 'porcentaje', 'descripcion'];

    public function tipoimpuesto(){
        return $this->belongsTo('App\Models\Backend\Tipoimpuesto');
    }
}
