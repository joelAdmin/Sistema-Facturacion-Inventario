<div class="nav-tabs-custom">
    <ul class="nav nav-tabs pull-right">
        <li class="active"><a href="#tab_1-1" data-toggle="tab" aria-expanded="false"><i class="fa fa-plus"></i> Generar informe</a></li>
    <li class="pull-left header"><i class="fa fa-th"></i> Informes de compra</li>
    </ul>
    <div class="tab-content">
        <div class="active tab-pane" id="tab_1-1">
            <section class="content">
                <div class="row">
                    <div class="panel-body">
                        @include('backend.table.datatableInformeCompra')
                    </div>
                <div>
            </section>
        </div>
        <!-- /.tab-pane -->
        
    </div>
    <!-- /.tab-content -->
</div>

<script>
    $(function(e){
       
        var oTable = $('#table_data').dataTable(); 
        oTable.fnDraw(false);
        
    });
</script>