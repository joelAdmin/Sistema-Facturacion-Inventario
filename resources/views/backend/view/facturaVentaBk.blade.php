{{--<style>
     .titulot
    {
        font-weight: bold;
        font-size: 19px; 
    }

    .valort
    {
        font-size: 19px; 
    }
    .titulo
    {
        font-weight: bold;
    }
    .izq
    {
        text-align: right;
    }
    .dere
    {
        text-align: right;
    }
    .izquierda
    {
        text-align:left;
    }
    
</style>

<link rel="stylesheet" href="{{ asset('plantilla/facturas/01/css/reset.css') }}">
<link rel="stylesheet" href="{{ asset('plantilla/facturas/01/css/bootstrap_prince.css') }}">
<div class="container">
    <div class="row">
        <div class="col-xs-4"><img src="{{ asset('plantilla/facturas/01/images/logo.png') }}"></div>
        <div class="col-xs-4 "><img src="{{ asset('plantilla/facturas/01/images/direccion.png')}}"></div>
        <div class="col-xs-4 dere"><img src="{{ asset('plantilla/facturas/01/images/factura.png')}}"></div>
    </div>
    <hr>
    <div class="row">
        <div class="col-xs-6">
            <div class="row">
                <div class="col-md-3">
                    <div class="titulo">Nro. Factura: </div>
                </div>
                <div class="col-md-9">
                    <div class="izquierda" >{{$venta->codigo}}</div>
                </div>
            </div>            
        </div>
        <div class="col-xs-6 dere">
            <div class="row">
                <div class="col-md-7">
                    <div class="titulo dere">Autorizacion: </div>
                </div>
                <div class="col-md-5">
                    <div class="izquierda">77777</div>
                </div>
            </div>
        </div>        
    </div>
    <div class="row">
        <div class="col-xs-6">
            <div class="row">
                <div class="col-md-3">
                    <div class="titulo">Fecha Emision: </div>
                </div>
                <div class="col-md-9">
                    <div class="izquierda" >{{$venta->fecha}}</div>
                </div>
            </div>            
        </div>
        <div class="col-xs-6 dere">
            <div class="row">
                <div class="col-md-7">
                    <div class="titulo dere">RUC Cliente: </div>
                </div>
                <div class="col-md-5">
                    <div class="izquierda">{{$venta->cliente->dato->documento}}</div>
                </div>
            </div>
        </div>        
    </div>
    <div class="row">
        <div class="col-xs-6">
            <div class="row">
                <div class="col-md-3">
                    <div class="titulo">Telefono: </div>
                </div>
                <div class="col-md-9">
                    <div class="izquierda" >{{$venta->cliente->dato->telefono->first()->nombre}}</div>
                </div>
            </div>            
        </div>
        <div class="col-xs-6 dere">
            <div class="row">
                <div class="col-md-7">
                    <div class="titulo dere">Dirección: </div>
                </div>
                <div class="col-md-5">
                    <div class="izquierda">........</div>
                </div>
            </div>
        </div>        
    </div>

    <div class="row">
        <div class="col-xs-6">
            <div class="row">
                <div class="col-md-3">
                    <div class="titulo">Nombres/Razon: </div>
                </div>
                <div class="col-md-9">
                    <div class="izquierda" >{{$venta->cliente->dato->nombre.' '.$venta->cliente->dato->apellido}}</div>
                </div>
            </div>            
        </div>
        <div class="col-xs-6 dere">
            <div class="row">
                <div class="col-md-7">
                    <div class="titulo dere"></div>
                </div>
                <div class="col-md-5">
                    <div class="izquierda"></div>
                </div>
            </div>
        </div>        
    </div>
    <hr>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;Codigo&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Descripcion&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;Cant.&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;P.Unit.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;Dscto.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;Impuesto.&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Subtotal&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
                <th>
                    <h4 class="titulo">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->producto as $item)
                <tr>
                    <?php
                    /*  $imp=0;
                      foreach($impuestos as $imp)
                      {
                          if($imp->id==$item->pivot->impuesto_id)
                          {
                              $imp=$imp->porcentaje;
                               break;
                          }
                      }*/
                      
                 ?>
              <td class="codigo">{{$item->codigo}}</td>
                  <td class="descripcion">{{$item->nombre}}</td>
                  <td class="cantidad izq">{{$item->pivot->cantidad}}</td>
                  <td class="precio izq">$ {{number_format($item->precio,2,',','.')}}</td>
                  <td class="descuento izq">(% {{$item->pivot->descuento}}) $ {{number_format((($item->pivot->descuento * $item->precio)/100),2,',','.')}}</td>
                  <td class="descuento izq">(% {{$imp}}) $ {{number_format(((round($imp) * $item->precio)/100),2,',','.')}}</td>
                  <td class="subtotal izq">$ {{number_format($item->pivot->subtotal, 2, ',', '.')}}</td>
                  <td class="subtotal izq">$ {{number_format($item->pivot->total, 2, ',', '.')}}</td>
              </tr>
             
          @endforeach
      </tbody>
  </table>
  <div class="row sinespacio">
      <div class="col-xs-3">
          <div><img src="{{ asset('plantilla/facturas/01/images/blanco.png')}}"></div>
      </div>
      <div class="col-xs-3">
          <div id="blanco1"></div>
      </div>
      <div class="col-xs-3">
          <div class="titulot dere">Total Sin Impto.: </div>
      </div>
      <div class="col-xs-3">
      <div class="izq borde valort" id="totalSinImpto">$ {{number_format($resumen['subtotal'],2,',','.')}}</div>
      </div>
  </div>

  <div class="row sinespacio">
      <div class="col-xs-3">
          <div><img src="{{ asset('plantilla/facturas/01/images/blanco.png')}}"></div>
      </div>
      <div class="col-xs-3">
          <div id="blanco2"></div>
      </div>
      <div class="col-xs-3">
          <div class="titulot dere">Descuento %: </div>
      </div>
      <div class="col-xs-3">
          <div class="izq borde valort" id="valorImpto12">$ {{number_format($resumen['descuento'],2,',','.')}}</div>
      </div>
  </div>

  <div class="row sinespacio">
      <div class="col-xs-3">
          <div><img src="{{ asset('plantilla/facturas/01/images/blanco.png')}}"></div>
      </div>
      <div class="col-xs-3">
          <div id="blanco2"></div>
      </div>
      <div class="col-xs-3">
          <div class="titulot dere">Impuestos%: </div>
      </div>
      <div class="col-xs-3">
          <div class="izq borde valort" id="valorImpto12">$ {{number_format($resumen['impuesto'],2,',','.')}}</div>
      </div>
  </div>
  <!--        <div class="row sinespacio">
       <div class="col-xs-3">
          <div><img src="{{ asset('plantilla/facturas/01/images/blanco.png')}}"></div>
      </div>
      <div class="col-xs-3">
          <div id="blanco3"></div>
      </div>
      <div class="col-xs-3">
          <div>Impuesto 0%:        </div>
      </div>
      <div class="col-xs-3">
          <div class="izq borde" id="valorImpto0"></div>
      </div>          
  </div>  -->
  <div class="row sinespacio">
      <div class="col-xs-3">
          <div><img src="{{ asset('plantilla/facturas/01/images/blanco.png')}}"></div>
      </div>
      <div class="col-xs-3">
          <div id="blanco4"></div>
      </div>
      <div class="col-xs-3">
          <div class="titulot dere">Valor a Pagar: </div>
      </div>
      <div class="col-xs-3">
          <div class="izq borde valort" id="apagar">$ {{number_format($resumen['total'],2,',','.')}}</div>
      </div>
  </div>
  <div class="row limpiar"></div>
  <div class="row">
      
  </div>
  <div class="row">
      <div class="col-xs-8 titulopie">
          
      </div>
  </div>
  <div class="row">
      <div class="col-xs-5 titulopie"></div>
      <div class="col-xs-1"></div>
      <div class="col-xs-2">
         
      </div>
  </div>
  <div class="row">
      <div class="modal-footer">
          <button type="button" id="cancela_imprimir" class="btn-lg btn-success"><i class="fa fa-plus"></i> Nueva Factura</button>
          <button type="button" id="boleta_venta" class="btn-lg btn-primary"><i class="fa fa-print"></i> Imprimir Boleta Nº {{$venta->codigo}}</button>  
          <button type="button" id="ticket_venta" class="btn-lg btn-warning"><i class="fa fa-print"></i> Imprimir Ticket Nº {{$venta->codigo}}</button>
      </div>
  </div> 
</div>--}}