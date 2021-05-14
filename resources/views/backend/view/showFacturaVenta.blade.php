<link rel="stylesheet" href="{{asset('css/tableModalFacture.css')}}">
<div class="@if($venta->anulada==1) marca @endif panel-body">
    <div id="imprimir_show">
        <div class="row">
            <table width="100%">
                <tr>
                    <td width="20%" valign=top align="center" ><img align="center" src="{{asset(Html::logo())}}" width="100px" height="100px" ></td>
                    <td width="50%" valign=top >
                        <p class="p_head">
                            <b>
                             @if (Html::empresa() <> false)
                                {!! Html::empresa()->nombre !!}
                              @else
                                  NOMBRE DE EMRESA
                              @endif
                            </b>
                        </p>
                        <p align="justify" class="p_head2">
                            <em>
                                @if (Html::empresa() <> false)
                                   <b>NIT:</b> {!! Html::empresa()->documento !!}
                                @else
                                    Nº DOCUMENTO EMPRESA
                                @endif 
                            </em>
                        </p>
                        <p align="justify" class="p_head3">
                            <em>
                                @if (Html::empresa() <> false)
                                    <b>Responsabilidad:</b>{!! Html::empresa()->responsabilidad->nombre !!}
                                @else
                                    Nº RESPOSABILIDAD EMPRESA
                                @endif 
                            </em>
                        </p>
                        <p align="justify" class="p_head3"> 
                            <em>
                                @if (Html::empresa() <> false)
                            <b>Dirección:</b> 
                                    @if(Html::empresa()->direccion->first() <> null)
                                        {!! Html::empresa()->direccion->first()->nombre !!}
                                    @else
                                        DIRECCIÓN  EMPRESA
                                    @endif
                                     
                                @else
                                    DIRECCIÓN  EMPRESA
                                @endif 
                            </em>
                        </p>
                        <p align="justify" class="p_head3">
                            <b>
                                @if (Html::empresa() <> false)
                                    <b>Pagina web:</b>
                                    {!! Html::empresa()->web !!}
                                @else
                                    PAGINA WEB DE LA EMPRESA
                                @endif 
                            </b>
                        </p>
                    </td>
                    <td width="30%"  class="border_head" align="right" valign='top'>
                        @if ($venta->anulada <> true)
                            <div align="right"><h4 class="font_size20"><strong> Factura: </strong> {{$venta->codigo}}</h4></div>
                        @else
                            <div align="right"><h4 class="font_size20"><s><strong> Factura: </strong> {{$venta->codigo}}</s></h4></div>
                        @endif                        
                    </td>
                </tr>
                <tr>
                    <td width="20%" valign=top align="center" ></td>
                    <td width="50%" valign=top ></td>
                    <td width="30%"  class="border_head" align="right" valign='top'>
                        <div align="right"><h4 class="font_size12"><strong> Fecha: </strong> {{$venta->fecha}}</h4></div>
                    </td>
                </tr>
            <table>
        </div>
        <div class="row">
            <table width="100%" class="font_size13">
                <tr>
                    <td width='60%' ><b>Nombre Cliente </b></td>
                    <td width='40%' colspan="2" align="center" ><div align="center"><b>NIT/CC<b/></div></td>
                </tr>
                <tr>
                    <td class="td_head">{{$venta->cliente->dato->nombre.' '.$venta->cliente->dato->apellido}}</td>
                    <td colspan="2" class="fondo" align="center"><div align="center" class="font_size13">{{$venta->cliente->dato->documento}}</div></td>
                </tr>
                <tr>
                    <td width='60%'><b>Dirección </b></td>
                    <td width="20%"  align="center"><div align="center"><b>Ciudad</b></div></td>
                    <td  width="20%"  align="center"><div align="center"><b>Teléfono</b></div></td>
                </tr>
                <tr>
                    <td class="td_head">direccion</td>
                    <td width=15%  align="center"  class="td_head"><div align="center" class="font_size13" >ciuadad</div></td>
                    <td width=15%  align="center" class="fondo"><div align="center" class="font_size13" >{{$venta->cliente->dato->telefono->first()->nombre}}</div></td>
                </tr>
            </table>
        </div><br/><br/>
        <div class="row">
            <table width="100%" class="font_size13">
                <tr>   
                    <td  width='2%' align="center" class="tr_factura"><div align="center">Nº</div></td>
                    <td  width='20%' align="center"  class="tr_factura" >DESCRIPCIÓN</td>
                    <td  width='5%'  align="center" class="tr_factura"   ><div align="center">CANT</div></td>
                    <td  width='10%'  align="center" class="tr_factura"   ><div align="center">$ UNIT. </div></td>
                    <td  width='15%' align="center" class="tr_factura"   ><div align="center">% DESC. </div></td>
                    <td  width='15%' align="center" class="tr_factura"   ><div align="center">% IMPU. </div></td>
                    <td  width='13%' align="center" class="tr_factura"   ><div align="center">$ SUB T. </div></td>
                    <td  width='13%' align="center" class="tr_factura" ><div align="center">$ TOTAL </div></td>
                </tr>
                @foreach ($venta->producto as $item)
                    {{--<tr style="border-width: 1px;border-bottom: solid; border-color:#FFFFFF">
                        <td class="fondo"></td>
                        <td style=" Background-color:#ECEAEA;"></td>
                        <td class="fondo"></td>
                        <td class="fondo"></td>
                        <td class="fondo"></td>
                        <td class="fondo"></td>
                        <td class="fondo2"></td>
                        <td class="fondo2"></td>
                    
                    </tr>--}}
                    <tr>
                        <?php
                            $imp=0;
                            foreach($impuestos as $imp)
                            {
                                if($imp->id==$item->pivot->impuesto_id)
                                {
                                    $imp=$imp->porcentaje;
                                    break;
                                }
                            }       
                        ?>

                        
                        <td align="center" class="td_factura" >{{$loop->iteration}}</td>
                        <td class="td_factura" >&nbsp;&nbsp;{{$item->nombre}}</td>
                        <td align="center" class="td_factura" >{{$item->pivot->cantidad}}</td>
                        <td class="td_factura" >$ {{number_format($item->pivot->precio,2,',','.')}}</td>
                        <td class="td_factura" >(% {{$item->pivot->descuento}}) $ {{number_format((($item->pivot->descuento * $item->pivot->precio)/100),2,',','.')}}</td>
                        <td class="td_factura" >(% {{round($imp)}}) $ {{number_format(((round($imp) * $item->pivot->precio)/100),2,',','.')}}</td>
                        <td align="center" class="td_factura" ><div align="center">$ {{number_format($item->pivot->subtotal, 2, ',', '.')}}</div></td>
                        <td class="td_factura" align="right"><div align="center">$ {{number_format($item->pivot->total, 2, ',', '.')}}</div></td>
                    </tr>
                @endforeach
                <tr>
                    <td class="fondo"></td>
                    <td class="fondo"></td>
                    <td class="fondo"></td>
                    <td class="fondo"></td>
                    <td class="fondo"></td>
                    <td class="fondo"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                </tr>
                <tr>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                
                    <td class="fondo2" colspan="2" class="derecha"><b>SUBTOTAL:&nbsp;&nbsp;</b></td>
                    <td class="fondo2">$ {{number_format($resumen['subtotal'],2,',','.')}}</td>
                </tr>
                <tr>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                
                    <td class="fondo2" colspan="2" class="derecha"><b>TOTAL DESCUENTOS:&nbsp;&nbsp;</b></td>
                    <td class="fondo2">$ {{number_format($resumen['descuento'],2,',','.')}}</td>
                </tr>

                <tr>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                
                    <td class="fondo2" colspan="2" class="derecha"><b>TOTAL IMPUESTOS:&nbsp;&nbsp;</b></td>
                    <td class="fondo2">$ {{number_format($resumen['impuesto'],2,',','.')}}</td>
                </tr>

                <tr>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                    <td class="fondo2"></td>
                
                    <td class="fondo2" colspan="2" class="derecha"><b>TOTAL:&nbsp;&nbsp;</b></td>
                    <td class="fondo2">$ {{number_format($resumen['total'],2,',','.')}}</td>
                </tr>

                <tr>
                    <td colspan="8">                         
                        <!--<table width=100% >
                            <tr>
                                <td width=70%>
                                <span style="color:#595b5e; text-align:justify; font-size:12px ">Favor Consignar en -</span> <span style="color:#000000; text-align:justify; font-size:12px ">Bancolombia - Ahorros N° 617 437 876 41</span><span style="color:#595b5e   "> Máquinas y Moda SAS.</span>
                                </td>
                            </tr>
                            <tr>
                                <td  width=100%  colspan=3 style="color:#595b5e; text-align:justify; font-size:10px ">
                                    El comprador expresamente acepta el contenido de esta factura y pagara el valor total a David 
                                    Alexander Arroyo dentro del mismo periodo de emis&iacute;on de la cuenta de cobro .Nos reservamos 
                                    la propiedad de la mercanc&iacute;a o servicios hasta tanto sea cancelado su valor, el comprador y 
                                    aceptante declara haber recibido a conformidad los servicios prestados y detallados en este documento.
                                </td>
                            </tr>
                        </table>-->
                        @if (Html::empresa() <> false)
                                {!! Html::empresa()->piefactura !!}
                        @endif
                        <table>
                            <tr>
                                <td class="span_footer">
                                    Observaciones: <br>
                                {{$venta->descripcion}}
                            </tr>
                        </table>

                        <table width=100% >
                            <tr>
                                <td width=28% valign=top align=center></td>
                                <td width=30% valign=top align=center><br><br>
                                _______________________________
                                </td>
                                <td width=2% valign=top align=center></td>
                                <td width=30% valign=top align=center><br><br>
                                    _________________________________
                                </td>
                            </tr>
                            <tr>
                                <td width=28% valign=top align=center></td>
                                <td width=30% valign=top align=center>Recibo de la Factura</td>
                                <td width=2% valign=top align=center></td>
                                <td width=30% valign=top align=center>Emisor</td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>
        </div>
    </div>
    <div class="row">
        <div class="modal-footer">
            <button type="button" id="cancela_imprimir" class="btn-lg btn-success"><i class="fa fa-plus"></i> Nueva Factura</button>
            <button type="button" id="boleta_venta" class="btn-lg btn-danger"><i class="fa fa-file-pdf-o"></i> Descargar Boleta Nº {{$venta->codigo}}</button>
            <button type="button" id="print_boleta_venta" class="btn-lg btn-primary" onclick="return imprSelec('imprimir_show');"><i class="fa fa-print"></i> Imprimir Boleta Nº {{$venta->codigo}}</button>  
            <button type="button" id="ticket_venta" class="btn-lg btn-warning"><i class="fa fa-print"></i> Imprimir Ticket Nº {{$venta->codigo}}</button>
        </div>
    </div> 
</div>
<script>
    $(document).ready(function(){
        $('#cancela_imprimir').on('click', function(){
            $('#v_info_fact').modal('hide');
            ajaxLoad('/backend/venta/factura/store', 'content');
        });

        $('#boleta_venta').on('click', function(){
            //ajaxLoad('/backend/venta/pdfBoleta/{{$venta->id}}', 'content');
            //window.open('/backend/venta/pdfBoleta/{{$venta->id}}','Resumen de factura')
            window.location.href='/backend/venta/pdfBoleta/{{$venta->id}}';
        });
    });
</script>
