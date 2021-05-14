<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" href="{{ asset('/img/app/sie_new.jpeg')  }}">
<title>Facturación | {{Auth::User()->name }}</title>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    
  <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/font-awesome/css/font-awesome.min.css') }}">
   
  <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->
    
   
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <link rel="stylesheet" href="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/scroller/2.0.2/css/scroller.bootstrap.min.css">--}}
    
    <script language="Javascript">
        function imprSelec(nombre) 
        {
          var ficha = document.getElementById(nombre);
          var ventimp = window.open(' ', 'popimpr');
          ventimp.document.write( ficha.innerHTML );
          ventimp.document.close();

          /** cargar estilo en imprir */
          var css = ventimp.document.createElement("link");
          css.setAttribute("href", "{{asset('css/tableModalFacture.css')}}");
          css.setAttribute("rel", "stylesheet");
          css.setAttribute("type", "text/css");
          ventimp.document.head.appendChild(css);
          /** fin **/

          ventimp.print( );
          ventimp.close();          
        }
    </script>

</head>
    <style>
       .tableColor.dataTable thead {background-color:#337ab7; color: #fff;} 
       .tableColorRed.dataTable thead {background-color:#7c7675; color: #fff;} 
       table tr td {font-size: 15px;}
       table tr th {font-size: 17px;}
      
       .input-group .input-group-addon {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            border-color: 		rgba(47, 48, 49, 0.918);
            border: 2px solid 		rgba(47, 48, 49, 0.918);
            background-color:	rgba(47, 48, 49, 0.918);
            color: #fff;
            opacity: 0.3;
            filter: alpha(opacity=60);
        }
        .input-group .form-control:last-child, .input-group-addon:last-child, .input-group-btn:last-child > .btn, .input-group-btn:last-child > .btn-group > .btn, .input-group-btn:last-child > .dropdown-toggle, .input-group-btn:first-child > .btn:not(:first-child), .input-group-btn:first-child > .btn-group:not(:first-child) > .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
       /*.input-group-addon {
            padding: 6px 12px;
            font-size: 14px;
            font-weight: 400;
            line-height: 1;
            color: #FFF;
            text-align: center;
                        border: 1px solid #ccc;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .input-group .input-group-addon {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            border-color: #d2d6de;
            background-color: rgb(71, 74, 75);
        }

        
        .loading
        {
            /*background: url("{{ asset('img/load.gif') }}") no-repeat center 65%;*/
           /* background-color: rgba(0,0,0,0.8);*/
            position: fixed;
            top:0;
            left:0;
            right:0;
            bottom:0;
            margin:0;
            z-index: 3000;
            display: none;
        }
        
        .nav-tabs-custom > .nav-tabs > li.active {
        border-top-color: #3c8dbc;/*#00a65a;*/
        }

        .box.box-success {
            border-top-color: #3c8dbc;/*#00a65a;*/
            box-shadow: 0 0px 0px rgba(0, 0, 0, 0);/*quita el border botton*/
            
        }
    </style>
    <style>
        #lista2 {
        counter-reset: li; 
        list-style: none; 
        *list-style: decimal; 
        font: 15px 'trebuchet MS', 'lucida sans';
        padding: 0;
        margin-bottom: 4em;
        text-shadow: 0 1px 0 rgba(255,255,255,.5);
    }
    
    #lista2 ol {
        margin: 0 0 0 2em; 
    }
    
    #lista2 li{
        position: relative;
        display: block;
        padding: .4em .4em .4em 2em;
        *padding: .4em;
        margin: .5em 0;
        background: #ddd;
        color: #444;
        text-decoration: none;
        border-radius: .3em;
        transition: all .3s ease-out;   
    }
    
    #lista2 li:hover{
        background: #eee;
    }
    
    #lista2 li:hover:before{
        transform: rotate(360deg);  
    }
    
    #lista2 li:before{
        content: counter(li);
        counter-increment: li;
        position: absolute; 
        left: -1.3em;
        top: 50%;
        margin-top: -1.3em;
        background: #00c0ef;
        height: 2em;
        width: 2em;
        line-height: 2em;
        border: .3em solid #fff;
        text-align: center;
        font-weight: bold;
        border-radius: 2em;
        transition: all .3s ease-out;
    }
    </style>
    <style>
        .select2-container--default .select2-selection--single {
                height: 34px !important;
                padding: 10px 16px;
                font-size: 14px;
                line-height: 1.33;
                border-radius: 0px;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                top: 85% !important;
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 26px !important;
            }
            .select2-container--default .select2-selection--single {
                border: 1px solid #CCC !important;
                box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.075) inset;
                transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;
            }

            .disabled
            {
              pointer-events: none;

              /* for "disabled" effect */
              opacity: 0.5;
              /*background: #CCC;*/
            }
    </style>
<body class="hold-transition skin-blue sidebar-mini">
        <div class="pace  pace-inactive"><div class="pace-progress" data-progress-text="100%" data-progress="99" style="transform: translate3d(100%, 0px, 0px);">
                <div class="pace-progress-inner"></div>
              </div>
              <div class="pace-activity"></div>
        </div>
    <div class="wrapper">
        @include('backend.layout.header')
        <!-- Left side column. contains the logo and sidebar -->
        @include('backend.layout.sidebar')
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            @yield('content_header')
            <!-- <section class="content-header">
                <h1>
                    backen
                    <small>Control panel</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="#"><i class="fa fa-backen"></i> Home</a></li>
                    <li class="active">backen</li>
                </ol>
            </section>-->

            <!-- Main content -->
            <section class="content" id="content">
                
                @yield('content')
            </section>
            
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        @include('backend.layout.footer')
       
        <!-- Control Sidebar -->
        @include('backend.layout.sidebarConf')
        <!-- /.control-sidebar -->
        <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    
    {{--<script>
        $.widget.bridge('uibutton', $.ui.button);
    </script>--}}
    <script>
       // window.laravelEchoPort='6001';
    </script>
    
    <!--<script src="http://apppagina.pe:6001/socket.io/socket.io.js"></script>-->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- datepicker -->
    <script src="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
    <script>
        $(".val").click(function(e){
                 e.preventDefault();
                  var a = $(this).attr("href");
                  $(".screen").append(a);
                  $(".outcome").val($(".outcome").val() + a);
            });
        
             $(".equal").click(function(){
                  $(".outcome").val(eval($(".outcome").val()));
                  $(".screen").html(eval($(".outcome").val()));
             });
        
             $(".clear").click(function(){
                  $(".outcome").val("");
                  $(".screen").html("");
             });
        
             $(".min").click(function(){
                 $(".cal").stop().animate({width: "0px", height: "0px", marginLeft: "700px", marginTop: "1000px"}, 500);
                setTimeout(function(){$(".cal").css("display", "none")}, 600);
             });
        
             $(".close").click(function(){
                  $(".cal").css("display", "none");
             })

             $('li.dropdown.calculadora-drop a').on('click', function (event) {
                $(this).parent().toggleClass('open');
            });
    </script>
    <script src="{{ asset('libs/ckeditor/ckeditor.js') }}"></script>
    <!-- Bootstrap 3.3.7 -->
    <div class="loading"></div>
</body>
</html>
