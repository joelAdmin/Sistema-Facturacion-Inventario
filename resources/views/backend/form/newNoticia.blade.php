{!! Form::open(['url' => '/backend/noticia/store', 'id' => 'new_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => true]) !!}
    {{ csrf_field() }}
   <div class="row">  
        <div class="col-md-8">
            {!! Html::box('Información de la fuente', 'fa fa-th-large', 'success') !!}
                <div class="row">
                    <div class="col-md-6">
                        {!! Form::text_('autor','autor', null, 'fa fa-user', trans('form.placeholder_autor'), trans('form.title_autor'), 1, $errors, array(4,12)) !!}           
                    </div>
                    <div class="col-md-6">
                        {!! Form::text_('fuente','fuente', null, 'fa fa-tag', trans('form.placeholder_fuente'), trans('form.title_fuente'), 1, $errors, array(4,12)) !!}
                    </div>  
                </div>

                <div class="row">
                    <div class="col-md-12">
                        {!! Form::text_('url','url', null, 'fa fa-link', trans('form.placeholder_url_n'), trans('form.title_url_n'), 1, $errors, array(4,12)) !!}           
                    </div> 
                </div>

                <div class="row">
                    <div class="col-md-6">
                        {!! Form::select_('categoria_id', 'categoria_id', null, 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'), $categorias, null, 1, $errors, array(2,12) ) !!}                    
                    </div>
                    <div class="col-md-6">
                        {!! Form::select_('ambito_id', 'ambito_id', null, 'fa fa-long-arrow-right 2X',  trans('form.placeholder_ambito'), trans('form.title_ambito'), $ambitos, null, 1, $errors, array(2,12) ) !!}            
                    </div>  
                </div>
                <div class="row">
                    <div class="col-md-6">
                        {!! Form::select_('interes', 'interes', null, 'fa fa-long-arrow-right 2X',  trans('form.placeholder_interes'), trans('form.title_interes'), array(0 => 'NORMAL', 1 => 'INTERES'), null, 1, $errors, array(2,12) ) !!}            
                                       
                    </div>
                    <div class="col-md-6">
                        {!! Form::switch_css_('activo', 'activo', 'Activar menú en la pagina princiapal',  array(0 => 'NO', 1 => 'PUBLICAR'), null, $errors,  array(2, 12)) !!}            
                    </div>  
                </div>
            
            {!! Html::box_end() !!}
        </div>

        <div class="col-md-4">
            {!! Html::box('Información del multimedia', 'fa fa-th-large', 'success') !!}
                <div class="row">
                    <div class="col-md-12">
                        {!! Form::filePlus_('image-0','image[]', null, 'fa fa-photo', trans('form.company'), trans('form.title_image_n'), 1, $errors, array(4,12,4)) !!}
                    </div>
                </div>
            {!! Html::box_end() !!}
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            {!! Html::box('Información del contenido', 'fa fa-th-large', 'success') !!}
                
                <div class="row">
                    <div class="col-md-4">
                        {!! Form::text_('antetitulo','antetitulo', null, 'fa fa-tag', trans('form.placeholder_antetitulo'), trans('form.title_antetitulo'), 1, $errors, array(4,12)) !!}           
                    </div>

                    <div class="col-md-4">
                        {!! Form::text_('titular','titular', null, 'fa fa-tag', trans('form.placeholder_titular'), trans('form.title_titular'), 1, $errors, array(4,12)) !!}           
                    </div>
                    <div class="col-md-4">
                        {!! Form::text_('subtitulo','subtitulo', null, 'fa fa-tag', trans('form.placeholder_subtitulo'), trans('form.title_subtitulo'), 1, $errors, array(4,12)) !!}           
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        {!! Html::box('Información de entradilla', 'fa fa-th-large', 'success') !!}
                            {!! Form::textArea_ck('entradilla','entradilla', null, 'fa fa-map-o',  trans('form.placeholder_entradilla'), trans('form.title_entradilla'), 1, $errors, array(2,12,6)) !!}
                        {!! Html::box_end() !!}
                    </div>
                    <div class="col-md-12">
                        {!! Html::box('Información del cuerpo', 'fa fa-th-large', 'success') !!}
                            {!! Form::textArea_ck('cuerpo','cuerpo', null, 'fa fa-map-o', trans('form.placeholder_cuerpo'), trans('form.title_cuerpo'), 1, $errors, array(4,12,6)) !!}
                        {!! Html::box_end() !!}
                    </div>
                </div>
                
            {!! Html::box_end() !!}
        </div>
    </div>
    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!} 
{!! Form::close() !!}

<script type="text/javascript">
    $('#new_form').submit(function(e){
        e.preventDefault();   
        send_form_file('new_form', 'POST', '/backend/noticia/store');
    });
</script>