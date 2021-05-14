<div class="row">
    <div class="col-md-4">
        <div class="info-box bg-red">
            <span class="info-box-icon"><i class="fa fa-money"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Deuda Total</span>
                            <span class="info-box-number" id="deuda">{!! Functions::moneda($venta->first()->total) !!}</span>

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
                <span class="info-box-number" id="totalabonado">{!! Functions::moneda($v_suma) !!}</span>

                <div class="progress">
                    <div class="progress-bar" style="width: {{round(($v_suma*100)/$venta->first()->total)}}%"></div>
                </div>
            <span class="progress-description">{{round(($v_suma*100)/$venta->first()->total)}}% Abonado</span>
            </div>
            <!-- /.info-box-content -->
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-yellow">
            <span class="info-box-icon"><i class="fa fa-money"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">Saldo pendiente</span>
                <span class="info-box-number" id="totalabonar">{!! Functions::moneda(($venta->first()->total - $v_suma)) !!}</span>

                <div class="progress">
                    <div class="progress-bar" style="width: {{round((($venta->first()->total - $v_suma)*100)/$venta->first()->total)}}%"></div>
                </div>
            <span class="progress-description">{{round((($venta->first()->total - $v_suma)*100)/$venta->first()->total)}}% por abonar </span>
            </div>
            <!-- /.info-box-content -->
        </div>
    </div>
</div>

<div class="row">
    <div class="panel-body">
        <div class="box-body no-padding">
            <table class="table table-condensed">
            <tbody>
                <tr style="font-size: 17px;">
                <th style="width: 10px"></th>
                <th>Saldo Abonado</th>
                <th>Progreso</th>
                <th style="width: 40px">%</th>
                <th>Fecha</th>
                <th>Nota de Abono</th>
            </tr>
            <tr style="font-size: 16px;">
                <td></td>
                <td>{!! Functions::moneda($vpago->monto) !!}</td>
                @if(round(($vpago->monto*100)/$venta->first()->total) < 50)
                    <td>
                    <div class="progress progress-xs">
                        <div class="progress-bar progress-bar-danger" style="width: {{round(($v_suma*100)/$venta->first()->total)}}%"></div>
                    </div>
                    </td>
                    <td><span class="badge bg-red"><i class="fa fa-pie-chart" aria-hidden="true"></i> {{round(($vpago->monto*100)/$venta->first()->total)}}%</span></td>                
                @elseif( (round(($vpago->monto*100)/$venta->first()->total) > 50) &&  (round(($vpago->monto*100)/$venta->first()->total) < 80) )
                    <td>
                        <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-warning" style="width: {{round(($v_suma*100)/$venta->first()->total)}}%"></div>
                        </div>
                        </td>
                        <td><span class="badge bg-yellow"><i class="fa fa-pie-chart" aria-hidden="true"></i> {{round(($vpago->monto*100)/$venta->first()->total)}}%</span></td>
                @else 
                    <td>
                    <div class="progress progress-xs">
                        <div class="progress-bar progress-bar-success" style="width: {{round(($v_suma*100)/$venta->first()->total)}}%"></div>
                    </div>
                    </td>
                    <td><span class="badge bg-green"><i class="fa fa-pie-chart" aria-hidden="true"></i> {{round(($vpago->monto*100)/$venta->first()->total)}}%</span></td>
                @endif
                <td>{{$vpago->fecha}}</td>
                <td>{{$vpago->descripcion}}</td>
            </tr>
            
            
            </tbody></table>
        </div>
    </div>
</div>