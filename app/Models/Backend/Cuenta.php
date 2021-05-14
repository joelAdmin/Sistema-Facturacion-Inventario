<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cuenta extends Model
{
    use SoftDeletes;
    protected $table = 'cuentas';
    protected $date  = 'deleted_at';
    protected $primarykey = 'id';
    protected $fillable = ['app_id', 'user_id', 'nombre', 'codigo', 'descripcion'];
    protected $guarded = ['id'];

}
