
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
<table id="table_data" class="table-responsive table-bordered table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Galeria</th>
            <th class="sorting" >Autor</th>
            <th class="sorting" >Fuente</th>
            <th class="sorting" >Url</th>
            <th class="sorting" >Entradilla</th>
            <th class="sorting" >Cuerpo</th>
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
            url: "/backend/noticia/listTable",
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
                                    html += '<li data-target="#carousel'+JsonResultRow.id+'" data-slide-to="'+ind+'" class="active"></li>';  
                                });
                                html += ' </ol>';
                                html += '<div class="carousel-inner">';
                               
                                $.each(dato, function (ind, elem) { 
                                    if(ind==0)
                                    {
                                        url = '{{asset('')}}'+elem.url+'/'+elem.nombre;
                                        html +='<div class="carousel-item active">';
                                        html +='<img class="d-block w-100" width="178" height="128" src="'+url+'" alt="First slide">';
                                        html += '</div>';
                                    }else{
                                        url = '{{asset('')}}'+elem.url+'/'+elem.nombre;
                                        html +='<div class="carousel-item">';
                                        html +='<img class="d-block w-100" width="128" height="100" src="'+url+'" alt="First slide">';
                                        html += '</div>';
                                    }   
                                });

                                html += '<a class="left carousel-control" href="#carousel'+JsonResultRow.id+'" role="button" data-slide="prev">';
                                    html += '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
                                    html += '<span class="sr-only">Previous</span>';
                                    html += '</a>';
                                    html += '<a class="right carousel-control" href="#carousel'+JsonResultRow.id+'" role="button" data-slide="next">';
                                        html += '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
                                        html += '<span class="sr-only">Next</span>';
                                    html += '</a>';
                                html += '</div>';

                                return '<div>'+html+'</div>';
                            }
                        },
                        { data: 'autor'},
                        { data: 'fuente'},
                        { data: 'url'},
                        {
                            "render": function (data, type, JsonResultRow, meta) {
                                return '<div>'+JsonResultRow.entradilla+'</div>';
                            }
                        },
                         
                        {
                            "render": function (data, type, JsonResultRow, meta) {
                                return '<div>'+JsonResultRow.cuerpo+'</div>';
                            }
                        },
                        {
                            "render": function (data, type, JsonResultRow, meta) {
                                return '<button value="'+JsonResultRow.id+'"  OnClick="editar(this);" class="btn btn-success" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Editar</button>';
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
            datatableEdit(id, 'modal', '/backend/noticia/edit');
        }       

        function eliminar(id)
        {
            var id = parseInt(id.value); 
            destroyDatatable(id, 'table_data', '/backend/noticia/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                       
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