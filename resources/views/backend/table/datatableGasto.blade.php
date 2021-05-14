<!-- buscardor para tablas -->
<div class="row">
    <div class="col-md-8">
        <b style="font-size: 17px;"><i class="fa fa-money fa-1x"></i> Total:</b> <b style="font-size: 17px;" class="label label-info" id="total_gasto"></b>
    </div>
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
<table id="table_gasto" class="tableColor table table-bordered table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Titulo</th>
            <th class="sorting" >Monto</th>           
            <th class="sorting" >Responsable</th>
            <th class="sorting" >Tipo gasto</th>
            
            <th class="sorting" >Estado</th>
            <th class="sorting" >Elimnar</th>           
        </tr>
    </thead>
    <tbody>
                 
    </tbody>
    <tfoot>
                
    </tfoot>
</table>
</div>

<script type='text/javascript'> 
  
        var t =  $('#table_gasto').DataTable(
        {
            processing: true,
            serverSide: true,
            ajax: {
            url: "/backend/gasto/listTable",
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
                { data: 'nombre'},
                { data: 'monto'},
                { data: 'responsable'},
                { data: 'tipogasto'},
                
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        
                        if(parseInt(JsonResultRow.status)==1)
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
                                /*$('#anular_'+JsonResultRow.id).on('click', function(e){
                                    destroyDatatable(JsonResultRow.id, 'table_gasto', '/backend/gasto/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');    
                                });*/
                            });
                                                     
                            return '<button value="'+JsonResultRow.id+'" OnClick="anular(this);" id="anular_'+JsonResultRow.id+'"  title="Click aqui para." class="btn btn-success" data-toggle="modal" data-target="#myModal"><i class="fa fa-check-circle-o"></i> Activo</button>';
                        }else
                        {
                           return '<button v class="btn btn-danger"  title="factura  ANULADA." data-toggle="modal" data-target="#myModal"><i class="fa fa-ban"></i> Anulada</button>';
                        } 
                    }
                },
        
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        $(function(e){
                            $('#total_gasto').text(JsonResultRow.sumatotal);
                            /*
                            $('#eliminar_'+JsonResultRow.id).on('click', function(){                                               
                                destroyDatatable(JsonResultRow.id, 'table_gasto', '/backend/gasto/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}'); 
                            });*/
                        });
                        return '<button value="'+JsonResultRow.id+'" OnClick="eliminar(this);" id="eliminar_'+JsonResultRow.id+'" class="btn btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-trash"></i> Eliminar</button>';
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

        $("#table_gasto").css("width","100%");
        //para colocar el autoincremento
        t.on( 'order.dt search.dt', function () {
            t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                cell.innerHTML = i+1;
            } );
        } ).draw();

        function anular(id)
        {
            var id = parseInt(id.value); 
            destroyDatatable(id, 'table_gasto', '/backend/gasto/anular', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.anular_title")}}', null, '{{trans("notify.anular_title3")}}', '{{trans("notify.anular_text")}}', '{{trans("notify.anular_text2")}}', '{{trans("notify.anular_text3")}}');    
        }

        function eliminar(id)
        {
            var id = parseInt(id.value); 
            destroyDatatable(id, 'table_gasto', '/backend/gasto/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}'); 
        }
        
        var dataTable = $('#table_gasto').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
        });
    
</script>
<style type="text/css">
    .dataTables_filter {
            display: none;
    }
</style>