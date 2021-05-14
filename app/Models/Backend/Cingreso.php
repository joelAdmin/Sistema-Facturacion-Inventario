<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cingreso extends Model
{
    use SoftDeletes;
    protected $table = 'cingresos';
    protected $date  = 'deleted_at';
    protected $primarykey = 'id';
    protected $fillable = ['app_id', 'user_id', 'categoria_id', 'cuenta_id', 'monto', 'descripcion'];
    protected $guarded = ['id'];

    public function categoria(){
        return $this->belongsTo('App\Models\Backend\Categoria');
    }

    public function cuenta(){
        return $this->belongsTo('App\Models\Backend\Cuenta');
    }
}
