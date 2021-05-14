{!! Form::open(['url' => '/backend/cuenta/store', 'id' => 'new_cuenta_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
        
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6">
                    {!! Form::text_('nombre','nombre', 'Nombre cuenta', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la cuenta aqui.', 1, $errors, array(4,12)) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::text_('codigo','codigo', 'Código', 'fa fa-building', trans('form.placeholder'), 'Ingrese el código de la cuenta aqui.', 1, $errors, array(4,12)) !!}
                </div>
            </div>           
       
    </div>
 </div>
 <div class="row">
    <div class="col-md-12">
        {!! Form::textArea_ck('descripcion','descripcion', 'Descripción de la cuenta:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
    </div>
</div> 

 <div class="row">
        <div class="col-md-12" style="padding-left: 2%">
           {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
        </div>
</div> 

{!! Form::close() !!}

@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $(function(){    
            $('#new_cuenta_form').submit(function(e){
                e.preventDefault();  
                v1_form('new_cuenta_form', 'POST', '/backend/banco/store', null, 'c_new_modal', null);
            });
        });
    </script>
@else 
    <script type="text/javascript">
        $(function(){    
            $('#new_cuenta_form').submit(function(e){
                e.preventDefault();  
                v1_form('new_cuenta_form', 'POST', '/backend/banco/store', '/backend/banco/store', null, null);
            });
        });
    </script>
@endif