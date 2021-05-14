<div class="row modal-body">
    <div class="content">
        {!! Form::model($data, ['id' => 'edit_form', 'route' => ['backend.submenu.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => false]) !!}
        <div class="row">  
            <div class="col-md-6">
                {!! Html::box('Información del submenú', 'fa fa-th-large', 'success') !!}
                    {{ csrf_field() }}
                    {!! Form::hidden('id', $data->id) !!}
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::select_('get_menu_', 'get_menu', null, 'fa fa-long-arrow-right 2X', 'Seleccionar menú...', trans('title.select_menu'), $menu, $data->menu_id, 1, $errors, array(2,12) ) !!}            
                        </div>
                        <div class="col-md-6">
                            {!! Form::text_('nombre_','nombre', null, 'fa fa-tag', trans('form.placeholder_menu'), trans('form.title_menu'), 1, $errors, array(4,12)) !!}
                        </div>  
                    </div> 
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::switch_css_('evento_', 'evento', 'Activar menú en la pagina princiapal',  array(0 => 'ENLACE', 1 => 'EVENTO'), $data->evento, $errors,  array(2, 12)) !!}  
                                   
                           {{-- {!! Form::text_('evento','evento', null, 'fa  fa-circle-o-notch', trans('form.placeholder_evento'), trans('form.title_evento'), 1, $errors, array(4,12)) !!}
                            --}}
                        </div>
                        <div class="col-md-6">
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
                            {!! Form::select_('get_submenu_', 'get_submenu', null, 'fa fa-long-arrow-right 2X', 'Seleccionar menú...', trans('title.select_menu'), $submenus, null, 1, $errors, array(2,12) ) !!}            
                        </div>
                        
                    </div> 
                    <div class="row">
                        <div class="col-md-2">
                            {!! Form::switch_css_('activo_', 'activo', 'Activar menú en la pagina princiapal',  array(1 => 'ACTIVO', 0 => 'NO'), null, $errors, array(2, 12)) !!}  
                        </div>
                        <div class="col-md-8">
                            {!! Form::text_('clasecss_','clasecss', null, 'fa  fa-sun-o', trans('form.placeholder_clasecss'), trans('form.title_clasecss'), 1, $errors, array(4,12)) !!}
                        </div>
                    </div>          
                {!! Html::box_end() !!}
            </div>
        </div>

        <div class="row">
            {!! Form::textArea_ck('contenido_','contenido', null, 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 1, $errors, array(4,12,6)) !!}
        </div> 
            {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-success', 'fa' => 'fa fa-save']) !!}  
        {!! Form::close() !!}
    </div>
</div>

<script type="text/javascript">
    
    $('#edit_form').submit(function(e){
        e.preventDefault();
        document.getElementById('contenido_').value = CKEDITOR.instances.contenido_.getData();
        send_form_table('edit_form', 'POST', '/backend/submenu/update', 'table_data');  
    });

    $('#get_menu').change(function()
	{
			//colocar un load aqui
			var id = $(this).val();
		
			$.ajax({
				type: "GET",
				url:'/backend/submenu/show/'+parseInt(id),
				dataType: "json",
				success: function(data)
				{
                    var html = '';
                    
				    if (data.submenus != null ) 
				    {
				    	html += '<option value="">Seleccionar aqui ....</option>';
				    	$.each(data, function(i,v)
				    	{
				    		data2 = eval('(' + data[i] + ')');
							$.each(data2, function(j,n)
				    		{
				    			num = parseInt(j);
								html += '<option value="'+num+'">'+data2[j]+'</option>';
				    		});
				    	});
				    	$("#get_submenu").html(html);
				    }else
				    {
				    	html += '<option value="">No hay resultados ....</option>';
				    	$("#get_submenu").html(html);
				    }
				},
				error: function (xhr, status, error) 
				{ 
					alert(xhr.responseText); 
				} 
			});

	});

    $(function(){
            if($("#evento_").val()==1)
            {
                $("#url_").prop("disabled", true);
                CKEDITOR.instances['contenido'].setReadOnly(true);
            
            }else
            {
                $("#url_").prop("disabled", false);
                CKEDITOR.instances['contenido'].setReadOnly(true);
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