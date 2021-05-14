<div class="nav-tabs-custom">
    <ul class="nav nav-tabs pull-right">
        <li class="active"><a href="#tab_1-1" data-toggle="tab" aria-expanded="false"><i class="fa fa-plus"></i> {{ trans('label.new_banner') }}</a></li>

        <li class=""><a href="#tab_2-2" onclick="ajaxLoadPaginate('/backend/banner/shows', 'content_table');" data-toggle="tab" aria-expanded="false"><i class="fa fa-list-ul"></i> Gestionar Requerimientos</a></li>
    <li class="pull-left header"><i class="fa fa-th"></i>{{ trans('label.banners') }}</li>
    </ul>
    <div class="tab-content">
        <div class="active tab-pane" id="tab_1-1">
            <section class="content">
                <div class="row">
                    <div class="panel-body">
                        @include('backend.form.new_banner')
                    </div>
                <div>
            </section>
        </div>
        <!-- /.tab-pane -->
        <div class="tab-pane" id="tab_2-2">
            <section class="content">
                <div class="row">
                    <div class="panel-body">
                        
                        <div id="content_table">
                            
                        </div> 
                    </div>
                <div>
            </section>
        </div>
    </div>
    <!-- /.tab-content -->
</div>
{!! Html::modal('modal', 'fa fa-edit', 'Editar Registro', null, 80) !!}
<script>         
    $('#form_search').submit(function(e){
        e.preventDefault();
        send_form_search('form_search', 'GET', '/backend/banner/search', 'content_table');
    });
</script>