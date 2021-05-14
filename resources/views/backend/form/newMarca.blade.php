{!! Form::open(['url' => '/backend/marca/store', 'id' => 'new_marca', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
        {!! Html::box('Información del la marca', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-12">
                    {!! Form::text_('m_nombre','nombre', 'Nombre de la marca', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la marca aqui.', 1, $errors, array(4,12)) !!}
                </div>                
            </div>           
        {!! Html::box_end() !!}
    </div>
   
 </div>
 <div class="row">
    <div class="col-md-12">
        {!! Form::textArea_ck('m_descripcion','descripcion', 'Descripción de la bodega:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
    </div> 
</div> 
    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
{!! Form::close() !!}
@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $('#new_marca').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('new_marca', 'POST', '/backend/marca/store', 'm_new_modal', null);
        });
    </script>
@else
    <script type="text/javascript">
        $('#new_marca').submit(function(e){
            e.preventDefault();   
            update_form_file('new_marca', 'POST', '/backend/marca/store', '/backend/marca/store');
        });
    </script>
@endif