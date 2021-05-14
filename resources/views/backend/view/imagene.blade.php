<div class="row">
    <div class="body">
        <div class="content">
            <div class="panel-body">
                <button class="btn btn-danger" id="eleminar_img" onclick="eliminarImg({{$datos->id}});"><i class="fa fa-trash"></i> Quitar</button><br/><br/>
                <img width="auto;" height="auto;" src="{{ asset(''.$datos->url.'/'.$datos->nombre.'') }}" />
            </div>
        </div>
    </div>
</div>

<script>
    function eliminarImg(id){
        $.confirm({
            icon: 'fa fa-trash',
            theme: 'material',
            closeIcon: true,
            type: 'red',
            title: 'Eliminar',
            content: '¿ Esta seguro de eliminar la siguiente imagen ?',
            autoClose: 'cancelAction|9000',
            buttons: {
                Si: function () {
                   
                    $.notify({
                                        // options
                                        icon: 'fa fa-trash',
                                        title: 'eleminando',
                                        message: 'Elminando imagen'
                                }, {
                                        // settings
                                        type: 'danger',
                                        allow_dismiss: true,
                                        showProgressbar: true,
                                        progress: 40
                                });                        
                        $.ajax(
                        {
                            type: "GET",
                            url: '/backend/archivo/destroy/'+id,
                            contentType: false,
                            success: function (data) 
                            {	
                                //aqui cerramos el modal
                                $('#img_'+id).hide();
                                //$('#img_'+id).remove();
                                $('#modal_img').hide();
                            },
                            error: function (xhr, status, error) 
                            { 
                                alert(xhr.responseText); 
                            } 
                        });           
                },
                cancelAction: function () {
                    text: 'Cancelar',
                    $.alert({
                        icon: 'fa fa-info-circle',
                        theme: 'material',
                        type: 'red',
                        title: 'Mensaje',
                        content: 'Tiempo excedido operacion cancelada, por favor intente de nuevo. '
                    });
                }
            }
        });
    }
</script>
