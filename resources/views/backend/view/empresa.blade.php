<div class="nav-tabs-custom">
    <ul class="nav nav-tabs pull-right">
        <li class="active"><a href="#tab_1-1" data-toggle="tab" aria-expanded="false"><i class="fa fa-new"></i> Registro</a></li>

    <li class=""><a href="#tab_2-2"  data-toggle="tab" id="tab_gestor" aria-expanded="false"><i class="fa fa-list-ul"></i> Otros</a></li>
    <li class="pull-left header"><i class="fa fa-th"></i>Datos de la empresa</li>
    </ul>
    <div class="tab-content">
        <div class="active tab-pane" id="tab_1-1">
            <section class="content">
                <div class="row">
                    <div class="panel-body">
                        @if (count($empresa) > 0)
                            @include('backend.form.editarEmpresa')
                        @else
                            @include('backend.form.newEmpresa')
                        @endif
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
    $(function(e){
       
    });
</script>