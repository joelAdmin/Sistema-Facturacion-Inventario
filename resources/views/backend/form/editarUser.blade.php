
{!! Form::model($data, ['id' => 'edit_user', 'route' => ['backend.user.update', $data->id], 'class' => 'form-horizontal', 'method' => 'PUT', 'files' => true]) !!}
        <div class="row">  
            <div class="col-md-12">
                    {{ csrf_field() }}
                    {!! Form::hidden('id', $data->id) !!}
                    
                    <div class="row">
                        <div class="col-md-8">
                            {!! Html::box('Información general', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('name_','name', 'usuario', 'fa fa-user', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                                </div>  
                                              
                            </div> 
                            <div class="row">                        
                                <div class="col-md-12">
                                    {!! Form::select2_('dato_id_', 'dato_id', 'Pertenece a:', 'fa fa-user', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  [], null, false, $errors, array(2,12), false, true) !!} 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('email_','email', 'Correo', 'fa fa-envelope', trans('form.placeholder'), 'Por favor, ingrese los apellidos, gracias.', 1, $errors, array(4,12)) !!}
                                </div>
                            </div>
                            <div class="row">                        
                                <div class="col-md-12">
                                    {!! Form::select_('role_id_', 'role_id', 'Perfil de usuario', 'fa fa-user', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  $roles, $role_selected->first()->id, 1, $errors, array(2,12), true) !!} 
                                </div>
                            </div>
                            <br/>
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::password_('password_','password', 'Contraseña ', 'fa fa-lock', trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                                </div>  
                                <div class="col-md-6">
                                    {!! Form::password_('confirmpassword_','confirmpassword', 'Repetir contraseña', 'fa fa-lock', trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                                </div>   
                            </div>
                            {!! Html::box_end() !!}
                        </div>
                        <div class="col-md-4">
                          
                            {!! Html::box('Foto', 'fa fa-th-large', 'success') !!}
                            <br/>
                            @if (!is_null($data->archivo))
                                {!! Form::file_('image_','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), $data->archivo->url.'/'.$data->archivo->nombre) !!}
                            @else
                                {!! Form::file_('image_','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), 'default') !!} 
                            @endif                            
                                      
                        {!! Html::box_end() !!}
                        </div>
                    </div>
            </div>
        </div>
        <div class="row">
                    <div class="col-md-12" style="padding-left: 1%">
                        {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_edit', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}  
                    </div>
        </div>
{!! Form::close() !!}

{!! Html::modal('dato_modal_', 'fa fa-plus', 'Registrar nuevo responsable', null, 80) !!}
   
    <script type="text/javascript">
        $('#edit_user').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('edit_user', 'POST', '/backend/user/update', 'modal', null);
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function(){
            $('#btn_add_dato_id_').on('click', function(e){
                $.ajax(
                {
                    type: "GET",
                    url: '/backend/dato/store',
                    contentType: false,
                    success: function (data) {
                        $('#content_dato_modal_').html(data);                            
                        $('#dato_modal_').modal({ backdrop: 'static', keyboard: false, show: true });
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            });
    
            $('#dato_id_').select2({
                placeholder: 'Breed...',
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '/backend/dato/select2',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        }
                    },
                    cache: true
                }
            });
        });
    </script>