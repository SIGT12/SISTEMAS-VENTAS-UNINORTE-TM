<?php
session_start();
$error = $_SESSION['login_error'] ?? '';
$success = $_SESSION['login_success'] ?? '';
unset($_SESSION['login_error']);
unset($_SESSION['login_success']);
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acceso | Sistema de Ventas</title>

    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
</head>
<body>
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">
        <form action="../../controller/login.php" method="post" class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
            <input type="hidden" name="op" id="op" value="login">

            <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> Ventas <span class="tx-normal">]</span></div>
            <div id="formSubtitulo" class="tx-center mg-b-30 tx-gray-600">Sistema de Ventas UniNorte</div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger tx-12" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="alert alert-success tx-12" role="alert"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div id="nombreRegistro" class="form-group" style="display:none">
                <label for="usu_nom" class="tx-11 tx-uppercase tx-medium">Nombre completo</label>
                <input type="text" id="usu_nom" name="usu_nom" class="form-control" placeholder="Ingrese su nombre">
            </div>

            <div class="form-group">
                <label for="usu_sesion" class="tx-11 tx-uppercase tx-medium">Usuario</label>
                <input type="text" id="usu_sesion" name="usu_sesion" class="form-control" placeholder="Ingrese su usuario" required autofocus autocomplete="username">
            </div>

            <div class="form-group mg-b-20">
                <label for="usu_clave" class="tx-11 tx-uppercase tx-medium">Contraseña</label>
                <input type="password" id="usu_clave" name="usu_clave" class="form-control" placeholder="Ingrese su contraseña" required autocomplete="current-password">
            </div>

            <div id="claveRegistro" class="form-group mg-b-20" style="display:none">
                <label for="usu_clave_confirmar" class="tx-11 tx-uppercase tx-medium">Confirmar contraseña</label>
                <input type="password" id="usu_clave_confirmar" name="usu_clave_confirmar" class="form-control" placeholder="Repita la contraseña" autocomplete="new-password">
            </div>

            <button type="submit" id="btnAccion" class="btn btn-info btn-block">Iniciar sesión</button>

            <button type="button" id="btnCambiarModo" class="btn btn-link btn-block mg-t-10 tx-12">
                ¿No tienes cuenta? Crear usuario
            </button>
        </form>
    </div>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script>
        $(document).ready(function () {
            $('#btnCambiarModo').on('click', function () {
                var registro = $('#op').val() === 'registro';

                if (registro) {
                    $('#op').val('login');
                    $('#nombreRegistro, #claveRegistro').hide();
                    $('#usu_nom, #usu_clave_confirmar').prop('required', false);
                    $('#usu_sesion, #usu_clave').prop('autocomplete', 'username');
                    $('#formSubtitulo').text('Sistema de Ventas UniNorte');
                    $('#btnAccion').text('Iniciar sesión');
                    $(this).text('¿No tienes cuenta? Crear usuario');
                } else {
                    $('#op').val('registro');
                    $('#nombreRegistro, #claveRegistro').show();
                    $('#usu_nom, #usu_clave_confirmar').prop('required', true);
                    $('#usu_clave_confirmar').prop('autocomplete', 'new-password');
                    $('#formSubtitulo').text('Crear una cuenta nueva');
                    $('#btnAccion').text('Crear usuario');
                    $(this).text('Ya tengo cuenta. Iniciar sesión');
                }

                $('#usu_sesion').focus();
            });
        });
    </script>
</body>
</html>
