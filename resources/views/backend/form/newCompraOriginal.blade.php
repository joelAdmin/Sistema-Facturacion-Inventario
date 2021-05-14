{!! Form::open(['url' => '/backend/compra/factura/store', 'id' => 'new_compra', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
    {{ csrf_field() }} 
    {!! Form::hidden('semilla', $semilla) !!}         
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            {!! Form::textBtn_('c_codigo','codigo', 'Nº de factura:', 'fa fa-list', '000', 'Número de factura.', 0, $errors, array(4,12), 'fa fa-cogs', null) !!}
                                        </div> 
                                        <div class="col-md-6">
                                            {!! Form::select_('c_bodega', 'bodega', 'Bodega:', 'fa fa-cube 2X', 'Seleccionar bodega', 'Por favor, seleccionar medio de pago, Gracias.',  $bodegas, 1, 1, $errors, array(2,12), false) !!} 
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-8">
                                           {{-- {!! Form::select2_('cliente_id', 'cliente_id', 'Cliente:', 'fa fa-search 2X', 'Buscar cliente', 'Por favor, seleccionar un cliente.',  [], null, 1, $errors, array(2,12), false) !!}  --}}
                                            {!! Form::select2LG_('c_proveedore_id', 'proveedore_id', 'Seleccionar un proveedor:', 'fa fa-user 2X', 'realizar busqueda aqui ...', 'Por favor, seleccionar un cliente, gracias.', [], null, 1, $errors, array(2,12), false, true ) !!}       
                                        </div>
                                        <!--<div class="col-md-4">
                                            <br/><a href="#" id="add_cliente" class="btn btn-primary"> <i class="fa fa-plus"></i> Nuevo cliente</a>
                                        </div>-->
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            {!! Form::select_('c_medio', 'medio', 'Medio de pago:', 'fa fa-credit-card 2X', 'Seleccionar medio de pago', 'Por favor, seleccionar medio de pago, Gracias.',  $tipopagos, 1, 1, $errors, array(2,12), false ) !!} 
                                            <div class="col-xs-6">                                               
                                                <img src="{{asset('plantilla/AdminLTE-2.4.10/dist/img/credit/visa.png')}}" alt="Visa">
                                                <img src="{{asset('plantilla/AdminLTE-2.4.10/dist/img/credit/mastercard.png')}}" alt="Mastercard">
                                                <img src="{{asset('plantilla/AdminLTE-2.4.10/dist/img/credit/american-express.png')}}" alt="American Express">
                                                <img src="{{asset('plantilla/AdminLTE-2.4.10/dist/img/credit/paypal2.png')}}" alt="Paypal">                                      
                                                <!--<p class="text-muted well well-sm no-shadow" style="margin-top: 10px;">
                                                  Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles, weebly ning heekya handango imeem plugg
                                                  dopplr jibjab, movity jajah plickers sifteo edmodo ifttt zimbra.
                                                </p>-->
                                            </div><br/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    {!! Form::textArea_('c_descripcion','descripcion', 'Nota de factura:', 'fa fa-comment-o', 'Ingresar nota de factura', trans('form.title_text_company'), 0, $errors, array(6,12,6)) !!}                                   
                                </div>
                                <div class="col-md-12">
                                    {!! Form::select_('activeSearch', 'activeSearch', 'Buscar por:', 'fa fa-credit-card 2X', 'Seleccionar tipo de busqueda', 'Por favor, seleccionar tipo de busqueda, Gracias.',  array('Busqueda inventario', 'Busqueda codigo'), 0, 1, $errors, array(2,12), false ) !!} 
                                </div>
                            </div>
                            <br/><br/><br/><br/>
                            <div class="row">
                                <div id="divBuscar" class="col-md-12">                                    
                                    {!! Form::buscardorVentas_('c_buscar', 'buscar', null, 'fa fa-search 2X', 'realizar busqueda aqui ...', 'Por favor seleccione la bodega destino, gracias.', [], null, 1, $errors, array(2,12), false, true ) !!}
                                </div>
                                <div id="divBuscarCodigo" class="col-md-12" style="display: none;">
                                    <div class="col-md-12">   
                                        <div class="input-group input-group-lg">
                                            <div class="input-group-btn">
                                              <button type="button" class="btn btn-success"><i class="fa fa-barcode"></i> Código</button>
                                            </div>                                                                                
                                            <input type="text" class="form-control" id="c_search_barra" placeholder="Buscar por codigo de barra">                              
                                        </div>      
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                                    
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::date_('c_fecha','fecha', 'Fecha de factura', 'fa fa-calendar', 'dia/mes/año', 'Por favor, ingresar aqui fecha de factura, gracias.', null, 0, $errors, array(4,12)) !!}   
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::select_('c_plazo', 'plazo', 'Plazo:', 'fa fa-user 2X', 'Seleccionar plazo de pago', 'Por favor, seleccionar plazo de pago, Gracias.',  $tipoplazos, 1, 1, $errors, array(2,12), false ) !!}        
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">   
                                    {!! Form::date_('c_vencimiento','vencimiento', 'Fecha vencimiento', 'fa fa-calendar', 'dia/mes/año', 'Por favor, ingresar aqui fecha de vencimiento de factura, gracias.', null, 0, $errors, array(4,12)) !!}        
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    @include('backend.table.datatableResumenFacturaC')
                                </div> 
                            </div>
                            <br/><br/>
                            <div class="row"></div> 
                        </div>
                    </div>
                </div>
            </div>
            <br/>
            <div class="row">              
                <style>
                    .select2-container--default .select2-selection--single {
                            height: 46px !important;
                            padding: 10px 16px;
                            font-size: 18px;
                            line-height: 1.33;
                            border-radius: 0px;
                        }
                        .select2-container--default .select2-selection--single .select2-selection__arrow b {
                            top: 85% !important;
                        }
                        .select2-container--default .select2-selection--single .select2-selection__rendered {
                            line-height: 26px !important;
                        }
                        .select2-container--default .select2-selection--single {
                            border: 1px solid #CCC !important;
                            box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.075) inset;
                            transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;
                        }
                </style>
                <div class="col-md-6"></div> 
                
                <div class="col-md-12">
                    <div id="mostrar" class="col-md-12">
                        @include('backend.table.datatableCompraTemp')
                    </div> 
                </div>
                               
            </div>
            <div class="row">
                <div class="modal-footer">
                    <button type="button" id="c_btn_cancelar" class="btn-lg btn-danger">x Cancelar</button>
                    {!! Form::submit_('Generar factura Nº '.$codigo, ['id' =>'btn_new_venta', 'Ingresar', 'class' => 'btn-lg btn-primary', 'fa' => 'fa fa-save']) !!}  
                </div>
            </div> 
{!! Form::close() !!}

{!! Html::modal('c_new_modal', 'fa fa-plus', 'Nuevo registro', null, 80) !!}
{!! Html::modal('c_item_new_modal', 'fa fa-plus', 'Nuevo producto', null, 80) !!}
{!! Html::modal('c_modal_fact', 'fa fa-edit', 'Información de factura', null, 80) !!}
<script>
    $(document).ready(function() {
        $('#c_codigo').val('{{$codigo}}');
        $('#c_codigo').attr('readonly', true);
        
        $('#c_btn_cancelar').on('click', function(){
            ajaxLoad('/backend/compra/factura/store', 'content');
        });
        function get_inputs_error_(form, data) {
            $('#' + form).find(':input').each(function() {
                var cadena = $(this).attr('id');
                var index_name = $(this).attr('name');
                //alert('name:' + index_name);
                if (index_name.substr(-2) == '[]') {
                    if (typeof cadena != 'undefined') {
                        var index_id = cadena.replace("-", ".");
                    }
                    //alert('/index_id:'+index_id+'/index_name:'+index_name+'/'+data.errors['nombre.0']);
                    if (index_id in data.errors) {
                        $("#div_" + cadena + "").addClass("has-error has-feedback");
                        $("#span_" + cadena + "").html(data.errors[index_id]);
                    } else {
                        $("#div_" + cadena + "").removeClass("has-error has-feedback");
                        $("#span_" + cadena + "").empty();
                    }
                } else {
                    var index_id = $(this).attr('id');               
                    if (index_name in data.errors) {
                        if(index_name=='buscar')
                        {
                            dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar al menos un ítem para realizar la venta, gracias.');
                        }
                        $("#div_" + index_id + "").addClass("has-error has-feedback");
                        $("#span_" + index_id + "").html(data.errors[index_name]);
                    } else {
                        $("#div_" + index_id + "").removeClass("has-error has-feedback");
                        $("#span_" + index_id + "").empty();
                    }
                }
            });
        }
        function enviar_form(form, method, urls) 
        {
            $.ajax({
                type: method,
                url: urls,
                data: $('#' + form + '').serialize(),
                success: function(data) {
                    var html = '';
                    if (data.fail)
                    {
                        get_inputs_error_(form, data);
                    } else if(data.success){
                        if (data.success)
                        {
                            clear_inputs_error(form);
                            clear_form(form);
                            notify_progress('fa fa-info-circle', 'success', 'Guardando datos.', '...', 50, 300);
                            //ajaxLoad('/backend/venta/factura/store', 'content');//limpia form   
                            if(data.id)
                            {
                                $.ajax({
                                    type:'GET',
                                    url: '/backend/compra/modalFactura/'+data.id,
                                    //data: $('#' + form + '').serialize(),
                                    success: function(data) {
                                        var html = '';
                                        $('#content_c_modal_fact').html(data);                            
                                        $('#c_modal_fact').modal({ backdrop: 'static', keyboard: false, show: true });
                                        
                                    },
                                    error: function(xhr, status, error) {
                                        alert(xhr.responseText);
                                    }
                                });
                            }
                        }
                    } else if(data.error)
                    {
                        dialog_js('fa fa-info', 'red', 'Arvertencia', data.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
            return false;
        }

        $('form').keypress(function(e){   
            if(e == 13){
                return false;
            }
        });
        $('.precio').keypress(function(e){   
            if(e == 13){
                return false;
            }
        });
        $('#new_compra').submit(function(e){
            e.preventDefault();
            enviar_form('new_compra', 'POST', '/backend/compra/factura/store');
        });    
        
        $('#btn_add_c_proveedore_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: 'backend/proveedore/newForm/',
                contentType: false,
                success: function (data) {
                    $('#content_c_new_modal').html(data);                            
                    $('#c_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
           
        });

        $('#btn_add_c_buscar').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/producto/newFormModal',
                contentType: false,
                success: function (data) {
                    $('#content_c_item_new_modal').html(data);                            
                    $('#c_item_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        });

        $('#c_buscar').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: false,
            ajax: {
                url: '/backend/producto/select2AllCompra',
                dataType: 'json',
                data: function(params) { 
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    } 
                },
                cache: true
            }
        });

        $('#c_proveedore_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/proveedore/select2',
                dataType: 'json',
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });

        $('#c_buscar').on('change', function(e){
            var valor      = $(this).val();
            var bodega_id  = $('#c_bodega').val();
            var cantidad   = 1;
            var semilla    = '{{$semilla}}';
            //validacion
            if(bodega_id > 0)
            {
                if(valor != '')
                {
                    $.ajax(
                    {
                            type: "GET",
                            data:{producto:valor, cantidad:cantidad, bodega_id:bodega_id, semilla:semilla},
                            url: 'backend/compra/storeTemp/',
                            contentType: false,
                            success: function (data) {
                                if (data.error) 
                                {
                                    dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>El, producto ya se encuentra en la lista.</h4>')
                                }else
                                {
                                    var oTable = $('#table_compra_temp').dataTable();
                                    oTable.fnDraw();
                                    oTable_r = $('#table_resumen').dataTable();
                                    oTable_r.fnDraw();
                                    notify_progress('fa  fa-check', 'success', data.message,'...', 50, 300);   
                                    //$('#mostrar').show(500);
                                }
                                //$('#mostrar').show(500); 
                            },
                            error: function (xhr, status, error) {
                                alert(xhr.responseText);
                            }
                    }); 
                }/*else
                {
                    var oTable = $('#table_compra_temp').dataTable();
                    oTable.fnDraw();
                    $('#mostrar').hide(500);
                }*/
            }else
            {
                dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar una bodega para poder relacionar una entra en bodega con respecto a la comprar a realizar, gracias.');
            }  
        });

        $('#activeSearch').on('change', function(e){
            if($(this).val()==0)
            {
                $('#divBuscarCodigo').hide(500);
                 $('#divBuscar').show(500);
            }else{
                $('#divBuscar').hide(500);
                 $('#divBuscarCodigo').show(500);
            }
        });

        $("input").keydown(function (e){
            var keyCode= e.which;
            if (keyCode == 13){
                var valor      = $('#c_search_barra').val();
                var bodega_id  = $('#c_bodega').val();
                var cantidad   = 1;
                var semilla    = '{{$semilla}}';
                //validacio
                if(bodega_id > 0)
                {
                    if(valor != '')
                    {
                        $.ajax(
                        {
                                type: "GET",
                                data:{codigo:valor, cantidad:cantidad, bodega_id:bodega_id, semilla:semilla},
                                url: 'backend/compra/storeCodigoTemp/',
                                contentType: false,
                                success: function (data) {
                                    if (data.error) 
                                    {
                                        dialog_js('fa fa-info-circle', 'red', 'Alerta:', '<h4>'+data.message+'</h4>')
                                    }else
                                    {
                                        var oTable = $('#table_compra_temp').dataTable();
                                        oTable.fnDraw();
                                        oTable_r = $('#table_resumen').dataTable();
                                        oTable_r.fnDraw();
                                        notify_progress('fa  fa-check', 'success', data.message,'...', 50, 300);                                    
                                    }
                                    //$('#mostrar').show(500); 
                                },
                                error: function (xhr, status, error) {
                                    alert(xhr.responseText);
                                }
                        }); 
                    }
                }else
                {
                    dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar una bodega , gracias.');
                }  
                return false;
            }
        });

        $('#c_bodega').on('change', function(e){
            var html = '<option value="">Buscar aqui ...</option>';
            var semilla    = '{{$semilla}}';
            var bodega_id  = $(this).val();
            $.ajax({
                type: "GET",
                data:{semilla:semilla},
                url: 'backend/compra/validarTemp/',
                contentType: false,
                success: function (data) {
                    if (data.success) 
                    {
                        if(parseInt(data.bodega_id) != parseInt(bodega_id))
                        {
                            $.confirm({
                                icon: 'fa fa-info-circle',
                                theme: 'material',
                                closeIcon: true,
                                type: 'orange',
                                title: 'Confirmar',
                                content: 'Si cambia de bodega se actualiza los item que tiene seleccionados actualmente, gracias.',
                                autoClose: 'cancelAction|9000',
                                buttons: {
                                    Si: function() {
                                        $.ajax({
                                            type: "GET",
                                            url: '/backend/compra/destroyTempAll/'+semilla,
                                            contentType: false,
                                            success: function(data) {                                            
                                                $("#buscar").html(html);
                                                var oTable = $('#table_compra_temp').dataTable();
                                                oTable.fnDraw();

                                                var oTableR = $('#table_resumen').dataTable();
                                                oTableR.fnDraw();
                                                $("#buscar").html(html);                                           
                                            },
                                            error: function(xhr, status, error) {
                                                alert(xhr.responseText);
                                            }
                                        });
                                    },
                                    cancelAction: function() {
                                        text: 'Cancelar',
                                        $.alert({
                                            icon: 'fa fa-exclamation-triangle',
                                            theme: 'material',
                                            type: 'red',
                                            title: '{{trans("notify.title3")}}',
                                            content: '{{trans("notify.text3")}}'
                                        });
                                    }
                                }
                            });
                        }
                    }
                },
                error: function (xhr, status, error) {
                        alert(xhr.responseText);
                }
            }); 
        });
    });
</script>