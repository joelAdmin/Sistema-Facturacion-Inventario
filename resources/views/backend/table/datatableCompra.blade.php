<!-- buscardor para tablas -->
{{--<div class="row">
    <div class="col-md-8">
       <b style="font-size: 17px;"><i class="fa fa-shopping-cart fa-1x"></i> Total compras:</b> <b style="font-size: 17px;" class="label label-info" id="total_compra"></b>
    </div>
    {!! Form::open(['url' => '#', 'id' => 'form_search', 'class' => 'form-horizontal', 'method' => 'GET', 'files' => false]) !!}
        <div class="col-md-4">                            
            {!! Form::search_('search_', 'search_', ['nombre'=>'nombre', 'correo'=>'correo', 'telefono'=>'telefono'], $errors, array(3,12) ) !!}
        </div>
    
       <!-- <div class="col-md-8">
            {!! Form::submit_('Buscar', ['id' =>'btn_search', 'Buscar', 'class' => 'btn btn-success', 'fa' => 'fa fa-search']) !!}
        </div>-->
    {!! Form::close() !!}
</div>--}}
<!-- end buscador -->
<!-- buscardor para tablas -->
<div class="row">
    <div class="col-md-6">
        <p class="text-center">
            <strong>Resumen de abonos</strong>
        </p>

        <div class="row">
            <!-- /.progress-group -->
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total facturado</span>
                    <span class="progress-number"  id="total_compra"><b></b></span>

                    <div class="progress sm" style="height: 16px;"  id="total_c" >
                        <div class="progress-bar progress-bar-green" style="width: 100%;"><i class="fa fa-pie-chart"></i> 100%</div><br/>

                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total abonado</span>
                    <span class="progress-number" id="total_abonado_c"><b></b></span>

                    <div class="progress" style="height: 16px;" id="total_abonado_p_c" >
                        <div class="progress-bar progress-bar-aqua" style="width: 80%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total pendiente</span>
                    <span class="progress-number" id="total_pendiente_c"><b></b></span>

                    <div class="progress sm" style="height: 16px;" id="total_pendiente_p_c">
                        <div class="progress-bar progress-bar-red" style="width: 80%"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{--<div class="col-md-8">
        <b style="font-size: 17px;"><i class="fa fa-shopping-bag fa-1x"></i> Total ventas:</b> <b style="font-size: 17px;" class="label label-info" id="total_venta"></b>
    </div>--}}
   
    <div class="col-md-6"> 
        <div class="row">
            <div class="col-md-6">                            
                {!! Form::daterangepicker_('search_fecha','search_fecha', 'Filtrar fecha', 'fa fa-calendar', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12), ['bandera'=>true, 'fa'=>'fa fa-refresh', 'color'=>'btn-info', 'titulo'=>'Recargar tabla.']) !!}
            </div>
            <div class="col-md-6">                        
                {!! Form::text_('search_','search_', 'Buscar', 'fa fa-search', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12)) !!}
            </div>
            
        </div>
        
    </div>
</div>
<!-- end buscador -->
<div class="row table-responsive">
<table id="table_compra" class="tableColor table table-bordered table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Proveedor</th>
            <th class="sorting" >Código</th>
            <th class="sorting" >Descuento</th>
            <th class="sorting" >Impuesto</th>
            <th class="sorting" >Subtotal</th>
            <th class="sorting" >Total</th>
            <th class="sorting" >Responsable</th>
            <th class="sorting" >Fecha</th>
            <th class="sorting" >Estado</th>           
            <th class="sorting" >Pago</th>
            <th class="sorting" >Acción</th>        
        </tr>
    </thead>
    <tbody>
                 
    </tbody>
    <tfoot>
                
    </tfoot>
</table>
</div>
{!! Html::modal('c_info_fact', 'fa fa-info-circle', 'Información de factura de Compra', null, 80) !!}
{!! Html::modal('c_new_pago', 'fa fa-plus', 'Registrar nuevo pago', null, 60) !!}
<script type='text/javascript'>   

    $(document).ready(function() {
        $("#search_fecha").val("");
        recargarTable();
    }); 

    function load_data(from_date = '', to_date = '')
    {
        var t =  $('#table_compra').DataTable(
        {
            processing: true,
            serverSide: true,
            ajax: {
                url: "/backend/compra/listTable",
                type: 'GET',
                data:{from_date:from_date, to_date:to_date}
            },
            "language": 
            {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sInfoPostFix":    "",
                "sSearch":         "Buscar:",
                "sUrl":            "",
                "sInfoThousands":  ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": 
                {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                },
                    "oAria": 
                {
                    "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                }
            }, 
            columns: 
            [
                { data: 'id'},
                { data: 'proveedor'},
                { data: 'codigo'},
                { data: 'descuento'},
                { data: 'impuesto'},
                { data: 'subtotal'},
                { data: 'total'},
                { data: 'responsable'},
                { data: 'fecha'}, 
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        
                        if(parseInt(JsonResultRow.anulada)==0)
                        {
                            $(function(e){                            
                                $('#anular_'+JsonResultRow.id).on('mouseover', function(e){
                                    $(this).removeClass('btn-success');
                                    $(this).addClass('btn-danger');
                                    $(this).html('<i class="fa fa-ban"></i> Anular');
                                });
                                $('#anular_'+JsonResultRow.id).on('mouseout', function(e){
                                    $(this).removeClass('btn-danger');
                                    $(this).addClass('btn-success');
                                    $(this).html('<i class="fa fa-check-circle-o"></i>  Activo');
                                });
                            });

                            return '<button value="'+JsonResultRow.id+'" id="anular_'+JsonResultRow.id+'" title="Click aqui para ANULAR factura Nº ['+JsonResultRow.codigo+']."  OnClick="anular('+JsonResultRow.id+');" class="btn btn-success" data-toggle="modal" data-target="#myModal"><i class="fa fa-check-circle-o"></i> Activo</button>';
                        }else
                        {
                            return '<button v class="btn btn-danger"  title="factura Nº ['+JsonResultRow.codigo+'] ANULADA." data-toggle="modal" data-target="#myModal"><i class="fa fa-ban"></i> Anulada</button>';
                        } 
                    }
                },
               
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        if(parseInt(JsonResultRow.status)==0)
                        { 
                            $(function(e){                            
                                $('#pagar_'+JsonResultRow.id).on('mouseover', function(e){
                                    $(this).removeClass('btn-danger');
                                    $(this).addClass('btn-info');
                                    $(this).html('<i class="fa fa-money"></i> Abonar &nbsp;');
                                });
                                $('#pagar_'+JsonResultRow.id).on('mouseout', function(e){
                                    $(this).removeClass('btn-info');
                                    $(this).addClass('btn-danger');
                                    $(this).html('<i class="fa fa-money"></i>  Pendiente');
                                });
                            });                      
                            return '<button value="'+JsonResultRow.id+'" OnClick="pagar(this.value);" id="pagar_'+JsonResultRow.id+'"  title="Click aqui para realizar pago factura Nº ['+JsonResultRow.codigo+']." class="btn btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Pendiente</button>';
                        }else
                        {
                           return '<button  class="btn btn-info"  title="factura Nº ['+JsonResultRow.codigo+'] ANULADA." data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Solvente &nbsp;</button>';
                        } 
                    }
                } ,
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        $(function(e){
                            $('#total_compra').text(JsonResultRow.sumatotal);
                            $('#total_abonado_c').text(JsonResultRow.sumaabono);
                            $("#total_abonado_p_c").html('<div class="progress-bar progress-bar-aqua" style="width: '+JsonResultRow.sumaabonoporce+'%"><i class="fa fa-pie-chart"></i> '+JsonResultRow.sumaabonoporce+'%</div>');
                            //$('#total_v').text(JsonResultRow.sumatotal);
                            $('#total_pendiente_c').text(JsonResultRow.sumapendiente);
                            $("#total_pendiente_p_c").html('<div class="progress-bar progress-bar-red" style="width: '+JsonResultRow.sumapendienteporce+'%"><i class="fa fa-pie-chart"></i> '+JsonResultRow.sumapendienteporce+'%</div>');
                            
                        });
                        var html ='';
                        html = '<div class="input-group">'+
                                    '<button type="button" class="btn btn-primary" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-list-ul"></i> Action '+
                                        '<span class="fa fa-caret-down"></span></button>'+
                                        '<ul class="dropdown-menu">'+
                                            '<li><a href="#" OnClick="show('+JsonResultRow.id+');"><i class="fa fa-newspaper-o" ></i> Ver detalles</a></li>';
                                            if(parseInt(JsonResultRow.anulada)==0)
                                            {
                                               html += '<li><a href="#" OnClick="anular('+JsonResultRow.id+');"><i class="fa fa-ban" ></i> Anular factura</a></li>'; 
                                            }
                        html +=           
                                           '<li><a href="#" OnClick="pdf('+JsonResultRow.id+');"><i class="fa fa-download" ></i> Descargar en pdf</a></li>'+
                                            '<li class="divider"></li>';
                                            if(parseInt(JsonResultRow.status)==0)
                                            {
                        html +=                   '<li><a href="#"><i class="fa fa-money" ></i> Realizar pago</a></li>';
                                            }
                        html +=                 '</ul>'+
                                '</div>';
                        return html;
                       /* $(function(e){
                            $('#total_compra').text(JsonResultRow.sumatotal);
                        });
                        return '<button value="'+JsonResultRow.id+'" OnClick="pdf(this);" class="btn btn-primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-download"></i> Descargar</button>';
                        */
                    }
                }                 
            ],
            "columnDefs": 
            [ 
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": 0
                } 
            ],
            /*dom: 'Bfrtip',
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
            ],*/
            order: [[0, 'desc']]
        });
    }

    function recargarTable() 
    {
        $('#search_fecha').val('');
        $('#table_compra').DataTable().destroy();
        load_data();
    }

    $('#search_fecha').on('change', function(){
        var grab_daterange = $("#search_fecha").val();
        var give_results_daterange = grab_daterange.split(" - ");
        var from_date = give_results_daterange[0];
        var to_date = give_results_daterange[1];
        if(from_date != '' &&  to_date != '')
        {
            $('#table_compra').DataTable().destroy();
            load_data(from_date, to_date);
        }
        else
        {
            alert('Both Date is required');
        }
    });

    $('#btn_search_fecha').click(function(){
        recargarTable();
    });
       
    $("#table_compra").css("width","100%");
        //para colocar el autoincremento
    t.on( 'order.dt search.dt', function () {
        t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
    }).draw();

        function show(id)
        {
            var id = parseInt(id); 
            $.ajax({
                type:'GET',
                url: '/backend/compra/showFactura/'+id,
                //data: $('#' + form + '').serialize(),
                success: function(data) {
                    var html = '';                 
                    $('#content_c_info_fact').html(data);                            
                    $('#c_info_fact').modal({ backdrop: 'static', keyboard: false, show: true });                                        
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            }); 
        } 

        function pdf(id)
        {
            var id = parseInt(id); 
            //window.open('/backend/compra/pdfBoleta/'+id,'Resumen de factura');
             window.location.href='/backend/compra/pdfBoleta/'+id;
        }       
        
        function anular(id)
        {
            var id = parseInt(id); 
            destroyDatatable(id, 'table_compra', '/backend/compra/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');                       
        }

        function pagar(id)
        {
            var id = parseInt(id); 
            $.ajax({
                type:'GET',
                url: '/backend/cpago/newForm/'+id,
                //data: $('#' + form + '').serialize(),
                success: function(data) {
                    var html = '';                 
                    $('#content_c_new_pago').html(data);                            
                    $('#c_new_pago').modal({ backdrop: 'static', keyboard: false, show: true });
                                        
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            }); 
        }

        var dataTable = $('#table_compra').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
        });
</script>
<style type="text/css">
    .dataTables_filter {
        display: none;
    }
</style>