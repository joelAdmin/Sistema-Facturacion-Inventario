{!! Form::open(['url' => '/backend/tipogasto/store', 'id' => 'new_tipogasto', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-12">
            {!! Form::text_('tg_nombre','nombre', 'Nombre del gasto', 'fa fa-building', trans('form.placeholder'), 'Por favor ingresar el nombre del gasto, gracias.', 1, $errors, array(4,12)) !!}
        </div>                
    </div>         
   <div class="row">
       <div class="col-md-12">
            {!! Form::textArea_('tg_descripcion','descripcion', 'Descripción del tipo de gasto:', 'fa fa-map-o', 'Ingresar descripción', 'Por favor ingresar un descripción del tipo de gasto a registrar, gracias.', 0, $errors, array(4,12,6)) !!}
        </div> 
    </div>
    <div class="row">
        <div class="col-md-12" style="padding-right: 3%">
            <div class="row">
                <div class="col-md-12" >
                {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-lg btn-success pull-right', 'fa' => 'fa fa-save']) !!}  
                </div>
            </div>
        </div>
    </div>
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