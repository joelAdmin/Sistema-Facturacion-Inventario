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
<table id="table_traslado" class="tableColor table table-bordered table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Origen</th>
            <th class="sorting" >Destino</th>
            <th class="sorting" >Detalles</th>
            <th class="sorting" >Responsable</th>
            <th class="sorting" >Fecha</th>
            <th class="sorting" >Ver</th>
            <th class="sorting" >Descargar</th>
           
        </tr>
    </thead>
    <tbody>
                 
    </tbody>
    <tfoot>
                
    </tfoot>
</table>
</div>
<script type='text/javascript'>   
   var t =  $('#table_traslado').DataTable(
        {
            processing: true,
            serverSide: true,
            ajax: {
            url: "/backend/traslado/listTable",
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
                { data: 'contador'},
                { data: 'origen'},
                { data: 'destino'},
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        var productos = eval(JsonResultRow.producto);
                        var html = '';
                        html += '<ol id="lista2">';
                        $.each(productos, function (ind, elem) { 
                            console.log(elem);                            
                           html+='<li><b>Cantidad:</b> <span class="badge bg-red">'+elem.pivot.cantidad+'</span> <b> / Item</b> " '+elem.nombre+' " </li>';           
                        });
                        html += '</ol>';
                        if(JsonResultRow.descripcion !=null)
                        {
                            html += '<div class="callout callout-info">';
                            html += '<h4><i class="fa fa-sticky-note-o"></i> NOTA:</h4>';

                            html += '<p>'+JsonResultRow.descripcion+'</p>';
                            html += '</div>';
                        }
                       
                        return '<div>'+html+'</div>';
                    }
                },
                { data: 'responsable'},
                { data: 'fecha'}, 
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        return '<button value="'+JsonResultRow.id+'" id="ver_'+JsonResultRow.id+'" data-id="'+JsonResultRow.id+'" OnClick="ver(this);" class="btn btn-primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-eye"></i> Ver</button>';
                    }
                } ,
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        return '<button value="'+JsonResultRow.id+'" OnClick="pdf(this);" class="btn btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-file-pdf-o"></i> Descargar</button>';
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

        $("#table_traslado").css("width","100%");
        //para colocar el autoincremento
        t.on( 'order.dt search.dt', function () {
            t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                cell.innerHTML = i+1;
            } );
        } ).draw();


        /*function editar(id)
        {
            var id = parseInt(id.value); 
            datatableEdit(id, 'modal', '/backend/submenu/edit');
        }       

        function eliminar(id)
        {
            var id = parseInt(id.value); 
            destroyDatatable(id, 'table_data', '/backend/submenu/destroy', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                       
        }*/

        function ver(id)
        {
            //$('#content_modal_ver').html('hola mundo');
            $('#title_modal_ver').html('<i class="fa fa-eye"></i> Detalle de traslado');
            ajaxLoad('/backend/traslado/show/'+id.value, 'content_modal_ver')
            $('#modal_ver').modal({ backdrop: 'static', keyboard: false, show: true });
        }

        var dataTable = $('#table_traslado').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
            });
</script>
<style type="text/css">
    .dataTables_filter {
            display: none;
    }
</style>