<header class="main-header">
    <!-- Logo -->
    <a href="/index" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini">
        <div class=" image">
            <img src="{{ asset(Html::logo()) }}" class="img-circle" width="65%" height="65%" alt="User Image"> 
        </div>
       </span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg">
        
          <div class="pull-left image">
              {{--<img src="{{ asset(Html::logo()) }}" class="img-circle" width="25%" height="25%" alt="User Image">--}} 
              @if (Html::empresa() <> false)
                {!! Html::empresa()->nombre !!}
              @else
                  NOMBRE DE EMRESA
              @endif
              
          </div>
               
      </span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!--
          <li class="dropdown messages-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-envelope-o"></i>
              <span class="label label-primary">1</span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Tienes 1 Mensaje(s)</li>
              <li>
               
                <ul class="menu">
                  <li>
                    <a href="#">
                      <div class="pull-left">
                        <img src="templates/AdminLTE-2.4.10/dist/img/user_roa.png" class="img-circle" alt="User Image">
                      </div>
                      <h4>
                        Support Team
                        <small><i class="fa fa-clock-o"></i> 5 mins</small>
                      </h4>
                      <p>Why not buy a new awesome theme?</p>
                    </a>
                  </li>
                 
                </ul>
              </li>
              <li class="footer"><a href="#">Ver Todos los Mensajes</a></li>
            </ul>
          </li>
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-bell-o"></i>
              <span class="label label-warning">1</span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Tienes 1 Notificación(es)</li>
              <li>
                <ul class="menu">
                  <li>
                    <a href="#">
                      <i class="fa fa-users text-aqua"></i> 5 new members joined today
                    </a>
                  </li>
                  
                </ul>
              </li>
              <li class="footer"><a href="#">Ver Todo</a></li>
            </ul>
          </li>          
          <li class="dropdown tasks-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-flag-o"></i>
              <span class="label label-danger">1</span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Tienes 1 Tarea</li>
              <li>
               
                <ul class="menu">
                  <li>
                    <a href="#">
                      <h3>
                        Design some buttons
                        <small class="pull-right">20%</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progressbar"
                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">20% Complete</span>
                        </div>
                      </div>
                    </a>
                  </li>
                 
                </ul>
              </li>
              <li class="footer">
                <a href="#">Ver Todas las Tareas</a>
              </li>
            </ul>
          </li>-->

          <li class="dropdown user user-menu calculadora-drop">
            <a href="#" class="dropdown-toggle"><i class="fa fa-calculator"></i> </a>
            <ul class="dropdown-menu">
              @include('tool.calculadora')
            </ul>
          </li>

          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="{{ asset(Html::avatar()) }}" class="user-image" alt="User Image">
              <span class="hidden-xs">{{(Auth::User()->name)}}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="{{ asset(Html::avatar()) }}" class="img-circle" alt="User Image">

                <p>
                  <i class="fa fa-user"></i> Usuario - {{Auth::User()->name}}
                  <!--<small>Descripción/nota</small>-->
                </p>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
                <div class="row">
                  <div class="col-xs-4 text-center">
                  <a href="#">{{Auth::User()->email}}</a>
                  </div>
                </div>
                <!-- /.row -->
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Perfil</a>
                </div>
                <div class="pull-right">
                  <a href="#" class="btn btn-default btn-flat">Salir</a>
                </div>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
          <li>
            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
          </li>
        </ul>
      </div>
    </nav>
  </header>