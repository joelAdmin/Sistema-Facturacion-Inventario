<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Temptraslado extends Model
{
    use SoftDeletes;
    protected $table = 'temptraslados';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['app_id', 'producto_id', 'origen_id', 'destino_id', 'codigo', 'cantidad'];

    public function producto(){
        return $this->belongsTo('App\Models\Backend\Producto');
    }
}
