<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.empresa.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
        <div class="row">  
            <div class="col-md-8">
                {!! Html::box('Información general', 'fa fa-th-large', 'success') !!}
                    {{ csrf_field() }}
                    {!! Form::hidden('id', $data->id) !!}
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::text_('nombre','nombre', 'Razon social', 'fa fa-male', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                        </div>             
                    </div> 
                    <div class="row">
                        <div class="col-md-4">
                            {!! Form::select_('documento_id', 'documento_id', 'Tipo:', 'fa fa-address-card-o 2X', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  $documentos, null, 1, $errors, array(2,12), true) !!} 
                        </div>
                        <div class="col-md-8">
                            {!! Form::text_('documento','documento', 'Nº Indentificación', 'fa fa-address-card', trans('form.placeholder'), 'Ingrese el numero de documento.', 1, $errors, array(4,12)) !!}                       
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::select2_('departamento_id', 'departamento_id', 'Departamento:', 'fa fa-building 2X', 'Buscar cliente', 'Por favor, seleccionar un cliente.',  [], null, 0, $errors, array(2,12), false) !!}
                        </div>  
                        <div class="col-md-6">
                            {!! Form::select2_('municipio_id', 'municipio_id', 'Municipio:', 'fa fa-building-o 2X', 'Buscar cliente', 'Por favor, seleccionar un cliente.',  [], null, 0, $errors, array(2,12), false) !!}
                        </div>              
                    </div>
                    @if (count($data->direccion) > 0)
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::textArea_('direccion','direccion', 'Direccion:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                            </div>
                        </div>
                        <script>
                            $(function(e){
                                $("#direccion").val("{{$data->direccion->first()->descripcion}}");
                            });
                        </script>
                    @else
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::textArea_('direccion','direccion', 'Direccion:', 'fa fa-comment', 'Ingresar información de dirección de la empresa.', trans('form.title_text_company'), 0, $errors, array(4,12,8)) !!}
                            </div>
                        </div>
                        <script>
                            $(function(e){
                                $("#direccion").val("");
                            });
                        </script>
                    @endif
                    <br/>                    
                {!! Html::box_end() !!}
                 
               
            </div>
            <div class="col-md-4">
                {!! Html::box('Logo', 'fa fa-th-large', 'success') !!} 
                    <br/>
                    <div class="row">
                        <div class=" col-md-12">
                            @if ($data->archivo <> null)
                                {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), $data->archivo->url.'/'.$data->archivo->nombre) !!}
                            @else
                                {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), 'default') !!}
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class=" col-md-12">                       
                        {!! Form::textArea_('piefactura','piefactura', 'Pie de pagina factura:', 'fa fa-comment', 'Ingresar información de pie de pagina de las facturas', 'Ingresar información de pie de pagina de las facturas', 0, $errors, array(4,12,6)) !!}  
                        </div>
                    </div>
                   
                    
                {!! Html::box_end() !!} 
                    
                               
            </div>
        </div>
        <div class="row">
            <div class=" col-md-8">
                {!! Html::box('Datos de contacto', 'fa fa-th-large', 'success') !!}
                   @if (count($data->correo) > 0)
                        <?php $i=0; $contador=0; ?>
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::text_('correo-0', 'correo[]', 'Correo 1', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                            <div class="col-md-6">
                                {!! Form::text_('correo-1', 'correo[]', 'Correo 2', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                            <script>
                                $(function(e){
                                    $("#correo-0").val("");
                                    $("#correo-1").val("");
                                });
                            </script>
                            @foreach ($data->correo as $item)                                                                
                                <script>
                                    $(function(e){
                                        $("#correo-{{$i}}").val("{{$item->nombre}}");
                                    });
                                </script>
                                <?php $i++; $contador++;?>
                            @endforeach
                        </div> 
                   @else
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::textPlus_('correo-0','correo[]', 'Correo', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12, 1)) !!}
                            </div>
                        </div>
                        <script>
                            $(function(e){
                                $("#correo-0").val("");
                            });
                        </script>
                   @endif
                    
                  
                   @if (count($data->telefono) > 0)
                        <?php $j=0; ?>
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::text_('telefono-0','telefono[]', 'Telefono 1', 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                            <div class="col-md-6">                                
                                {!! Form::text_('telefono-1','telefono[]', 'Telefono 2', 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                            <script>
                                $(function(e){
                                    $("#telefono-0").val("");
                                    $("#telefono-1").val("");
                                });
                            </script>
                        @foreach ($data->telefono as $item)                                   
                             <script>
                                $(function(e){
                                    $("#telefono-{{$j}}").val("{{$item->nombre}}");
                                });
                            </script>
                            <?php $j++; ?>
                        @endforeach
                    </div>
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::text_('web','web', 'Pagina web ', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar pagina web de la empresa, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                        </div>
                   @else
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::textPlus_('telefono-0','telefono[]', 'Telefono', 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12,1)) !!}
                            </div>
                            
                            <div class="col-md-6">
                                {!! Form::text_('web','web', 'Pagina web ', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar pagina web de la empresa, gracias.', 0, $errors, array(4,12)) !!}
                            </div>
                        </div>
                        <script>
                            $(function(e){
                                $("#telefono-0").val("");
                            });
                        </script>
                   @endif                    

                    {{-- <div class="row">
                            <div class="col-md-6">
                                {!! Form::text_('telefono1','telefono1', 'Telefono 1', 'fa fa-phone-square ', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12)) !!}
                            </div>  
                            <div class="col-md-6">
                                {!! Form::text_('telefono2','telefono2', 'Telefono 2', 'fa fa-mobile', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 0, $errors, array(4,12)) !!}
                            </div>              
                        </div>--}}
                {!! Html::box_end() !!}
            </div>
            <div class=" col-md-4">
                {!! Html::box('Datos de configuración', 'fa fa-th-large', 'success') !!}
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::select_('responsabilidad_id', 'responsabilidad_id', 'Responsabilidad tributaria:', 'fa fa-building-o 2X', 'Buscar aquí ...', 'Por favor, seleccionar un cliente.',  $responsabilidads, null, 0, $errors, array(2,12), false) !!}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::select_('persona_id', 'persona_id', 'Tipo de persona:', 'fa fa-building-o 2X', 'Buscar aquí ...', 'Por favor, seleccionar un cliente.',  $personas, null, 0, $errors, array(2,12), false) !!}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::select_('moneda_id', 'moneda_id', 'Moneda :', 'fa fa-building-o 2X', 'Buscar aquí ...', 'Por favor, seleccionar un cliente.',  $monedas, null, 0, $errors, array(2,12), false) !!}
                        </div>
                    </div>
                {!! Html::box_end() !!}
            </div>
        </div>
            {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
        {!! Form::close() !!}
    </div>
</div>
<script type="text/javascript">
    $('#edit_form').submit(function(e){
        e.preventDefault();        
        update_form_file('edit_form', 'POST', '/backend/empresa/update', '/backend/empresa/store');
    });
</script>