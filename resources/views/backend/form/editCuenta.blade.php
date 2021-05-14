<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_cuenta_form', 'route' => ['backend.banco.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}<div class="row">  
                <div class="row">  
                    <div class="col-md-12">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::text_('nombre_','nombre', 'Nombre cuenta', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la cuenta aqui.', 1, $errors, array(4,12)) !!}
                            </div>
                            <div class="col-md-6">
                                {!! Form::text_('codigo_','codigo', 'Código', 'fa fa-building', trans('form.placeholder'), 'Ingrese el código de la cuenta aqui.', 1, $errors, array(4,12)) !!}
                            </div>
                        </div>           
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        {!! Form::textArea_ck('descripcion_','descripcion', 'Descripción de la cuenta:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                    </div>
                </div> 
                <div class="row">
                    <div class="col-md-12" style="padding-left: 2%">
                        {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_edit', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}  
                    </div>
                </div> 
        {!! Form::close() !!}
    </div>
</div>

<script type="text/javascript">
    $('#edit_cuenta_form').submit(function(e){
        e.preventDefault();
        document.getElementById('descripcion_').value = editor.getData();
        //send_form_table('edit_cuenta_form', 'POST', '/backend/banco/update', 'table_data');
        v1_form('edit_cuenta_form', 'POST', '/backend/banco/update', null, 'modal', 'table_data');
    });
</script>