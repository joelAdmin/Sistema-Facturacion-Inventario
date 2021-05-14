function soloNumeros(e) {
    var key = window.Event ? e.which : e.keyCode
    return (key >= 48 && key <= 57)
}

function moneda(monto) {
    return new Intl.NumberFormat("de-DE", { style: "currency", currency: "USD" }).format(monto);
}

function clear_form(form_name) {
    //alert('entro.');
    $("#" + form_name + "").find(':input').each(function() {
        var elemento = this;
        if (elemento.id != '') {
            $('#' + elemento.id + '').val('');
        }
    });
}

function form_disabled(form, bandera) {
    $('#' + form).find(':input').each(function() {
        $(this).attr("disabled", bandera);
    });
}

function valida_query(filename) {
    //cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
    $(document).ajaxStart(function() {
        Pace.restart();
    });
    //$('.loading').show();
    $.ajax({
        type: "GET",
        url: filename,
        contentType: false,
        success: function(data) {
            if (data.success) //si fail es igual true mostrar errores 
            {
                return 1;
            } else {
                if (data.fail) {
                    return 0;
                }
            }
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function ajaxPageLoad(filename, cont_table) {
    cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';

    // $('.loading').show();
    //alert(filename);
    $.ajax({
        type: "GET",
        url: filename,
        contentType: false,
        success: function(data) {
            $("#" + cont_table).html('<div>' + data.contenido + '</div>');
            // $('.loading').hide();
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function ajaxLoad(filename, cont_table) {
    cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
    $(document).ajaxStart(function() {
        Pace.restart();
    });
    // $('.loading').show();
    //alert(filename);
    $.ajax({
        type: "GET",
        url: filename,
        contentType: false,
        success: function(data) {
            //alert(data);
            $("#" + cont_table).html(data);
            // $('.loading').hide();
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function ajaxLoad_(filename, cont_table, dato) {
    cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
    $(document).ajaxStart(function() {
        Pace.restart();
    });
    $('.loading').show();
    $.ajax({
        type: "GET",
        url: filename,
        data: dato,
        contentType: false,
        success: function(data) {
            $("#" + cont_table).html(data);
            $('.loading').hide();
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function ajaxLoadPaginate(filename, cont_table) {
    cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
    $(document).ajaxStart(function() {
        Pace.restart();
    });
    $.ajax({
        type: "GET",
        url: filename,
        contentType: false,
        success: function(data) {
            $("#" + cont_table).html(data);
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function dialog_js(fa_, color, title_, content_) {
    $.dialog({
        icon: fa_,
        closeIcon: true,
        type: color,
        title: title_,
        content: content_,
    });
}

function alert_type(fa_, color, title_, content_) {
    $.alert({
        icon: fa_,
        closeIcon: true,
        type: color,
        title: title_,
        content: content_,
    });
}

function notify_progress(fa, color, titulo, contenido, porce, time) {
    $.notify({
        // options
        icon: fa,
        title: titulo,
        message: contenido
    }, {
        // settings
        type: color,
        allow_dismiss: true,
        showProgressbar: true,
        progress: porce,
        delay: time,
        timer: time
    });
}

function get_inputs_error(form, data) {
    $('#' + form).find(':input').each(function() {
        var cadena = $(this).attr('id');
        var index_name = $(this).attr('name');
        //alert('name:' + index_name);
        if (index_name != '') {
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
        }
    });
}

function clear_inputs_error(form) {
    $('#' + form).find(':input').each(function() {
        var index_name = $(this).attr('id');
        $("#div_" + index_name + "").removeClass("has-error has-feedback");
        $("#span_" + index_name + "").empty();
    });
}

function send_form(form, method, urls) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor

            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario
                    //ajaxLoad(urls, 'content'); //limpia form 
                    //$('#modal').modal('hide');
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function update_form(form, method, urls, url_reload) { 
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor

            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    // clear_form(form); //limpiar el formulario
                    ajaxLoad(url_reload, 'content'); //limpia form 
                    //$('#modal').modal('hide');
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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


function send_form_modal(form, method, urls, modal_id, tabla) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario

                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
                        allow_dismiss: true,
                        showProgressbar: true,
                        progress: 50,
                        delay: 500,
                        timer: 500
                    });
                    if (modal_id != null) {
                        $('#' + modal_id).modal('hide');
                    } else {
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (tabla != null) {
                        var oTable = $('#' + tabla).dataTable();
                        oTable.fnDraw();
                    }
                }
            }
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
    return false;
}

function send_form_modal_file(form, method, urls, modal_id, tabla) {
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
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
                        allow_dismiss: true,
                        showProgressbar: true,
                        progress: 50,
                        delay: 500,
                        timer: 500
                    });

                    if (modal_id != null) {
                        $('#' + modal_id).modal('hide');
                    } else {
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (tabla != null) {
                        var oTable = $('#' + tabla).dataTable();
                        oTable.fnDraw();
                    }
                }
            }
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
    return false;
}

function send_form_table(form, method, urls, tabla) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
            //$('.loading').hide(); //oculto el cargando
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail)
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario
                    //ajaxLoad(urls, 'content'); //limpia form 
                    $('#modal').modal('hide');
                    var oTable = $('#' + tabla).dataTable();
                    oTable.fnDraw();
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function send_form_advanced(form, method, urls, color, modal, clear, form_disabled) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    if (clear == true) {
                        // clear_form(form); //limpiar el formulario
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (modal == true) {
                        $('#modal').modal('hide');
                    }
                    if (form_disabled == true) {
                        $('#' + form).find(':input').each(function() {
                            $(this).attr("disabled", true);
                        });
                    }
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: color,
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

function send_form_file_advanced(form, method, urls, color, modal, clear, form_disabled) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    var formData = new FormData($('#' + form)[0]); //solo cuando se envia imagenes
    //$('.loading').show(); //mostrar cargando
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
            //$('.loading').hide(); //oculto el cargando
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    if (clear == true) {
                        //clear_form(form); //limpiar el formulario
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (modal == true) {
                        $('#modal').modal('hide');
                    }
                    if (form_disabled == true) {
                        $('#' + form).find(':input').each(function() {
                            $(this).attr("disabled", true);
                        });
                    }
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: color,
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

function send_form_file(form, method, urls) {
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
                get_inputs_error(form, data); //mostrar errores en los inputs

            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario
                    //$('#modal').modal('hide');
                    //ajaxLoad(urls, 'content'); //limpia form 
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function update_form_file(form, method, urls, url_reload) { //redirecciona una ruta en especifico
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
                get_inputs_error(form, data); //mostrar errores en los inputs
            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    // clear_form(form); //limpiar el formulario
                    //$('#modal').modal('hide');
                    ajaxLoad(url_reload, 'content'); //limpia form 
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function v1_form_file(form, method, urls, url_reload, modal_id, tabla) { 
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
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs

            } else {

                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form);
                    if (url_reload != null) {
                        ajaxLoad(url_reload, 'content'); //limpia form 
                    }
                    $.notify({
                        // options
                        icon: data.fa,
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: data.color,
                        allow_dismiss: true,
                        showProgressbar: true,
                        progress: 50,
                        delay: 500,
                        timer: 500
                    });
                    if (modal_id != null) {
                        $('#' + modal_id).modal('hide');
                    } else {
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (tabla != null) {
                        var oTable = $('#' + tabla).dataTable();
                        oTable.fnDraw();
                    }
                } else if (data.error) {
                    $.alert({
                        title: data.title,
                        icon: data.fa,
                        type: data.color,
                        theme: data.theme,
                        content: data.message,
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

function v1_form(form, method, urls, url_reload, modal_id, tabla) { 
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    $.ajax({
        type: method, //metodo de envio
        url: urls, //ruta definida en laravel
        data: $('#' + form + '').serialize(),
        success: function(data) {
            var html = '';
            //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs

            } else {

                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form);
                    if (url_reload != null) {
                        ajaxLoad(url_reload, 'content'); //limpia form 
                    }
                    $.notify({
                        // options
                        icon: data.fa,
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: data.color,
                        allow_dismiss: true,
                        showProgressbar: true,
                        progress: 50,
                        delay: 500,
                        timer: 500
                    });
                    if (modal_id != null) {
                        $('#' + modal_id).modal('hide');
                    } else {
                        ajaxLoad(urls, 'content'); //limpia form 
                    }
                    if (tabla != null) {
                        var oTable = $('#' + tabla).dataTable();
                        oTable.fnDraw();
                    }
                } else if (data.error) {
                    $.alert({
                        title: data.title,
                        icon: data.fa,
                        type: data.color,
                        theme: data.theme,
                        content: data.message,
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

function send_form_rute_file(form, method, urls) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    var formData = new FormData($('#' + form)[0]); 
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
            //$('.loading').hide(); //oculto el cargando
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs

            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    clear_inputs_error(form); //limpiar errores de los inputs
                    //clear_form(form); //limpiar el formulario
                    ajaxLoad(urls, 'content'); //limpia form 
                    $('#modal').modal('hide');
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: ' Guardando datos',
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function send_form_file_table(form, method, urls, tabla) {
    $('.save').attr('disabled', true);
    $('.form-content').addClass('disabled');
    $('.load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
    var formData = new FormData($('#' + form)[0]); 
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
            //$('.loading').hide(); //oculto el cargando
            $('.save').attr('disabled', false);
            $('.form-content').removeClass('disabled');
            $('.load').html('');
            if (data.fail) //si fail es igual true mostrar errores 
            {
                get_inputs_error(form, data); //mostrar errores en los inputs

            } else {
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    //alert(data.success);
                    clear_inputs_error(form); //limpiar errores de los inputs
                    clear_form(form); //limpiar el formulario
                    //ajaxLoad(urls, 'content'); //limpia form 
                    $('#modal').modal('hide');
                    oTable = $('#' + tabla).dataTable();
                    oTable.fnDraw(false);
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: data.message,
                        message: '....'
                    }, {
                        // settings
                        type: 'info',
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

function send_form_search(form, method, url, show) {
    $.ajax({
        type: method,
        url: url,
        data: $("#" + form).serialize(), // Adjuntar los campos del formulario enviado.
        success: function(data) {
            var html = '';
            $("#" + show).html(data); // return false;
        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });
    return false;
}

function ajaxEliminar(url) {
    $('.loading').show();
    $.ajax({
        type: "GET",
        url: url,
        contentType: false,
        success: function(data) {
                //var data = eval('(' + data + ')'); //cuando recibo el json desde el servidor 		
                if (data.success) //si success igual true los datos fueron guardados con exito 
                {
                    $.notify({
                        // options
                        icon: 'fa  fa-check',
                        title: 'Eliminando registro',
                        message: '....'
                    }, {
                        // settings
                        type: 'danger',
                        allow_dismiss: true,
                        showProgressbar: true,
                        progress: 50,
                        delay: 500,
                        timer: 500
                    });
                    $('.loading').hide();
                }
            }
            /*,
            		error: function (xhr, status, error) 
            		{ 
            			alert(xhr.responseText); 
            		} */
    });
}

function refreshPaginate(pag, items, url, delet) {
    if (pag > 1) { //si pagina es mayoa a la 1
        if (items == 1) { //numero total de item por pagina es igual 1
            if (delet == 1) {
                var pag = pag - 1;
            }
            ajaxLoadPaginate('' + url + '?page=' + pag, 'content_table');
        } else {
            ajaxLoadPaginate('' + url + '?page=' + pag, 'content_table');
        }
    } else {
        ajaxLoadPaginate('' + url + '?page=' + pag, 'content_table');
    }
}

function modalEdit(id, url, method, pag, items, fa, color, title, xlarge) {


    $.ajax({
        type: method,
        url: url,
        data: {
            pag: pag,
            items: items
        },
        context: this,
        success: function(data) {
            $('#content_' + id).html(data);
            $('#modal').modal({ backdrop: 'static', keyboard: false, show: true });
            // var  j = jQuery.noConflict(true);
            /*
             $.dialog({
                 //boxWidth: '800px',
                 icon: fa,
                 theme: 'material',
                 closeIcon: true,
                 type: color,

                 title: title,
                 content: data,
                 animation: 'scale',
                 columnClass: 'xlarge',
                 closeAnimation: 'scale',
                 backgroundDismiss: false,
                 containerFluid: xlarge
             });*/

        }
    });
}

function modaldestroy(id, url, urlPaginate, pag, items, fa, title, text) {
    $.confirm({
        icon: fa,
        theme: 'material',
        closeIcon: true,
        type: 'red',
        title: title,
        content: text,
        autoClose: 'cancelAction|9000',
        buttons: {
            Si: function() {
                ajaxEliminar('' + url + '');
                $('#tr_' + id).hide('slow');
                $('#tr_' + id).remove();
                //refreshPaginate(pag, items, ''+urlPaginate+'', true);               
            },
            cancelAction: function() {
                text: 'Cancelar',
                $.alert({
                    icon: 'fa fa-info-circle',
                    theme: 'material',
                    type: 'red',
                    title: 'Mensaje',
                    content: 'Tiempo excedido operacion cancelada, por favor intente de nuevo. '
                });
            }
        }
    });
}

function modalEdit_(id, url, method, pag, items, fa, color, title, xlarge) {

    $('.loading').show();
    $.ajax({
        type: method,
        url: url,
        data: {
            pag: pag,
            items: items
        },
        context: this,
        success: function(data) {
            $('#content_' + id).html(data);
            $('#' + id).modal({ backdrop: 'static', keyboard: false, show: true });
            // var  j = jQuery.noConflict(true);
            /*
             $.dialog({
                 //boxWidth: '800px',
                 icon: fa,
                 theme: 'material',
                 closeIcon: true,
                 type: color,

                 title: title,
                 content: data,
                 animation: 'scale',
                 columnClass: 'xlarge',
                 closeAnimation: 'scale',
                 backgroundDismiss: false,
                 containerFluid: xlarge
             });*/
            $('.loading').hide();
        }
    });
}

function modal_(id, url, method) {

    $('.loading').show();
    $.ajax({
        type: method,
        url: url,
        context: this,
        success: function(data) {
            $('#content_' + id).html(data);
            $('#' + id).modal({ backdrop: 'static', keyboard: false, show: true });

            $('.loading').hide();
        }
    });
}

function destroyDatatable(id, table, url, fa, fa2, fa3, title, title2, title3, text, text2, text3) //nuevo
{
    $.confirm({
        icon: fa,
        theme: 'material',
        closeIcon: true,
        type: 'red',
        title: title,
        content: text,
        autoClose: 'cancelAction|9000',
        buttons: {
            Si: function() {
                $.ajax({
                    type: "GET",
                    url: url + '/' + id,
                    contentType: false,
                    success: function(data) {
                        if (data.error) {
                            //dialog_js(data.fa, data.color, data.title, data.message);
                            $.alert({
                                title: data.title,
                                icon: data.fa,
                                type: data.color,
                                theme: data.theme,
                                content: data.message,
                            });

                        } else {
                            $.notify({
                                // options
                                icon: fa2,
                                title: title2,
                                message: text2
                            }, {
                                // settings
                                type: 'danger',
                                allow_dismiss: true,
                                showProgressbar: true,
                                progress: 50,
                                delay: 500,
                                timer: 500
                            });
                            var oTable = $('#' + table).dataTable();
                            oTable.fnDraw(false);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            },
            cancelAction: function() {
                text: 'Cancelar',
                $.alert({
                    icon: fa3,
                    theme: 'material',
                    type: 'red',
                    title: title3,
                    content: text3
                });
            }
        }
    });
}


function destroyDatatable2(id, table, table2, url, fa, fa2, fa3, title, title2, title3, text, text2, text3) //nuevo
{
    $.confirm({
        icon: fa,
        theme: 'material',
        closeIcon: true,
        type: 'red',
        title: title,
        content: text,
        autoClose: 'cancelAction|9000',
        buttons: {
            Si: function() {
                $.notify({
                    // options
                    icon: fa2,
                    title: title2,
                    message: text2
                }, {
                    // settings
                    type: 'danger',
                    allow_dismiss: true,
                    showProgressbar: true,
                    progress: 50,
                    delay: 500,
                    timer: 500
                });
                $.ajax({
                    type: "GET",
                    url: url + '/' + id,
                    contentType: false,
                    success: function(data) {
                        var oTable = $('#' + table).dataTable();
                        oTable.fnDraw();
                        var oTable2 = $('#' + table2).dataTable();
                        oTable2.fnDraw();
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            },
            cancelAction: function() {
                text: 'Cancelar',
                $.alert({
                    icon: fa3,
                    theme: 'material',
                    type: 'red',
                    title: title3,
                    content: text3
                });
            }
        }
    });
}

function datatableEdit(id, modal_id, url) {
    //alert(id);
    $.ajax({
        type: 'GET',
        url: url + '/' + id,
        context: this,
        success: function(data) {
            $('#content_' + modal_id).html(data);
            $('#modal').modal({ backdrop: 'static', keyboard: false, show: true });
        }
    });
}