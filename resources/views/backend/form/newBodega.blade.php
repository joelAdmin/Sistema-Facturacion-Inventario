{!! Form::open(['url' => '/backend/bodega/store', 'id' => 'new_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-6">
            {!! Form::text_('nombre','nombre', 'Nombre bodega', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la bodega aqui.', 1, $errors, array(4,12)) !!}
        </div>
        <div class="col-md-6">
            {!! Form::text_('codigo','codigo', 'Código', 'fa fa-building', trans('form.placeholder'), 'Ingrese el código de la bodega aqui.', 1, $errors, array(4,12)) !!}
        </div>
    </div>   
    <div class="row">
        <div class="col-md-12">
            {!! Form::textArea_('descripcion','descripcion', 'Descripción de la bodega:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
        </div>
    </div> 
     <div class="row">
        <div class="col-md-12" style="padding-left: 2%">
           {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
        </div>
     </div> 
{!! Form::close() !!}

<script type="text/javascript">
    $(function(){    
        function get_inputs_error_(form, data) {
                $('#' + form).find(':input').each(function() {
                    var cadena = $(this).attr('id');
                    var index_name = $(this).attr('name');

                    //alert('name:' + cadena);
                    if (index_name.substr(-2) == '[]') {
                        if (typeof cadena != 'undefined') {
                            var index_id = cadena.replace("-", ".");
                        }
                        //alert('/index_id:'+index_id+'/index_name:'+index_name+'/'+data.errors['nombre.0']);
                        if (index_id in data.errors) {
                            $("#div_" + cadena + "").addClass("has-error has-feedback");
                            $("#span_" + cadena + "").html(data.errors[index_id]);
                        } else {
                            $("#div_" + cadena + "").removeClass("has-error has-feedback");
                            $("#span_" + cadena + "").empty();
                        }
                    } else {
                        var index_id = $(this).attr('id');
                        //alert('id:' + index_id);
                        if (index_name in data.errors) {
                            $("#div_" + index_id + "").addClass("has-error has-feedback");
                            $("#span_" + index_id + "").html(data.errors[index_name]);
                        } else {
                            $("#div_" + index_id + "").removeClass("has-error has-feedback");
                            $("#span_" + index_id + "").empty();
                        }
                    }
                });
            }
            function send_form_fil(form, method, urls) {
                $('.save').attr('disabled', true);
                $('.form-content').addClass('disabled');
                $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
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
                        $('.save').attr('disabled', false);
                        $('.form-content').removeClass('disabled');
                        $('.load').html('');
                        if (data.fail) //si fail es igual true mostrar errores 
                        {
                            get_inputs_error_(form, data); //mostrar errores en los inputs

                        } else {
                            if (data.success) //si success igual true los datos fueron guardados con exito 
                            {
                                clear_inputs_error(form); //limpiar errores de los inputs
                                // clear_form(form); //limpiar el formulario
                                $('#modal').modal('hide');
                                ajaxLoad(urls, 'content'); //limpia form 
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
                                //dialog_js('fa fa-info-circle', 'green', 'Información', 'Los datos se guardaron correctamente'); //mostrar el mensaje
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
                return false;
            }
        $('#new_form').submit(function(e){
            e.preventDefault();   
            send_form_fil('new_form', 'POST', '/backend/bodega/store');
        });
    });
</script>