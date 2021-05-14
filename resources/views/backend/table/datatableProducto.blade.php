
<!-- buscardor para tablas -->
<div class="row">
    <div class="col-md-4">
    <p id="total_producto"><b>TOTAL EN  BODEGAS:</b> {{$stock_total}}</p>
    <p><b>TOTAL $:</b><b id="total_venta"> </b></p>
    </div>
    <div class="col-md-4">
    </div>

    <div class="col-md-4">
        {!! Form::open(['url' => '#', 'id' => 'form_search', 'class' => 'form-horizontal', 'method' => 'GET', 'files' => false]) !!}
            <div class="col-md-12">                            
                {!! Form::search_('search_', 'search_', ['nombre'=>'nombre', 'correo'=>'correo', 'telefono'=>'telefono'], $errors, array(3,12) ) !!}
            </div>
        
        <!-- <div class="col-md-8">
                {!! Form::submit_('Buscar', ['id' =>'btn_search', 'Buscar', 'class' => 'btn btn-success', 'fa' => 'fa fa-search']) !!}
            </div>-->
        {!! Form::close() !!}
    </div>
</div>
<!-- end buscador -->
<div class="row table-responsive">
<table id="table_data" class="tableColor table  table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Galeria</th>
            <th class="sorting" >Item o referencia</th>
            <th class="sorting" >Código</th>
            <th class="sorting" >Precio</th>
            
            <th class="sorting" >Stock</th>
            
            <th class="sorting" >Editar</th>
            <th class="sorting" >Elimanar</th>
           
        </tr>
    </thead>
    <tbody>
                 
    </tbody>
    <tfoot>
                
    </tfoot>
</table>
</div>
{!! Html::modal('modal', 'fa fa-edit', 'Editar Registro', null, 80) !!}
<script type='text/javascript'>   
    $( document ).ready(function() {   
        var t =  $('#table_data').DataTable(
                {
                    processing: true,
                    serverSide: true,
                    ajax: {
                    url: "/backend/producto/listTable",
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
                                { data: 'id'},
                                {
                                    "render": function (data, type, JsonResultRow, meta) {
                                        var dato = eval(JsonResultRow.archivo);
                                        var html = '';
                                        var url = '';
                                        html += ' <div id="carousel'+JsonResultRow.id+'" class="carousel slide" data-ride="carousel">';
                                    
                                        html += '<ol class="carousel-indicators">';
                                        $.each(dato, function (ind, elem) {                                     
                                            if(ind==0)
                                            {
                                                html += '<li data-target="#carousel'+JsonResultRow.id+'" data-slide-to="'+ind+'" class="active"></li>';  
                                            }else
                                            {
                                                html += '<li data-target="#carousel'+JsonResultRow.id+'" data-slide-to="'+ind+'" class=""></li>';  
                                            }
                                        });
                                        html += ' </ol>';
                                        html += '<div class="carousel-inner">';
                                    
                                        $.each(dato, function (ind, elem) { 
                                            if(ind==0)
                                            {
                                                url = '{{asset('')}}'+elem.url+'/'+elem.nombre;
                                                html +='<div class="item active">';
                                                html +='<img class="d-block w-100" width="178" height="128" src="'+url+'" alt="First slide">';
                                                html += '</div>';
                                            }else{
                                                url = '{{asset('')}}'+elem.url+'/'+elem.nombre;
                                                html +='<div class="item">';
                                                html +='<img class="d-block w-100" width="178" height="128" src="'+url+'" alt="First slide">';
                                                html += '</div>';
                                            }   
                                        });

                                        html += '<a class="left carousel-control" href="#carousel'+JsonResultRow.id+'" role="button" data-slide="prev">';
                                            html += '<span class="fa fa-angle-left"></span>';
                                        
                                            html += '</a>';
                                            html += '<a class="right carousel-control" href="#carousel'+JsonResultRow.id+'" role="button" data-slide="next">';
                                                html += '<span class="fa fa-angle-right" ></span>';
                                            
                                            html += '</a>';
                                        html += '</div>';

                                        return '<div>'+html+'</div>';
                                    }
                                },
                                { data: 'nombre'},
                                { data: 'codigo'},
                                { data: 'precio'},
                            
                                { 
                                    "render": function (data, type, JsonResultRow, meta) {
                                        var html = '';
                                        var bodega = eval(JsonResultRow.stock);
                                        $.each(bodega, function(index, item){
                                            var cantidad = parseInt(item.cantidad);
                                            if((cantidad <= 6) || (cantidad == 0))
                                            {
                                                html += '<p><b>'+item.nombre+': </b> <span class="badge bg-red fa-1x">'+item.cantidad+'</span><p/>';
                                            }else if((cantidad > 6) && (cantidad <= 10))
                                            {
                                                html += '<p><b>'+item.nombre+': </b> <span class="badge bg-yellow fa-1x">'+item.cantidad+'</span><p/>';
                                            }else if(cantidad > 10)
                                            {
                                                html += '<p><b>'+item.nombre+': </b> <span class="badge bg-green fa-1x">'+item.cantidad+'</span><p/>';
                                            }
                                        });
                                    
                                        var total = parseInt(JsonResultRow.cantidad);
                                        if((total <= 6) || (total == 0))
                                        {
                                            html += '<p><b>Total: </b> <span class="badge bg-red fa-2x">'+total+'</span><p/>';
                                        }else if((total > 6) && (total <= 10))
                                        {
                                            html += '<p><b>Total: </b> <span class="badge bg-yellow fa-2x">'+total+'</span><p/>';
                                        }else if(total > 10)
                                        {
                                            html += '<p><b>Total: </b> <span class="badge bg-green fa-2x">'+total+'</span><p/>';
                                        }

                                        return html;
                                    }
                                },                        
                            /* {
                                    "render": function (data, type, JsonResultRow, meta) {                               
                                    $(function(e){
                                            $("#detalle_item_"+JsonResultRow.id).html(''+JsonResultRow.descripcion+'');
                                        });
                                    return '<p id="detalle_item_'+JsonResultRow.id+'" class="detalle_item"></p>';
                                    }
                                },*/
                                {
                                    "render": function (data, type, JsonResultRow, meta) {
                                        $(function(e){
                                            $('#total_venta').text(JsonResultRow.precioVenta);
                                            $('#editar_'+JsonResultRow.id).on('click', function(){                                               
                                                datatableEdit(JsonResultRow.id, 'modal', '/backend/producto/edit');
                                            });
                                        });
                                        return '<button value="'+JsonResultRow.id+'" id="editar_'+JsonResultRow.id+'"  class="btn btn-success editar" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Editar</button>';
                                    }
                                } ,
                                {
                                    "render": function (data, type, JsonResultRow, meta) {
                                        $(function(e){
                                            $('#eliminar_'+JsonResultRow.id).on('click', function(){                                               
                                                destroyDatatable(JsonResultRow.id, 'table_data', '/backend/producto/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}'); 
                                            });
                                        });
                                        return '<button value="'+JsonResultRow.id+'" id="eliminar_'+JsonResultRow.id+'" class="btn btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-trash"></i> Eliminar</button>';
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

                $("#table_data").css("width","100%");
                //para colocar el autoincremento
                t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

                /*
                function editar(id)
                {
                    var id = parseInt(id.value); 
                    datatableEdit(id, 'modal', '/backend/producto/edit');
                }     

                function eliminar(id)
                {
                    var id = parseInt(id.value); 
                    destroyDatatable(id, 'table_data', '/backend/producto/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                       
                }
                */
                var dataTable = $('#table_data').dataTable();
                $("#search_").keyup(function() {
                    dataTable.fnFilter(this.value);
                });
                
                $("#sidebar_buscar").keyup(function() {
                    dataTable.fnFilter(this.value);
                });
        });
</script>
<style type="text/css">
    .dataTables_filter {
            display: none;
    }
</style>