<!-- buscardor para tablas -->
<div class="row">
    <div class="col-md-8">
        <p class="text-center">
            <strong>Resumen de abonos</strong>
        </p>

        <div class="row">
            <!-- /.progress-group -->
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total facturado</span>
                    <span class="progress-number" id="total"><b></b></span>

                    <div class="progress sm" style="height: 16px;" id="total_p" >
                        <div class="progress-bar progress-bar-green" style="width: 100%"><i class="fa fa-pie-chart"></i> 100%</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total abonado</span>
                    <span class="progress-number" id="total_abonado"><b></b></span>

                    <div class="progress" style="height: 16px;" id="total_abonado_p" >
                        <div class="progress-bar progress-bar-aqua" style="width: 80%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="progress-group">
                    <span class="progress-text">Total pendiente</span>
                    <span class="progress-number" id="total_pendiente"><b></b></span>

                    <div class="progress sm" style="height: 16px;" id="total_pendiente_p">
                        <div class="progress-bar progress-bar-red" style="width: 80%"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    {{--<div class="col-md-8">
       <!-- <b style="font-size: 17px;"><i class="fa fa-shopping-bag fa-1x"></i> Total Abonado :</b> <b style="font-size: 17px;" class="label label-info" id="total_abonado"></b>
        <b style="font-size: 17px;"><i class="fa fa-shopping-bag fa-1x"></i> Total :</b> <b style="font-size: 17px;" class="label label-success" id="total"></b>
        <b style="font-size: 17px;"><i class="fa fa-shopping-bag fa-1x"></i> Total pendiente :</b> <b style="font-size: 17px;" class="label label-danger" id="total_pendiente"></b>-->
    </div>--}}
    {!! Form::open(['url' => '#', 'id' => 'form_search', 'class' => 'form-horizontal', 'method' => 'GET', 'files' => false]) !!}
        <div class="col-md-4">                            
            {!! Form::search_('search_', 'search_', ['nombre'=>'nombre', 'correo'=>'correo', 'telefono'=>'telefono'], $errors, array(3,12) ) !!}
        </div>
    
       <!-- <div class="col-md-8">
            {!! Form::submit_('Buscar', ['id' =>'btn_search', 'Buscar', 'class' => 'btn btn-success', 'fa' => 'fa fa-search']) !!}
        </div>-->
    {!! Form::close() !!}
</div>
<!-- end buscador -->
<div class="row table-responsive">
<table id="table_compra" class="tableColor table table-striped dataTable">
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
{!! Html::modal('modal_factura', 'fa fa-list', 'Ver factura', null, 80) !!}
{!! Html::modal('c_info_fact', 'fa fa-info-circle', 'Información de factura de Compra', null, 80) !!}
{!! Html::modal('c_new_pago', 'fa fa-plus', 'Registrar nuevo pago [COMPRA]', null, 60) !!}
{!! Html::modal('c_info_pago', 'fa fa-info-circle', 'Detalles de abono', null, 60) !!}
<style>
   td.details-control {
        background: url('{{asset("img/app/details_open.png")}}') no-repeat center center;
        cursor: pointer;
    }
    tr.shown td.details-control {
        background: url('{{asset("img/app/details_close.png")}}') no-repeat center center;
    }
</style>
<script type='text/javascript'> 
     
    function format ( d ) 
    {
        var html = '';
        if(parseInt(d.cpagoCount)>0)
        {
            html = '<table cellpadding="5" class="tableColorRed dataTable table table-striped" cellspacing="0" border="0" style="padding-left:50px;">'+
                ' <thead><tr>'+
                    '<th>Código </th>'+
                    '<th>Total factura</th>'+
                    '<th>Saldo abonado <b style="font-size:12px;" class="label label-success"><i class="fa fa-pie-chart" aria-hidden="true"></i> '+d.porce_abonado+' %</b></th>'+                  
                   
                    '<th>Saldo pendiente <b style="font-size:12px;" class="label label-danger"><i class="fa fa-pie-chart" aria-hidden="true"></i> '+d.porce_deuda+' %</b></th>'+
                    '<th>Detalles</th>'+
                    '<th>Fecha</th>'+
                    '<th>Acción</th>'+
                '</tr> </thead>'+
                    '<tbody>';
                        var suma = 0;
                        var pendiente = 0;
                       
                        $.each(d.cpago, function(index, item){
                            suma += parseInt(item.monto);
                            pendiente = Number(d.dato['total']) - parseInt(suma);
                            html +='<tr>'+
                                        '<td><b>'+d.codigo+'</b></td>'+  
                                        '<td><p style="font-size:15px;" class="text-info">'+d.total+'</p></td>'+                                     
                                        '<td>'+
                                            '<p style="font-size:15px;" class="text-success">'+moneda(item.monto)+'&nbsp;&nbsp;&nbsp;&nbsp;'+
                                                '<i class="fa fa-pie-chart" aria-hidden="true"></i>&nbsp;'+ Math.round((Number(item.monto)*100)/Number(d.dato['total']))+'%'+
                                                '<div class="progress" style="height: 4px;">'+
                                                    '<div class="progress-bar  progress-bar-green" role="progressbar" style="width: '+Math.round((Number(item.monto)*100)/Number(d.dato['total']))+'%;" aria-valuenow="'+Math.round((Number(item.monto)*100)/Number(d.dato['total']))+'" aria-valuemin="0" aria-valuemax="100"></div>'+
                                                '</div>'+
                                            '</p>'+
                                        '</td>'+                                        
                                        
                                        '<td>'+
                                            '<p style="font-size:15px; width:100%;" class="text-danger">'+moneda(pendiente)+'&nbsp;&nbsp;&nbsp;&nbsp;'+
                                            '<i class="fa fa-pie-chart" aria-hidden="true"></i>&nbsp;'+ Math.round((Number(pendiente)*100)/Number(d.dato['total']))+' %'+
                                            
                                            '<div class="progress" style="height: 4px;">'+
                                                '<div class="progress-bar  progress-bar-red" role="progressbar" style="width: '+ Math.round((Number(pendiente)*100)/Number(d.dato['total']))+'%;" aria-valuenow="'+ Math.round((Number(pendiente)*100)/Number(d.dato['total']))+'" aria-valuemin="0" aria-valuemax="100"></div>'+
                                            '</div>'+
                                            '</p>'+
                                        '</td>'+
                                        '<td>'+item.descripcion+'</td>'+
                                        '<td>'+d.fecha+'</td>';
                                            html += '<td><div class="input-group">'+
                                                        '<button type="button" class="btn btn-xs btn-primary" data-toggle="dropdown" aria-expanded="false" title="Listado de opciones."><i class="fa fa-list-ul"></i> Acción '+
                                                            '<span class="fa fa-caret-down"></span></button>'+
                                                            '<ul class="dropdown-menu">'+
                                                                '<li><a href="#" OnClick="showModal('+item.id+');" title="Detalle de abono a factura."><i class="fa fa-newspaper-o" ></i> Ver detalles</a></li>';  
                                            if(parseInt(d.status) == 0)
                                            {                                                                                                                             
                                                html +=             '<li><a href="#" OnClick="pagar('+d.id+');" title="Realizar abono a factura."><i class="fa fa-money" ></i> Realizar pago</a></li>'; 
                                            }
                                            html +=             '<li><a href="#" OnClick="eliminar_abono('+item.id+');" title="Eliminar abono a factura."><i class="fa fa-trash-o" ></i> Eliminar</a></li>';                                                              
                                            html +=         '</ul>'+
                                                    '</div></td>';
                            html += '</tr>';
                        });
            
            html +=  '</tbody>'+
            '</table>';
        }else
        {
            html = '<div class="alert alert-danger alert-dismissible">'+
                '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
                '<h4><i class="icon fa fa-exclamation-triangle"></i> Alerta!</h4>'+
                'No se registran abonos a esta factura, gracias. &nbsp;&nbsp;'+
                '<button type="button" OnClick="pagar('+d.id+');" class="btn btn-default btn-xs" title="Realizar abono a factura."><i class="fa fa-money"></i> Realizar abono</button> '+
              '</div>';
        }
            return html;
    }

        var t =  $('#table_compra').DataTable(
        {
            processing: true,
            serverSide: true,
            ajax: {
            url: "/backend/cpago/listTable",
            type: 'GET',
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
              
                {
                    "className":      'details-control',
                    "orderable":      false,
                    "data":           null,
                    "defaultContent": ''
                },
                { data: 'proveedore'},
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
                
                            /*$('#anular_'+JsonResultRow.id).on('click', function(e){
                                destroyDatatable(JsonResultRow.id, 'table_venta', '/backend/venta/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');    
                            }); */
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
                            return '<button value="'+JsonResultRow.id+'" OnClick="anular(this.value);" id="anular_'+JsonResultRow.id+'"  title="Click aqui para ANULAR factura Nº ['+JsonResultRow.codigo+']." class="anular btn btn-success" data-toggle="modal" data-target="#myModal"><i class="fa fa-check-circle-o"></i> Activo</button>';
                        }else
                        {
                           return '<button  class="btn btn-danger"  title="factura Nº ['+JsonResultRow.codigo+'] ANULADA." data-toggle="modal" data-target="#myModal"><i class="fa fa-ban"></i> Anulada</button>';
                        } 
                    }
                },
               
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        if(parseInt(JsonResultRow.status)==0)
                        {                                                       
                
                            /*$('#anular_'+JsonResultRow.id).on('click', function(e){
                                destroyDatatable(JsonResultRow.id, 'table_venta', '/backend/venta/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');    
                            }); */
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
                            $('#total_abonado').text(JsonResultRow.sumaabono);
                            $("#total_abonado_p").html('<div class="progress-bar progress-bar-aqua" style="width: '+JsonResultRow.sumaabonoporce+'%"><i class="fa fa-pie-chart"></i> '+JsonResultRow.sumaabonoporce+'%</div>');
                            $('#total').text(JsonResultRow.sumatotal);
                            $('#total_pendiente').text(JsonResultRow.sumapendiente);
                            $("#total_pendiente_p").html('<div class="progress-bar progress-bar-red" style="width: '+JsonResultRow.sumapendienteporce+'%"><i class="fa fa-pie-chart"></i> '+JsonResultRow.sumapendienteporce+'%</div>');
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
                        html +=                   '<li><a OnClick="pagar('+JsonResultRow.id+');" href="#"><i class="fa fa-money" ></i> Realizar pago</a></li>';
                                            }
                        html +=                 '</ul>'+
                                '</div>';
                        return html;
                       // return '<button value="'+JsonResultRow.id+'" OnClick="pdf(this);"  id="pdf_'+JsonResultRow.id+'" class="btn btn-primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-download"></i> Descargar</button>';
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
            order: [[0, 'desc']]
        });

       $("#table_compra").css("width","100%");
            //para colocar el autoincremento
            t.on( 'order.dt search.dt', function () {
                t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                } );
            } ).draw();
            
        $('#table_compra tbody').on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = t.row( tr );
    
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide('fast');
                tr.removeClass('shown');
            }
            else {
                // Open this row
                row.child( format(row.data()) ).show('slow');
                tr.addClass('shown');
            }
        } );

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

        function pagar(id)
        {
            var id = parseInt(id); 
            $.ajax({
                type:'GET',
                url: '/backend/cpago/newForm/'+id,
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

        function eliminar_abono(id)
        {
            var id = parseInt(id); 
            destroyDatatable(id, 'table_compra', '/backend/cpago/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}'); 
        }

        function showModal(id)
        {
            var id = parseInt(id); 
            $.ajax({
                type:'GET',
                url: '/backend/cpago/showModal/'+id,
                //data: $('#' + form + '').serialize(),
                success: function(data) {
                    var html = '';                                  
                    $('#content_c_info_pago').html(data);                            
                    $('#c_info_pago').modal({ backdrop: 'static', keyboard: false, show: true });                                        
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            }); 
        }

        
        function pdf(id)
        {
            var id = parseInt(id); 
            //window.open('/backend/venta/pdfBoleta/'+id,'Resumen de factura');
             window.location.href='/backend/compra/pdfBoleta/'+id;
        }       
        
        function anular(id)
        {
            var id = parseInt(id); 
            destroyDatatable(id, 'table_compra', '/backend/compra/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');                       
        }
        
        var dataTable = $('#table_compra').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
        });
    
</script>
<style type="text/css">
    .dataTables_filter {display: none;}
</style>