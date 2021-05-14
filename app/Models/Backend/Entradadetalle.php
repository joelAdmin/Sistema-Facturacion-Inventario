<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Entradadetalle extends Model
{
    protected $table = 'entradadetalles';
    protected $primaryKey = 'id';
    protected $fillable = ['entrada_id', 'producto_id', 'user_id', 'cantidad', 'descripcion'];
    protected $guarded = ['id'];
}
