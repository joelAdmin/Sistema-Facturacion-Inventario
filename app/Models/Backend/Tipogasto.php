<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Tipogasto extends Model
{
    protected $table = 'tipogastos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];

    protected $fillable = ['app_id', 'nombre', 'descripcion'];
}
