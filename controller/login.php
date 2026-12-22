<?php
session_start();

require_once(__DIR__ . '/../config/conexion.php');

$op = $_GET['op'] ?? '';

if ($op === 'logout') {
    session_unset();
    session_destroy();
    header('Location: ../view/login/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../view/login/index.php');
    exit;
}

if (($_POST['op'] ?? 'login') === 'registro') {
    $nombre = trim($_POST['usu_nom'] ?? '');
    $usuario = trim($_POST['usu_sesion'] ?? '');
    $clave = $_POST['usu_clave'] ?? '';
    $confirmar = $_POST['usu_clave_confirmar'] ?? '';

    if ($nombre === '' || $usuario === '' || $clave === '' || $confirmar === '') {
        $_SESSION['login_error'] = 'Complete todos los datos para crear la cuenta.';
        header('Location: ../view/login/index.php');
        exit;
    }

    if ($clave !== $confirmar) {
        $_SESSION['login_error'] = 'Las contraseñas no coinciden.';
        header('Location: ../view/login/index.php');
        exit;
    }

    try {
        $conexion = new Conectar();
        $pdo = $conexion->Conexion();

        $existe = $pdo->prepare('SELECT usu_id FROM tm_usuario WHERE usu_sesion = ? LIMIT 1');
        $existe->execute([$usuario]);

        if ($existe->fetch()) {
            $_SESSION['login_error'] = 'El nombre de usuario ya existe.';
            header('Location: ../view/login/index.php');
            exit;
        }

        $insertar = $pdo->prepare(
            'INSERT INTO tm_usuario
             (usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
             VALUES (?, ?, ?, NOW(), NULL, NULL, 1)'
        );
        $insertar->execute([$nombre, $usuario, password_hash($clave, PASSWORD_DEFAULT)]);

        $_SESSION['login_success'] = 'Usuario creado correctamente. Ya puedes iniciar sesión.';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['login_error'] = 'No fue posible crear el usuario.';
    }

    header('Location: ../view/login/index.php');
    exit;
}

$usuario = trim($_POST['usu_sesion'] ?? '');
$clave = $_POST['usu_clave'] ?? '';

if ($usuario === '' || $clave === '') {
    $_SESSION['login_error'] = 'Complete el usuario y la contraseña.';
    header('Location: ../view/login/index.php');
    exit;
}

try {
    $conexion = new Conectar();
    $pdo = $conexion->Conexion();

    $sql = $pdo->prepare(
        'SELECT usu_id, usu_nom, usu_sesion, usu_clave
         FROM tm_usuario
         WHERE usu_sesion = ? AND est = 1
         LIMIT 1'
    );
    $sql->execute([$usuario]);
    $row = $sql->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($clave, $row['usu_clave'])) {
        session_regenerate_id(true);
        $_SESSION['usu_id'] = (int)$row['usu_id'];
        $_SESSION['usu_nom'] = $row['usu_nom'];
        $_SESSION['usu_sesion'] = $row['usu_sesion'];

        header('Location: ../index.php');
        exit;
    }

    $_SESSION['login_error'] = 'Usuario o contraseña incorrectos.';
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['login_error'] = 'No fue posible iniciar sesión.';
}

header('Location: ../view/login/index.php');
exit;
