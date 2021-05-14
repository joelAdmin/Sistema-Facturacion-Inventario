<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Frontend\Menu;
use App\Models\Frontend\Submenu;
use App\Models\Backend\Banner;
use App\Models\Backend\Noticia;
//use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        $submenus = Submenu::all();
        $banners = Banner::all();
        $noticias = Noticia::paginate(3);
       // $banners = \DB::table('banners')->join('archivos', 'banners.archivo_id', '=', 'archivos.id')->get();
       // dd($banners);

        return view('frontend.index', ['menus' => $menus, 'submenus' => $submenus, 'banners' => $banners, 'noticias' => $noticias]);
    }

    public function noticias()
    {
        $noticias = Noticia::paginate(3);
        return view('frontend.plantilla.shop.noticia.noticias', ['noticias' => $noticias]);
    }

    public function showNoticia($id)
    {
        $noticia = Noticia::find($id);
        return view('frontend.plantilla.shop.noticia.leermas', ['noticia' => $noticia]);
    }
}
