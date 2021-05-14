<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submenu extends Model
{
    use SoftDeletes;
    protected $table = 'submenus';
    protected $date = ['deleted_at'];
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'menu_id', 'contenido', 'url', 'position', 'evento', 'activo'];
    protected $guarded = ['id', 'get_submenu', 'get_menu', 'orden'];

    public function menu()
    {
        return $this->belongsTo('App\Models\Frontend\Menu');
    }
}
