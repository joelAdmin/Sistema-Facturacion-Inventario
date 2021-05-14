<aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
        <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-users"></i></a></li>
        <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
        <!-- Home tab content -->
        <div class="tab-pane" id="control-sidebar-home-tab">
            <h3 class="control-sidebar-heading text-uppercase"><i class="fa fa-cogs"></i> Config. Acceso</h3>
            <ul class="control-sidebar-menu">
                <li>
                    <li>
                        <a href="#" onclick="ajaxLoad('permission/index', 'content');" class="control-sidebar-subheading">
                            <i class="menu-icon fa fa-unlock-alt"></i>
                            <div class="menu-info text-uppercase">
                                <h5>Config. Permisos</h5>
                            </div>
                        </a>
                    </li>
                </li>

                <li>
                        <li>
                            <a href="#" onclick="ajaxLoad('/backend/user/store', 'content');" class="control-sidebar-subheading">
                                <i class="menu-icon fa fa-user"></i>
                                <div class="menu-info text-uppercase">
                                    <h5>usuarios</h5>
                                </div>
                            </a>
                        </li>
                    </li>
            </ul>
        </div>
        <!-- /.tab-pane -->
        <!-- Settings tab content -->
        <div class="tab-pane" id="control-sidebar-settings-tab">
            <h3 class="control-sidebar-heading text-uppercase"><i class="fa fa-cogs"></i> config. sistema</h3>
            <ul class="control-sidebar-menu">
                <li>
                    <a href="#" onclick="ajaxLoad('/backend/empresa/store', 'content');" class="control-sidebar-subheading">
                        <i class="menu-icon fa fa-building"></i>
                        <div class="menu-info text-uppercase">
                            <h5>Datos de Empresa</h5>
                        </div>
                    </a>
                </li>
                {{--
                <li>
                    <a href="#" onclick="ajaxLoad('sede/index', 'content');" class="control-sidebar-subheading">
                        <i class="menu-icon fa fa-cc-visa"></i>
                        <div class="menu-info text-uppercase">
                            <h5>Medios de Pagos</h5>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="#" class="control-sidebar-subheading">
                        <i class="menu-icon fa fa-calendar"></i>
                        <div class="menu-info text-uppercase">
                            <h5>Plazos de pago</h5>
                        </div>
                    </a>
                </li>--}}
                <li>
                    <a href="#" onclick="ajaxLoad('permission/index', 'content');" class="control-sidebar-subheading">
                        <i class="menu-icon fa fa-unlock-alt"></i>
                        <div class="menu-info text-uppercase">
                            <h5>Control de acceso</h5>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
        <!-- /.tab-pane -->
    </div>
</aside>
