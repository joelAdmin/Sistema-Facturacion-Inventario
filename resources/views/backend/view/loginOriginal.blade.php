<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" href="{{ asset('/img/app/sie_new.jpeg')  }}">
    <title> Facturación | Ingreso</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet"
        href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/css/bootstrap.min.css')  }}">
    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/font-awesome/css/font-awesome.min.css')  }}">
    <!-- Ionicons -->
    <link rel="stylesheet"
        href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/Ionicons/css/ionicons.min.css')  }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/dist/css/AdminLTE.min.css')  }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/plugins/iCheck/square/blue.css')  }}">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<style>
    .login-page, .register-page {
        background: #ffffff;
    }

    .login-box-body, .register-box-body {
    background: #fff;
    padding: 20px;
    border-top: 0;
    color: #666;
    background: #F1F1F5;
}

.login_form {
    background: url('{{ asset("/img/app/logo-png.png")}}') top left no-repeat;
    z-index: 1000px;
}
</style>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <!--<img src="plantilla/AdminLTE-2.4.10/dist/img/logo.png" class="" alt="Logo" style="width: 200px;">-->
            <img src="{{ asset(Functions::getEmpresa()->archivo->url.'/'.Functions::getEmpresa()->archivo->nombre) }}" class="" alt="Logo" style="width: 150px;">
        </div>
        <small style="text-align: center">
            <p>Sistema de facturación - <?php echo date('Y'); ?></p>
        </small>
        <!-- /.login -->
        <div class="login-box-body">
            <b>
                {{-- {!! dd($empresas) !!} --}}
            @if(Session::has('get_error'))
            {!! Html::alert('alert-danger', 'glyphicon glyphicon-ban-circle', trans('form.error_login')) !!}
            @endif
                <p class="login-box-msg">Ingrese su Usuario y Contraseña</p>
                {!! Form::open(['url' => '/login', 'id' => 'login_form', 'class' => 'login_form form-horizontal', 'method' => 'POST', 'files' => false]) !!}
                    <div class="row">
                        {{ csrf_field() }}
                        <div class="col-md-12">
                        {!! Form::text_('user','user', null, 'fa fa-user', trans('form.placeholder_user'), trans('form.title_user'), 1, $errors, array(4,12)) !!}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::password_('passwd','passwd', null, 'fa fa-lock', trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                        </div>
                        <div class="col-md-10">
                            <a href="/"  id="cancela" class="btn btn-danger">x Cancelar</a>&nbsp;&nbsp;&nbsp;&nbsp;
                            {!! Form::submit_('Iniciar Sesión', ['id' =>'submitSession', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-lock']) !!} 
                            {{--}} {!! Form::submit(trans('form.btn_login'), ['id' =>'submitSession', 'fa' => 'fa fa-lock', 'Iniciar Sesión', 'class' => 'btn btn-success']) !!}  --}}
                        </div>
                    </div>
                {!! Form::close() !!} 
                </b>
            <hr>
        </div>
        <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery 3 -->
    <script src="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/jquery/dist/jquery.min.js')  }}"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/js/bootstrap.min.js')  }}">
    </script>
    <!-- iCheck -->
    <script src="{{ asset('plantilla/AdminLTE-2.4.10/plugins/iCheck/icheck.min.js')  }}"></script>
    <script>
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' /* optional */
            });
        });
    </script>
</body>

</html>
