<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    //protected $dates = ['deleted_at'];
    protected $fillable = ['dato_id', 'descripcion', 'status'];

    public function dato(){
        return $this->belongsTo('App\Models\Backend\Dato');
    }
}
