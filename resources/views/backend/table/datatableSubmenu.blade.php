<!-- buscardor para tablas -->
<div class="row">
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
    <table id="table_data" class="tableColor table table-bordered table-striped dataTable">
        <thead>
            <tr role="row">
                <th>N°</th>
                <th class="sorting" >Menu</th>
                <th class="sorting" >Etiqueta</th>
                <th class="sorting" >Orden</th>
                <th class="sorting" >Url</th>
                <th class="sorting" >Evento</th>
                <th class="sorting" >Contenido</th>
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
    <script type='text/javascript'>   
       var t =  $('#table_data').DataTable(
            {
                processing: true,
                serverSide: true,
                ajax: {
                url: "/backend/submenu/listTable",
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
                            { data: 'menu'},
                            { data: 'nombre'},
                            { data: 'position'},
                            { data: 'url'},
                            { data: 'evento'}, 
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    return '<div>'+JsonResultRow.contenido+'</div>';
                                }
                            },
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    return '<button value="'+JsonResultRow.id+'" data-nombre="'+JsonResultRow.nombre+'" OnClick="editar(this);" class="btn btn-success" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Editar</button>';
                                }
                            } ,
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    return '<button value="'+JsonResultRow.id+'" OnClick="eliminar(this);" class="btn btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-trash"></i> Eliminar</button>';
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
    
    
            function editar(id)
            {
                var id = parseInt(id.value); 
                datatableEdit(id, 'modal', '/backend/submenu/edit');
            }       
    
            function eliminar(id)
            {
                var id = parseInt(id.value); 
                destroyDatatable(id, 'table_data', '/backend/submenu/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                       
            }
    
            var dataTable = $('#table_data').dataTable();
            $("#search_").keyup(function() {
                dataTable.fnFilter(this.value);
                });
    </script>
    <style type="text/css">
        .dataTables_filter {
                display: none;
        }
    </style>