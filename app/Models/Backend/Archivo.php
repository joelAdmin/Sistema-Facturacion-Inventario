<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archivo extends Model
{
    use SoftDeletes;
    protected $table = 'archivos';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];
    protected $fillable = ['nombre', 'url', 'tipo'];

    public function noticia(){
        return $this->belongsToMany('App\Models\Backend\Noticia', 'noticia_archivo');
    }
}
