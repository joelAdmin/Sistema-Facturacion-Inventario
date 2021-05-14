{!! Form::open(['url' => '/backend/tipogasto/store', 'id' => 'new_tipogasto', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
        {!! Html::box('Información del registro', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-12">
                    {!! Form::text_('tg_nombre','nombre', 'Nombre del gasto', 'fa fa-building', trans('form.placeholder'), 'Por favor ingresar el nombre del gasto, gracias.', 1, $errors, array(4,12)) !!}
                </div>                
            </div>           
        {!! Html::box_end() !!}
    </div>
   
 </div>
 <div class="row">
    <div class="col-md-12">
        {!! Form::textArea_ck('tg_descripcion','descripcion', 'Descripción del tipo de gasto:', 'fa fa-map-o', 'Ingresar descripción', 'Por favor ingresar un descripción del tipo de gasto a registrar, gracias.', 0, $errors, array(4,12,6)) !!}
    </div> 
</div> 
    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
{!! Form::close() !!}
@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $('#new_tipogasto').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('new_tipogasto', 'POST', '/backend/tipogasto/storeTipogasto', 'tipogasto_modal', null);
        });
    </script>
@else
    <script type="text/javascript">
        $('#new_tipogasto').submit(function(e){
            e.preventDefault();   
            update_form_file('new_tipogasto', 'POST', '/backend/tipogasto/storeTipogasto', '/backend/marca/store');
        });
    </script>
@endif