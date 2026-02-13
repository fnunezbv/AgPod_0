<?php
if (!isset($con)) {
  ?>
  <!-- Modal -->
  <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModal2Label">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
              aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModal2Label"><i class='glyphicon glyphicon-edit'></i> Editar Paciente</h4>
        </div>
        <div class="modal-body">
          <form class="form-horizontal" method="post" id="editar_usuario" name="editar_usuario">
            <div id="resultados_ajax2"></div>
            <div class="form-group">
              <label for="firstname2" class="col-sm-4 control-label">Apellidos y Nombres</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" id="ApelNomPaci" name="ApelNomPaci"
                  placeholder="Apellidos y Nombres" required>
                <input type="hidden" id="modCli_id" name="modCli_id">
              </div>
            </div>
            <div class="form-group">
              <label for="lastname2" class="col-sm-4 control-label">Domicilio</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" id="DomicilioPaci" name="DomicilioPaci" placeholder="Domicilio"
                  required>
              </div>
            </div>
            <div class="form-group">
              <label for="user_name2" class="col-sm-4 control-label">Celular</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" id="IdCelularPaci" name="IdCelularPaci" placeholder="Celular"
                  pattern="[a-zA-Z0-9]{2,64}" title="Nombre de usuario ( sólo letras y números, 2-64 caracteres)"
                  required>
              </div>
            </div>
            <div class="form-group">
              <label for="user_email2" class="col-sm-4 control-label">Esta activo</label>
              <div class="col-sm-2">
                <input type="text" class="form-control" id="ActivoPaci" name="ActivoPaci" disabled>
              </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" id="actualizar_datos">Actualizar datos</button>
        </div>
        </form>
      </div>
    </div>
  </div>
  <?php
}
?>