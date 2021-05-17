<div class="row modal-body" style="padding-top: 0px;">
    <div class="content" style="padding-top: 0px;">
        {!! Form::open(['url' => '/backend/cliente/store', 'id' => 'new_cliente', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => true]) !!}
        <div class="row">  
            <div class="col-md-8">
                {!! Html::box('Información general', 'fa fa-th-large', 'success') !!}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::text_('nombre','nombre', 'Nombres', 'fa fa-male', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                        </div>  
                        <div class="col-md-6">
                            {!! Form::text_('apellido','apellido', 'Apellidos', 'fa  fa-male', trans('form.placeholder'), 'Por favor, ingrese los apellidos, gracias.', 1, $errors, array(4,12)) !!}
                        </div>              
                    </div> 

                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::date_('fechanacimiento','fechanacimiento', 'Fecha de nacimiento', 'fa fa-calendar', 'dia/mes/año', 'Por favor, ingresar aqui fecha de nacimiento, gracias.', null, 0, $errors, array(4,12)) !!}   
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            {!! Form::select_('documento_id', 'documento_id', 'Tipo:', 'fa fa-address-card-o 2X', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  $documentos, null, 1, $errors, array(2,12), true) !!} 
                        </div>
                        <div class="col-md-8">
                            {!! Form::text_('documento','documento', 'Nº Indentificación', 'fa fa-address-card', trans('form.placeholder'), 'Ingrese el numero de documento.', 1, $errors, array(4,12)) !!}                       
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::select2_('departamento_id', 'departamento_id', 'Departamento:', 'fa fa-building 2X', 'Buscar cliente', 'Por favor, seleccionar un cliente.',  [], null, 0, $errors, array(2,12), false) !!}
                        </div>  
                        <div class="col-md-6">
                            {!! Form::select2_('municipio_id', 'municipio_id', 'Municipio:', 'fa fa-building-o 2X', 'Buscar cliente', 'Por favor, seleccionar un cliente.',  [], null, 0, $errors, array(2,12), false) !!}
                        </div>              
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::textArea_('direccion','direccion', 'Direccion:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                        </div>
                    </div>
                    <br/>                    
                {!! Html::box_end() !!}
            </div>
            <div class="col-md-4">
                    {!! Html::box('Foto', 'fa fa-th-large', 'success') !!}
                        <br/>
                        {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), 'default') !!} 
                                  
                    {!! Html::box_end() !!}
                    {!! Html::box('Datos de contacto', 'fa fa-th-large', 'success') !!}
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::text_('correo','correo', 'Correo', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12)) !!}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::text_('telefono1','telefono1', 'Telefono 1', 'fa fa-phone-square ', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12)) !!}
                        </div>  
                        <div class="col-md-6">
                            {!! Form::text_('telefono2','telefono2', 'Telefono 2', 'fa fa-mobile', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 0, $errors, array(4,12)) !!}
                        </div>              
                    </div>
                    {!! Html::box_end() !!}
            </div>
        </div>
         
        <div class="row">
            <div class="col-md-12" style="padding-left: 1%">
                {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save ', 'fa' => 'fa fa-save']) !!} 
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
<script type="text/javascript">
    function send_form_filess(form, method, urls) 
    {
        var formData = new FormData($('#' + form)[0]); //solo cuando se envia imagenes
        $.ajax({
            type: method, //metodo de envio
            url: urls, //ruta definida en laravel
            //async: false,
            data: formData,
            mimeType: "multipart/form-data",
            contentType: false,
            cache: false,
            processData: false,
            success: function(data) {
                var html = '';
                var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
                $('.loading').hide(); //oculto el cargando
                if (data.fail) //si fail es igual true mostrar errores 
                {
                    get_inputs_error(form, data); //mostrar errores en los inputs

                } else {
                    if (data.success) //si success igual true los datos fueron guardados con exito 
                    {
                        clear_inputs_error(form); //limpiar errores de los inputs
                        clear_form(form); //limpiar el formulario
                        $('#new_modal').modal('hide');
                        $.notify({
                            // options
                            icon: 'fa  fa-check',
                            title: ' Guardando datos',
                            message: '....'
                        }, {
                            // settings
                            type: 'success',
                            allow_dismiss: true,
                            showProgressbar: true,
                            progress: 50,
                            delay: 500,
                            timer: 500
                        });
                        
                    }
                }
            },
            error: function(xhr, status, error) {
                alert(xhr.responseText);
            }
        });
        return false;
    }
    $('#new_cliente').submit(function(e){
        e.preventDefault();   
        send_form_filess('new_cliente', 'POST', '/backend/cliente/store');
    });
</script>