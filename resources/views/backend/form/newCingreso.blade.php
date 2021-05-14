{!! Form::open(['url' => '/backend/cingreso/store', 'id' => 'new_cingreso_form', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-12">
            {{ csrf_field() }}
            <div class="row">  
                <div class="col-md-4">
                    {!! Form::mask_('item_monto','monto', 'Monto:', 'fa fa-usd', '0.00,00', 'Por favor, ingrese el monto a ingresar en la cuenta, gracias.', 1, $errors, array(4,12), '#.##0,00') !!}      
                </div>           
                <div class="col-md-4">
                    {!! Form::select2_('categoria_id', 'categoria_id', 'Categoria:', 'fa fa-long-arrow-right 2X', trans('form.placeholder_categoria'), trans('form.title_categoria'),  [], null, 1, $errors, array(2,12), false, true ) !!}      
                </div>
                <div class="col-md-4">
                    {!! Form::select2_('cuenta_id', 'cuenta_id', 'Cuenta:', 'fa fa-long-arrow-right 2X', 'Seleccionar cuenta', 'Por favor selecciona una cuenta donde realizar el ingreso.',  [], null, 1, $errors, array(2,12), false, true ) !!} 
                </div>
            </div> 
    </div>
 </div>
 <div class="row">
    <div class="col-md-12">
        {!! Form::textArea_ck('descripcion','descripcion', 'Descripción de la cuenta:', 'fa fa-map-o', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
    </div>
</div> 
<div class="row">
    <div class="col-md-12" style="padding-left: 2%">
        {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
    </div>
</div> 

{!! Form::close() !!}
{!! Html::modal('p_new_modal', 'fa fa-plus', 'Registrar nueva categoria', null, 60) !!}
{!! Html::modal('c_new_modal', 'fa fa-plus', 'Registrar nueva cuenta', null, 60) !!}
<script type="text/javascript">
    $(function(){    
        $('#new_cingreso_form').submit(function(e){
            e.preventDefault();  
            v1_form('new_cingreso_form', 'POST', '/backend/cingreso/store', '/backend/cingreso/store', null, null);
        });

        $('#btn_add_categoria_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/categoria/newForm',
                contentType: false,
                success: function (data) {
                    $('#content_p_new_modal').html(data);                            
                    $('#p_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        })

        $('#categoria_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/cingreso/categoria/select2',
                dataType: 'json',
                data: function(params) {
                    var modulo_id = 2;//producto o stock
                    return {
                        modulo_id: modulo_id,
                        term: params.term || '',
                        page: params.page || 1
                    }
                },
                cache: true
            }
        });

        $('#btn_add_cuenta_id').on('click', function(e){
            $.ajax(
            {
                type: "GET",
                url: '/backend/banco/newForm',
                contentType: false,
                success: function (data) {
                    $('#content_c_new_modal').html(data);                            
                    $('#c_new_modal').modal({ backdrop: 'static', keyboard: false, show: true });
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        })

        $('#cuenta_id').select2({
            placeholder: 'Breed...',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '/backend/cingreso/cuenta/select2',
                dataType: 'json',
                data: function(params) {
                    var modulo_id = 2;//producto o stock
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