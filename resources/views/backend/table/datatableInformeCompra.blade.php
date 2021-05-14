<div class="row">
    <div class="col-md-6">
        <div class="row">  </div>
    </div>
   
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
                <th class="sorting" >Responsable</th>
                <th class="sorting" >Fecha</th>
                <th class="sorting" >Descuento</th>
                <th class="sorting" >Impuesto</th>
                <th class="sorting" >Subtotal</th>
                <th class="sorting" >Total</th>
                        
            </tr>
        </thead>
        <tbody>
                     
        </tbody>
        <tfoot>   
        </tfoot>
    </table>
</div>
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
                url: "/backend/compra/listTableInforme",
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
                { data: 'responsable'},
                { data: 'fecha'},
                { data:  'descuento'},
                { data: 'impuesto'},
                { data: 'subtotal'},
                { data: 'total'}             
            ],
            "columnDefs": 
            [ 
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": 0
                } 
            ],
            dom: "<'row'<'col-md-3'B><'col-md-6'f><'col-md-3'l>><'row'<'col-md-12't>><'row'<'col-md-3'i><'col-md-6'><'col-md-3'p>>",
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ],
                lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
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

        var dataTable = $('#table_compra').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
        });
</script>
<style type="text/css">
    .dataTables_filter {
        display: none;
    }
    /*div.dt-buttons {
        float: right;
    }*/
    div.dataTables_length {
        float: right;
    }
    
</style>