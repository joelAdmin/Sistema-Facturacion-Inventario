<script src="{{asset('plantilla/AdminLTE-2.4.10/bower_components/jquery/dist/jquery.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
<!-- jQuery UI 1.11.4 -->
{{--<script src="{{asset('plantilla/AdminLTE-2.4.10/bower_components/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/moment/min/moment.min.js')}}"></script>
<script src="{{ asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
  <!-- datepicker -->
  
  <script src="{{asset('plantilla/AdminLTE-2.4.10/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
  --}}
<section class="content-header">
    <h1>
        PANEL DE CONTROL
        <small>Version 1.0</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="/index"><i class="fa fa-dashboard"></i> Inicio panel</a></li>
        <!--<li class="active">Dashboard</li>-->
    </ol>
</section>

<section class="content">

    <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-cube"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Stock General Hoy [{{$stock_total}}]</span>
                    <span class="info-box-number"><small>{{$total_precio_venta}}</small></span>
    
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-red"><i class="fa fa-shopping-cart fa-1x"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">COMPRAs hoy [{{$totalCantCompraHoy}}]</span>
                    <span class="info-box-number">@if($totalCantCompraHoy > 0 ){{$totalMontoCompraHoy}}@else $ 0 @endif</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>

        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-usd"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">VENTAs hoy [{{$totalCantVentaHoy}}]</span>
                    <span class="info-box-number">@if($totalCantVentaHoy > 0 ){{$totalMontoVentaHoy}}@else $ 0 @endif</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fa fa-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Dividendos hoy</span>
                <span class="info-box-number text-{{$color1}}">{{$ganancia_hoy}}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
    </div>
   

    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-bar-chart"></i> Reportes año {{$anio}} </h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-box-tool dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-calendar-check-o"></i>
                            </button>
                            <ul class="dropdown-menu" role="menu">
                            <li><a href="/index/{{($anio-2)}}">Consultar año {{($anio-2)}}</a></li>
                            <li><a href="/index/{{($anio-1)}}">Consultar año {{($anio-1)}}</a></li>
                            <li><a href="/index/{{date('Y')}}">Consultar año {{date('Y')}}</a></li>
                                {{--
                                <li><a href="#">Action</a></li>
                                <li><a href="#">Another action</a></li>
                                <li><a href="#">Something else here</a></li>
                                <li class="divider"></li>
                                <li><a href="#">Separated link</a></li>
                                --}}
                            </ul>
                        </div>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="nav-tabs-custom" style="cursor: move;">
                        <!-- Tabs within a box -->
                        <ul class="nav nav-tabs pull-left ui-sortable-handle">
                          <li class="active"><a href="#chart1" data-toggle="tab" aria-expanded="true"><i class="fa fa-usd"></i> Montos</a></li>
                          <li class=""><a href="#chart2" data-toggle="tab" aria-expanded="false"><i class="fa fa-sort-numeric-desc"></i> Cantidades</a></li>
                          <li class=""><a href="#chart2" data-toggle="tab" aria-expanded="false"><i class="fa fa-line-chart"></i> Gráfica general</a></li>
                          {{--<li class=""><a href="#chart3" data-toggle="tab" aria-expanded="false"><i class="fa fa-percent"></i> Porcentajes</a></li>--}}
                         
                        </ul>
                        <div class="tab-content no-padding">
                            <b class="pull-right header label label-info"><i class="fa fa-line-chart"></i> Gráficas año {{$anio}}</b>
                            <div class="chart tab-pane active" id="chart1" style="position: relative; height: auto; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);">
                                <div class="row">
                                    <div class="col-md-7">
                                        
                                        <div class="chart">
                                            <canvas id="myChart1" width="auto;" height="130%"></canvas>
                                        </div>
                                        <!-- /.chart-responsive -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-md-5">
                                        

                                        <div class="chart">
                                            <canvas id="myChart1_1" width="auto;" height="206%"></canvas>
                                        </div>
                                        <!-- /.progress-group -->
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </div>
                            <div class="chart tab-pane" id="chart2" style="position: relative; height: auto;">
                                <div class="row">
                                    <div class="col-md-7">
                                        
                                        <div class="chart">
                                            <canvas id="myChart2" style="width: auto;" height="130%" width="auto%"></canvas>
                                        </div>
                                        <!-- /.chart-responsive -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-md-5">
                                        <div class="chart">
                                            <canvas id="myChart2_1" width="auto;" height="206%"></canvas>
                                        </div>
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </div>
                            {{--<div class="chart tab-pane" id="chart3" style="position: relative; height: auto;">
                                <div class="row">
                                    <div class="col-md-8">
                                        
                                        <div class="chart">
                                            <canvas id="myChart3" style="width: auto;" height="120" width="393"></canvas>
                                        </div>
                                        <!-- /.chart-responsive -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-md-4">
                                        <div class="chart">
                                            <canvas id="myChart3_1" width="auto;" height="225%"></canvas>
                                        </div>
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </div>--}}
                        </div>
                    </div>
                    <!-- /.row -->
                </div>
                <!-- ./box-body -->
                <div class="box-footer">
                     <!-- Info boxes -->
    <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-cube fa-1x"></i></span>

                <div class="info-box-content">
                <span class="info-box-text">STOCK GENERAL HOY</span>
                <span class="info-box-number">{{$total_precio_venta}}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total en stock <b>{{$stock_total}}</b>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-shopping-cart fa-1x"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">COMPRAS  AÑO {{$anio}}</span>
                    <span class="info-box-number">{{$total_compra}}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                    Total de compras <b>{{$cantidad_compra}}</b>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>

        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fa fa-usd fa-1x"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">VENTAS  AÑO {{$anio}}</span>
                    <span class="info-box-number">{{$total_venta}}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total de ventas <b>{{$cantidad_venta}}</b>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
            
            <!-- /.info-box -->
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fa fa-money fa-1x"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">DIVIDENDO  AÑO {{$anio}}</span>
                <span class="info-box-number text-{{$color2}}">{{$ganancia}}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total de operaciones <b>{{$total_operaciones}}</b>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
                    <!-- /.row -->
                </div>
                <!-- /.box-footer -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Main row -->
    <div class="row">
       <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-shopping-bag"></i> Ultimas ventas</h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table no-margin">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Cantidad</th>
                                <th>Cliente</th>
                               
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ventadata as $item)
                                <tr>
                                <td><a href="#">{{$item->codigo}}</a></td>
                                <td>{{$item->cantidad}}</td>
                                <td>{{$item->cliente->dato->apellido}} {{$item->cliente->dato->nombre}}</td>
                                @if ($item->anulada<>1)
                                    <td><span class="label label-success">Activa</span></td>
                                @else
                                    <td><span class="label label-danger">Anulada</span></td>
                                @endif                                    
                                <td>{!! Functions::moneda($item->total) !!} </td>
                                </tr>                                
                            @endforeach                            
                        </tbody>
                    </table>
                </div>
                <!-- /.table-responsive -->
            </div>
            <!-- /.box-body -->
            <div class="box-footer clearfix">
                <a href="#" onclick="ajaxLoad('/backend/venta/factura/store', 'content');" class="btn btn-sm btn-info btn-flat pull-left"><i class="fa fa-plus"></i> Nueva venta</a>
                <a href="javascript:void(0)" id="all_venta" class="btn btn-sm btn-default btn-flat pull-right"><i class="fa fa-share"></i> Ver todas las ventas</a>
            </div>
            <!-- /.box-footer -->
        </div>
       </div>

       <div class="col-md-4">
           <!-- Calendar -->
           <div class="box box-solid bg-aqua text-white">
            <div class="box-header">
                <i class="fa fa-calendar"></i>

                <h3 class="box-title">Consulta por fecha</h3>
                <!-- tools box -->
                <div class="pull-right box-tools">
                    <!-- button with a dropdown -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-bars"></i></button>
                        <ul class="dropdown-menu pull-right" role="menu">
                            <li><a href="#">Add new event</a></li>
                            <li><a href="#">Clear events</a></li>
                            <li class="divider"></li>
                            <li><a href="#">View calendar</a></li>
                        </ul>
                    </div>
                    <button type="button" class="btn btn-info btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-info btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                    </button>
                </div>
                <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
                <!--The calendar -->
                <div id="calendar" style="width: 100%"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Progress bars -->
                        <div class="clearfix">
                            <span class="pull-left"><i class="fa fa-shopping-cart fa-1x"></i> Compras</span>
                            <small id="compraDate" class="pull-right">$ 0.00</small>
                        </div>
                        <div class="progress xs">
                            <div class="progress-bar progress-bar-red" style="width: 100%;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="clearfix">
                            <span class="pull-left"><i class="fa fa-usd fa-1x"></i> Ventas</span>
                            <small id="ventaDate" class="pull-right">$ 0.00</small>
                        </div>
                        <div class="progress xs">
                            <div class="progress-bar progress-bar-green" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
                    <!-- /.col -->
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Progress bars -->
                            <div class="clearfix">
                                <span class="pull-left"><i class="fa fa-money fa-1x"></i> Dividendos</span>
                                <small id="dividendoDate" class="pull-right">$ 0.00</small>
                            </div>
                            <div class="progress xs">
                                <div class="progress-bar progress-bar-blue" style="width: 100%;"></div>
                            </div>
                        </div>
                        
                    </div>
                <!-- /.row -->
            </div>
        </div>
        <!-- /.box -->
        
       </div>
    </div>
    <!-- /.row -->

    <!-- Main row -->
    <div class="row">
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-shopping-bag"></i> Ultimas compras</h3>
    
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table no-margin">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Cantidad</th>
                                    <th>Proveedor</th>
                                   
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($compradata as $item)
                                    <tr>
                                    <td><a href="#">{{$item->codigo}}</a></td>
                                    <td>{{$item->cantidad}}</td>
                                    <td>{{$item->proveedore->dato->nombre}}</td>
                                   {{-- <td>{{$item->cliente->dato->apellido}} {{$item->cliente->dato->nombre}}</td>--}}
                                    @if ($item->anulada<>1)
                                        <td><span class="label label-success">Activa</span></td>
                                    @else
                                        <td><span class="label label-danger">Anulada</span></td>
                                    @endif                                    
                                    <td>{!! Functions::moneda($item->total) !!}</td>
                                    </tr>                                
                                @endforeach                            
                            </tbody>
                        </table>
                    </div>
                    <!-- /.table-responsive -->
                </div>
                <!-- /.box-body -->
                <div class="box-footer clearfix">
                    <a href="#" onclick="ajaxLoad('/backend/compra/factura/store', 'content');" class="btn btn-sm btn-info btn-flat pull-left"><i class="fa fa-plus"></i> Nueva compra</a>
                    <a href="javascript:void(0)" id="all_venta" class="btn btn-sm btn-default btn-flat pull-right"><i class="fa fa-share"></i> Ver todas las compras</a>
                </div>
                <!-- /.box-footer -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-cubes"></i> Nuevos Items</h3>
    
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <ul class="products-list product-list-in-box">
                        @foreach ($productodata as $item)                       
                            <li class="item">
                                <div class="product-img">
                                <img src="{{$item->archivo->first()->url}}/{{$item->archivo->first()->nombre}}" alt="Product Image">
                                </div>
                                <div class="product-info">
                                    <a href="javascript:void(0)" class="product-title"> {{$item->codigo}}
                                    <span class="label label-info pull-right">$ {{$item->precio}}</span></a>
                                        <span class="product-description">{{$item->nombre}}
                                    </span>
                                </div>
                            </li>  
                        @endforeach                 
                        
                    </ul>
                </div>
                <!-- /.box-body -->
                <div class="box-footer text-center">
                    <a href="#" id="all_producto" class="uppercase"><i class="fa fa-share"></i> Ver todos</a>
                </div>
                <!-- /.box-footer -->
            </div>
               
        </div>
        
    </div>
     <!-- /.row -->
</section>

<!-- MODAL ITEM -->
<style>
    #size_dashboard{
      width: 80% !important;
    }
  </style>
<div id="dashboard" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" id="size_dashboard" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"> <i class="'.$fa.'"></i> <label id="title_dashboard"> </label></h4>
                </div>
                <div class="row modal-body">
                    <div class="content"> 
                        <div class="panel-body">
                            <div id="content_dashboard">
                                @include('backend.table.datatableProducto')
                            </div>
                        </div>
                    </div>
                </div>                                
                <!--<div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
                </div>-->
                
            </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<!-- MODAL VENTAS -->
<style>
    #size_dashboardVenta{
      width: 80% !important;
    }
  </style>
  
<div id="dashboardVenta" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" id="size_dashboardVenta" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"> <i class="'.$fa.'"></i> <label id="title_dashboardVenta"> </label></h4>
                </div>
                <div class="row modal-body">
                    <div class="content"> 
                        <div class="panel-body">
                            <div id="content_dashboardVenta">
                                @include('backend.table.datatableVenta')
                            </div>
                        </div>
                    </div>
                </div>                                
                <!--<div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
                </div>-->
                
            </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>


<script>
    
        
    $(function(e) {
        // The Calender
        //Date picker
        $('#datepicker').datepicker({
                autoclose: true
        });        
            
        $('#calendar').datepicker({language: 'es'}).on('changeDate',function(e){
            var fecha = e.format(0,"yyyy-mm-dd"); 
            $.ajax(
                {
                    type: "GET",
                    url: '/index/dashboard/fechaBox/'+fecha,
                    contentType: false,
                    success: function (data) {
                        //var data = eval(data); //cuando recibo el json desde el servidor
                        $('#compraDate').text(data.compraTotal);
                        $('#ventaDate').text(data.ventaTotal);
                        $('#dividendoDate').text(data.dividendo);
                        
                       // alert(data.compraTotal);
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });       
        });
       
        //ACCIONES
        $('#all_producto').on('click', function(){
           /* var oTable = $('#table_data').dataTable(); 
            oTable.fnDraw(false);*/
            $('#title_dashboard').text('Listado de items');
            $('#dashboard').modal("show");
        });

        $('#all_venta').on('click', function(){
           /* var oTable = $('#table_data').dataTable(); 
            oTable.fnDraw(false);*/
            alert('entro');
            $('#title_dashboardVenta').text('Listado de ventas');
            $('#dashboardVenta').modal("show");
            
        });
        $(".close").on("click", function(){
            $("#dashboard").modal("hide");
            $("#dashboardVenta").modal("hide");
        });

        var ctx = document.getElementById('myChart1').getContext('2d');
        var chart = new Chart(ctx, {
            // The type of chart we want to create
            type: 'bar',

            // The data for our dataset
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                datasets: [{
                    label: 'Compras',
                    backgroundColor: 'rgba(217, 83, 79)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: {{$compras}}
                },
                {
                    label: 'Ventas',
                    backgroundColor: '#14B76E',
                    borderColor: 'rgb(60,141,188,1)',
                    data: {{$ventas}}
                }]
            },

            // Configuration options go here
            options: { }
        });

        var ctx1_1 = document.getElementById('myChart1_1').getContext('2d');
        var chart1_1 = new Chart(ctx1_1, {
            // The type of chart we want to create
            type: 'line',

            // The data for our dataset
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                datasets: [{
                    label: 'Compras',
                    borderColor: 'rgba(217, 83, 79)',               
                    data: {{$compras}}
                },
                {
                    label: 'Ventas',
                    borderColor: '#14B76E',                  
                    data: {{$ventas}}
                }]
            },

            // Configuration options go here
            options: { }
        });

        var ctx2 = document.getElementById('myChart2').getContext('2d');
        var chart2 = new Chart(ctx2, {
            // The type of chart we want to create
            type: 'bar',

            // The data for our dataset
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                datasets: [{
                    label: 'Compras',
                    backgroundColor: 'rgba(217, 83, 79)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: {{$compras_count}}
                },
                {
                    label: 'Ventas',
                    backgroundColor: '#14B76E',
                    borderColor: 'rgb(60,141,188,1)',
                    data: {{$ventas_count}}
                }]
            },

            // Configuration options go here
            options: { }
        });

        var ctx2_1 = document.getElementById('myChart2_1').getContext('2d');
        var ctx2_1 = new Chart(ctx2_1, {
            // The type of chart we want to create
            type: 'line',

            // The data for our dataset
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                datasets: [{
                    label: 'Compras',
                    borderColor: 'rgba(217, 83, 79)',               
                    data: {{$compras_count}}
                },
                {
                    label: 'Ventas',
                    borderColor: '#14B76E',                  
                    data: {{$ventas_count}}
                }]
            },

            // Configuration options go here
            options: { }
        });

        var ctx2 = document.getElementById('myChart3').getContext('2d');
        var chart2 = new Chart(ctx2, {
            // The type of chart we want to create
            type: 'bar',

            // The data for our dataset
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                datasets: [{
                    label: 'Compras',
                    backgroundColor: 'rgba(217, 83, 79)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: {{$compras_porce}}
                },
                {
                    label: 'Ventas',
                    backgroundColor: '#14B76E',
                    borderColor: 'rgb(60,141,188,1)',
                    data: {{$ventas_porce}}
                }]
            },

            // Configuration options go here
            options: { }
        });
    });
</script>