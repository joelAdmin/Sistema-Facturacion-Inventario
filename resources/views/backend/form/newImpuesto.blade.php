{!! Form::open(['url' => '/backend/impuesto/store', 'id' => 'form_new_impuesto', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
        {!! Html::box('Informacion del impuesto', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6">
                    {!! Form::text_('nombre','nombre', 'Nombre del impuesto', 'fa fa-tag', trans('form.placeholder'), 'Ingrese el nombre de la bodega aqui.', 1, $errors, array(4,12)) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::mask_('porcentaje','porcentaje', 'Porcentaje %', 'fa fa-percent', 'Ingresar porcentaje %', 'Ingrese el valor del porcetaje aqui.', 1, $errors, array(4,12), '#000.00') !!}
                </div>
            </div> 
            <div class="row">
                <div class="col-md-12">
                    {!! Form::select_('tipoimpuesto_id', 'tipoimpuesto_id', 'Tipo impuesto:', 'fa fa-list 2X', 'Seleccionar tipo de impuesto', 'Por favor, defina que tipo de impuesto desea crear, Gracias.',  $tipoimpuestos, null, 1, $errors, array(2,12), false) !!} 
                </div>
            </div>    
            
            <div class="row">
                <div class="col-md-12">
                    {!! Form::textArea_('descripcion_impuesto','descripcion', 'Descripción del impuesto:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                </div> 
            </div>
        {!! Html::box_end() !!}
    </div>
 </div> 
    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_impuesto', 'Ingresar', 'class' => 'btn btn-primary', 'fa' => 'fa fa-save']) !!}  
{!! Form::close() !!}

<script type="text/javascript">
    $('#form_new_impuesto').submit(function(e){
        e.preventDefault();   
        send_form_modal('form_new_impuesto', 'POST', '/backend/impuesto/store', 'new_impuesto', null);
    });
</script>