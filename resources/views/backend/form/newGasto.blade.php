{!! Form::open(['url' => '/backend/gasto/store', 'id' => 'new_gasto', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
        {!! Html::box('Información del gasto', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6">
                    {!! Form::text_('g_nombre','nombre', 'Titulo del gasto', 'fa fa-tag', trans('form.placeholder'), 'Ingresar el nombre o titulo del gasto a registrar, gracias.', 1, $errors, array(4,12)) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::mask_('g_monto','monto', 'Monto del gasto', 'fa fa-usd', '0.00,00', 'Por favor ingresar el monto del gasto a registrar, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}
                 
                </div>                 
            </div>    
            <div class="row">                            
                <div class="col-md-6">
                    {!! Form::select2_('g_dato_id', 'dato_id', 'Responsable del gasto:', 'fa fa-user 2X', 'Seleccionar un responsable', 'Por favor seleccionar un responsable del gasto, gracias.',  [], null, null, $errors, array(2,12) , false, true) !!}                    
                </div>
                <div class="col-md-6">
                    {!! Form::select2_('g_tipogasto_id', 'tipogasto_id', 'Tipo de gasto:', 'fa fa-list 2X', 'Seleccionar tipo de gasto', 'Por favor seleccionar un tipo de gasto, gracias.',  [], null, true, $errors, array(2,12) , false, true) !!}                    
                </div>
            </div>    
            <div class="row">
                <div class="col-md-12">
                    {!! Form::textArea_ck('g_descripcion','descripcion', 'Detalles del gasto:', 'fa fa-comments', 'Ingresar detalles', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
                </div> 
            </div>    
        {!! Html::box_end() !!}
    </div>
     
 </div>
 <div class="row">  
    <div class="col-md-12">
        {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_new_empresa', 'Ingresar', 'class' => 'btn btn-lg btn-success', 'fa' => 'fa fa-save']) !!}
    </div>
 </div>
    
{!! Form::close() !!}
{!! Html::modal('tipogasto_modal', 'fa fa-plus', 'Registrar nuevo tipo de gasto', null, 60) !!}
{!! Html::modal('dato_modal', 'fa fa-plus', 'Registrar nuevo responsable', null, 80) !!}
@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $('#new_gasto').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('new_gasto', 'POST', '/backend/gasto/store', 'm_new_modal', null);
        });
    </script>
@else
    <script type="text/javascript">
        $('#new_gasto').submit(function(e){
            e.preventDefault();   
            update_form_file('new_gasto', 'POST', '/backend/gasto/store', '/backend/gasto/store');
        });
    </script>
@endif

<script type="text/javascript">
    $(document).ready(function(){
        $('#btn_add_g_tipogasto_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/tipogasto/newFormTipogasto',
                contentType: false,
                success: function (data) {
                    $('#content_tipogasto_modal').html(data);                            
                    $('#tipogasto_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        });

        $('#btn_add_g_dato_id').on('click', function(e){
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

        $('#g_tipogasto_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/tipogasto/select2',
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

        $('#g_dato_id').select2({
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