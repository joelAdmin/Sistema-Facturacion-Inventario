
<!-- buscardor para tablas -->
{{--<div class="row">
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


<div class="row table-responsive">
    
<table id="table_traslado_temp"  class="table table-bordered table-striped dataTable">
    <thead>
        <tr role="row">
            <th>N°</th>
            <th class="sorting" >Galeria</th>
            <th class="sorting" >Item o referencia</th>
            <th class="sorting" >Código</th>
            <th class="sorting" >Precio</th>
            <th class="sorting" >Bodega</th>
            <th class="sorting" >Stock</th>
            <th class="sorting" >Cantidad</th>
            <!--<th class="sorting" >Detalle</th>-->
           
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
   var t =  $('#table_traslado_temp').DataTable(
        {
            processing: true,
            serverSide: true,
            pageLength: 5,
            ajax: {
            data:{semilla:'{{$semilla}}'},
            url: "/backend/traslado/listTableTemp",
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
                        { data: 'bodega'},
                        { 
                            "render": function (data, type, JsonResultRow, meta) {
                                var html = '';
                                if(parseInt(JsonResultRow.stock) < 6)
                                {
                                    html = '<span class="badge bg-red">'+JsonResultRow.stock+'</span>';
                                }else if( (parseInt(JsonResultRow.stock) > 6) && (parseInt(JsonResultRow.stock) < 11) )
                                {
                                    html = '<span class="badge bg-yellow">'+JsonResultRow.stock+'</span>';
                                }else if (parseInt(JsonResultRow.stock) > 10) 
                                {
                                    html = '<span class="badge bg-green">'+JsonResultRow.stock+'</span>';
                                }
                                return html;
                            }
                        },
                        {
                            "render": function (data, type, JsonResultRow, meta) {
                                $(function(E){
                                    $('#quantity_'+JsonResultRow.id).mask("###", {reverse: true, placeholder: "cantidad(0)"});
                                    $('#quantity_'+JsonResultRow.id).on('blur', function(e){
                                        var valor = $(this).val();
                                        var producto_id = $('#quantity_'+JsonResultRow.id).data('producto');
                                        var bodega_id = $('#origen_id').val();
                                        if((!isNaN(valor)) || (valor=='') )
                                        {
                                            if(valor == '')
                                            {
                                                $(this).val(1);
                                            }else{
                                                if(!isNaN(valor))
                                                {
                                                    valor = valor;
                                                }else{
                                                    return false;
                                                }
                                            }

                                            $.ajax({
                                                        type: "GET",
                                                        data:{cantidad:valor, id:JsonResultRow.id, producto_id:producto_id, bodega_id:bodega_id},
                                                        url: 'backend/traslado/updateCant/',
                                                        contentType: false,
                                                        success: function (data) {
                                                            var html = '';
                                                            if (data.error) 
                                                            {
                                                                dialog_js('fa fa-info-circle', 'red', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                                $('#quantity_'+JsonResultRow.id).val(parseInt(data.stock - 1));
                                                            }else
                                                            {
                                                                $('#quantity_'+JsonResultRow.id).val(valor);
                                                            }
                                                        },
                                                        error: function (xhr, status, error) {
                                                            alert(xhr.responseText);
                                                        }
                                                    });
                                        }
                                    });
                                });
                                return '<div class="col-lg-8">'+
                                        '<div class="input-group">'+
                                                    '<span class="input-group-btn">'+
                                                        '<button type="button"  class="quantity-left-minus btn btn-danger btn-number" onClick="resta('+JsonResultRow.id+');"  data-type="minus" data-field="">'+
                                                        '<span class="glyphicon glyphicon-minus"></span>'+
                                                        '</button>'+
                                                    '</span>'+
                                                    '<input type="text" data-producto="'+JsonResultRow.producto_id+'" id="quantity_'+JsonResultRow.id+'" onKeyPress="return soloNumeros(event);" name="quantity" class="input_quantity form-control input-number text-center" value="'+JsonResultRow.cantidad+'" min="1" max="100">'+
                                                    '<span class="input-group-btn">'+
                                                        '<button type="button"  class="quantity-right-plus btn btn-success btn-number" onClick="suma('+JsonResultRow.id+');" data-type="plus" data-field="">'+
                                                            '<span class="glyphicon glyphicon-plus"></span>'+
                                                        '</button>'+
                                                    '</span>'+
                                               ' </div>'+
                                        '</div>';
                            }
                        },                     
                        /*{
                            "render": function (data, type, JsonResultRow, meta) {
                                return '<div>'+JsonResultRow.descripcion+'</div>';
                            }
                        },*/
                        {
                            "render": function (data, type, JsonResultRow, meta) {
                                return '<a href="#" OnClick="eliminar('+JsonResultRow.id+');" class=" eliminar btn btn-danger" ><i class="fa fa-trash"></i> Quitar</a>';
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

        $("#table_traslado_temp").css("width","100%");
        //para colocar el autoincremento
        t.on( 'order.dt search.dt', function () {
            t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                cell.innerHTML = i+1;
            } );
        } ).draw();     

        function eliminar(id)
        {
            var id = parseInt(id); 
            destroyDatatable(id, 'table_traslado_temp', '/backend/traslado/destroyTemp', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                       
        }

        var dataTable = $('#table_traslado_temp').dataTable();
        $("#search_").keyup(function() {
            dataTable.fnFilter(this.value);
        });

   //contador
   function suma(id)
   {
        var valor = $('#quantity_'+id).val();
        var quantity = parseInt(valor);
        var producto_id = $('#quantity_'+id).data('producto');
        var bodega_id = $('#origen_id').val();
        var total = quantity + 1;
        
        $.ajax({
            type: "GET",
            data:{cantidad:total, id:id, producto_id:producto_id, bodega_id:bodega_id},
            url: 'backend/traslado/updateCant/',
            contentType: false,
            success: function (data) {
                var html = '';
                if (data.error) 
                {
                    dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                }else
                {
                    $('#quantity_'+id).val(total);
                }
            },
            error: function (xhr, status, error) {
                alert(xhr.responseText);
            }
        });
   }

   function resta(id)
   {
        
        var valor = $('#quantity_'+id).val();
        var quantity = parseInt(valor);
        var producto_id = $('#quantity_'+id).data('producto');
        var bodega_id = $('#origen_id').val();
        if((quantity > 0) && (quantity!=0)) {
            var resta = quantity - 1;
            if(resta > 0)
            {
                $('#quantity_'+id).val(resta);
            }
        }
        $.ajax({
            type: "GET",
            data:{cantidad:resta, id:id,  producto_id:producto_id, bodega_id:bodega_id},
            url: 'backend/traslado/updateCant/',
            contentType: false,
            success: function (data) {
                var html = '';
            },
            error: function (xhr, status, error) {
                alert(xhr.responseText);
            }
        });
   }

  /* function soloNumeros(e)
    {
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || (key==8))
    }*/
   
</script>
<style type="text/css">
    .dataTables_filter {
        display: none;
    }
</style>