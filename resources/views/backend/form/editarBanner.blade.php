<div class="row modal-body">
    <div class="content">
        
        {!! Form::model($banner, ['id' => 'edit_banner_form', 'route' => ['backend.banner.update', $banner->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
            <div class="row">  
                <div class="col-md-8">
                    {!! Html::box('Informacion del requerimeinto', 'fa fa-th-large', 'success') !!}
                        {{ csrf_field() }}
                        {!! Form::hidden('id', $banner->id) !!}
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::text_('nombre_','nombre', null, 'fa fa-building', trans('form.placeholder_etiqueta'), trans('form.title_etiqueta'), 1, $errors, array(4,12)) !!}
                            </div>
                            <div class="col-md-6">
                                {!! Form::select_('status_', 'status', null, 'fa fa-list', 'Seleccionar ...', trans('title.select_menu'), array(1 => 'Activado', 0 => 'Desactivado'), null, 1, $errors, array(2,12)) !!}    
                            </div>
                        </div>
                        
                    
                    {!! Html::box_end() !!}
                </div>
                <div class="col-md-4">
                    {!! Html::box('Ingresar imagen', 'fa fa-th-large', 'success') !!}
                        {!! Form::filePlus_('image_-0','image_[]', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12,0)) !!}
                    {!! Html::box_end() !!}
                </div>
            </div>
            <div class="row">
                {!! Form::textArea_ck('contenido_','contenido', null, 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 1, $errors, array(4,12,6)) !!}
            </div> 
            <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">x Cerrar</button>
                    {!! Form::submit_(trans('form.btn_update'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
            </div> 
        {!! Form::close() !!}
    </div>
</div>
<script type="text/javascript">
   $('#edit_banner_form').submit(function(e){
        e.preventDefault();
        document.getElementById('contenido_').value = CKEDITOR.instances.contenido_.getData();
        send_form_file('edit_banner_form', 'POST', '/backend/banner/update');  
    });
</script>