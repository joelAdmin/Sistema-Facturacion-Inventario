<aside id="sidebar" class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ asset(Html::avatar()) }}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>{{Auth::User()->name}}</p>
               
                <a href="#"><i class="fa fa-circle text-success"></i> {{ trans('label.connected') }}</a>
            </div>
        </div>
        <!-- search form -->
        <form action="#" method="get" class="sidebar-form">
            <div class="input-group">
            <input type="text" name="q" id="sidebar_buscar" class="form-control" placeholder="{{ trans('form.placeholder_search') }}">
                <span class="input-group-btn">
                    <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i
                            class="fa fa-search"></i>
                    </button>
                </span>
            </div>
        </form>
        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        
        <ul class="sidebar-menu text-uppercase" data-widget="tree">
        
            <li class="header">{{ trans('label.title_sidebar') }}</li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-cogs"></i> <span>{{ trans('label.system') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    {{--
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/menu/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_menu') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/submenu/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_submenu') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/banner/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_banner') }}</a></li>
                    <!--<li><a href="index2.html"><i class="fa fa-chevron-circle-right"></i> Dashboard v2</a></li>-->
                    --}}
                </ul>
            </li>
            {{-- blog
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-newspaper-o"></i> <span>{{ trans('label.blog') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="active"><a href="#" onclick="ajaxLoad('/backend/noticia/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_notice') }}</a></li>
                    
                </ul>
            </li>
            --}}

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-usd"></i> <span>{{ trans('label.ingresos') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                 
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/venta/factura/store', 'content');"><i class="fa fa-chevron-circle-right"></i> VENTAS</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/vpago/store', 'content');"><i class="fa fa-chevron-circle-right"></i> ABONOS</a></li>
                    {{--<li class=""><a href="#" onclick="ajaxLoad('/backend/submenu/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_submenu') }}</a></li>
                       <li class=""><a href="#" onclick="ajaxLoad('/backend/banner/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_banner') }}</a></li>
                    <!--<li><a href="index2.html"><i class="fa fa-chevron-circle-right"></i> Dashboard v2</a></li>-->
                    --}}
                </ul>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-money"></i> <span>{{ trans('label.gastos') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/compra/factura/store', 'content');"><i class="fa fa-chevron-circle-right"></i> COMPRAS</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/cpago/store', 'content');"><i class="fa fa-chevron-circle-right"></i> ABONOS</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/gasto/store', 'content');"><i class="fa fa-chevron-circle-right"></i> OTROS GASTOS</a></li>
                </ul>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-cube"></i> <span>{{ trans('label.inventario') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/producto/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.productos') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/bodega/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.bodega') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/categoria/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.categoria') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/traslado/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.traslado') }}</a></li>
                    {{-- <li><a href="index2.html"><i class="fa fa-chevron-circle-right"></i> Dashboard v2</a></li> --}}
                </ul>
            </li>
            
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-bank"></i> <span>{{ trans('label.bancos') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">                    
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/banco/store', 'content');"><i class="fa fa-chevron-circle-right"></i> Crear cuentas</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/cingreso/store', 'content');"><i class="fa fa-chevron-circle-right"></i> Ingreso a cuentas</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/cgasto/store', 'content');"><i class="fa fa-chevron-circle-right"></i> Gasto a cuentas</a></li>
                    {{--<li class=""><a href="#" onclick="ajaxLoad('/backend/submenu/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_submenu') }}</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/banner/store', 'content');"><i class="fa fa-chevron-circle-right"></i> {{ trans('label.new_banner') }}</a></li>
                    <li><a href="index2.html"><i class="fa fa-chevron-circle-right"></i> Dashboard v2</a></li>--}}
                    
                </ul>
            </li>

            <li class="treeview">
                <a href="#">
                    <i class="fa fa-line-chart"></i> <span>{{ trans('label.informes') }}</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/informe/compra', 'content');"><i class="fa fa-chevron-circle-right"></i> COMPRAS</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/informe/venta', 'content');"><i class="fa fa-chevron-circle-right"></i> VENTAS</a></li>
                    <li class=""><a href="#" onclick="ajaxLoad('/backend/informe/traslado', 'content');"><i class="fa fa-chevron-circle-right"></i> TRASLADOS</a></li>
                </ul>
            </li>
            <!--
            <li class="active treeview">
                <a href="#">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="active"><a href="index.html"><i class="fa fa-circle-o"></i> Dashboard v1</a></li>
                    <li><a href="index2.html"><i class="fa fa-circle-o"></i> Dashboard v2</a></li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-files-o"></i>
                    <span>Layout Options</span>
                    <span class="pull-right-container">
                        <span class="label label-primary pull-right">4</span>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="pages/layout/top-nav.html"><i class="fa fa-circle-o"></i> Top Navigation</a></li>
                    <li><a href="pages/layout/boxed.html"><i class="fa fa-circle-o"></i> Boxed</a></li>
                    <li><a href="pages/layout/fixed.html"><i class="fa fa-circle-o"></i> Fixed</a></li>
                    <li><a href="pages/layout/collapsed-sidebar.html"><i class="fa fa-circle-o"></i> Collapsed
                            Sidebar</a></li>
                </ul>
            </li>
            <li>
                <a href="pages/widgets.html">
                    <i class="fa fa-th"></i> <span>Widgets</span>
                    <span class="pull-right-container">
                        <small class="label pull-right bg-green">new</small>
                    </span>
                </a>
            </li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-share"></i> <span>Multilevel</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="treeview">
                        <a href="#"><i class="fa fa-circle-o"></i> Level One
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="treeview">
                                <a href="#"><i class="fa fa-circle-o"></i> Level Two
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu">
                                    <li><a href="#"><i class="fa fa-circle-o"></i> Level Three</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li class="header">OPCIONES</li>-->
            <li><a href="/logout"><i class="fa fa-power-off text-red"></i> <span>{{ trans('label.exit') }}</span></a></li>
        
        </ul>
        
    </section>
    <!-- /.sidebar -->
</aside>
