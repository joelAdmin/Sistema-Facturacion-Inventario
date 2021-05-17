<div class="row modal-body" style="padding-top: 0px;">
    <div class="content" style="padding-top: 0px;">
        {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.bodega.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}
            <div class="row">  
                <div class="col-md-8">
                    {!! Html::box('Información del la Categoria', 'fa fa-th-large', 'success') !!}
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::text_('c_nombre_','nombre', 'Nombre de la categoria', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12)) !!}
                            </div>                
                        </div>           
                    {!! Html::box_end() !!}
                </div>
                <div class="col-md-4">
                    {!! Html::box('Ingresar imagen', 'fa fa-th-large', 'success') !!}
                        <br/>
                        {!! Form::file_('c_image_','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), null) !!}                        
                    {!! Html::box_end() !!}
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    {!! Html::box('Detalles', 'fa fa-th-large', 'success') !!}
                        {!! Form::textArea_('c_descripcion_','descripcion', 'Descripción de la bodega:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                    {!! Html::box_end() !!}
                </div>                
            </div>   
            <div class="row">
                <div class="col-md-12" style="padding-left: 1%">
                    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_edit', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}  
                </div>
            </div> 
        {!! Form::close() !!}
    </div>
</div>

<script type="text/javascript">
    $('#edit_form').submit(function(e){
        e.preventDefault();
        //document.getElementById('c_descripcion_').value = CKEDITOR.instances.c_descripcion_.getData();
        send_form_table('edit_form', 'POST', '/backend/categoria/update', 'table_data');
    });
</script>