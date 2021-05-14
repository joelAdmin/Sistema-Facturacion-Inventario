<div class="row table-responsive">    
    <table id="table_resumen"  class="table table-striped dataTable">
        <thead>
            <tr role="row">
                <th width="30%"><i class="fa fa-calculator fa-2x"></i></th>
                <th width="70%"><br/><h4><b> Resumen de Factura</b></h4></th>               
            </tr>
        </thead>
        <tbody>
           {{-- <tr role="row">
                <td class="sorting" ><b>Subtotal</b></td>
                <td class="sorting" >0</td>               
            </tr> 
            <tr role="row">
                <td class="sorting" ><b>Descuento</b></td>
                <td class="sorting" >0</td>               
            </tr>  
            <tr role="row">
                <td class="sorting" ><b>Subtotal</b></td>
                <td class="sorting" >0</td>               
            </tr>   
            <tr role="row">
                <td class="sorting" ><b>Iva</b></td>
                <td class="sorting" >0</td>               
            </tr>  
            <tr role="row">
                <td class="sorting" ><b>Total</b></td>
                <td class="sorting" >0</td>               
            </tr>   --}}                      
        </tbody>
        <tfoot>
                    
        </tfoot>
    </table>
</div>
<script type='text/javascript'>  
    $(function(e){
        var t =  $('#table_resumen').DataTable(
         {
             processing: true,
             serverSide: true,
             pageLength: 15,
             ajax: {
             data:{semilla:'{{$semilla}}'},
             url: "/backend/compra/listTableResumen",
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
                    "render": function (data, type, JsonResultRow, meta) {
                        return '<h4><b>'+JsonResultRow.titulo+'</b></h4>';
                    }
                },                         
                {
                    "render": function (data, type, JsonResultRow, meta) {
                        $(function(e)
                        {
                            $(".total_r").mask("#.##0,00", {reverse: true, placeholder: "$"});
                        });
                        return '<h4 >$ <font class="total_r">'+JsonResultRow.valor+'</font></h4>';
                                
                    }
                },                         
                                         
             ]
         });
    });
 </script>
 <style type="text/css">     
     #table_resumen_info, #table_resumen_paginate, #table_resumen_length, #table_resumen_filter
     {
        display: none; 
     }
 </style>