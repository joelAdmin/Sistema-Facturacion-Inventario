<html>
    <head>
        <title>Factura No </title>
        <!--<link rel="stylesheet" href="./plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/css/bootstrap.min.css">-->
         <style type="text/css">
                .table-striped > tbody > tr:nth-of-type(odd) {
                background-color: #f9f9f9;
                
                }
                .derecha
                {
                    text-align: right;
                }
                .marca:after {
                    content: "Ø"; 
                    font-size: 15em;  
                    color: rgba(245, 52, 11, 0.4);
                    
                    z-index: 9999;
                    
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    position: fixed;
                    top: 0;
                    right: 0;
                    bottom: 0;
                    left: 0;
                        
                    -webkit-pointer-events: none;
                    -moz-pointer-events: none;
                    -ms-pointer-events: none;
                    -o-pointer-events: none;
                    pointer-events: none;

                    -webkit-user-select: none;
                    -moz-user-select: none;
                    -ms-user-select: none;
                    -o-user-select: none;
                    user-select: none;
                    }
        </style>
    </head>
    <body>
        <div class="@if($compra->anulada==1) marca @endif">
            <div class="row">
                <table width="100%">
                    <tr>
                        <td width="20%" valign=top align="center" ><img align="center" src="{{ asset(Html::logo()) }}" width="100px" height="100px" ></td>
                        <td width="50%" valign=top >
                            <p style="color: #454545; font-size:30px; margin-left:10px ">
                                <b>
                                 @if (Html::empresa() <> false)
                                    {!! Html::empresa()->nombre !!}
                                  @else
                                      NOMBRE DE EMRESA
                                  @endif
                                </b>
                            </p>
                            <p align="justify" style="font-size:13px; margin-left:10px">
                                <em>
                                    @if (Html::empresa() <> false)
                                       <b>NIT:</b> {!! Html::empresa()->documento !!}
                                    @else
                                        Nº DOCUMENTO EMPRESA
                                    @endif 
                                </em>
                            </p>
                            <p align="justify" style="font-size:10px; margin-left:10px">
                                <em>
                                    @if (Html::empresa() <> false)
                                        <b>Responsabilidad:</b>{!! Html::empresa()->responsabilidad->nombre !!}
                                    @else
                                        Nº RESPOSABILIDAD EMPRESA
                                    @endif 
                                </em>
                            </p>
                            <p align="justify" style="font-size:10px; margin-left:10px"> 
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
                            <p align="justify" style="font-size:10px; margin-left:10px">
                                <b>
                                    @if (Html::empresa() <> false)
                                    <b>Pagina web:</b>{!! Html::empresa()->web !!}
                                    @else
                                        PAGINA WEB DE LA EMPRESA
                                    @endif 
                                </b>
                            </p>
                        </td>
                        <td width="30%"  style="border: 1px;" align="right" valign='top'>
                            @if ($compra->anulada <> true)
                                <div align="right"><h4 style="font-size:20px"><strong> Factura: </strong> {{$compra->codigo}}</h4></div>
                            @else
                                <div align="right"><h4 style="font-size:20px"><s><strong> Factura: </strong> {{$compra->codigo}}</s></h4></div>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td width="20%" valign=top align="center" ></td>
                        <td width="50%" valign=top ></td>
                        <td width="30%"  style="border: 1px;" align="right" valign='top'>
                            <div align="right"><h4 style="font-size:12px"><strong> Fecha: </strong> {{$compra->fecha}}</h4></div>
                        </td>
                    </tr>
                <table>
            </div>
            
            <div class="row">
                <table width="100%" class="" style="font-size:13px;">
                    <tr>   
                        <td  width='2%' align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"><div align="center">Nº</div></td>
                        <td  width='20%' align="center"  style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF" >DESCRIPCIÓN</td>
                        <td  width='5%'  align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"   ><div align="center">CANT</div></td>
                        <td  width='10%'  align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"   ><div align="center">$ UNIT. </div></td>
                        <td  width='15%' align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"   ><div align="center">% DESC. </div></td>
                        <td  width='15%' align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"   ><div align="center">% IMPU. </div></td>
                        <td  width='13%' align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF"   ><div align="center">$ SUB T. </div></td>
                        <td  width='13%' align="center" style=" Background-color:#3668AD  ; color:#FFFFFF; border-width: 1px;border-right: solid; border-color:#FFFFFF" ><div align="center">$ TOTAL </div></td>
                    </tr>
                    @foreach ($compra->producto as $item)
                        <tr style="border-width: 1px;border-bottom: solid; border-color:#FFFFFF">
                            <td style=" Background-color:#ECEAEA; "></td>
                            <td style=" Background-color:#ECEAEA;"></td>
                            <td style=" Background-color:#ECEAEA; "></td>
                            <td style=" Background-color:#ECEAEA; "></td>
                            <td style=" Background-color:#ECEAEA; "></td>
                            <td style=" Background-color:#ECEAEA; "></td>
                            <td style=" Background-color:#ffffff; "></td>
                            <td style=" Background-color:#ffffff; "></td>
                        
                        </tr>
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

                            
                            <td align="center" style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">{{$loop->iteration}}</td>
                            <td style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">&nbsp;&nbsp;{{$item->nombre}}</td>
                            <td align="center" style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">{{$item->pivot->cantidad}}</td>
                            <td style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">$ {{number_format($item->precio,2,',','.')}}</td>
                            <td style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">(% {{$item->pivot->descuento}}) $ {{number_format((($item->pivot->descuento * $item->precio)/100),2,',','.')}}</td>
                            <td style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF">(% {{round($imp)}}) $ {{number_format(((round($imp) * $item->precio)/100),2,',','.')}}</td>
                            <td align="center" style=" Background-color:#ECEAEA;  border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF"><div align="center">$ {{number_format($item->pivot->subtotal, 2, ',', '.')}}</div></td>
                            <td style=" Background-color:#ECEAEA; border-width: 1px;border-right: solid; border-color:#FFFFFF;border-bottom: solid; border-color:#FFFFFF" align="right"><div align="center">$ {{number_format($item->pivot->total, 2, ',', '.')}}</div></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style=" Background-color:#ECEAEA; "></td>
                        <td style=" Background-color:#ECEAEA;"></td>
                        <td style=" Background-color:#ECEAEA; "></td>
                        <td style=" Background-color:#ECEAEA; "></td>
                        <td style=" Background-color:#ECEAEA; "></td>
                        <td style=" Background-color:#ECEAEA; "></td>
                        <td style=" Background-color:#ffffff; "></td>
                        <td style=" Background-color:#ffffff; "></td>
                    </tr>
                    <tr>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                    
                        <td style=" Background-color:#ffffff;" colspan="2" class="derecha"><b>SUBTOTAL:&nbsp;&nbsp;</b></td>
                        <td style=" Background-color:#ffffff;">$ {{number_format($resumen['subtotal'],2,',','.')}}</td>
                    </tr>
                    <tr>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                    
                        <td style=" Background-color:#ffffff;" colspan="2" class="derecha"><b>TOTAL DESCUENTOS:&nbsp;&nbsp;</b></td>
                        <td style=" Background-color:#ffffff;">$ {{number_format($resumen['descuento'],2,',','.')}}</td>
                    </tr>

                    <tr>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                    
                        <td style=" Background-color:#ffffff;" colspan="2" class="derecha"><b>TOTAL IMPUESTOS:&nbsp;&nbsp;</b></td>
                        <td style=" Background-color:#ffffff;">$ {{number_format($resumen['impuesto'],2,',','.')}}</td>
                    </tr>

                    <tr>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                        <td style=" Background-color:#ffffff;"></td>
                    
                        <td style=" Background-color:#ffffff;" colspan="2" class="derecha"><b>TOTAL:&nbsp;&nbsp;</b></td>
                        <td style=" Background-color:#ffffff;">$ {{number_format($resumen['total'],2,',','.')}}</td>
                    </tr>

                    <tr>
                        <td colspan="8">                         
                            @if (Html::empresa() <> false)
                                    {!! Html::empresa()->piefactura !!}
                            @endif

                            <table>
                                <tr>
                                    <td style="color:#595b5e; text-align:justify; font-size:12px ">
                                        Observaciones: <br>
                                    {{$compra->descripcion}}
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
            <br/><br/>
            <div class="row">
                <table width="100%" style="font-size:13px">
                    <tr>
                        <td width='60%' ><b>Nombre proveedore </b></td>
                        <td width='40%' colspan="2" align="center" ><div align="center"><b>NIT/CC<b/></div></td>
                    </tr>
                    <tr>
                        <td style=" Background-color:#ECEAEA; border-width: 3px;border-right: solid; border-color:#FFFFFF; font-size:13px">{{$compra->proveedore->dato->nombre.' '.$compra->proveedore->dato->apellido}}</td>
                        <td colspan="2" style=" Background-color:#ECEAEA" align="center"><div align="center" style="font-size:13px">{{$compra->proveedore->dato->documento}}</div></td>
                    </tr>
                    <tr>
                        <td width='60%'><b>Dirección </b></td>
                        <td width="20%"  align="center"><div align="center"><b>Ciudad</b></div></td>
                        <td  width="20%"  align="center"><div align="center"><b>Teléfono</b></div></td>
                    </tr>
                    <tr>
                        <td style=" Background-color:#ECEAEA; border-width: 3px;border-right: solid; border-color:#FFFFFF;font-size:13px ">direccion</td>
                        <td width=15%  align="center" style=" Background-color:#ECEAEA; border-width: 3px;border-right: solid; border-color:#FFFFFF"><div align="center" style="font-size:13px" >ciuadad</div></td>
                        <td width=15%  align="center" style=" Background-color:#ECEAEA; "><div align="center" style="font-size:13px" >{{$compra->proveedore->dato->telefono->first()->nombre}}</div></td>
                    </tr>
                </table>
            </div>
        </div>
    </body>
</html> 