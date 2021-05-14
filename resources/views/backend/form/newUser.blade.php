
        {!! Form::open(['url' => '/backend/user/store', 'id' => 'new_user', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => true]) !!}
        <div class="row">  
            <div class="col-md-12">
                
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-8">
                            {!! Html::box('Información general', 'fa fa-th-large', 'success') !!}
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('name','name', 'usuario', 'fa fa-user', trans('form.placeholder'), 'Por favor, ingrese los nombres, gracias.', 1, $errors, array(4,12)) !!}
                                </div>  
                                              
                            </div> 
                            <div class="row">                        
                                <div class="col-md-12">
                                    {!! Form::select2_('dato_id', 'dato_id', 'Pertenece a:', 'fa fa-user', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  [], null, false, $errors, array(2,12), false, true) !!} 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::text_('email','email', 'Correo', 'fa fa-envelope', trans('form.placeholder'), 'Por favor, ingrese los apellidos, gracias.', 1, $errors, array(4,12)) !!}
                                </div>
                            </div>
                            <div class="row">                        
                                <div class="col-md-12">
                                    {!! Form::select_('role_id', 'role_id', 'Perfil de usuario', 'fa fa-user', 'Seleccionar tipo ', 'Por favor, seleccionar tipo de indentificación, gracias.',  $roles, null, 1, $errors, array(2,12), true) !!} 
                                </div>
                            </div>
                            <br/>
                            <div class="row">
                                <div class="col-md-6">
                                    {!! Form::password_('password','password', 'Contraseña ', 'fa fa-lock', trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                                </div>  
                                <div class="col-md-6">
                                    {!! Form::password_('confirmpassword','confirmpassword', 'Repetir contraseña', 'fa fa-lock', trans('form.placeholder_clave'), trans('form.title_clave'), 1, $errors, array(4,12)) !!}
                                </div>   
                            </div>
                            {!! Html::box_end() !!}
                        </div>
                        <div class="col-md-4">
                            {!! Html::box('Foto', 'fa fa-th-large', 'success') !!}
                            <br/>
                            {!! Form::file_('image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), 'default') !!} 
                                      
                        {!! Html::box_end() !!}
                        </div>
                    </div>
                                        
                
            </div>
            
        </div>
        <div class="row">
            <div class="col-md-12" style="padding-left: 1%">
                {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
            </div>
        </div>
        {!! Form::close() !!}
        {!! Html::modal('dato_modal', 'fa fa-plus', 'Registrar nuevo responsable', null, 80) !!}
    @if ((isset($modal)) && ($modal==true))
        <script type="text/javascript">
            $('#new_user').submit(function(e){
                e.preventDefault();   
                send_form_modal_file('new_user', 'POST', '/backend/user/store', 'm_new_modal', null);
            });
        </script>
    @else
        <script type="text/javascript">
            $('#new_user').submit(function(e){
                e.preventDefault();   
                update_form_file('new_user', 'POST', '/backend/user/store', '/backend/user/store');
            });
        </script>
    @endif
    <script type="text/javascript">
        $(document).ready(function(){
            
    
            $('#btn_add_dato_id').on('click', function(e){
                $.ajax(
                {
                    type: "GET",
                    url: '/backend/dato/store',
                    contentType: false,
                    success: function (data) {
                        $('#content_dato_modal').html(data);                            
                        $('#dato_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                    },
                    error: function (xhr, status, error) {
                        alert(xhr.responseText);
                    }
                });
            });
    
            $('#dato_id').select2({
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