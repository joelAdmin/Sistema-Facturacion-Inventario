<!-- inicipo modal -->
<div class="modal modal-danger fade in" id="modal_bloqueo" style="display: block; padding-right: 17px;">
    <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close cerrar" data-dismiss="" aria-label="Close">
                <span aria-hidden="true">×</span></button>
              <h4 class="modal-title"><i class="fa fa fa-expeditedssl"></i> Acceso denegado </h4>
            </div>
            <div class="modal-body">
                    No, tiene permisos para acceder a este modulo, por favor contacte su administrador de sistemas, Gracias.
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger pull-left cerrar" data-dismiss="modal"><i class="fa fa-close"></i> Cerrar todo</button>
              <!--<button type="button" class="btn btn-primary"> <i class="fa fa-save"></i> Guardar</button>-->
            </div>
          </div>
          <!-- /.modal-content -->
    </div>
        <!-- /.modal-dialog -->
</div>
<script>
    $(function(){
            $(".cerrar").on("click", function(){
                $("#modal_bloqueo").attr("style", "display:none");
            });
    });
</script>
<!-- fin modal -->