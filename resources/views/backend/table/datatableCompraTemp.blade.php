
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
    
    <table id="table_compra_temp"  class="tableColor table table-bordered table-striped dataTable">
        <thead>
            <tr role="row">
                <!--<th width="5%" >N°</th>-->
                <th width="5%" class="sorting" >Galeria</th>
                <th width="10%" class="sorting" >Item</th>                       
                <th width="15%" class="sorting" >Cantidad</th>
                <th width="15%" class="sorting" >Precio</th> 
                <th width="2%" class="sorting" >Desc</th>
                <th width="10%" class="sorting" >Impuesto</th>
                <th width="15%" class="sorting" >Total</th>
                <th width="10%" class="sorting" >Nota</th>               
                <th width="5%"  class="sorting" >x</th>               
            </tr>
        </thead>
        <tbody>
                     
        </tbody>
        <tfoot>
                    
        </tfoot>
    </table>
    </div>
    {!! Html::modal('new_impuesto', 'fa fa-plus', 'Crear nuevo impuesto', null, 50) !!}
    
    <script type='text/javascript'>   
       var table_compra =  $('#table_compra_temp').DataTable(
            {
                processing: true,
                serverSide: true,
                pageLength: 5,
                ajax: {
                data:{semilla:'{{$semilla}}'},
                url: "/backend/compra/listTableTemp",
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
                            //{ data: 'id'},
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
                                            html +='<img class="d-block w-100" width="158" height="90" src="'+url+'" alt="First slide">';
                                            html += '</div>';
                                        }else{
                                            url = '{{asset('')}}'+elem.url+'/'+elem.nombre;
                                            html +='<div class="item">';
                                            html +='<img class="d-block w-100" width="158" height="90" src="'+url+'" alt="First slide">';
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
                            { 
                                "render": function (data, type, JsonResultRow, meta)
                                {
                                    /*return '<div class="box box-solid">'+
                                                '<div class="box-header with-border">'+
                                                '<i class="fa fa-barcode"></i>'+
                                                '<h3 class="box-title">Código:'+JsonResultRow.codigo+'</h3>'+
                                                '</div>'+
                                                '<div class="box-body">'+
                                                '<ul>'+
                                                    '<li><b>Nombre:</b> '+JsonResultRow.nombre+'</li>'+
                                                    '<li><b>Bodega:</b> '+JsonResultRow.bodega+'</li>'+
                                                    '<li><b>Stock:</b> '+parseInt(JsonResultRow.stock)+'</li>'+      
                                                    '<li><b>Cantidad Ingresar:</b> '+parseInt(JsonResultRow.cantidad)+'</li>'+    
                                                    '<li><b>Total stock:</b> '+(parseInt(JsonResultRow.stock) + parseInt(JsonResultRow.cantidad))+'</li>'+                                                  
                                                '</ul>'+
                                                '</div>'+
                                            '</div>';*/
                                    return '<div class="box box-solid">'+
                                                '<div class="box-header with-border text-center">'+
                                                '<i class="fa fa-barcode"></i>'+
                                                '<h3 class="box-title"><b>'+JsonResultRow.codigo+'</b></h3>'+
                                                '</div>'+                                                
                                            '</div>';
                                }
                            },                           
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    $(function(E){
                                        $('#quantity_'+JsonResultRow.id).mask("###", {reverse: true, placeholder: "0"});
                                        $('#quantity_'+JsonResultRow.id).on('blur', function(e){
                                            var valor = $(this).val();
                                            var bodega_id = $('#bodega').val();
                                            var producto_id = $('#quantity_'+JsonResultRow.id).data('producto');                                                 

                                            if((!isNaN(valor)) || (valor=='') )
                                            {
                                                if(valor == '')
                                                {
                                                    $(this).val(1);
                                                    valor = $(this).val();
                                                }else
                                                {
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
                                                        url: 'backend/compra/updateCant/',
                                                        contentType: false,
                                                        success: function (data) {
                                                            var html = '';
                                                            if (data.error) 
                                                            {
                                                                dialog_js('fa fa-info-circle', 'red', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                               // $('#quantity_'+JsonResultRow.id).val(parseInt(JsonResultRow.stock - 1));
                                                            }else
                                                            {
                                                                $('#quantity_'+JsonResultRow.id).val(valor);
                                                                oTable = $('#table_compra_temp').dataTable();
                                                                oTable.fnDraw();
                                                                oTable_r = $('#table_resumen').dataTable();
                                                                oTable_r.fnDraw();                                                                
                                                            }
                                                        },
                                                        error: function (xhr, status, error) {
                                                            alert(xhr.responseText);
                                                        }
                                                });
                                            }
                                        });
                                    });
                                    return '<div class="col-lg-12">'+
                                            '<div class="input-group">'+
                                                        '<span class="input-group-btn">'+
                                                            '<button type="button"  class="quantity-left-minus btn btn-danger btn-number" onClick="resta('+JsonResultRow.id+');"  data-type="minus" data-field="">'+
                                                            '<span class="glyphicon glyphicon-minus"></span>'+
                                                            '</button>'+
                                                        '</span>'+
                                                        '<input type="text" data-producto="'+JsonResultRow.producto_id+'" id="quantity_'+JsonResultRow.id+'" onKeyPress="return soloNumeros(event);" name="quantity" class="input_quantity form-control input-number text-center" value="'+JsonResultRow.cantidad+'" min="1" max="100">'+
                                                        '<span class="input-group-btn">'+
                                                            '<button type="button"  class="quantity-right-plus btn btn-primary btn-number" onClick="suma('+JsonResultRow.id+');" data-type="plus" data-field="">'+
                                                                '<span class="glyphicon glyphicon-plus"></span>'+
                                                            '</button>'+
                                                        '</span>'+
                                                   ' </div>'+
                                            '</div>'+
                                            '<ol>'+
                                               /// '<li>Diponible: '+(parseInt(JsonResultRow.stock) - parseInt(JsonResultRow.cantidad))+'</li>'+
                                                //'<li>Bodega: '+JsonResultRow.bodega+'</li> '+                                           
                                            '</ol>';
                                }
                            },
                            { 
                                "render": function (data, type, JsonResultRow, meta) 
                                {
                                    $(function (e) {
                                        $('#precio_'+JsonResultRow.id).mask("#.##0,00", {reverse: true, placeholder: "$"});
                                        $('#precio_'+JsonResultRow.id).on('click', function(){
                                            //alert($(this).val());
                                            $(this).attr('data-valor', $(this).val()); 
                                        });
                                        $('#precio_'+JsonResultRow.id).on('blur', function(){
                                            var id = parseInt($(this).data("id"));
                                            var valor2 = $(this).data("valor");
                                            var valor = $(this).val();
                                           
                                            if((valor2 != valor) && (valor != '') )
                                            {     
                                                //$('#precio_'+id).attr('data-valor', valor);                                       
                                                $.ajax({
                                                    type: "GET",
                                                    data:{id:id, valor:valor},
                                                    url: 'backend/compra/updatePrecio/',
                                                    contentType: false,
                                                    success: function (data) {
                                                        var html = '';
                                                        if (data.error) 
                                                        {
                                                            dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                        }else
                                                        {   
                                                            notify_progress('fa fa-info-circle', 'success', 'Actualizando precio.', '...', 50, 300);
                                                            oTable = $('#table_compra_temp').dataTable();
                                                            oTable.fnDraw(); 
                                                            oTable_r = $('#table_resumen').dataTable();
                                                            oTable_r.fnDraw();                                                           
                                                        }
                                                    },
                                                    error: function (xhr, status, error) {
                                                        alert(xhr.responseText);
                                                    }
                                                });   
                                            }                                        
                                        });
                                    });
                                    return '<div class="input-group"><input class="form-control precio" data-valor="" data-id="'+JsonResultRow.id+'" id="precio_'+JsonResultRow.id+'" name="precio" type="text" value="'+JsonResultRow.precio+'" placeholder="$ "></div>';
                                }
                            },
                            { 
                                "render": function (data, type, JsonResultRow, meta) 
                                {
                                    $(function (e) {
                                        $('#descuento_'+JsonResultRow.id).mask("###", {reverse: true, placeholder: "%"});
                                        $('#descuento_'+JsonResultRow.id).on('click', function(){
                                            $(this).attr('data-valor', $(this).val()); 
                                        });
                                        $('#descuento_'+JsonResultRow.id).on('blur', function(e){
                                            cargarDescuento('#descuento_'+JsonResultRow.id);
                                        });
                                        
                                        $('#descuento_'+JsonResultRow.id).keypress(function(e) 
                                        {
                                            if(e.which == 13) 
                                            {
                                                e.preventDefault();
                                                //cargarDescuento('#descuento_'+JsonResultRow.id);
                                            }
                                        });

                                        function cargarDescuento(id_this)
                                        {
                                            var id = parseInt($(id_this).data("id"));
                                            var valor2 = $(id_this).data("valor");
                                            var valor = $(id_this).val();
                                           
                                            if((valor2 != valor) && (valor != '') && (parseInt(valor)>=0))
                                            {     
                                                //$('#precio_'+id).attr('data-valor', valor);                                       
                                                $.ajax({
                                                    type: "GET",
                                                    data:{id:id, valor:valor},
                                                    url: 'backend/compra/updateDescuento/',
                                                    contentType: false,
                                                    success: function (data) {
                                                        var html = '';
                                                        if (data.error) 
                                                        {
                                                            dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                        }else
                                                        {                                                         
                                                            notify_progress('fa fa-info-circle', 'success', 'Actualizando descuento.', '...', 50, 300);
                                                            oTable = $('#table_compra_temp').dataTable();
                                                            oTable.fnDraw();
                                                            oTable_r = $('#table_resumen').dataTable();
                                                            oTable_r.fnDraw();
                                                        }
                                                    },
                                                    error: function (xhr, status, error) {
                                                        alert(xhr.responseText);
                                                    }
                                                });   
                                            }                                        
                                        };
                                    });
                                    return '<div class="input-group"><input class="form-control descuento" id="descuento_'+JsonResultRow.id+'"  data-valor="" data-id="'+JsonResultRow.id+'"  name="descuento" type="text" value="'+JsonResultRow.descuento+'" placeholder="% "></div>';
                                }
                            },
                            { 
                                "render": function (data, type, JsonResultRow, meta) {
                                    $(function(e){                                        
                                        $('#impuesto_'+JsonResultRow.id).select2({
                                            placeholder: '',
                                            width: '100%',
                                            allowClear: false,
                                            ajax: {
                                                url: '/backend/impuesto/select2',
                                                dataType: 'json',
                                                data: function(params) {   
                                                                                                 
                                                    var query = {
                                                        search: params.term,
                                                        page: params.page || 1
                                                    }                                                 
                                                    return query;
                                                },                                        
                                                cache: true
                                            }
                                        });

                                        $('#impuesto_'+JsonResultRow.id).on('change', function(){
                                            var valor = $(this).val();
                                            var id = parseInt($(this).data("id"));
                                            if(valor != '')
                                            {
                                                $.ajax({
                                                    type: "GET",
                                                    data:{id:id, valor:valor},
                                                    url: 'backend/compra/updateImpuesto/',
                                                    contentType: false,
                                                    success: function (data) {
                                                        var html = '';
                                                        if (data.error) 
                                                        {
                                                            dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                        }else
                                                        {                                                         
                                                            notify_progress('fa fa-info-circle', 'success', 'Actualizando impuesto por item.', '...', 50, 300);
                                                            oTable = $('#table_compra_temp').dataTable();
                                                            oTable.fnDraw();
                                                            oTable_r = $('#table_resumen').dataTable();
                                                            oTable_r.fnDraw();
                                                        }
                                                    },
                                                    error: function (xhr, status, error) {
                                                        alert(xhr.responseText);
                                                    }
                                                });
                                            }
                                        });
                                       // $('#impuesto_'+JsonResultRow.id).find(':selected').data(JsonResultRow.impuesto_id);
                                    });

                                    return '<div id="div_impuesto_'+JsonResultRow.id+'" class="input-group  has-feedback">'+                                                
                                                '<select id="impuesto_'+JsonResultRow.id+'" data-id="'+JsonResultRow.id+'" title="Por favor, seleccionar un tipo de impuesto, Gracias." class="form-control impuesto" name="impuesto">'+  
                                                    '<option value="'+JsonResultRow.impuesto_id+'">'+JsonResultRow.text+'</option>'+
                                                '</select>'+  
                                                '<span class="input-group-addon">'+  
                                                    '<a href="#" class="impuesto" onClick="newImpuesto('+JsonResultRow.id+');" id="btn_add_impuesto_'+JsonResultRow.id+'" title="crear impuesto.">'+  
                                                        '<i class="fa fa-plus"></i>'+  
                                                    '</a>'+  
                                                '</span>'+  
                                           '</div>'; 
                                }
                            },
                            {                                
                                "render": function (data, type, JsonResultRow, meta) {
                                    $(function(e){
                                        $(".total").mask("#.##0,00", {reverse: true, placeholder: "$"});
                                    });
                                    return '<div class="input-group"><input readonly class="form-control total" data-valor="" data-id="'+JsonResultRow.id+'" id="total_'+JsonResultRow.id+'" name="total" type="text" value="'+JsonResultRow.total+'" placeholder="$ "></div>';
                                }
                            },                   
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    $(function (e) {                                        
                                        $('#detalle_'+JsonResultRow.id).on('click', function(){
                                            $(this).attr('data-valor', $(this).val()); 
                                        });
                                        $('#detalle_'+JsonResultRow.id).on('blur', function(){
                                            var id = parseInt($(this).data("id"));
                                            var valor2 = $(this).data("valor");
                                            var valor = $(this).val();
                                           
                                            if((valor2 != valor) && (valor != ''))
                                            {     
                                                //$('#precio_'+id).attr('data-valor', valor);                                       
                                                $.ajax({
                                                    type: "GET",
                                                    data:{id:id, valor:valor},
                                                    url: 'backend/compra/updateDetalle/',
                                                    contentType: false,
                                                    success: function (data) {
                                                        var html = '';
                                                        if (data.error) 
                                                        {
                                                            dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                                                        }else
                                                        {                                                         
                                                            notify_progress('fa fa-info-circle', 'success', 'Actualizando nota de venta por item.', '...', 50, 300);
                                                        }
                                                    },
                                                    error: function (xhr, status, error) {
                                                        alert(xhr.responseText);
                                                    }
                                                });   
                                            }                                        
                                        });
                                    });
                                    return '<textarea class="form-control detalle" cols="18" rows="2" style="resize: none;"  data-valor="" id="detalle_'+JsonResultRow.id+'" data-id="'+JsonResultRow.id+'" name="descripcion" placeholder="Ingresar detalles">'+JsonResultRow.descripcion+'</textarea>';
                                }
                            },
                            {
                                "render": function (data, type, JsonResultRow, meta) {
                                    return '<a href="#" OnClick="eliminar('+JsonResultRow.id+');" class=" eliminar btn btn-danger" ><i class="fa fa-trash"></i></a>';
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
    
            $("#table_compra_temp").css("width","100%");
            //para colocar el autoincremento
            /*t.on( 'order.dt search.dt', function () {
                t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                } );
            } ).draw(); */    
    
            function eliminar(id)
            {
                var id = parseInt(id); 
                destroyDatatable2(id, 'table_compra_temp', 'table_resumen', '/backend/compra/destroyTemp', 'fa fa-trash', 'fa fa-trash', 'fa fa-info-circle', '{{trans("notify.title")}}', null, '{{trans("notify.title3")}}', '{{trans("notify.text")}}', '{{trans("notify.text2")}}', '{{trans("notify.text3")}}');                    
            }
    
            var dataTable = $('#table_compra_temp').dataTable();
            $("#search_").keyup(function() {
                dataTable.fnFilter(this.value);
            });
    
       //contador
       function suma(id)
       {
            var valor = $('#quantity_'+id).val();
            var quantity = parseInt(valor);
            var producto_id = $('#quantity_'+id).data('producto');
            var bodega_id = $('#c_bodega').val();
            var total = quantity + 1;
            
            $.ajax({
                type: "GET",
                data:{cantidad:total, id:id, producto_id:producto_id, bodega_id:bodega_id},
                url: 'backend/compra/updateCant/',
                contentType: false,
                success: function (data) {
                    var html = '';
                    if (data.error) 
                    {
                        dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>'+data.message+'.</h4>')
                    }else
                    {
                        $('#quantity_'+id).val(total);
                        oTable = $('#table_compra_temp').dataTable();
                        oTable.fnDraw();
                        oTable_r = $('#table_resumen').dataTable();
                        oTable_r.fnDraw();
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
            var bodega_id = $('#c_bodega').val();
            if((quantity > 0) && (quantity!=0)) {
                var resta = quantity - 1;
                if(resta > 0)
                {
                    $('#quantity_'+id).val(resta);
                    $.ajax({
                        type: "GET",
                        data:{cantidad:resta, id:id,  producto_id:producto_id, bodega_id:bodega_id},
                        url: 'backend/compra/updateCant/',
                        contentType: false,
                        success: function (data) {
                            var html = '';
                            oTable = $('#table_compra_temp').dataTable();
                            oTable.fnDraw();
                            oTable_r = $('#table_resumen').dataTable();
                            oTable_r.fnDraw();
                        },
                        error: function (xhr, status, error) {
                            alert(xhr.responseText);
                        }
                    });
                }
            }   
       }

       function newImpuesto(id)
       {
            $.ajax(
                {
                    type: "GET",
                    url: 'backend/impuesto/newForm/',
                    contentType: false,
                    success: function (data) {
                        $('#content_new_impuesto').html(data);                            
                        $('#new_impuesto').modal({ backdrop: 'static', keyboard: false, show: true });
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
            });
       }
    </script>
    <style type="text/css">
        .dataTables_filter {
            /*display: none;*/
        }
    </style>