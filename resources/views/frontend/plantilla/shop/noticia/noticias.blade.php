<?php 
    $i=$noticias->firstItem(); 
    $totalItem = $noticias->count();

	$arreglo =array();
?>

<div class="container">
    <div class="row">
        <div class="col text-center">
            <div class="section_title new_arrivals_title">
                <h2>Noticias</h2>
            </div>
        </div>
    </div><br/>
    <div class="row">    
        @foreach ($noticias as $noticia)
            <?php $count = $noticia->archivo->count(); $j=0; ?>
            @foreach ($noticia->archivo as $archivo)
                @if($j < $count)
                    <?php
                        $html = '';
                        array_push($arreglo, array('imagen'=>asset(''.$archivo->url.'/'.$archivo->nombre.''), 'titulo'=>$archivo->nombre, 'html'=>$html));
                    ?>
                @endif	
                
            @endforeach

            <div class="col-lg-4">
                <div class="blog_item">
                    <!--<div class="blog_background" style="background-image:url(http://apppagina.pe/plantilla/shop/images/blog_1.jpg)"></div>-->
                    <div class="blog_background" style="">{!! Html::carrusel_option('slider_banner_shop'.$noticia->id.'', '200px', '300px',$arreglo) !!}</div>
                    <div class="blog_content d-flex flex-column align-items-center justify-content-center text-center">
                    <h4 class="blog_title">{{$noticia->titular}}</h4>
                        <span class="blog_meta">{{$noticia->autor}} | dec 01, 2017</span>
                    <a class="blog_more" href="#" onclick="ajaxLoadFronModal('/frontend/noticia/show/{{$noticia->id}}', 'modal_leeermas_', 'modal_leeermas')">Leer mas</a>
                    </div>
                </div>
            </div>
        @endforeach 
    </div>
</div>

{!! Html::modal('modalNoticia', 'fa fa-edit', 'Editar Registro', null, 80) !!}
<div id="modal_leeermas" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog lg" id="size">
      <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Noticia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body" id="modal_leeermas_">
        </div>
      </div>
    </div>
</div>
<style>
    #size{
      width: 80% !important;
    }
  </style>
  

<script>
    $('.carousel').carousel({
        interval: 5000
    });
</script>


<div class="row">
    <div class="col-md-4">
        <div class="panel-body">Total de registro <b>{{$noticias->total()}}</b> Pag <b>{{$noticias->currentPage()}}</b> de {{$noticias->lastPage()}}<b></b><br></div>
    </div>
    <div class="col-md-8">
        <div class="pull-right">{!! str_replace('/?','?',$noticias->appends(Request::all())->render()) !!}</div>
    </div>
</div>
<script> 
    $('.pagination a').on('click', function (event) { event.preventDefault(); ajaxLoadFrontend($(this).attr('href'), 'content_table'); });    
</script>
