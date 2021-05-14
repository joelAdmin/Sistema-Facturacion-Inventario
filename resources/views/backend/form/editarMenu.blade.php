<div class="row modal-body">
        <div class="content">
            {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.menu.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
            <div class="row">  
                    <div class="col-md-6">
                        {!! Html::box('Información del menú', 'fa fa-th-large', 'success') !!}
                            {{ csrf_field() }}
                            {!! Form::hidden('id', $data->id) !!}
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::text_('nombre_','nombre', null, 'fa fa-tag', trans('form.placeholder_menu'), trans('form.title_menu'), 1, $errors, array(4,12)) !!}
                                </div>
                                <div class="col-md-6">
                                    {!! Form::switch_css_('evento_', 'evento', 'Activar menú en la pagina princiapal',  array(0 => 'ENLACE', 1 => 'EVENTO'), $data->evento, $errors,  array(2, 12)) !!}  
                                   {{-- {!! Form::text_('evento','evento', null, 'fa  fa-circle-o-notch', trans('form.placeholder_evento'), trans('form.title_evento'), 1, $errors, array(4,12)) !!}
                                    --}}
                                </div>  
                            </div> 
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('url_','url', null, 'fa fa-chain ', trans('form.placeholder_url'), trans('form.title_url'), 1, $errors, array(4,12)) !!}
                                </div>
                            </div>        
                        {!! Html::box_end() !!}
                    </div>
                    <div class="col-md-6">
                        {!! Html::box('Posición y estilo del menú.', 'fa fa-th-large', 'success') !!}
                            <div class="row">  
                                <div class="col-md-2">
                                    {!! Form::switch_css_('orden_', 'orden', 'Activar menú en la pagina princiapal',  array(0 => 'ANTES', 1 => 'DESPUES'), null, $errors, array(2, 12)) !!}
                                </div> 
                                                
                                <div class="col-md-8">
                                    {!! Form::select_('get_menu_', 'get_menu', null, 'fa fa-long-arrow-right 2X', 'Seleccionar menú...', trans('title.select_menu'), $menus, null, 1, $errors, array(2,12) ) !!}            
                                </div>
                                
                            </div> 
                            <div class="row">
                                <div class="col-md-2">
                                    {!! Form::switch_css_('activo_', 'activo', 'Activar menú en la pagina princiapal',  array(1 => 'ACTIVO', 0 => 'NO'), $data->activo, $errors, array(2, 12)) !!}  
                                </div>
                                <div class="col-md-8">
                                    {!! Form::text_('claseccs_','claseccs', null, 'fa  fa-sun-o', trans('form.placeholder_clasecss'), trans('form.title_clasecss'), 1, $errors, array(4,12)) !!}
                                </div>
                            </div>          
                        {!! Html::box_end() !!}
                    </div>
                 </div>
                
                 <div class="row">
                    {!! Form::textArea_ck('contenido_','contenido', null, 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 1, $errors, array(4,12,6)) !!}
                 </div> 
                <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">x Cerrar</button>
                        {!! Form::submit_(trans('form.btn_update'), ['id' =>'btn_', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
                </div> 
            {!! Form::close() !!}
        </div>
    </div>
    <script type="text/javascript">
       $('#edit_form').submit(function(e){
            e.preventDefault();
            document.getElementById('contenido_').value = CKEDITOR.instances.contenido_.getData();
            send_form_table('edit_form', 'POST', '/backend/menu/update', 'table_data');  
        });

        $(function(){
            if($("#evento_").val()==1)
            {
                $("#url_").prop("disabled", true);
                CKEDITOR.instances['contenido_'].setReadOnly(true);
            
            }else
            {
                $("#url_").prop("disabled", false);
                CKEDITOR.instances['contenido_'].setReadOnly(true);
            }
        });
               
        $("#evento_").on("click", function(){
            if($("#evento_").val()==1)
            {
                $("#url_").prop("disabled", true);
                CKEDITOR.instances['contenido'].setReadOnly(false);         
            }else
            {
                $("#url_").prop("disabled", false);
                CKEDITOR.instances['contenido_'].setReadOnly(true);
            }
        });    
    </script>