<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.producto.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
            {{ csrf_field() }}
            {!! Form::hidden('id', $data->id) !!}
                <div class="row"> 
                    <div class="col-md-8">
                        {!! Html::box('Información del producto', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('nombre_','nombre', 'Nombre:', 'fa fa-user', 'Ingresar nombre del producto', 'Por favor ingresar el nombre del producto nuevo, gracias.', 1, $errors, array(4,12)) !!}           
                                </div>
                                
                            </div>

                            <div class="row">
                                <div class="col-md-12">  
                                    {!! Form::text_('codigo_','codigo', 'Código:', 'fa fa-user', 'Ingresar código del producto', 'Por favor ingresar el código del producto nuevo, gracias.', 1, $errors, array(4,12)) !!} 
                                </div>
                            </div>
                
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::select2_('categoria_id_', 'categoria_id', 'Categoria:', 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'),  $categorias, null, 1, $errors, array(2,12), false ) !!}                    
                                </div>
                                <div class="col-md-6">
                                    {!! Form::select2_('subcategoria_id_', 'subcategoria_id', 'Subcategoria:', 'fa fa-long-arrow-right 2X', 'seleccionar subcategoria', 'Por favor selecciona la subcategoria de productos, gracias.', $subcategorias, null, 1, $errors, array(2,12), false ) !!}            
                                </div>  
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::select2_('marca_id_', 'marca_id', 'Marca:', 'fa fa-long-arrow-right 2X', 'seleccionar una marca', 'Selecciona la marca del producto a registrar.',  $marcas, null, 1, $errors, array(2,12), false ) !!}                    
                                </div>
                                <div class="col-md-6">
                                    {!! Form::select2_('modelo_id_', 'modelo_id', 'Modelo:', 'fa fa-long-arrow-right 2X', 'seleccionar el modelo', 'Por favor seleccione el modelo de productos, gracias.', $modelos, null, 0, $errors, array(2,12), false ) !!}            
                                </div>  
                            </div>

                            
                        {!! Html::box_end() !!}
                    </div> 
                    <div class="col-md-4">
                        {!! Html::box('Fotos del producto', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Html::carousel('lista_evidencia', $data, true, 210, 200) !!}
                                    {!! Form::filePlus_('image_-0','image_[]', 'Foto:', 'fa fa-photo', trans('form.company'), trans('form.title_image_n'), 1, $errors, array(4,12,4)) !!}
                                </div>
                            </div>
                        {!! Html::box_end() !!}
                    </div>
                </div>

                <div class="row">                   
                    <div class="col-md-12">
                        {!! Html::box('Precio del producto', 'fa fa-th-large', 'success') !!}
                            <div class="col-md-4">
                                {!! Form::mask_('precio_','precio', 'Precio venta:', 'fa fa-usd', '$ precio del producto', 'por favor ingrese el precio del producto.', 1, $errors, array(4,12), '#.##0,00') !!}
                            </div>
                            <div class="col-md-4">
                                {!! Form::mask_('preciocompra_','preciocompra', 'Precio proveedor:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el precio de compra del producto sin impuesto, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                            </div>
                            <div class="col-md-4">  
                                {!! Form::mask_('descuento_','descuento', 'Descuento:', 'fa fa-percent', '0 %', 'Por favor ingresar % de descuento para el producto nuevo, gracias.', null, $errors, array(4,12), '#.##') !!}
                            </div>
                        {!! Html::box_end() !!}
                    </div>                    
                </div>

                <div class="row">
                    <div class="col-md-12">
                        {!! Html::box('Detalles del producto', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::colorpicker_('color_','color', 'Color:', 'fa fa-usd', 'Selecciona color', 'Por favor, selecciona  el color del producto del producto nuevo, gracias.', 0, $errors, array(4,12)) !!}           
                                
                                    </div>
                                
                                <div class="col-md-6">
                                    {!! Form::select_('size_id_', 'size_id', 'Tamaño:', 'fa fa-long-arrow-right 2X', 'seleccionar tamaño', 'Por favor selecciona el tamaño del producto, gracias.', $sizes, null, 0, $errors, array(2,12) ) !!}            
                                </div> 

                            </div> 
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::textArea_ck('descripcion_','descripcion', 'Descripción del producto:', 'fa fa-map-o',  trans('form.placeholder_entradilla'), trans('form.title_entradilla'), 1, $errors, array(2,12,6)) !!}    
                                </div>
                            </div>
                        {!! Html::box_end() !!}

                    </div>
                    <div class="col-md-12">
                        {!! Html::box('Unidades de medida del producto', 'fa fa-th-large', 'success') !!}
                    
                            <div class="row">
                                <div class="col-md-4">
                                    {!! Form::select_('magnitude_id_', 'magnitude_id', 'Magnitud:', 'fa fa-long-arrow-right 2X', 'Seleccionar magnitud', 'Por favor selecciona una magnitud para el producto, gracias.',  $magnitudes, null, 0, $errors, array(2,12) ) !!}                    
                                </div>
                            
                                <div class="col-md-4">
                                    {!! Form::select_('unidade_id_', 'unidade_id', 'Unidad de Medida:', 'fa fa-long-arrow-right 2X', 'Seleccionar unidad', 'Por favor selecciona una unidad de medida  para el producto, gracias.',  [], null, 0, $errors, array(2,12) ) !!}                    
                                </div>
                          
                                <div class="col-md-4">
                                    {!! Form::text_('valor_','valor', 'Valor de medida:', 'fa fa-usd', 'Ingresar valor de unidad de medida', 'Por favor ingresar el valor de la uidad de medida del producto nuevo, gracias.', null, $errors, array(4,12)) !!}           
                                </div>
                            </div>
                        {!! Html::box_end() !!}
                        
                        {{--
                        {!! Html::box('Stock producto', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::mask_('cantminima','cantminima', 'Cantidad minima:', 'fa fa-list', 'Ingresar cantidad minima', 'Por favor ingresar la cantidad minima del producto nuevo, gracias.', 1, $errors, array(4,12), '#') !!}         
                                </div>
                                <div class="col-md-6">  
                                    {!! Form::mask_('cantidad','cantidad', 'Cantidad:', 'fa fa-list', 'cantidad en stock', 'Por favor ingresar cantidad de producto en stock, gracias.', 1, $errors, array(4,12), '#') !!} 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::select_('bodega_id', 'bodega_id', 'Bodega:', 'fa fa-long-arrow-right 2X', 'Seleccionar bodega', 'Por favor selecciona una bodega para el producto, gracias.',  $bodegas, null, null, $errors, array(2,12) ) !!}                    
                                </div>
                            </div>
                        {!! Html::box_end() !!}
                        --}}
                    </div>
                </div>
           <div class="row">
                <div class="col-md-12" style="padding-left: 2%">
                    {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_edit', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}  
                </div>
            </div> 
        {!! Form::close() !!}
    </div>
</div>
{!! Html::modal('modal_img', 'fa fa-picture-o', 'Imagen', null, 80) !!}
<script type="text/javascript">
    $(document).ready(function(){
        $('#edit_form').submit(function(e){
            e.preventDefault();
            //document.getElementById('descripcion_').value = CKEDITOR.instances.descripcion_.getData();
            send_form_file_table('edit_form', 'POST', '/backend/producto/update', 'table_data');
        });

        function load_categorias(categoria_id)
        {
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
                            $("#subcategoria_id_").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#subcategoria_id_").html(html);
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
        }
        //var categoria_id = $('#categoria_id_').val();
        //load_categorias(categoria_id);

        $('#categoria_id_').on('change', function(){
            var categoria_id = $(this).val();
            load_categorias(categoria_id);
        });

        $('#marca_id_').on('change', function(){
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
                            $("#modelo_id_").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#modelo_id_").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#modelo_id_").html(html);
            }
        });

        $('#magnitude_id_').on('change', function(){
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
                            $("#unidade_id_").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#unidade_id_").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                html += '<option value="">No hay resultados ....</option>';
                            $("#unidade_id_").html(html);
            }
        });
    });
</script>