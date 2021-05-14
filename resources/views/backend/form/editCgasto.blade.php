<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_cgasto_form', 'route' => ['backend.cgasto.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}<div class="row">  
                <div class="row">  
                    <div class="col-md-12">
                        
                            {{ csrf_field() }}
                            <div class="row">  
                                <div class="col-md-4">
                                    {!! Form::mask_('item_monto_','monto', 'Monto:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el monto a ingresar en la cuenta, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}      
                                </div>           
                                <div class="col-md-4">
                                    {!! Form::select2_('categoria_id_', 'categoria_id', 'Categoria:', 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'),  $categorias, null, 1, $errors, array(2,12), false, false) !!}      
                                </div>
                                <div class="col-md-4">
                                    {!! Form::select2_v1('cuenta_id_', 'cuenta_id', 'Cuenta:', 'fa fa-long-arrow-right 2X', 'Seleccionar cuenta', 'Por favor selecciona una cuenta donde realizar el ingreso.', $cuentas, null, 1, $errors, array(2,12), true, false, false) !!} 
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
    $('#edit_cgasto_form').submit(function(e){
        e.preventDefault();
        //document.getElementById('descripcion_').value = CKEDITOR.instances.descripcion_.getData();
        document.getElementById('descripcion_').value = editor.getData();
        //send_form_table('edit_cuenta_form', 'POST', '/backend/banco/update', 'table_data');
        v1_form('edit_cgasto_form', 'POST', '/backend/cgasto/update', null, 'modal', 'table_data');
    });

</script>