<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('plantilla/login-form/fonts/icomoon/style.css') }}">

    <link rel="stylesheet" href="{{ asset('plantilla/login-form/css/owl.carousel.min.css') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('plantilla/login-form/css/bootstrap.min.css') }}">
    
    <!-- Style -->
    <link rel="stylesheet" href="{{ asset('plantilla/login-form/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/font-awesome/css/font-awesome.min.css') }}">

    <title>Facturación | Ingreso</title>
  </head>
  <body>
  

  <div class="d-md-flex half">
    <div class="bg" style="background-image: url({{ asset('plantilla/login-form/images/bg_1.jpg') }})"></div>
    <div class="contents">

      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-12">
            @if(Session::has('validator_sms'))
              <div class="form-block mx-auto">
                <div class="text-center mb-5">
                  <h3 class="text-uppercase"><i class="fa fa-send"></i> Validar <strong> Cuenta</strong></h3>
                </div>
                 @if(Session::has('validator_sms_get'))                
                  {!! Html::alert('alert-danger', 'fa fa-exclamation-triangle', Session::get('validator_sms_get')) !!}
                 @endif
                 <div id="get_message">
                </div>
                {!! Form::open(['url' => '/validarsms', 'id' => 'validarsms', 'class' => 'login_form form-horizontal', 'method' => 'POST', 'files' => false]) !!}
                    {{ csrf_field() }}
                    <div class="row">
                        {!! Form::hidden('id', session()->get('app')->id) !!}
                        {!! Form::hidden('user_id', session()->get('user')->id) !!}
                        {!! Form::text_('codigo','codigo', null, null, 'Ingresar código', 'Por favor, validar el código que fue enviado al correo electronico', 1, $errors, array(4,12)) !!}               
                    </div>
                    <span class="text-center my-3 d-block"></span>
                    <div class="row">
                       <div class="col-md-12">
                        <button type="submit" class="btn btn-block py-2 btn-success"><i class="fa fa-send"></i> Validar código</button>
                      </div>
                    </div>                     
                 {!! Form::close() !!} 
                 <span class="text-center my-3 d-block">or</span>
                 <div class="row">
                    <div class="col-md-12">
                      <button class="btn btn-block py-2 btn-primary" id="btn_resend" data-id="{{session()->get('app')->id}}"><i class="fa fa-refresh"></i> Reenviar código</button>
                    </div>
                  </div>
              </div>
            @elseif(Session::has('valida_code_pass'))
              @if(Session::has('update_pass'))
                <div class="form-block mx-auto">
                  <div class="text-center mb-5">
                    <h3 class="text-uppercase"><i class="fa fa-edit"></i> Cambiar <strong> Contraseña</strong></h3>
                  </div>
                  @if(Session::has('update_code_pass_get'))                
                    {!! Html::alert('alert-danger', 'fa fa-exclamation-triangle', Session::get('update_code_pass_get')) !!}
                  @elseif(Session::has('update_pass_success'))
                    {!! Html::alert('alert-success', 'fa fa-check', Session::get('update_pass_success')) !!}
                  @endif
                  <div id="get_update_pass_message">
                  </div>
                  {!! Form::open(['url' => '/updatepass', 'id' => 'update_code_pass', 'class' => 'login_form form-horizontal', 'method' => 'POST', 'files' => false]) !!}
                      {{ csrf_field() }}
                      <div class="row">
                          {!! Form::hidden('user_id', session()->get('user')->id) !!}
                          {!! Form::password_('pass','pass', null, null, 'Ingresar nueva contraseña', 'Por favor, ingresar la nueva contraseña', 1, $errors, array(4,12)) !!}
                          {!! Form::password_('reppass','reppass', null, null, 'Repetir contraseña', 'Por favor, Repetir contraseña.', 1, $errors, array(4,12)) !!}               
                      </div>
                      <span class="text-center my-3 d-block"></span>
                      <div class="row">
                        <div class="col-md-12">
                          <button type="submit" class="btn btn-block py-2 btn-success"><i class="fa fa-refresh"></i> Actualizar contraseña</button>
                        </div>
                      </div>                     
                  {!! Form::close() !!}                   
                </div>
              @else
                <div class="form-block mx-auto">
                  <div class="text-center mb-5">
                    <h3 class="text-uppercase"><i class="fa fa-send"></i> Validar <strong> Código</strong></h3>
                  </div>
                  @if(Session::has('valida_code_pass_get'))                
                    {!! Html::alert('alert-danger', 'fa fa-exclamation-triangle', Session::get('valida_code_pass_get')) !!}
                  @endif
                  <div id="get_code_pass_message">
                  </div>
                  {!! Form::open(['url' => '/validacodepass', 'id' => 'valida_code_pass', 'class' => 'login_form form-horizontal', 'method' => 'POST', 'files' => false]) !!}
                      {{ csrf_field() }}
                      <div class="row">
                          {!! Form::hidden('id', session()->get('app')->id) !!}
                          {!! Form::hidden('user_id', session()->get('user')->id) !!}
                          {!! Form::text_('codigo_pass','codigo', null, null, 'Ingresar código', 'Por favor, validar el código que fue enviado al correo electronico', 1, $errors, array(4,12)) !!}               
                      </div>
                      <span class="text-center my-3 d-block"></span>
                      <div class="row">
                        <div class="col-md-12">
                          <button type="submit" class="btn btn-block py-2 btn-success"><i class="fa fa-send"></i> Validar código</button>
                        </div>
                      </div>                     
                  {!! Form::close() !!} 
                  <span class="text-center my-3 d-block">or</span>
                  <div class="row">
                      <div class="col-md-12">
                        <button class="btn btn-block py-2 btn-primary" id="btn_resend_code_pass" data-id="{{session()->get('user')->id}}"><i class="fa fa-refresh"></i> Reenviar código</button>
                      </div>
                    </div>
                </div>
              @endif              
            @else
              <div class="form-block mx-auto">
                <div class="text-center mb-5">
                  <h3 class="text-uppercase"><i class="fa fa-lock"></i> Ingresar  <strong> Usuario</strong></h3>
                </div>
                @if(Session::has('get_error'))                
                  {!! Html::alert('alert-danger', 'fa fa-exclamation-triangle', Session::get('get_error')) !!}
                @elseif(Session::has('message_true'))
                  {!! Html::alert('alert-success', 'fa fa-check', Session::get('message_true')) !!}
                @endif
                {!! Form::open(['url' => '/login', 'id' => 'login_form', 'class' => 'login_form form-horizontal', 'method' => 'POST', 'files' => false]) !!}
                  {{ csrf_field() }}
                    <div class="row">
                          {{ csrf_field() }}
                          <div class="col-md-12">
                            {!! Form::text_('user','user', null, null, trans('form.placeholder_user'), trans('form.title_user'), 1, $errors, array(4,12)) !!}                        
                          </div>
                    </div>
                    <br/>
                    <div class="row">
                          <div class="col-md-12">
                              {!! Form::password_('passwd','passwd', null, null, trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                          </div>
                    </div>                
                  <div class="d-sm-flex mb-5 align-items-center">
                    <label class="control control--checkbox mb-3 mb-sm-0">
                      <span class="caption">
                        <a href="#" data-toggle="modal" data-target="#registrar_modal" class="forgot-pass"><i class="fa fa-sign-in" aria-hidden="true"></i> Registrarse</a>
                      </span>
                      <!--<input type="checkbox" checked="checked"/>
                      <div class="control__indicator"></div>-->
                    </label>
                    <span class="ml-auto">
                      <a href="#" data-toggle="modal" data-target="#pass_modal" class="forgot-pass" class="forgot-pass">
                        <i class="fa fa-info-circle" aria-hidden="true"></i> Forgot Password</a>
                    </span> 
                  </div>

                  <!--<input type="submit" value="Iniciar Sesión" class="btn btn-block py-2 btn-success">-->
                  <button type="submit" class="btn btn-block py-2 btn-success"><i class="fa fa-users"></i> Iniciar Sesión</button>

                  <span class="text-center my-3 d-block">or</span>
                  
                  
                  <div class="">
                  <a href="/auth/facebook" class="btn btn-block py-2 btn-facebook">
                    <!--<span class="icon-facebook mr-3"></span>--> <i class="fa fa-facebook"></i> Iniciar sesión facebook
                  </a>
                  <a href="/redirect" class="btn btn-block py-2 btn-google">
                    <!--<span class="icon-google mr-3"></span>-->
                    <i class="fa fa-google"></i> Iniciar sesión Google</a>
                  </div>
                {!! Form::close() !!} 
              </div>
            @endif
          </div>
        </div>
      </div>
    </div> 
  </div>
  <style type="text/css">
    .disabled
    {
      pointer-events: none;
      /* for "disabled" effect */
      opacity: 0.5;
      /*background: #CCC;*/
    }
  </style>
  <div class="modal fade" id="registrar_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl half2">
      <div class="modal-content contents2">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><b><i class="fa fa-building-o" aria-hidden="true"></i> Datos de registro</b></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        {!! Form::open(['url' => '/backend/app/store', 'id' => 'new_app', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
        <div id="load" style="padding-top: 10%; padding-left: 20%; z-index: 3000; position: absolute; text-align: center;"></div>
        <div class="modal-body" id="modal-body">
           <!-- -->
              {{ csrf_field() }}
              <div class="row">
                <div class="col-md-6">
                  {!! Form::text_('namecompany','namecompany', 'Nombre Empresa', '', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                </div>  

                <div class="col-md-6">
                  {!! Form::text_('name','name', 'Nombres y Apellidos', '', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                </div>             
              </div>
              <div class="row">
                  <div class="col-md-12">
                    {!! Form::text_('email','email', 'Correo', '', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12)) !!}
                  </div>
              </div>
              <div class="row">
                  <div class="col-md-12">
                    {!! Form::textArea_('direccion','direccion', 'Dirección', '', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                  </div>
              </div><br/>             
           <!-- -->
        </div>
        <div class="modal-footer">
          <button type="button" id="submitBtn" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Cerrar</button>
          <button type="submit"  id="BtnEnviar" class="btn btn-success"><i class="fa fa-save"></i> Guardar</button>
        </div>
         {!! Form::close() !!}
      </div>
    </div>
  </div>

  <div class="modal fade" id="pass_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg half2">
      <div class="modal-content contents2">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><b><i class="fa fa-building-o" aria-hidden="true"></i> Recuperar contraseña</b></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        {!! Form::open(['url' => '/backend/app/passbackemail', 'id' => 'passbackemail', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
        <div id="load_passbackemail" style="padding-top: 5%; padding-left: 10%; z-index: 3000; position: absolute; text-align: center;"></div>
        <div class="modal-body" id="modal-body-passbackemail">
          <div id="get_message_email" style="display: none;"></div>
           <!-- -->
              {{ csrf_field() }}   
              <div class="row">
                <div class="col-md-12">
                  {!! Form::text_('user_email','user_email', null, null, trans('form.placeholder_user'), trans('form.title_user'), 1, $errors, array(4,12)) !!}                        
                </div>
              </div>      
           <!-- -->
        </div>
        <div class="modal-footer">
          <button type="button" id="submitBtn_pass" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Cerrar</button>
          <button type="submit"  id="BtnEnviar_passbackemail" class="btn btn-success"><i class="fa fa-send"></i> Enviar</button>
        </div>
         {!! Form::close() !!}
      </div>
    </div>
  </div>

    <script src="{{ asset('plantilla/login-form/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('plantilla/login-form/js/popper.min.js') }}"></script>
    <script src="{{ asset('plantilla/login-form/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plantilla/login-form/js/main.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script type="text/javascript">
        function v1_form_app(form, method, urls, modal_id) 
        {
          $('#BtnEnviar').attr('disabled', true);
          $('#modal-body').addClass('disabled');
          $('#load').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
          $.ajax({
                  type: method, 
                  url: urls, 
                  data: $('#' + form + '').serialize(),
                  success: function(data) {
                      var html = '';
                      if (data.fail) 
                      {
                        $('#modal-body').removeClass('disabled');
                        $('#BtnEnviar').attr('disabled', false);
                        $('#load').html('');
                        get_inputs_error(form, data); 
                      } else {
                          if (data.success) 
                          {
                              $('#modal-body').removeClass('disabled');
                              $('#BtnEnviar').attr('disabled', false);
                              $('#load').html('');
                              $("#new_app").find(':input').each(function() {
                                  var elemento = this;
                                  if (elemento.id != '') {
                                      $('#' + elemento.id + '').val('');
                                  }
                              });  
                              clear_inputs_error('new_app');                          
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
                              $('#'+modal_id).modal('hide');
                              $('.modal-backdrop').remove();
                              window.location.href = '/backend/app/validatesmsajax/'+data.app_id+'/'+data.user_id;
                          }
                      }
                  },
                  error: function(xhr, status, error) {
                      alert(xhr.responseText);
                  }
          });
          return false;
        }

        function v1_form_passbackemail(form, method, urls, modal_id)
        {
            $('#BtnEnviar_passbackemail').attr('disabled', true);
            $('#modal-body-passbackemail').addClass('disabled');
            $('#load_passbackemail').html('<center><img src="img/app/load.gif" class="align-items-center" width="15%" heigth="15%" alt="Cargando ..." /></center>');
            $('#get_message_email').hide();
            $.ajax({
                    type: method, 
                    url: urls, 
                    data: $('#' + form + '').serialize(),
                    success: function(data) {
                        var html = '';
                        if (data.fail) 
                        {
                          $('#modal-body-passbackemail').removeClass('disabled');
                          $('#BtnEnviar_passbackemail').attr('disabled', false);
                          $('#load_passbackemail').html('');
                          get_inputs_error(form, data); 
                        } else if(data.error)
                        {
                          $('#modal-body-passbackemail').removeClass('disabled');
                          $('#BtnEnviar_passbackemail').attr('disabled', false);
                          $('#load_passbackemail').html('');
                          clear_inputs_error('passbackemail'); 
                          var html = '<div id="erroremail" class="alert alert-danger alert-dismissable"><i class="fa fa-exclamation-triangle"></i><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><label id="message_erroremail">'+data.message+'.</label></div>';
                          $('#get_message_email').html(html);
                          $('#get_message_email').show(1000);                          
                        }
                        else if (data.success) 
                        {   
                          /*var html = '<div id="erroremail" class="alert alert-success alert-dismissable"><i class="fa fa-check"></i><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><label id="message_erroremail">'+data.message+'.</label></div><br>';
                          $('#get_message_email').html(html);
                          $('#get_message_email').show(1000);    */
                          clear_inputs_error('passbackemail'); 
                          $('#'+modal_id).modal('hide');
                          $('.modal-backdrop').remove();
                          window.location.href = '/backend/app/validacodepassajax/'+data.app_id+'/'+data.user_id;
                            
                        }
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseText);
                    }
            });
            return false;
        }
         
        $('#new_app').submit(function(e){
            e.preventDefault();  
            v1_form_app('new_app', 'POST', '/backend/app/store', 'registrar_modal');
        });

        $('#passbackemail').submit(function(e){
            e.preventDefault();  
            v1_form_passbackemail('passbackemail', 'POST', '/backend/app/passbackemail', 'registrar_modal');
        });

        $('#btn_resend').on('click', function(){
          $.ajax({
            type: 'get', 
            url: '/backend/app/resendcode', 
            data: {id:$(this).data('id')},
            success: function(data) {
              var html = '';
              if(data.success)
              {
                $("#get_message").html('{!! Html::alert("alert-success", "fa fa-check", "Se ha enviado un correo con el nuevo código, para validar la cuenta, gracias..") !!}');
              } 
            },
            error: function(xhr, status, error) {
              console.log(xhr.responseText);
            }
          });
          return false;
        });
        
        $('#btn_resend_code_pass').on('click', function(){
          $.ajax({
            type: 'get', 
            url: '/backend/app/resendcodepass', 
            data: {id:$(this).data('id')},
            success: function(data) {
              var html = '';
              if(data.success)
              {
                $("#get_code_pass_message").html('{!! Html::alert("alert-success", "fa fa-check", "Se ha enviado un correo con el nuevo código, para validar la cuenta, gracias.") !!}');
              } 
            },
            error: function(xhr, status, error) {
              console.log(xhr.responseText);
            }
          });
          return false;
        });
    </script>
  </body>
</html>