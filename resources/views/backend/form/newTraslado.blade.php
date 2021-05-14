{!! Form::open(['url' => '/backend/traslado/store', 'id' => 'new_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
    <div class="row">  
        {!! Html::box('Información de traslado', 'fa fa-th-large', 'success') !!}
        <div class="col-md-12">     
                {{ csrf_field() }}
                {!! Form::hidden('codigo', $semilla) !!}
                <div class="row">
                    <div class="col-md-6">
                        {!! Form::select2_('origen_id', 'origen_id', 'Origen:', 'fa fa-long-arrow-right 2X', 'seleccionar origen', 'Por favor seleccione bodega de origen, gracias.',  $bodegas, null, 1, $errors, array(2,12), false ) !!}                    
                    </div>
                    <div class="col-md-6">
                        {!! Form::select2_('destino_id', 'destino_id', 'Destino:', 'fa fa-long-arrow-right 2X', 'seleccionar destino', 'Por favor seleccione la bodega destino, gracias.', $bodegas, null, 1, $errors, array(2,12), false ) !!}            
                    </div>  
                </div> 
                <div class="row">
                    <div class="col-md-12">
                        {!! Form::textArea_('descripcion','descripcion', 'Detalle de traslado:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(6,12,6)) !!}
                    </div>
                </div>             
        </div>
        {!! Html::box_end() !!} 
        {!! Html::box('Realizar busqueda de productos', 'fa fa-th-large', 'success') !!}
                <div class="row">
                    <div class="col-md-12">
                        {!! Form::new_select2('buscar', 'buscar', 'Buscador:', 'fa fa-search 2X', 'realizar busqueda aqui ...', 'Por favor seleccione la bodega destino, gracias.', [], null, 1, $errors, array(2,12), false ) !!}            
                    </div> 
                    <div id="mostrar" class="col-md-12" style="display:none;">
                        @include('backend.table.datatableTrasladoTemp')
                    </div>               
                </div> 
        {!! Html::box_end() !!}
    </div>

    <div class="row">
        <div class="col-md-12" style="padding-left: 0%">
           {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
        </div>
    </div>  
{!! Form::close() !!}

<script type="text/javascript">


    $('#new_form').submit(function(e){
        e.preventDefault();  
        update_form('new_form', 'POST', '/backend/traslado/store', '/backend/traslado/store');
    });

    $('#origen_id').on('change', function(e){
        var html = '<option value="">Buscar aqui ...</option>';
        var semilla    = '{{$semilla}}';
        var origen_id  = $(this).val();
        $.ajax({
            type: "GET",
            data:{semilla:semilla},
            url: 'backend/traslado/validarTemp/',
            contentType: false,
            success: function (data) {
                if (data.success) 
                {
                    if(parseInt(data.origen_id) != parseInt(origen_id))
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
                                        url: '/backend/traslado/destroyTempAll/'+semilla,
                                        contentType: false,
                                        success: function(data) {                                            
                                            $("#buscar").html(html);
                                            var oTable = $('#table_traslado_temp').dataTable();
                                            oTable.fnDraw();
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


    $('#buscar').select2({
        placeholder: 'Realizar busqueda...',
        width: '100%',
        allowClear: true,
        ajax: {
            url: '/backend/producto/select2',
            dataType: 'json',
            data: function(params) {
                var origen_id  = $('#origen_id').val();
                if(origen_id != '')
                {
                    return {
                        bodega: origen_id,
                        term: params.term || '',
                        page: params.page || 1
                    }
                }else
                {
                    dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar una bodega origen y una bodega destino, gracias.');
                }
            },
            cache: true
        }
    });

    /*$('#origen_id').on('change', function(e){
        var valor      = $(this).val();
        var codigo    = '{{$semilla}}';
        if(valor > 0)
            {
                $.ajax({
                    type: "GET",
                    data:{origen_id:valor, codigo:codigo},
                    url: 'backend/traslado/mostrarProducto/',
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
                            var oTable = $('#table_data').dataTable();
                            oTable.fnDraw();
                            $("#buscar").html(html);
                        }else
                        {
                            html += '<option value="">No hay resultados ....</option>';
                            $("#buscar").html(html);
                        }
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            }else{
                var html='';
                
                html += '<option value="">No hay resultados ....</option>';
                $("#buscar").html(html);
                
            }
    });*/

    $('#buscar').on('change', function(e){
        var valor      = $(this).val();
        var origen_id  = $('#origen_id').val();
        var destino_id = $('#destino_id').val();
        var cantidad   = 1;
        var semilla    = '{{$semilla}}';
        //validacion
        if((origen_id > 0) && (destino_id > 0))
        {
            if(valor != '')
            {
                if(parseInt(origen_id) != parseInt(destino_id))
                {
                    $.ajax(
                    {
                        type: "GET",
                        data:{producto:valor, cantidad:cantidad, origen_id:origen_id, destino_id:destino_id, semilla:semilla},
                        url: 'backend/traslado/storeTemp/',
                        contentType: false,
                        success: function (data) {
                            if (data.error) 
                            {
                                dialog_js('fa fa-info-circle', 'blue', 'Alerta:', '<h4>El, producto ya se encuentra en la lista.</h4>')
                            }else
                            {
                                var oTable = $('#table_traslado_temp').dataTable();
                                oTable.fnDraw();
                                $.notify(
                                {
                                    icon: 'fa  fa-check',
                                    title: 'Item agregado correctamente a listado de traslados',
                                    message: '....'
                                }, {
                                    type: 'info',
                                    allow_dismiss: true,
                                    showProgressbar: true,
                                    progress: 50,
                                    delay: 500,
                                    timer: 900
                                });
                                //$('#mostrar').show(500);
                            }
                            $('#mostrar').show(500); 
                        },
                        error: function (xhr, status, error) {
                            alert(xhr.responseText);
                        }
                    });
                }else
                {
                    dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar una bodega destino diferente a la de origen, gracias.');
                   
                }
            }else
            {
                var oTable = $('#table_traslado_temp').dataTable();
                oTable.fnDraw();
                $('#mostrar').hide(500);
            }
        }else
        {
            dialog_js('fa fa-info', 'red', 'Arvertencia', 'Por favor, debe seleccionar una bodega origen y una bodega destino, gracias.');
        }  
    });
</script>