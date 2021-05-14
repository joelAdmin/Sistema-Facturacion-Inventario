<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Tipoimpuesto extends Model
{
    protected $table = 'tipoimpuestos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $fillable = ['app_id', 'nombre', 'descripcion'];


}
