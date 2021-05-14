<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_empresa', 'route' => ['backend.empresa.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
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
                                {!! Form::textArea_('direccion','direccion', 'Direccion:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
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
                    @if ($data->archivo <> null)
                        {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), $data->archivo->url.'/'.$data->archivo->nombre) !!}
                    @else
                        {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), 'default') !!}
                    @endif
                            
                {!! Html::box_end() !!} 
            </div>
        </div>
        <div class="row">
            <div class=" col-md-8">
                {!! Html::box('Datos de contacto', 'fa fa-th-large', 'success') !!}
                   <?php
                        $comp1 = '
                        <script> 
                            function agregars(i, x, conta, maxField, id_str, label, icono, help, placeholder, name){ 
                                
                                var x = parseInt(x);
                                var conta = parseInt(conta);
                               
                                if(x < parseInt(maxField))
                                {console.log("entro...");
                                                             x++;
                                                             conta++;
                                                            //x = parseInt(i); 
                                                            var j = x+1;
                                                            var id = id_str+""+x;
                                                            var label_id = "label_"+id;
                                                            var div_id = "div_"+id;
                                                            var span_id = "span_"+id;
                                                            var br_id = "br_"+id;
                                                            var label = label+""+j;
                                                            var eliminar = "eliminar"+x;
                                                            var fieldHTML   = \'<label id="\'+label_id+\'" >\'+label+\'</label>\';
                                                            fieldHTML += \'<div id="\'+div_id+\'" class="input-group ">\'; 
                                                            
                                                            fieldHTML += \'<span class="input-group-addon"><i class="\'+icono+\'"></i></span>\';
                                                            fieldHTML += \'<input type="text" title="\'+help+\'" placeholder="\'+placeholder+\'" name="\'+name+\'" id="\'+id+\'" class="form-control">\';
                                                            fieldHTML += \'<div class="input-group-btn">\';
                                                            fieldHTML += \'<a href="javascript:void(0);" class=" btn btn-danger remove_button"  id="\'+eliminar+\'" title="remove field"><i class="fa fa-minus"></i></a>\';
                                                            fieldHTML += \'</div></div></div>\';
                                                            fieldHTML += \'<span id="\'+span_id+\'" class="help-block has-error" style="color:#a94442;"></span>\';
                                                            fieldHTML += \'<div id="\'+br_id+\'"></div>\';
                                                            
                                                            $(wrapper).append(fieldHTML);
                                                            $(hidde).val(x);
                                }
                            }
                            
                        </script>';
                        echo $comp1;
                   ?>
                   @if (count($data->correo) > 0)
                        <?php $i=0; $contador=0; ?>
                       @foreach ($data->correo as $item)
                            <?php 
                                $id_delete = '';
                                    $id_str = substr('correo-'.$i,0,-1);
                                    $name_str = substr('correo[]',0,-2);
                                    $id_ = substr('correo-'.$i,0,-2); 
                                    $label = 'correo';
                                    $help = '';
                                    $placeholder = 'correo aqui ...';
                                    $name = 'correo[]';
                                    $icono = 'fa fa-envelope-o';
                            ?>                            
                            @if($i > 0)
                               <?php 
                               $comp = '';
                                    
                                $comp .= '
                                            <script>
                                                var maxField = 2;
                                                    var addButton = $(".add_button_'.$id_.'");
                                                    var wrapper = $(".field_wrapper_'.$id_.'");  
                                                    var hidde = $("#count_'.$id_.'");       
                                                    var x = '.($i-1).'; 
                                                    var conta = '.($i-1).';
                                                    agregars("'.$i.'", x, conta, maxField, "'.$id_str.'", "'.$label.'", "'.$icono.'", "'.$help.'", "'.$placeholder.'", "'.$name.'");

                                            </script>';
                                        echo $comp;
                               ?>
                               <script>
                                    $(function(e){
                                        var contador = '{{$i}}';
                                        var btn_add = '{{$name_str}}';
                                        $("#correo-"+contador).val("{{$item->nombre}}");
                                        
                                        
                                        $("#eliminar"+contador).on("click", function()
                                        {                                          
                                            var name = '{{$id_str}}'+contador;                                        
                                            $("#div_"+name).remove();
                                            $("#span_"+name).remove();
                                            $("#label_"+name).remove();
                                            $("#br_"+name).remove();

                                             var xff='{{$contador--}}';
                                            conta--;
                                            x--;

                                            $(hidde).val(contador);
                                        });
                                    });
                                </script>
                            @else
                                <div class="row">
                                    <div class="col-md-12">                                       
                                        
                                        {!! Form::textPluss_('correo-'.$i, 'correo[]', 'Correo '.($i+1), 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12, 1)) !!}
                                    </div>
                                </div> 
                                <script>
                                    $(function(e){
                                        $("#correo-{{$i}}").val("{{$item->nombre}}");
                                    });
                                </script>
                            @endif
                            
                            <?php $i++; $contador++;?>
                       @endforeach
                   @else
                        <div class="row">
                            <div class="col-md-12">
                                {!! Form::textPlus_('correo-0','correo[]', 'Correo', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar aqui el correo electronico, gracias.', 0, $errors, array(4,12, 2)) !!}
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
                        @foreach ($data->telefono as $item)
                            @if($j == 0)
                                <div class="row">
                                    <div class="col-md-6">
                                        {!! Form::text_('telefono-'.$j,'telefono[]', 'Telefono '.($j+1), 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12, 2)) !!}
                                    </div>
                                    
                                    <div class="col-md-6">
                                        {!! Form::text_('web','web', 'Pagina web ', 'fa fa-envelope-o', trans('form.placeholder'), 'Por favor, ingresar pagina web de la empresa, gracias.', 0, $errors, array(4,12)) !!}
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-6">
                                        {!! Form::text_('telefono-'.$j,'telefono[]', 'Telefono '.($j+1), 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12, 2)) !!}
                                    </div>
                                </div>
                            @endif
                            <script>
                                $(function(e){
                                    $("#telefono-{{$j}}").val("{{$item->nombre}}");
                                });
                            </script>
                            <?php $j++; ?>
                        @endforeach
                   @else
                        <div class="row">
                            <div class="col-md-6">
                                {!! Form::textPlus_('telefono-0','telefono[]', 'Telefono', 'fa fa-phone', trans('form.placeholder'), 'Por favor, ingresar aqui el numero de telefono, gracias.', 0, $errors, array(4,12,2)) !!}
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
    $('#edit_empresa').submit(function(e){
        e.preventDefault();   
        send_form_file('edit_empresa', 'POST', '/backend/empresa/update');
    });
</script>