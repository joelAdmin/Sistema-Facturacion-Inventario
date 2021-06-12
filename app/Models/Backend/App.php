<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class App extends Model
{
    protected $table = 'apps';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $fillable = ['codigo', 'nombre', 'app_id', 'descripcion', 'credito', 'sms', 'smsstatus', 'tipo', 'status'];
}
