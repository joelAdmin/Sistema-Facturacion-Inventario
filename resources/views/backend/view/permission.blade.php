
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Control de permisos de usuarios
        <small>4 perfiles</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Mailbox</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-3">
          <a href="#" class="btn btn-primary btn-block margin-bottom"><i class="fa fa-plus"></i> Nuevo Perfil de usuario</a>

          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-users"></i> Perfiles</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                  <?php $i=0; ?>
                  @foreach ($roles as $item)
                    <?php $i++; ?>
                    <li class="li @if($i==1) active @endif" id="li_{{$item->id}}" ><a href="#" data-id="{{$item->id}}" class="select_role"><i class="fa fa-circle-o text-light-blue"></i> {{$item->name}}<!--<span class="label label-primary pull-right">12</span>--></a></li>
                  @endforeach
                    {{--<li class="active"><a href="#"><i class="fa fa-inbox"></i> Inbox
                    <span class="label label-primary pull-right">12</span></a></li>
                    <li><a href="#"><i class="fa fa-envelope-o"></i> Sent</a></li>
                    <li><a href="#"><i class="fa fa-file-text-o"></i> Drafts</a></li>
                    <li><a href="#"><i class="fa fa-filter"></i> Junk <span class="label label-warning pull-right">65</span></a>
                    </li>
                    <li><a href="#"><i class="fa fa-trash-o"></i> Trash</a></li>--}}
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /. box -->
          {{--
          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Labels</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="#"><i class="fa fa-circle-o text-red"></i> Important</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-yellow"></i> Promotions</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-light-blue"></i> Social</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          --}}
          <!-- /.box -->
        </div>
        <!-- /.col -->
        <div class="col-md-9">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title"><i class="fa fa-cogs" aria-hidden="true"></i> Permisos</h3>

              <div class="box-tools pull-right">
                <div class="has-feedback">
                  <input type="text" id="search_" class="form-control input-sm" placeholder="Search Mail">
                  <span class="glyphicon glyphicon-search form-control-feedback"></span>
                </div>
              </div>
              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              {{--
              <div class="mailbox-controls">
                <!-- Check all button -->
                <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-square-o"></i>
                </button>
                <div class="btn-group">
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-trash-o"></i></button>
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-reply"></i></button>
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-share"></i></button>
                </div>
                <!-- /.btn-group -->
                <button type="button" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i></button>
                <div class="pull-right">
                  1-50/200
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-chevron-left"></i></button>
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-chevron-right"></i></button>
                  </div>
                  <!-- /.btn-group -->
                </div>
                <!-- /.pull-right -->
              </div>--}}
              <div class="panel-body">
                <div class="table-responsive mailbox-messages">
                  <table id="table_permission" class="table table-hover table-striped">
                    <tbody>
                    
                    </tbody>
                  </table>
                  <!-- /.table -->
                </div>
              </div>
              <!-- /.mail-box-messages -->
            </div>
            <!-- /.box-body -->
            {{--<div class="box-footer no-padding">
              <div class="mailbox-controls">
                <!-- Check all button -->
                <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="fa fa-square-o"></i>
                </button>
                <div class="btn-group">
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-trash-o"></i></button>
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-reply"></i></button>
                  <button type="button" class="btn btn-default btn-sm"><i class="fa fa-share"></i></button>
                </div>
                <!-- /.btn-group -->
                <button type="button" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i></button>
                <div class="pull-right">
                  1-50/200
                  <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-chevron-left"></i></button>
                    <button type="button" class="btn btn-default btn-sm"><i class="fa fa-chevron-right"></i></button>
                  </div>
                  <!-- /.btn-group -->
                </div>
                <!-- /.pull-right -->
              </div>
            </div>
            --}}
          </div>
          <!-- /. box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->

    <script type='text/javascript'>   
          load_data(1);
        
            function load_data(role_id=1)
            {
                var t =  $('#table_permission').DataTable(
                    {
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: "/permission/listTable/",
                            type: 'GET',
                            data:{role_id:role_id}
                        },
                        "language": 
                        {
                            "sProcessing":     "Procesando...",
                            "sLengthMenu":     "Mostrar _MENU_ registros",
                            "sZeroRecords":    "No se encontraron resultados",
                            "sEmptyTable":     "Ningún dato disponible en esta tabla",
                            "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                            "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                            "sInfoPostFix":    "",
                            "sSearch":         "Buscar:",
                            "sUrl":            "",
                            "sInfoThousands":  ",",
                            "sLoadingRecords": "Cargando...",
                            "oPaginate": 
                            {
                                "sFirst":    "Primero",
                                "sLast":     "Último",
                                "sNext":     "Siguiente",
                                "sPrevious": "Anterior"
                            },
                                "oAria": 
                            {
                                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                            }
                        }, 
                        columns: 
                        [
                            {
                                "render": function (data, type, JsonResultRow, meta) {                                    
                
                                    var html = '';
                                    if(JsonResultRow.checked)
                                    {
                                         html = '<input type="checkbox" OnClick="input_checked('+JsonResultRow.role.id+', '+JsonResultRow.id+', 1)" value="1" class="input_checked" checked>'; 
                                    }else
                                    {
                                        html = '<input type="checkbox" OnClick="input_checked('+JsonResultRow.role.id+', '+JsonResultRow.id+', 0)"  value="0" data-roleid="'+JsonResultRow.role.id+'" class="input_checked" >'; 
                                    }                                    
                                                                          
                                    return html;
                                }
                            },
                            {
                                "render": function (data, type, JsonResultRow, meta) {                                     
                                    var html = '<td class="mailbox-name"><a href="read-mail.html">'+JsonResultRow.role.name+'</a></td>';                                        
                                    return html;
                                }
                            },
                            
                            { 
                                "render": function (data, type, JsonResultRow, meta) {
                                    var html = '<b>'+JsonResultRow.permission+'</b> - '+JsonResultRow.descripcion;                               
                                    return html;
                                }
                            }                      
                        ],
                        "columnDefs": 
                        [ 
                            {
                                "searchable": false,
                                "orderable": false,
                                "targets": 0
                            } 
                        ],
                        order: [[0, 'desc']]
                    });
            }
    
            $("#table_permission").css("width","100%");
                    //para colocar el autoincremento
              /* t.on( 'order.dt search.dt', function () {
                t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                                cell.innerHTML = i+1;
                            } );
                }).draw();*/
    
            var dataTable = $('#table_permission').dataTable();
            $("#search_").keyup(function() {
                dataTable.fnFilter(this.value);
            });
           
            $('.select_role').on('click', function(){

                $('.li').removeClass('active');               
                var role_id = $(this).data('id');
            
               $('#li_'+role_id).addClass('active');
               $(this).addClass('active');

                $('#table_permission').DataTable().destroy();
                load_data(role_id);
            });

            function input_checked(role_id, permission_id, valor){
              
                $.ajax({
                    type:'GET',
                    url: '/permission/update/',
                    data:{role_id:role_id, permission_id:permission_id, valor:valor},
                    success: function(data) {
                       
                        var html = '';   
                        if(data.error)
                        {
                          console.log(data.message);
                        }  
                        if(data.success)
                        {
                          console.log(data.message);
                        } 
                        $('#table_permission').DataTable().destroy();
                        load_data(role_id);
                        /*var oTable = $('#table_permission').dataTable();
                        oTable.fnDraw(); */                                                      
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseText);
                    }
                }); 
                
            }
    </script>
    <style type="text/css">
        .dataTables_filter {
                display: none;
        }
        #table_permission thead{
            display: none;
        }
    </style>
    <!-- iCheck -->
<script src=" {{asset('plantilla/plugins/iCheck/icheck.min.js')}}"></script>