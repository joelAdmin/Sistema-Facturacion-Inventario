<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedore extends Model
{
    //use SoftDeletes;
   // protected $date = ['deleted_at'];
    protected $table = 'proveedores';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    //protected $dates = ['deleted_at'];
    protected $fillable = ['dato_id', 'descripcion', 'status'];

    public function dato(){
        return $this->belongsTo('App\Models\Backend\Dato');
    }
}
