<div id="modalmantenimiento" class="modal fade" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">
                    Nuevo Registro
                </h6>
            </div>

            <form action="" method="POST" id="usuario_form">
                <div class="modal-body pd-25">
                    <input type="hidden" name="user_id" id="user_id">

                    <div class="form-group d-flex align-items-center justify-content-between">
                        <label for="user_nom" class="form-control-label me-2">Nombre:</label>
                        <input type="text" class="form-control me-2"
                            id="user_nom" name="user_nom"
                            placeholder="Ingrese el nombre" required>
                    </div>

                    <div class="form-group d-flex align-items-center justify-content-between">
                        <label for="user_usuario" class="form-control-label me-2">Usuario:</label>
                        <input type="text" class="form-control me-2"
                            id="user_usuario" name="user_usuario"
                            placeholder="Ingrese el usuario" required autocomplete="username">
                    </div>

                    <div class="form-group d-flex align-items-center justify-content-between">
                        <label for="user_contra" class="form-control-label me-2">Contraseña:</label>
                        <input type="password" class="form-control me-2"
                            id="user_contra" name="user_contra"
                            placeholder="Ingrese la contraseña" autocomplete="new-password">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">
                        Guardar
                    </button>
                    <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium"
                        data-dismiss="modal">
                        Cerrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
