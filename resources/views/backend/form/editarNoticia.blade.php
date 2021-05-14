<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.noticia.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}
            <div class="row">  
                    <div class="col-md-8">
                        {!! Html::box('Información de la fuente', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::text_('autor_','autor', null, 'fa fa-user', trans('form.placeholder_autor'), trans('form.title_autor'), 1, $errors, array(4,12)) !!}           
                                </div>
                                <div class="col-md-6">
                                    {!! Form::text_('fuente_','fuente', null, 'fa fa-tag', trans('form.placeholder_fuente'), trans('form.title_fuente'), 1, $errors, array(4,12)) !!}
                                </div>  
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('url_','url', null, 'fa fa-link', trans('form.placeholder_url_n'), trans('form.title_url_n'), 1, $errors, array(4,12)) !!}           
                                </div> 
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::select_('categoria_id_', 'categoria_id', null, 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'), $categorias, null, 1, $errors, array(2,12) ) !!}                    
                                </div>
                                <div class="col-md-6">
                                    {!! Form::select_('ambito_id_', 'ambito_id', null, 'fa fa-long-arrow-right 2X',  trans('form.placeholder_ambito'), trans('form.title_ambito'), $ambitos, null, 1, $errors, array(2,12) ) !!}            
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::select_('interes_', 'interes', null, 'fa fa-long-arrow-right 2X',  trans('form.placeholder_interes'), trans('form.title_interes'), array(0 => 'NORMAL', 1 => 'INTERES'), null, 1, $errors, array(2,12) ) !!}            
                                                
                                </div>
                                <div class="col-md-6">
                                    {!! Form::switch_css_('activo_', 'activo', 'Activar menú en la pagina princiapal',  array(0 => 'NO', 1 => 'PUBLICAR'), $data->activo, $errors,  array(2, 12)) !!}            
                                </div>  
                            </div>
                        
                        {!! Html::box_end() !!}
                    </div>

                    <div class="col-md-4">
                        {!! Html::box('Información del multimedia', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Html::carousel('lista_evidencia', $data, true, 400, 200) !!}
                                    {!! Form::filePlus_('image_-0','image_[]', null, 'fa fa-photo', trans('form.company'), trans('form.title_image_n'), 1, $errors, array(4,12,4)) !!}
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
                                    {!! Form::text_('antetitulo_','antetitulo', null, 'fa fa-tag', trans('form.placeholder_antetitulo'), trans('form.title_antetitulo'), 1, $errors, array(4,12)) !!}           
                                </div>

                                <div class="col-md-4">
                                    {!! Form::text_('titular_','titular', null, 'fa fa-tag', trans('form.placeholder_titular'), trans('form.title_titular'), 1, $errors, array(4,12)) !!}           
                                </div>
                                <div class="col-md-4">
                                    {!! Form::text_('subtitulo_','subtitulo', null, 'fa fa-tag', trans('form.placeholder_subtitulo'), trans('form.title_subtitulo'), 1, $errors, array(4,12)) !!}           
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    {!! Html::box('Información de entradilla', 'fa fa-th-large', 'success') !!}
                                        {!! Form::textArea_ck('entradilla_','entradilla', null, 'fa fa-map-o',  trans('form.placeholder_entradilla'), trans('form.title_entradilla'), 1, $errors, array(2,12,6)) !!}
                                    {!! Html::box_end() !!}
                                </div>
                                <div class="col-md-12">
                                    {!! Html::box('Información del cuerpo', 'fa fa-th-large', 'success') !!}
                                        {!! Form::textArea_ck('cuerpo_','cuerpo', null, 'fa fa-map-o', trans('form.placeholder_cuerpo'), trans('form.title_cuerpo'), 1, $errors, array(4,12,6)) !!}
                                    {!! Html::box_end() !!}
                                </div>
                            </div>
                            
                        {!! Html::box_end() !!}
                    </div>
                </div>
            {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!} 
        {!! Form::close() !!}
    </div>
</div>
{!! Html::modal('modal_img', 'fa fa-picture-o', 'Imagen', null, 80) !!}
<script type="text/javascript">
    $('#edit_form').submit(function(e){
       e.preventDefault();
       document.getElementById('entradilla_').value = CKEDITOR.instances.entradilla_.getData();
       document.getElementById('cuerpo_').value = CKEDITOR.instances.cuerpo_.getData();
        send_form_file_table('edit_form', 'POST', '/backend/noticia/update', 'table_data');  
    });
</script>