{!! Form::open(['url' => '/backend/producto/store', 'id' => 'new_form_producto', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => true]) !!}
    {{ csrf_field() }}
        <div class="row"> 
            <div class="col-md-8">
                {!! Html::box('Información del producto', 'fa fa-th-large', 'success') !!}
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::text_('item_nombre','nombre', 'Nombre:', 'fa fa-user', 'Ingresar nombre del producto', 'Por favor ingresar el nombre del producto nuevo, gracias.', 1, $errors, array(4,12)) !!}           
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-12">  
                            {!! Form::text_('item_codigo','codigo', 'Código:', 'fa fa-user', 'Ingresar código del producto', 'Por favor ingresar el código del producto nuevo, gracias.', 1, $errors, array(4,12)) !!} 
                        </div>
                    </div>
        
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::select2_('categoria_id', 'categoria_id', 'Categoria:', 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'),  [], null, 1, $errors, array(2,12), false, true ) !!}                    
                        </div>
                        <div class="col-md-6">
                            {!! Form::select2_('subcategoria_id', 'subcategoria_id', 'Subcategoria:', 'fa fa-long-arrow-right 2X', 'seleccionar subcategoria', 'Por favor selecciona la subcategoria de productos, gracias.', [], null, 1, $errors, array(2,12), false ) !!}            
                        </div>  
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::select2_('marca_id', 'marca_id', 'Marca:', 'fa fa-long-arrow-right 2X', 'seleccionar una marca', 'Selecciona la marca del producto a registrar.', [], null, 1, $errors, array(2,12), false, true ) !!}                    
                        </div>
                        <div class="col-md-6">
                            {!! Form::select2_('modelo_id', 'modelo_id', 'Modelo:', 'fa fa-long-arrow-right 2X', 'seleccionar el modelo', 'Por favor seleccione el modelo de productos, gracias.', [], null, 0, $errors, array(2,12), false ) !!}            
                        </div>
                    </div>
                    
                   
                {!! Html::box_end() !!}
            </div> 
            <div class="col-md-4">
                {!! Html::box('Imagenes del producto', 'fa fa-th-large', 'success') !!}
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::filePlus_('image-0','image[]', 'Foto:', 'fa fa-photo', trans('form.company'), trans('form.title_image_n'), 1, $errors, array(4,12,4)) !!}
                        </div>
                    </div>
                    <br/>
                    
                {!! Html::box_end() !!}
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                {!! Html::box('Stock producto', 'fa fa-th-large', 'success') !!}
                        <div class="row">                            
                            <div class="col-md-4">
                                {!! Form::mask_('item_preciocompra','preciocompra', 'Precio proveedor:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el precio de compra del producto sin impuesto, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                            </div>
                            <div class="col-md-4">
                                {!! Form::mask_('item_precio','precio', 'Precio Venta:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el precio de venta del producto sin impuesto, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                            </div>
                            <div class="col-md-4">  
                                {!! Form::mask_('item_descuento','descuento', 'Descuento:', 'fa fa-percent', '0 %', 'Por favor ingresar % de descuento para el producto nuevo, gracias.', null, $errors, array(4,12), '#.##') !!}
                            </div>
                        </div>

                        
                        <div class="row">                            
                            <div class="col-md-12">
                                {!! Form::select_('bodega_id', 'bodega_id', 'Bodega:', 'fa fa-long-arrow-right 2X', 'Seleccionar bodega', 'Por favor selecciona una bodega para el producto, gracias.',  $bodegas, null, null, $errors, array(2,12) ) !!}                    
                            </div>
                        </div>
                        <div style="display:none;" class="row stock">
                            <div class="col-md-4">
                                {!! Form::mask_('item_cantminima','cantminima', 'Cantidad minima:', 'fa fa-list', 'Ingresar cantidad minima', 'Por favor ingresar la cantidad minima del producto nuevo, gracias.', 1, $errors, array(4,12), '#') !!}         
                            </div>
                            <div class="col-md-4">  
                                {!! Form::mask_('item_cantmax','cantmax', 'Cantidad maxima:', 'fa fa-list', 'cantidad en stock', 'Por favor ingresar cantidad de producto en stock, gracias.', 1, $errors, array(4,12), '#') !!} 
                            </div>
                            <div class="col-md-4">  
                                {!! Form::mask_('item_cantidad','cantidad', 'Cantidad en stock:', 'fa fa-list', 'cantidad en stock', 'Por favor ingresar cantidad de producto en stock, gracias.', 1, $errors, array(4,12), '#') !!} 
                            </div>
                        </div>
                        <div style="display:none;" class="row stock">
                            <div class="col-md-12">
                                {!! Form::textArea_('item_descripcion_stock','descripcion_stock', 'Detalles de entrada:', 'fa fa-map-o', 'Ingresar detalles', trans('form.title_text_company'), 1, $errors, array(4,12,6)) !!}
                            </div>
                        </div>
                        
                {!! Html::box_end() !!}
                {!! Html::box('Detalles del producto', 'fa fa-th-large', 'success') !!}               
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::colorpicker_('item_color','color', 'Color:', 'fa fa-usd', 'Selecciona color', 'Por favor, selecciona  el color del producto del producto nuevo, gracias.', 0, $errors, array(4,12)) !!}           
                        
                             </div>
                         
                        <div class="col-md-6">
                            {!! Form::select_('item_size_id', 'size_id', 'Tamaño:', 'fa fa-long-arrow-right 2X', 'seleccionar tamaño', 'Por favor selecciona el tamaño del producto, gracias.', $sizes, null, 0, $errors, array(2,12) ) !!}            
                        </div> 

                    </div> 

                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::textArea_ck('item_descripcion','descripcion', 'Descripción del producto:', 'fa fa-map-o',  trans('form.placeholder_entradilla'), trans('form.title_entradilla'), 1, $errors, array(2,12,6)) !!}    
                        </div>
                    </div>
                    
                {!! Html::box_end() !!}

                {!! Html::box('Unidad de medida de producto', 'fa fa-th-large', 'success') !!}
                    <div class="row">
                        <div class="col-md-4">
                            {!! Form::select_('magnitude_id', 'magnitude_id', 'Magnitud:', 'fa fa-long-arrow-right 2X', 'Seleccionar magnitud', 'Por favor selecciona una magnitud para el producto, gracias.',  $magnitudes, null, 0, $errors, array(2,12) ) !!}                    
                        </div>
                        <div class="col-md-4">
                            {!! Form::select_('unidade_id', 'unidade_id', 'Unidad de Medida:', 'fa fa-long-arrow-right 2X', 'Seleccionar unidad', 'Por favor selecciona una unidad de medida  para el producto, gracias.',  [], null, 0, $errors, array(2,12) ) !!}                    
                        </div>
                        <div class="col-md-4">
                            {!! Form::text_('item_valor','valor', 'Valor de medida:', 'fa fa-usd', 'Ingresar valor de unidad de medida', 'Por favor ingresar el valor de la uidad de medida del producto nuevo, gracias.', null, $errors, array(4,12)) !!}           
                        </div>
                        
                    </div>
                    
                {!! Html::box_end() !!}
            </div>
        </div>

        <div class="row">
            <div class="col-md-12" style="padding-left: 1%">
               {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
            </div>
        </div> 
{!! Form::close() !!}
{!! Html::modal('p_new_modal', 'fa fa-plus', 'Registrar nueva categoria', null, 60) !!}
{!! Html::modal('m_new_modal', 'fa fa-plus', 'Registrar nueva marca', null, 60) !!}

@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $('#new_form_producto').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('new_form_producto', 'POST', '/backend/producto/store', 'item_new_modal', null);
        });
    </script>
@else
    <script type="text/javascript">
        $('#new_form_producto').submit(function(e){
            e.preventDefault();            
            send_form_rute_file('new_form_producto', 'POST', '/backend/producto/store');
        });
    </script>
@endif

<script type="text/javascript">
    $(document).ready(function(){       
        $('#btn_add_categoria_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/categoria/newForm',
                contentType: false,
                success: function (data) {
                    $('#content_p_new_modal').html(data);                            
                    $('#p_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        });

        $('#btn_add_marca_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/marca/newFormModal',
                contentType: false,
                success: function (data) {
                    $('#content_m_new_modal').html(data);                            
                    $('#m_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
           
        });


        $('#categoria_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/categoria/select2',
                dataType: 'json',
                data: function(params) {
                    var modulo_id = 2;//producto o stock
                    return {
                        modulo_id: modulo_id,
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });

        $('#marca_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/marca/select2',
                dataType: 'json',
                data: function(params) {
                    var modulo_id = 2;//producto o stock
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });
        
        $('#categoria_id').on('change', function(){
            var categoria_id = $(this).val();
            if(categoria_id > 0)
            {
                $.ajax({
                    type: "GET",
                    url: 'backend/subcategoria/get_shows/'+categoria_id,
                    contentType: false,
                    success: function (data) {
                        var html = '';
                        if (data.dato != null ) 
                        {
                            html += '<option value="">Seleccionar aqui ....</option>';
                            $.each(data, function(i,v)
                            {
                                data2 = eval('(' + data[i] + ')');
                                $.each(data2, function(j,n)
                                {
                                    num = parseInt(j);
                                    html += '<option value="'+num+'">'+data2[j]+'</option>';
                                });
                            });
                            $("#subcategoria_id").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#subcategoria_id").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#subcategoria_id ").html(html);
            }
        });

        /*$('#categoria_id').on('change', function()
        {
            var categoria_id = $(this).val();
            alert(categoria_id);
            if(categoria_id > 0)
            {
                $.ajax({
                    type: "GET",
                    var html = '';
                        if (data.dato != null ) 
                        {
                            html += '<option value="">Seleccionar aqui ....</option>';
                            $.each(data, function(i,v)
                            {
                                data2 = eval('(' + data[i] + ')');
                                $.each(data2, function(j,n)
                                {
                                    num = parseInt(j);
                                    html += '<option value="'+num+'">'+data2[j]+'</option>';
                                });
                            });
                            $("#subcategoria_id").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#subcategoria_id").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#subcategoria_id ").html(html);
            }
        });*/

        $('#marca_id').on('change', function(){
            var data_id = $(this).val();
            if(data_id > 0)
            {
                $.ajax({
                    type: "GET",
                    url: 'backend/modelo/select_shows/'+data_id,
                    contentType: false,
                    success: function (data) {
                        var html = '';
                        if (data.dato != null ) 
                        {
                            html += '<option value="">Seleccionar aqui ....</option>';
                            $.each(data, function(i,v)
                            {
                                data2 = eval('(' + data[i] + ')');
                                $.each(data2, function(j,n)
                                {
                                    num = parseInt(j);
                                    html += '<option value="'+num+'">'+data2[j]+'</option>';
                                });
                            });
                            $("#modelo_id").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#modelo_id").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#modelo_id").html(html);
            }
        });

        $('#magnitude_id').on('change', function(){
            var data_id = $(this).val();
            if(data_id > 0)
            {
                $.ajax({
                    type: "GET",
                    url: 'backend/unidade/select_shows/'+data_id,
                    contentType: false,
                    success: function (data) {
                        var html = '';
                        if (data.dato != null ) 
                        {
                            html += '<option value="">Seleccionar aqui ....</option>';
                            $.each(data, function(i,v)
                            {
                                data2 = eval('(' + data[i] + ')');
                                $.each(data2, function(j,n)
                                {
                                    num = parseInt(j);
                                    html += '<option value="'+num+'">'+data2[j]+'</option>';
                                });
                            });
                            $("#unidade_id").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#unidade_id").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#unidade_id").html(html);
            }
        });

        $('#bodega_id').on('change', function(){
            if($(this).val()>0){
                $('.stock').show(500);
            }else{
                $('.stock').hide(500);
            }
        });
    });
</script>