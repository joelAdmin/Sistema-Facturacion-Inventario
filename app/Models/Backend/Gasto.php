<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gasto extends Model
{
    use SoftDeletes;
    protected $table = 'gastos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['dato_id', 'app_id', 'tipogasto_id', 'nombre', 'monto', 'descripcion', 'status'];

    public function dato()
    {
        return $this->belongsTo('App\Models\Backend\Dato');
    }

    public function tipogasto()
    {
        return $this->belongsTo('App\Models\Backend\Tipogasto');
    }
}
