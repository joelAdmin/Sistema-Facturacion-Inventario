    
    {!! Form::open(['url' => '/backend/vpago/store', 'id' => 'new_vpago', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
    <div class="row" id="resumen_abono" style="display: none;">
        <div class="col-md-4">
            <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-money"></i></span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Deuda Total</span>
                                <span class="info-box-number" id="deuda"></span>

                                    <div class="progress">
                                        <div class="progress-bar" style="width: 100%"></div>
                                    </div>
                                    <span class="progress-description">100% de la deuda</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fa fa-usd"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Total abonado</span>
                    <span class="info-box-number" id="totalabonado"></span>

                    <div class="progress" id="porce_abonado_css">
                        <div class="progress-bar" style="width:0 %"></div>
                    </div>
                <span class="progress-description" id="porce_abonado">% Abonado</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Saldo pendiente</span>
                    <span class="info-box-number" id="totalpendiente"></span>

                    <div class="progress" id="porce_deuda_css">
                        <div class="progress-bar" style="width:0 %"></div>
                    </div>
                    <span class="progress-description" id="porce_deuda">% por abonar</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
    </div>
    <div class="row"> 
        {{ csrf_field() }}          
            <div class="row">
                <div class="col-md-12">
                    {!! Form::select2_('vpago_factura', 'factura', 'Buscar factura:', 'fa fa-search 2X', 'Seleccionar factura de venta', 'Por favor, seleccionar una factura de venta, Gracias.',  [], null, 1, $errors, array(2,12), false, false ) !!} 
                </div>
            </div>
                <div class="row">
                    <div class="col-md-6">
                        {!! Form::mask_('vpago_monto','monto', 'Monto abonar:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el monto a pagar, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                    </div>  
                    <div class="col-md-6">
                        {!! Form::date_('fecha','fecha', 'Fecha de abono', 'fa fa-calendar', 'dia/mes/año', 'Por favor, ingrese la fecha del abono a realizar, gracias.', null, 0, $errors, array(4,12)) !!}   
                    </div>              
                </div> 

                <div class="row">
                    <div class="col-md-12">
                        {!! Form::select_('vpago_medio', 'medio', 'Medio de pago:', 'fa fa-credit-card 2X', 'Seleccionar medio de pago', 'Por favor, seleccionar medio de pago, Gracias.',  $tipopagos, null, 1, $errors, array(2,12), false ) !!} 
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
                
                <div class="row">
                    <div class="col-md-12">
                        {!! Form::textArea_('descripcion','descripcion', 'Descripción:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                    </div>
                </div>
                <br/>                  
    </div>
     
    <div class="row">
        <div class="col-md-12" style="padding-left: 1%">
            {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
        </div>
    </div> 
{!! Form::close() !!}
<script type="text/javascript">             
    $('#new_vpago').submit(function(e){
        e.preventDefault();  
        v1_form('new_vpago', 'POST', '/backend/vpago/store', '/backend/vpago/store', null, null);
    });

    $('#vpago_factura').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/venta/select2',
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

        $('#vpago_factura').on('change', function(){
            var venta_id = $(this).val();
            $.ajax(
            {
                type: "GET",               
                url: 'backend/vpago/show/'+venta_id,
                contentType: false,
                success: function (data) {
                    if (data.error) 
                    {
                        dialog_js('fa fa-exclamation-triangle', 'orange', 'Error:', '<h4>'+data.message+'</h4>')
                    }else if(data.success)
                    {
                        $('#deuda').text(data.total);
                        $('#totalabonado').text(data.abonado);
                        $('#totalpendiente').text(data.deuda);
                        $('#porce_abonado').text(data.porce_abonado+' % abonado');
                        $('#porce_abonado_css').html('<div class="progress-bar" style="width:'+data.porce_abonad+' %"></div>');
                        $('#porce_deuda_css').html('<div class="progress-bar" style="width:'+data.porce_deuda+' %"></div>');
                        
                        $('#porce_deuda').text(data.porce_deuda+' % por abonar');

                        $('#resumen_abono').show(1000);                                      
                    }
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            }); 
        });
</script>
