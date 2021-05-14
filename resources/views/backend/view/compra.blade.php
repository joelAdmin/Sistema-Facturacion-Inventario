<div class="nav-tabs-custom">
    <ul class="nav nav-tabs pull-right">
        <li class="active"><a href="#tab_1-1" data-toggle="tab" aria-expanded="false"><i class="fa fa-plus"></i> Nuevo factura</a></li>

    <li class=""><a href="#tab_2-2"  data-toggle="tab" id="tab_gestor" aria-expanded="false"><i class="fa fa-list-ul"></i> Gestor de facturas</a></li>
    <li class="pull-left header"><i class="fa fa-th"></i>Compras</li>
    </ul>
    <div class="tab-content">
        <div class="active tab-pane" id="tab_1-1">
            <section class="content">
                <div class="row">
                    <div id="load" class="load" style="padding-top: 10%; padding-left: 20%; z-index: 3000; position: absolute; text-align: center;"></div>
                    <div class="panel-body form-content">
                        @include('backend.form.newCompra')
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
                           @include('backend.table.datatableCompra')
                        </div> 
                    </div>
                <div>
            </section>
        </div>
    </div>
    <!-- /.tab-content -->
</div>
{!! Html::modal('c_modal', 'fa fa-edit', 'Editar Registro', null, 80) !!}
{!! Html::modal('c_modal_fact', 'fa fa-list', 'Ver factura', null, 80) !!}

<script>
    $(function(e){
        $('#tab_gestor').on('click', function(){
            var oTable = $('#table_data').dataTable(); 
            oTable.fnDraw(false);
        });
    });
</script>