{!! Form::open(['url' => '/backend/banner/store', 'id' => 'new_banner_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => true]) !!}
 <div class="row">  
    <div class="col-md-8">
        {!! Html::box('Informacion del requerimeinto', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6">
                    {!! Form::text_('nombre','nombre', null, 'fa fa-building', trans('form.placeholder_etiqueta'), trans('form.title_etiqueta'), 1, $errors, array(4,12)) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::select_('status', 'status', null, 'fa fa-list', 'Seleccionar ...', trans('title.select_menu'), array(1 => 'Activado', 0 => 'Desactivado'), null, 1, $errors, array(2,12)) !!}    
                </div>
            </div>
            
           
        {!! Html::box_end() !!}
    </div>
    <div class="col-md-4">
        {!! Html::box('Ingresar imagen', 'fa fa-th-large', 'success') !!}
            {!! Form::filePlus_('image-0','image[]', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12,0)) !!}
        {!! Html::box_end() !!}
    </div>
 </div>
 <div class="row">
    {!! Form::textArea_ck('contenido','contenido', null, 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 1, $errors, array(4,12,6)) !!}
 </div> 
    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
{!! Form::close() !!}

<script type="text/javascript">
    $('#new_banner_form').submit(function(e){
        e.preventDefault();   
        send_form_file('new_banner_form', 'POST', '/backend/banner/store');
    });
</script>