    
{!! Form::open(['url' => '/backend/cpago/storeModal', 'id' => 'new_cpago_modal', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-red">
                <span class="info-box-icon"><i class="fa fa-money"></i></span>

                                <div class="info-box-content">
                                    <span class="info-box-text">Deuda Total</span>
                                <span class="info-box-number" id="deuda">{!! Functions::moneda($compra->first()->total) !!}</span>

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
                    <span class="info-box-number" id="totalabonado">{!! Functions::moneda($c_abonado) !!}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{round(($c_abonado*100)/$compra->first()->total)}}%"></div>
                    </div>
                <span class="progress-description">{{round(($c_abonado*100)/$compra->first()->total)}}% Abonado</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Saldo pendiente</span>
                    <span class="info-box-number" id="totalabonar">{!! Functions::moneda(($compra->first()->total - $c_abonado)) !!}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{round((($compra->first()->total - $c_abonado)*100)/$compra->first()->total)}}%"></div>
                    </div>
                    <span class="progress-description">{{round((($compra->first()->total - $c_abonado)*100)/$compra->first()->total)}}% por abonar</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
    </div>
    @if ($compra->first()->anulada == 1)
        <div class="panel-body">
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-exclamation-triangle"></i> FACTURA ANULDA</h4>
                        No, puede realizar abonos debido a que la factura esta anulada, gracias.
            </div>
        </div>
    @else
        <div class="row"> 
            {{ csrf_field() }}
            {!! Form::hidden('id', $compra->first()->id) !!}
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::mask_('cpagom_monto','monto', 'Monto:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el monto a pagar, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                        </div>  
                        <div class="col-md-6">
                            {!! Form::date_('cpagom_fecha','fecha', 'Fecha de pago', 'fa fa-calendar', 'dia/mes/año', 'Por favor, ingrese la fecha del pago a realizar, gracias.', null, 0, $errors, array(4,12)) !!}   
                        </div>              
                    </div> 

                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::select_('cpagom_medio', 'medio', 'Medio de pago:', 'fa fa-credit-card 2X', 'Seleccionar medio de pago', 'Por favor, seleccionar medio de pago, Gracias.',  $tipopagos, null, 1, $errors, array(2,12), false ) !!} 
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
                            {!! Form::textArea_('cpagom_descripcion','descripcion', 'Descripción:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                        </div>
                    </div>
                    <br/>
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="col-md-12"> 
                            {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}
                            </div>
                        </div>
                    </div>                    
        </div>     
          
    @endif
{!! Form::close() !!}
<script type="text/javascript">             
    $('#new_cpago_modal').submit(function(e){
        e.preventDefault();  
        v1_form('new_cpago_modal', 'POST', '/backend/cpago/storeModal', null, 'c_new_pago', 'table_compra');
    });
</script>
