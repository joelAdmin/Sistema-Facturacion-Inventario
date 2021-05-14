<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use SoftDeletes;
    protected $table = 'noticias';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['autor', 'fuente', 'url', 'categoria_id', 'ambito_id',  'interes', 'activo', 'antetitulo', 'titular', 'subtitulo', 'entradilla', 'cuerpo'];
    protected $guarded = ['id'];

    public function archivo(){
        return $this->belongsToMany('App\Models\Backend\Archivo', 'noticia_archivo');
    }
}
