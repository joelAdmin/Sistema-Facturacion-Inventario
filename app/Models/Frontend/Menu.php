<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;
    protected $table = 'menus';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'contenido', 'url', 'position', 'evento',  'claseccs', 'activo'];
    protected $guarded = ['id', 'get_menu', 'orden'];

    public function submenu()
    {
        return $this->belongsTo('App\Models\Frontend\Submenu');
    }
}
