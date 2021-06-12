<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Collective\Html\HtmlBuilder as Html;
use App\AppClass\CifrasEnLetras;
use App\Models\Backend\Empresa;

class HtmlProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Html::macro('empresa', function(){
            $html = '';
            $app_id = \Auth::User()->app_id;
            $empresa = Empresa::where('app_id', $app_id);
           
            if(count($empresa->get())>0)
            {
                return $empresa->first();
            }else
            {
                return false; 
            }
        });

        Html::macro('logo', function(){
            $html = '';
            $app_id = \Auth::User()->app_id;
            $empresa = Empresa::where('app_id', $app_id);
            if(!empty($empresa->first()->archivo_id))
            {
                return $empresa->first()->archivo->url.'/'.$empresa->first()->archivo->nombre;
            }else
            {                
                return 'img/app/default-logo.png';
            }
        });

        Html::macro('avatar', function(){
            $html = '';
            $user = \Auth::User();
            if(!empty($user->archivo_id))
            {
                if(empty($user->archivo->url))
                {
                    return $user->archivo->nombre;
                }else
                {
                    return $user->archivo->url.'/'.$user->archivo->nombre;
                }
            }else
            {                
                return 'img/avatar.png';
            }
        });

        Html::macro('carousel_cotizacione', function($id, $dato=array()){
            $html = ' <div id="'.$id.'" class="carousel slide" data-ride="carousel">';
            $i=0;
            $html .= '<ol class="carousel-indicators">';
            foreach ($dato->archivo as $item)
            {
                $i++;
                $html .= '<li data-target="#'.$id.'" data-slide-to="'.$i.'" class=""></li>';
            }
            $html .= '</ol>';
            $html .= '<div class="carousel-inner">';
            $j=0;
            foreach ($dato->archivo as $item)
            {
                $j++;
                if($j==1)
                {
                   $html .= '<div class="item active">
                                <a href="#" class="item_img" data-id="'.$item->id.'"><img width="200px;" height="50px;" src="'.asset($item->url.''.$item->nombre).'" alt="First slide"></a>
                                <div class="carousel-caption">
                                </div>
                            </div>';
                }else
                {
                    $html .= '<div class="item">
                                    <a href="#" class="item_img" data-id="'.$item->id.'">
                                        <img width="200px;" height="50px;"  src="'.asset($item->url.'/'.$item->nombre).'" alt="First slide">
                                    </a>
                                    <div class="carousel-caption">
                                    </div>
                            </div>';
                }
            }
            $html .= '</div>';
            $html .= '<a class="left carousel-control" href="#'.$id.'" data-slide="prev">
                        <span class="fa fa-angle-left"></span>
                    </a>
                    <a class="right carousel-control" href="#'.$id.'" data-slide="next">
                            <span class="fa fa-angle-right"></span>
                    </a>';
            $html .= '</div>';
            $html .= ' <script>
                $(".item_img").on("click", function(){
                    var id = $(this).data("id");
                    ajaxLoad("archivo/show/"+id, "content_modal_img");
                    $("#modal_img").modal({backdrop: "static", keyboard: false, show:true});
                });
            </script>';
           
            return $html;
        });

        Html::macro('cifras_string', function($monto){
           $monto = CifrasEnLetras::convertirPesosEnLetras($monto);
           return $monto;
        });

        Html::macro('callout', function($titulo, $contenido, $fa=null, $tema){
            $comp = '<div class="callout callout-'.$tema.'">';
            $comp .= '<h4><i class="'.$fa.'"></i> '.$titulo.'</h4>';
            $comp .= '<p>'.$contenido.'</p>';
            $comp .= '</div>';
            return $comp;
        });

        Html::macro('alert_advanced', function($titulo, $contenido, $fa=null, $tema){
            $comp = '<div class="alert alert-'.$tema.' alert-dismissible">';
            $comp .= '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>';
            $comp .= '<h4><i class="icon '.$fa.'"></i> '.$titulo.'</h4>';
            $comp .= $contenido;
            $comp .= '</div>';
            return $comp;
        });

        Html::macro('modal_advanced', function ($id, $fa, $title, $message, $size, $activo){
              
            $comp = '
            <style>
                    #size_'.$id.'{
                      width: '.$size.'% !important;
                    }
                  </style>
            <div id="'.$id.'" class="modal fade" tabindex="-1" role="dialog">
                        <div class="modal-dialog" id="size_'.$id.'" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"> <i class="'.$fa.'"></i> '.$title.'</h4>
                                </div>
                                           
                                    <div id="content_'.$id.'">
                                    '.$message.'
                                    </div>
                                
                                <!--<div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                                </div>-->
                                
                            </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div>';
            if($activo==true){
                $comp .= '
                <script>
                    $(function(){
                        $("#'.$id.'").modal("show");
                    });
                </script>';
            }else{
                $comp .= '
                <script>
                    $(function(){
                        $("#'.$id.'").modal("hide");
                    });
                </script>';
            } 
            $comp .= '
                <script>
                    $(function(){
                        $(".close").on("click", function(){
                            $("#'.$id.'").modal("hide");
                        });
                    });
                </script>';        
            return $comp;
        });

        Html::macro('alert_modal', function($id, $fa, $title, $message, $color){
            $comp = '<div class="modal modal-'.$color.' fade in" id="'.$id.'" style="display: block; padding-right: 17px;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close cerrar" data-dismiss="" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    <h4 class="modal-title"><i class="'.$fa.'"></i> '.$title.'</h4>
                                </div>';
            $comp .= ' <div class="modal-body">
                            <p>'.$message.'</p>
                       </div>';
            $comp .= ' <div class="modal-footer">
                            <button type="button" class="btn btn-outline pull-left" data-dismiss="modal"><span aria-hidden="true">×</span> cerrar todo</button>
                            <!--<button type="button" class="btn btn-outline">Save changes</button>-->
                       </div>';
            $comp .= ' </div>
                        <!-- /.modal-content -->
                    </div>
                        <!-- /.modal-dialog -->
                </div>';
            $comp .= '
                <script>
                    $(function(){
                        $(".cerrar").on("click", function(){
                            $("#'.$id.'").attr("style", "display:none");
                        });
                    });
                </script>';
            return $comp;
        });

        Html::macro('modal', function ($id, $fa, $title, $message, $size){
              
            $comp = '
            <style>
                    #size_'.$id.'{
                      width: '.$size.'% !important;
                    }
                  </style>
            <div id="'.$id.'" class="modal fade" tabindex="-1" role="dialog" >
                        <div class="modal-dialog" id="size_'.$id.'" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"> <i class="'.$fa.'"></i> <label id="title_'.$id.'">'.$title.'</label></h4>
                                </div>
                                <div class="row modal-body">
                                    <div id="load" class="load" style="padding-top: 10%; padding-left: 20%; z-index: 3000; position: absolute; text-align: center;"></div>
                                    <div class="content form-content" >    
                                        <div id="content_'.$id.'">
                                        '.$message.'
                                        </div>
                                    </div>
                                </div>                                
                                <!--<div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                                </div>-->
                                
                            </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div>';
            
            $comp .= '
                <script>
                    $(function(){
                        $(".close").on("click", function(){
                            $("#'.$id.'").modal("hide");
                        });
                    });
                </script>';        
            return $comp;
        });

        Html::macro('modal_view', function ($id, $fa, $title, $include, $size){
              
            $comp = '
            <style>
                    #size_'.$id.'{
                      width: '.$size.'% !important;
                    }
                  </style>
            <div id="'.$id.'" class="modal fade" tabindex="-1" role="dialog">
                        <div class="modal-dialog" id="size_'.$id.'" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"> <i class="'.$fa.'"></i> <label id="title_'.$id.'">'.$title.'</label></h4>
                                </div>
                                <div class="row modal-body">
                                    <div class="content">    
                                        <div id="content_'.$id.'">
                                        <?php include_once "'.$include.'"; ?>
                                        ';
                                           
                                        $comp .='
                                        </div>
                                    </div>
                                </div>                                
                                <!--<div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                                </div>-->
                                
                            </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div>';
            
            $comp .= '
                <script>
                    $(function(){
                        $(".close").on("click", function(){
                            $("#'.$id.'").modal("hide");
                        });
                    });
                </script>';        
            return $comp;
        });
        
        Html::macro('alert', function ($class, $icon, $message){
              
            $comp = '<div class="alert '.$class.' alert-dismissable"><i class="'.$icon.'"></i>';

            $comp .= '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;';

            $comp .= '</button>&nbsp'.$message.'</div>';
            
            return $comp;
        });

        Html::macro('alert_v1', function ($id, $class, $icon, $message){
              
            $comp = '<div id="'.$id.'" class="alert '.$class.' alert-dismissable"><i class="'.$icon.'"></i>';

            $comp .= '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;';

            $comp .= '</button><label id="message_'.$id.'">&nbsp'.$message.'</label></div>';
            
            return $comp;
        });

        Html::macro('box', function($name, $fa, $color){
            $html = '<div class="box box-'.$color.' " style="box-shadow: 0 15px 30px 0 rgba(0, 0, 0, 0.2);">
                                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="'.$fa.'"></i> '.$name.'</h3>
                                            <!--<div class="box-tools pull-right">
                                                <a href="#" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></a>
                                                <a href="#" class="btn btn-box-tool"><i class="fa fa-info-circle"></i></a>
                                            </div>-->
                                    </div>
                                <div class="box-body">';
            return $html;

        });
        Html::macro('box_end', function(){
            $html = ' </div>
            </div>';
            return $html;
        });

        Html::macro('div_img', function($id, $img=null)
        {
            if($img<>null){
                $html = '<div class="col-md-6 col-xs-8"> 
                                <a href="#" class="thumbnail">
                                <div id="'.$id.'"> 
                                    <img alt="100%x180" style="height: 150px; width: 100%; display: block;" src="'.$img.'" data-holder-rendered="true">
                                </div>
                                </a> 
                            </div>    
                            <br>
                    </div>';
            }else{

                $html = '<div class="row">
                            <div class="col-md-6 col-xs-8"> 
                                <a href="#" class="thumbnail">
                                <div id="'.$id.'"> 
                                    <img alt="100%x180" data-src="holder.js/100%x180" style="height: 150px; width: 100%; display: block;" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiIHN0YW5kYWxvbmU9InllcyI/PjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB3aWR0aD0iMTcxIiBoZWlnaHQ9IjE4MCIgdmlld0JveD0iMCAwIDE3MSAxODAiIHByZXNlcnZlQXNwZWN0UmF0aW89Im5vbmUiPjwhLS0KU291cmNlIFVSTDogaG9sZGVyLmpzLzEwMCV4MTgwCkNyZWF0ZWQgd2l0aCBIb2xkZXIuanMgMi42LjAuCkxlYXJuIG1vcmUgYXQgaHR0cDovL2hvbGRlcmpzLmNvbQooYykgMjAxMi0yMDE1IEl2YW4gTWFsb3BpbnNreSAtIGh0dHA6Ly9pbXNreS5jbwotLT48ZGVmcz48c3R5bGUgdHlwZT0idGV4dC9jc3MiPjwhW0NEQVRBWyNob2xkZXJfMTZhZGMyODRiNzAgdGV4dCB7IGZpbGw6I0FBQUFBQTtmb250LXdlaWdodDpib2xkO2ZvbnQtZmFtaWx5OkFyaWFsLCBIZWx2ZXRpY2EsIE9wZW4gU2Fucywgc2Fucy1zZXJpZiwgbW9ub3NwYWNlO2ZvbnQtc2l6ZToxMHB0IH0gXV0+PC9zdHlsZT48L2RlZnM+PGcgaWQ9ImhvbGRlcl8xNmFkYzI4NGI3MCI+PHJlY3Qgd2lkdGg9IjE3MSIgaGVpZ2h0PSIxODAiIGZpbGw9IiNFRUVFRUUiLz48Zz48dGV4dCB4PSI1OSIgeT0iOTQuNSI+MTcxeDE4MDwvdGV4dD48L2c+PC9nPjwvc3ZnPg==" data-holder-rendered="true">
                                </div>
                                </a> 
                            </div>    
                            <br>
                    </div>';
            }
             return $html;
        });

        /** V1 */
        Html::macro('banner', function($id, $ancho, $alto, $arreglo, $efecto, $activar)
        {
            $html = '
                <style type="text/css" media="screen">
                    @import "'.asset('/libs/lof_jquery/css/style2.css').'";
                </style>
                <script type="text/javascript">
                    $(document).ready( function()
                    { 
                        var buttons = { 
                            previous:$("#'.$id.' .button-previous") ,
                            next:$("#'.$id.' .button-next") 
                        };
                        $("#'.$id.'").lofJSidernews( 
                        { 
                            interval:5000,
                            easing:"'.$efecto.'", //"easeOutBounce",
                            //direction:"opacity",
                            duration:1200,
                            auto:true,
                            mainWidth:980,
                            mainHeight:300,
                            navigatorHeight: 100,
                            navigatorWidth: 340,
                            maxItemDisplay:3,
                            buttons:buttons
                        });                     
                    });
                </script>
            ';
            $html .= '<!------------------------------------- THE CONTENT ------------------------------------------------->
                <div id="'.$id.'" class="lof-slidecontent modal_galeria" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <div class="preload"><div></div>
                </div>
                <div  class="button-previous">image null</div>
                    <!-- MAIN CONTENT --> 
                <div class="main-slider-content" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <ul class="sliders-wrap-inner">';
                        $long = count($arreglo);
                        $j=0;
                        foreach ($arreglo as $key => $value) 
                        {
                            if (is_array($value)) 
                            {
                                if ($j==$key) 
                                {
                                    //echo $j.'='.$key.'<br>';
                                    $html .= '
                                            <li>
                                                <img id="imagen'.$j.'" src="" title="imagen" >           
                                                <div class="slider-description">
                                                    <div class="slider-meta"><a target="_parent" title="logo" href="#Category-1" id="titulo'.$j.'">/ /</a> <i></i>
                                                    </div>
                                                    <h4></h4>
                                                    <p id="html'.$j.'"> 
                                                        <a class="readmore" href="#"></a>
                                                    </p>
                                                </div>
                                            </li>
                                        ';
                                    foreach ($value as $key2 => $value2) 
                                    {
                                        if($key2 == 'imagen') 
                                        {
                                            //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                            $html .= '<script type="text/javascript">$("#imagen'.$j.'").attr("src", "'.$value2.'");</script>';
                                        }elseif($key2=='titulo') 
                                        {
                                            $html .= '<script type="text/javascript">$("#titulo'.$j.'").text("'.$value2.'");</script>';
                                        }elseif($key2=='html') 
                                        {
                                           $html .= '<script type="text/javascript">
                                                        var text = "'.$value2.'"; 
                                                        text = text.replace(/([\ \t]+(?=[\ \t])|^\s+|\s+$)/g, "");
                                                        $("#html'.$j.'").html(text);
                                                    </script>
                                            '; 
                                        }
                                    }
                                }
                            }
                            $j++;
                        }
                        $html .= '
                    </ul>     
                </div>
                <!-- END MAIN CONTENT --> 
                <!-- NAVIGATOR -->
            ';
            if (!is_null($activar)) 
            {
                $html .= '
                    <div class="navigator-content">
                        <div class="navigator-wrapper">
                            <ul class="navigator-wrap-inner">';
                                $k=0;
                                foreach ($arreglo as $key => $value) 
                                {
                                    if (is_array($value)) 
                                    {
                        if ($k==$key) 
                        {
                            $html .= ' 
                                <li>
                                    <div>
                                        <img id="imagen_min'.$k.'" src="" width="70px" height="25px"/>
                                        <h3 id="titulo_min'.$k.'" > Misi&oacute;n </h3>
                                        <span></span>
                                    </div>    
                                </li>
                            ';
                            foreach ($value as $key2 => $value2) 
                            {
                                if ($key2 == 'imagen') 
                                {
                                    //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                    $html .= '<script type="text/javascript">$("#imagen_min'.$k.'").attr("src", "'.$value2.'");</script>';
                                }elseif ($key2=='titulo') 
                                {
                                    $html .= '<script type="text/javascript">$("#titulo_min'.$k.'").text("'.$value2.'");</script>';
                                }
                            }
                        }
                                    }
                                    $k++;
                                }
                                $html .= '     
                            </ul>
                        </div>
                    </div> 
                ';
            }

            $html .= '<!----------------- END OF NAVIGATOR --------------------->
                <div class="button-next">Âïåðåä</div>
                </div> <!--------- END OF THE CONTENT ---------------------->
            ';

            return $html;
        });

        Html::macro('banner_01', function($id, $ancho, $alto, $arreglo, $efecto, $activar)
        {
            $html = '
                <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/jquery.easing.js').'"></script>
          <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/script.js').'"></script>
                <style type="text/css" media="screen">
                    @import "'.asset('/libs/lof_jquery/css/style1.css').'";
                </style>
                <script type="text/javascript">
                    $(document).ready( function()
                    { 
                        var buttons = { 
                            previous:$("#'.$id.' .button-previous") ,
                            next:$("#'.$id.' .button-next") 
                        };
                        $("#'.$id.'").lofJSidernews( 
                        { 
                            interval:5000,
                            easing:"'.$efecto.'", //"easeOutBounce",
                            duration        : 1200,  
                            easing          : "easeInOutExpo",
                            duration        : 1200,
                            auto            : true,
                            maxItemDisplay  : 4,
                            navPosition     : "horizontal", // horizontal
                            navigatorHeight : 32,
                            navigatorWidth  : 80,
                            mainWidth       : 980,
                            buttons         : buttons 
                        });                     
                    });
                </script>
            ';
            $html .= '<!------------------------------------- THE CONTENT ------------------------------------------------->
               <div id="'.$id.'" class="lof-slidecontent" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <div class="preload"><div></div>
                </div>
                
                    <!-- MAIN CONTENT --> 
                <div class="main-slider-content" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <ul class="sliders-wrap-inner">';
                        $long = count($arreglo);
                        $j=0;
                        foreach ($arreglo as $key => $value) 
                        {
                            if (is_array($value)) 
                            {
                                if ($j==$key) 
                                {
                                    //echo $j.'='.$key.'<br>';
                                    $html .= '
                                            <li>
                                                <img id="imagen'.$j.'" src="" title="imagen" >           
                                                <div class="slider-description">
                                                    <div class="slider-meta"><a target="_parent" title="logo" href="#Category-1" id="titulo'.$j.'">/ /</a> <i></i>
                                                    </div>
                                                    <h4></h4>
                                                    <p id="html'.$j.'"> 
                                                        <a class="readmore" href="#"></a>
                                                    </p>
                                                </div>
                                            </li>
                                        ';
                                    foreach ($value as $key2 => $value2) 
                                    {
                                        if($key2 == 'imagen') 
                                        {
                                            //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                            $html .= '<script type="text/javascript">$("#imagen'.$j.'").attr("src", "'.$value2.'");</script>';
                                        }elseif($key2=='titulo') 
                                        {
                                            $html .= '<script type="text/javascript">$("#titulo'.$j.'").text("'.$value2.'");</script>';
                                        }elseif($key2=='html') 
                                        {
                                           $html .= '<script type="text/javascript">
                                                        var text = "'.$value2.'"; 
                                                        text = text.replace(/([\ \t]+(?=[\ \t])|^\s+|\s+$)/g, "");
                                                        $("#html'.$j.'").html(text);
                                                    </script>
                                            '; 
                                        }
                                    }
                                }
                            }
                            $j++;
                        }
                        $html .= '
                    </ul>     
                </div>
                <!-- END MAIN CONTENT --> 
                <!-- NAVIGATOR -->
            ';
            if (!is_null($activar)) 
            {
                $html .= '
                    <div class="navigator-content">
                        <div class="button-next">dddd</div>
                        <div class="navigator-wrapper">
                            <ul class="navigator-wrap-inner">';
                                $k=0;
                                foreach ($arreglo as $key => $value) 
                                {
                                    if (is_array($value)) 
                                    {
                                        if ($k==$key) 
                                        {
                                            $html .= '<li><img id="imagen_min'.$k.'" width="70px" height="25px"/></li>';
                                            foreach ($value as $key2 => $value2) 
                                            {
                                                //echo $value2;
                                                if($key2 == 'imagen') 
                                                {
                                                    $html .= '<script type="text/javascript">$("#imagen_min'.$k.'").attr("src", "'.$value2.'");</script>';
                                                }
                                            } 
                                        }
                                    }
                                    $k++;
                                }
                                $html .= ' <div  class="button-previous">Íàçàä</div>    
                            </ul>
                        </div>
                    </div>
                ';
            }

            $html .= '<!----------------- END OF NAVIGATOR --------------------->
                <div class="button-next">Âïåðåä</div>
                </div> <!--------- END OF THE CONTENT ---------------------->
            ';

            return $html;
        });

        Html::macro('banner_03', function($id, $ancho, $alto, $arreglo, $efecto, $activar)
        {
            $html = '
                <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/jquery.easing.js').'"></script>
          <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/script.js').'"></script>
                <style type="text/css" media="screen">
                    @import "'.asset('/libs/lof_jquery/css/style3.css').'";
                </style>
                <script type="text/javascript">
                    $(document).ready( function()
                    { 
                        var buttons = { 
                            previous:$("#'.$id.' .button-previous") ,
                            next:$("#'.$id.' .button-next") 
                        };
                        $("#'.$id.'").lofJSidernews( 
                        { 
                            interval:5000,
                            easing:"'.$efecto.'", //"easeOutBounce",
                            //direction:"opacity",
                            duration:1200,
                            auto:true,
                            mainWidth:980,
                            mainHeight:300,
                            navigatorHeight: 100,
                            navigatorWidth: 340,
                            maxItemDisplay:3,
                            buttons:buttons
                        });                     
                    });
                </script>
            ';
            $html .= '<!------------------------------------- THE CONTENT ------------------------------------------------->
                <div id="'.$id.'" class="lof-slidecontent modal_galeria" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <div class="preload"><div></div>
                </div>
                <div  class="button-previous">image null</div>
                    <!-- MAIN CONTENT --> 
                <div class="main-slider-content" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <ul class="sliders-wrap-inner">';
                        $long = count($arreglo);
                        $j=0;
                        foreach ($arreglo as $key => $value) 
                        {
                            if (is_array($value)) 
                            {
                                if ($j==$key) 
                                {
                                    //echo $j.'='.$key.'<br>';
                                    $html .= '
                                            <li>
                                                <img id="imagen'.$j.'" src="" title="imagen" >           
                                                <div class="slider-description">
                                                    <div class="slider-meta"><a target="_parent" title="logo" href="#Category-1" id="titulo'.$j.'">/ /</a> <i></i>
                                                    </div>
                                                    <h4></h4>
                                                    <p id="html'.$j.'"> 
                                                        <a class="readmore" href="#"></a>
                                                    </p>
                                                </div>
                                            </li>
                                        ';
                                    foreach ($value as $key2 => $value2) 
                                    {
                                        if($key2 == 'imagen') 
                                        {
                                            //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                            $html .= '<script type="text/javascript">$("#imagen'.$j.'").attr("src", "'.$value2.'");</script>';
                                        }elseif($key2=='titulo') 
                                        {
                                            $html .= '<script type="text/javascript">$("#titulo'.$j.'").text("'.$value2.'");</script>';
                                        }elseif($key2=='html') 
                                        {
                                           $html .= '<script type="text/javascript">
                                                        var text = "'.$value2.'"; 
                                                        text = text.replace(/([\ \t]+(?=[\ \t])|^\s+|\s+$)/g, "");
                                                        $("#html'.$j.'").html(text);
                                                    </script>
                                            '; 
                                        }
                                    }
                                }
                            }
                            $j++;
                        }
                        $html .= '
                    </ul>     
                </div>
                <!-- END MAIN CONTENT --> 
                <!-- NAVIGATOR -->
            ';
            if (!is_null($activar)) 
            {
                $html .= '
                    <div class="navigator-content">
                        <div class="navigator-wrapper">
                            <ul class="navigator-wrap-inner">';
                                $k=0;
                                foreach ($arreglo as $key => $value) 
                                {
                                    if (is_array($value)) 
                                    {
                                        if ($k==$key) 
                                        {
                                            $html .= ' 
                                                <li>
                                                    <div>
                                                        <img id="imagen_min'.$k.'" src="" width="70px" height="25px"/>
                                                        <h3 id="titulo_min'.$k.'" > Misi&oacute;n </h3>
                                                        <span></span>
                                                    </div>    
                                                </li>
                                            ';
                                            foreach ($value as $key2 => $value2) 
                                            {
                                                if ($key2 == 'imagen') 
                                                {
                                                    //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                                    $html .= '<script type="text/javascript">$("#imagen_min'.$k.'").attr("src", "'.$value2.'");</script>';
                                                }elseif ($key2=='titulo') 
                                                {
                                                    $html .= '<script type="text/javascript">$("#titulo_min'.$k.'").text("'.$value2.'");</script>';
                                                }
                                            }
                                        }
                                    }
                                    $k++;
                                }
                                $html .= '     
                            </ul>
                        </div>
                    </div> 
                ';
            }

            $html .= '<!----------------- END OF NAVIGATOR --------------------->
                <div class="button-next">Âïåðåä</div>
                </div> <!--------- END OF THE CONTENT ---------------------->
            ';

            return $html;
        });

        Html::macro('banner_04', function($id, $ancho, $alto, $arreglo, $efecto, $activar)
        {
            $html = '
                <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/jquery.easing.js').'"></script>
             <script language="javascript" type="text/javascript" src="'.asset('/libs/lof_jquery/js/script.js').'"></script>
                <style type="text/css" media="screen">
                    @import "'.asset('/libs/lof_jquery/css/style4.css').'";
                </style>
                <script type="text/javascript">
                    $(document).ready( function()
                    { 
                        var buttons = { 
                            previous:$("#'.$id.' .button-previous") ,
                            next:$("#'.$id.' .button-next") 
                        };
                        $("#'.$id.'").lofJSidernews( 
                        { 
                            interval:5000,
                            easing:"'.$efecto.'", //"easeOutBounce",
                            //duration : 1200,
                            auto : false,
                            maxItemDisplay  : 3,
                            startItem:1,
                            navPosition     : "horizontal", // horizontal
                            navigatorHeight : null,
                            navigatorWidth  : null,
                            mainWidth:980,
                            buttons:buttons
                        });                     
                    });
                </script>
            ';
            $html .= '<!------------------------------------- THE CONTENT ------------------------------------------------->
                <div id="'.$id.'" class="lof-slidecontent modal_galeria" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <div class="preload"><div></div>
                </div>
                <div  class="button-previous">image null</div>
                    <!-- MAIN CONTENT --> 
                <div class="main-slider-content" style="width:'.$ancho.'px; height:'.$alto.'px;">
                    <ul class="sliders-wrap-inner">';
                        $long = count($arreglo);
                        $j=0;
                        foreach ($arreglo as $key => $value) 
                        {
                            if (is_array($value)) 
                            {
                                if ($j==$key) 
                                {
                                    //echo $j.'='.$key.'<br>';
                                    $html .= '
                                            <li>
                                                <img id="imagen'.$j.'" src="" title="imagen" >           
                                                <div class="slider-description">
                                                    <div class="slider-meta"><a target="_parent" title="logo" href="#Category-1" id="titulo'.$j.'">/ /</a> <i></i>
                                                    </div>
                                                    <h4></h4>
                                                    <p id="html'.$j.'"> 
                                                        <a class="readmore" href="#"></a>
                                                    </p>
                                                </div>
                                            </li>
                                        ';
                                    foreach ($value as $key2 => $value2) 
                                    {
                                        if($key2 == 'imagen') 
                                        {
                                            //echo $j.'='.$key.'/'.$key2.'='.$value2.'<br>';
                                            $html .= '<script type="text/javascript">$("#imagen'.$j.'").attr("src", "'.$value2.'");</script>';
                                        }elseif($key2=='titulo') 
                                        {
                                            $html .= '<script type="text/javascript">$("#titulo'.$j.'").text("'.$value2.'");</script>';
                                        }elseif($key2=='html') 
                                        {
                                           $html .= '<script type="text/javascript">
                                                        var text = "'.$value2.'"; 
                                                        text = text.replace(/([\ \t]+(?=[\ \t])|^\s+|\s+$)/g, "");
                                                        $("#html'.$j.'").html(text);
                                                    </script>
                                            '; 
                                        }
                                    }
                                }
                            }
                            $j++;
                        }
                        $html .= '
                    </ul>     
                </div>
                <!-- END MAIN CONTENT --> 
                <!-- NAVIGATOR -->
            ';
            if (!is_null($activar)) 
            {
                $html .= '
                    <div class="navigator-content">
                        <div class="button-control"><span></span></div>
                        <div class="navigator-wrapper">
                            <ul class="navigator-wrap-inner">';
                                $k=0;
                                foreach ($arreglo as $key => $value) 
                                {
                                    if (is_array($value)) 
                                    {
                                        if ($k==$key) 
                                        {
                                            $html .='<li><span>'.$k.'</span></li>';
                                        }
                                    }
                                    $k++;
                                }
                                $html .= '     
                            </ul>
                        </div>
                    </div> 
                ';
            }
            $html .= '<!----------------- END OF NAVIGATOR --------------------->
                <div class="button-next">Âïåðåä</div>
                </div> <!--------- END OF THE CONTENT ---------------------->
            ';

            return $html;
        });
        Html::macro('slider_banner', function($id, $width, $height, $arreglo){

            $html  ='<div class="slider">
                    <div id="coin-slider"> ';
                    foreach ($arreglo as $key => $sliders) 
                    {
                        if (is_array($sliders)) 
                        {
                            foreach ($sliders as $key2 => $slider) 
                            {
                                 $html .='<a href="#">';
                                 if ($key2 == 'imagen') {
                                     $html .= ' <img src="'.$slider.'" width="'.$width.'" height="'.$height.'" alt="" />';
                                 }
                                 $html .= '</a>';
                            }
                        }                    
                    }
                       $html .= '</div>
                    <div class="clr"></div>
            </div>';
            return $html;

        });
        
        Html::macro('datepicker', function()
        {

            $html = '
             <script type="text/javascript">
                        /* Inicialización en español para la extensión \'UI date picker\' para jQuery. */
            /* Traducido por Vester (xvester [en] gmail [punto] com). */
            jQuery(function($){
               $.datepicker.regional[\'es\'] = {
                  closeText: \'Cerrar\',
                  prevText: \'<Ant\',
                  nextText: \'Sig>\',
                  currentText: \'Hoy\',
                  monthNames: [\'Enero\', \'Febrero\', \'Marzo\', \'Abril\', \'Mayo\', \'Junio\', \'Julio\', \'Agosto\', \'Septiembre\', \'Octubre\', \'Noviembre\', \'Diciembre\'],
                  monthNamesShort: [\'Ene\',\'Feb\',\'Mar\',\'Abr\', \'May\',\'Jun\',\'Jul\',\'Ago\',\'Sep\', \'Oct\',\'Nov\',\'Dic\'],
                  dayNames: [\'Domingo\', \'Lunes\', \'Martes\', \'Miércoles\', \'Jueves\', \'Viernes\', \'Sábado\'],
                  dayNamesShort: [\'Dom\',\'Lun\',\'Mar\',\'Mié\',\'Juv\',\'Vie\',\'Sáb\'],
                  dayNamesMin: [\'Do\',\'Lu\',\'Ma\',\'Mi\',\'Ju\',\'Vi\',\'Sá\'],
                  weekHeader: \'Sm\',
                  dateFormat: \'dd/mm/yy\',
                  firstDay: 1,
                  isRTL: false,
                  showMonthAfterYear: false,
                  /*
                  option:true,
                  changeMonth: true,
                  changeYear: true,*/

                  yearSuffix: \'\'};
               $.datepicker.setDefaults($.datepicker.regional[\'es\']);
            });
            </script>
            <div id="calendario"></div>
      
            <script>
                $(function() {
                    $( "#calendario" ).datepicker({
                        dateFormat: \'dd/mm/yy\',
                        inline: true,
                        
                          \'option\': false});
                    });
            </script>';
            return $html;
        });

        /* plantilla shop */
        Html::macro('slider_banner_shop', function($id, $width, $height, $arreglo){

            $html  ='<div id="'.$id.'" class="slider">
                     ';
                    foreach ($arreglo as $key => $sliders) 
                    {
                        if (is_array($sliders)) 
                        {
                            foreach ($sliders as $key2 => $slider) 
                            {
                                 $html .='<a href="#">';
                                 if ($key2 == 'imagen') {
                                     $html .= ' <img src="'.$slider.'" width="'.$width.'" height="'.$height.'" alt="" />';
                                 }
                                 $html .='<span>';
                                 if($key=='titulo')
                                 {
                                    if(!empty($slider))
                                    {
                                        $html .= '<b>'.$slider.'</b>';
                                    }
                                 }
                                 if($key=='html')
                                 {
                                    if(!empty($slider))
                                    {
                                        $html .= ''.$slider.'';
                                    }
                                 }
                                 $html .= '<span>';
                                 $html .= '</a>';
                            }
                        }                    
                    }
                       $html .= '</div>';
            $html .='<script>
                        $("#'.$id.'").coinslider();
                    </script>';
            return $html;

        });

        Html::macro('carrusel_option', function($id, $width, $height, $arreglo){
            $html = '<div id="'.$id.'" class="carousel slide" data-ride="carousel">';
            $html .= '<ol class="carousel-indicators">';
            $arreglo_  = $arreglo;
            $arreglo2 = $arreglo;
            $i=0;
            $j=0;
           // dd(count($arreglo));
            foreach ($arreglo_ as $key => $sliders) 
            {
                $i++;
                if (is_array($sliders)) 
                {    
                    if($i==1)
                    {
                        
                        $html .= '<li data-target="#'.$id.'" data-slide-to="0" class="active"></li>';
                    }else
                    {
                        $html .= ' <li data-target="#'.$id.'" data-slide-to="'.$i.'"></li>';
                    }             
                }
            }
            $html .= '</ol>';

            $html .= '<div class="carousel-inner">';
                $url = ''; 
            foreach ($arreglo2 as $key => $carrusels) 
            {
                $j++;
                if (is_array($carrusels)) 
                {  
                    $imagen = $carrusels['imagen'];
                    $titulo = $carrusels['titulo'];
                    $contenido = $carrusels['html'];
                    if($j == 1)
                    {
                        $html .= '<div class="carousel-item active"><a>';
                                    $html .= '<img  class="d-block w-100" src="'.$imagen.'" width="'.$width.'" height="'.$height.'" alt="" />';
                        $html.=' </a></div>';

                    }else
                    {
                        $html .= '<div class="carousel-item"><a>';
                                    $html .= ' <img class="d-block w-100" src="'.$imagen.'" width="'.$width.'" height="'.$height.'" alt="" />';
                        $html.=' </a></div>';

                    }  
                }
            }
            $html .= '</div>';
            $html .= ' <a class="carousel-control-prev" href="#'.$id.'" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Anterior</span>
                        </a>
                        <a class="carousel-control-next" href="#'.$id.'" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Siguiente</span>
                        </a>'; 
            $html .= '</div>';
            $html .= '
                <script>
                    $("#'.$id.'").carousel({
                        interval: 3000
                    });
                </script>';
            return $html;
        });

        Html::macro('carrusel_banner', function($id, $arreglo){
            $html = '<div id="'.$id.'" class="carousel slide" data-ride="carousel">';
            $html .= '<ol class="carousel-indicators">';
            $arreglo_  = $arreglo;
            $arreglo2 = $arreglo;
            $i=0;
            $j=0;
           // dd(count($arreglo));
            foreach ($arreglo_ as $key => $sliders) 
            {
                $i++;
                if (is_array($sliders)) 
                {    
                    if($i==1)
                    {
                        
                        $html .= '<li data-target="#'.$id.'" data-slide-to="0" class="active"></li>';
                    }else
                    {
                        $html .= ' <li data-target="#'.$id.'" data-slide-to="'.$i.'"></li>';
                    }             
                }
            }
            $html .= '</ol>';

            $html .= '<div class="carousel-inner">';
                $url = ''; 
            foreach ($arreglo2 as $key => $carrusels) 
            {
                $j++;
                if (is_array($carrusels)) 
                {  
                    $imagen = $carrusels['imagen'];
                    $titulo = $carrusels['titulo'];
                    $contenido = $carrusels['html'];
                    if($j == 1)
                    {
                        $html .= '<div class="carousel-item active">
                        <div class="main_slider" style="background-image:url('.$imagen.')">
                                <div class="container fill_height">
                                    <div class="row align-items-center fill_height">
                                        <div class="col">
                                            <div class="main_slider_content">
                                                        '.$contenido.'
                                            <!--
                                                <h6>Spring / Summer Collection 2017</h6>
                                                <h1>Get up to 40% Off New Arrivals</h1>
                                                <div class="red_button shop_now_button"><a href="#">shop now</a></div>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>';

                    }else
                    {
                        $html .= '<div class="carousel-item">
                                <div class="main_slider" style="background-image:url('.$imagen.')">
                                    <div class="container fill_height">
                                        <div class="row align-items-center fill_height">
                                            <div class="col">
                                                <div class="main_slider_content">
                                                    '.$contenido.'
                                                    <!--<h6>Spring / Summer Collection 2017</h6>
                                                    <h1>Get up to 60% Off New Arrivals</h1>
                                                    <div class="red_button shop_now_button"><a href="#">shop now</a></div>-->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                              </div>';

                    }  
                }
            }
            $html .= '</div>';
            $html .= ' <a class="carousel-control-prev" href="#'.$id.'" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Anterior</span>
                        </a>
                        <a class="carousel-control-next" href="#'.$id.'" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Siguiente</span>
                        </a>'; 
            $html .= '</div>';
            $html .= '
                <script>
                    $("#'.$id.'").carousel({
                        interval: 3000
                    });
                </script>';
            return $html;
        });

        Html::macro('carousel', function($id, $dato=array(), $delete, $ancho, $alto){
            $html = ' <div id="'.$id.'" class="carousel slide" data-ride="carousel">';
            $i=0;
            $html .= '<ol class="carousel-indicators">';
            foreach ($dato->archivo as $item)
            {
                $i++;
                $html .= '<li data-target="#'.$id.'" data-slide-to="'.$i.'" class=""></li>';
            }
            $html .= '</ol>';
            $html .= '<div class="carousel-inner">';
            $j=0;
            foreach ($dato->archivo as $item)
            {
                $j++;
                if($j==1)
                {
                   $html .= '<div id="img_'.$item->id.'" class="item active">
                                <a href="#" class="item_img" data-id="'.$item->id.'">
                                    <img width="'.$ancho.'px;" height="'.$alto.'px;" src="'.asset($item->url.'/'.$item->nombre).'" title="'.$item->nombre.'" alt="First slide">
                                </a>
                                <div class="carousel-caption">
                                    '.$dato->nombre.'
                                </div>
                            </div>';
                }else
                {
                    $html .= '<div id="img_'.$item->id.'" class="item">
                                    <a href="#" class="item_img" data-id="'.$item->id.'">
                                        <img width="'.$ancho.'px;" height="'.$alto.'px;"  src="'.asset($item->url.'/'.$item->nombre).'" alt="First slide">
                                    </a>
                                    <div class="carousel-caption">
                                        '.$dato->nombre.'
                                    </div>
                            </div>';
                }
            }
            $html .= '</div>';
            $html .= '<a class="left carousel-control" href="#'.$id.'" data-slide="prev">
                        <span class="fa fa-angle-left"></span>
                    </a>
                    <a class="right carousel-control" href="#'.$id.'" data-slide="next">
                            <span class="fa fa-angle-right"></span>
                    </a>';
            $html .= '</div>';
            if($delete == true)
            {
                $html .= ' <script>
                    $(".item_img").on("click", function(){
                        var id = $(this).data("id");
                        ajaxLoad("archivo/show/"+id, "content_modal_img");
                        $("#modal_img").modal({backdrop: "static", keyboard: false, show:true});
                    });
                </script>';
            }
            return $html;
        });
        /* fin plantilla shop  */
    }
}
