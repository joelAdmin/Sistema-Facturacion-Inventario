<div class="row modal-body">
    {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.bodega.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}
        <div class="row">
            <div class="col-md-6">
                {!! Form::text_('nombre_','nombre', 'Nombre bodega', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la bodega aqui.', 1, $errors, array(4,12)) !!}
            </div>
            <div class="col-md-6">
                {!! Form::text_('codigo_','codigo', 'Código', 'fa fa-building', trans('form.placeholder'), 'Ingrese el código de la bodega aqui.', 1, $errors, array(4,12)) !!}
            </div>
        </div> 
        <div class="row">
            <div class="col-md-12">
                {!! Form::textArea_('descripcion_','descripcion', 'Descripción de la bodega:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
            </div>
        </div> 
        <div class="row">
            <div class="col-md-12" style="padding-left: 2%">
                {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_edit', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}  
            </div>
        </div> 
    {!! Form::close() !!}
</div>

<script type="text/javascript">
    $('#edit_form').submit(function(e){
            e.preventDefault();
            //document.getElementById('descripcion_').value = CKEDITOR.instances.descripcion_.getData();
            send_form_table('edit_form', 'POST', '/backend/bodega/update', 'table_data');
    });
</script>