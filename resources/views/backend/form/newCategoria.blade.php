{!! Form::open(['url' => '/backend/categoria/store', 'id' => 'new_categoria', 'class' => 'form-horizontal', 'method' => 'POST', 'files' => false]) !!}
 <div class="row">  
    <div class="col-md-8">
        {!! Html::box('Información del la Categoria', 'fa fa-th-large', 'success') !!}
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-12">
                    {!! Form::text_('c_nombre','nombre', 'Nombre de la categoria', 'fa fa-building', trans('form.placeholder'), 'Ingrese el nombre de la categoria aqui.', 1, $errors, array(4,12)) !!}
                </div>                
            </div>           
        {!! Html::box_end() !!}
    </div>
   <div class="col-md-4">
        {!! Html::box('Ingresar imagen', 'fa fa-th-large', 'success') !!}
            <br/>
            {!! Form::file_('c_image','image', null, 'fa fa-photo', trans('form.company'), trans('form.title_text_company'), 1, $errors, array(4,12), null) !!}            
        {!! Html::box_end() !!}
    </div>
 </div>
 <div class="row">
    <div class="col-md-12">
        {!! Html::box('Detalles', 'fa fa-th-large', 'success') !!}
            {!! Form::textArea_('c_descripcion','descripcion', 'Descripción de la categoría:', 'fa fa-comment', 'Ingresar descripción', trans('form.title_text_company'), 0, $errors, array(4,12,6)) !!}
        {!! Html::box_end() !!}
    </div>
 </div> 
 <div class="row">
        <div class="col-md-12" style="padding-left: 1%">
           {!! Form::submit_(trans('form.btn_save'), ['id' =>'btn_save_new', 'Ingresar', 'class' => 'btn btn-lg btn-success save', 'fa' => 'fa fa-save']) !!} 
        </div>
</div>  
{!! Form::close() !!}
@if ((isset($modal)) && ($modal==true))
    <script type="text/javascript">
        $('#new_categoria').submit(function(e){
            e.preventDefault();   
            send_form_modal_file('new_categoria', 'POST', '/backend/categoria/store', 'p_new_modal', null);
        });
    </script>
@else
    <script type="text/javascript">
        $('#new_categoria').submit(function(e){
            e.preventDefault();   
            update_form_file('new_categoria', 'POST', '/backend/categoria/store', '/backend/categoria/store');
        });
    </script>
@endif