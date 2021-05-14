<div class="row">
    <div class="col-md-6">
    <p><b>Bodega Origen:</b> {{$origen->nombre}}<p>
    <p><b>Bodega Destino:</b> {{$destino->nombre}}<p>

    </div>
    <div class="col-md-6">
        <p><b>Responsable:</b> {{$origen->nombre}}<p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="box-body">
            <table class="table table-bordered">
              <tbody><tr>
                <th style="width: 10px">#</th>
                <th>Código</th>
                <th>Producto</th>
                
                <th style="width: 40px">Cantidad</th>
              </tr>
              @foreach ($traslado->first()->producto as $item)
                <tr>
                <td>{{$item->id}}</td>
                <td>{{$item->codigo}}</td>
                <td>{{$item->nombre}}</td>
                <td><span class="badge bg-green">{{$item->pivot->cantidad}}</span></td>
                </tr>
              @endforeach
              
            </tbody></table>
          </div>
    </div>
</div>