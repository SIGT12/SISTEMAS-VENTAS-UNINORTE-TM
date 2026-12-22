<?php
session_start();

if (!isset($_SESSION['usu_id'])) {
    header('Location: view/login/index.php');
    exit;
}

require_once(__DIR__ . '/config/conexion.php');

try {
    $conexion = new Conectar();
    $pdo = $conexion->Conexion();

    $productosActivos = (int)$pdo->query("SELECT COUNT(*) FROM tm_producto WHERE est = 1")->fetchColumn();
    $productosInactivos = (int)$pdo->query("SELECT COUNT(*) FROM tm_producto WHERE est = 0")->fetchColumn();
    $productosTotal = (int)$pdo->query("SELECT COUNT(*) FROM tm_producto")->fetchColumn();
    $usuariosActivos = (int)$pdo->query("SELECT COUNT(*) FROM tm_usuario WHERE est = 1")->fetchColumn();
} catch (PDOException $e) {
    $productosActivos = $productosInactivos = $productosTotal = $usuariosActivos = 0;
    error_log($e->getMessage());
}

$nombreUsuario = $_SESSION['usu_nom'] ?? $_SESSION['usu_sesion'] ?? 'Usuario';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard | Sistema de Ventas</title>

    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/bracket.css">
</head>
<body>
    <div class="br-logo"><a href="index.php"><span>[</span>Ventas<span>]</span></a></div>

    <div class="br-sideleft overflow-y-auto">
        <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
        <div class="br-sideleft-menu">
            <a href="index.php" class="br-menu-link active">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
                    <span class="menu-item-label">Dashboard</span>
                </div>
            </a>

            <a href="#" class="br-menu-link">
                <div class="br-menu-item">
                    <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
                    <span class="menu-item-label">Mantenimiento</span>
                    <i class="menu-item-arrow fa fa-angle-down"></i>
                </div>
            </a>

            <ul class="br-menu-sub nav flex-column">
                <li class="nav-item"><a href="view/MntUsuario/index.php" class="nav-link">Usuarios</a></li>
                <li class="nav-item"><a href="view/MntProducto/index.php" class="nav-link">Productos</a></li>
                <li class="nav-item">
                    <a href="controller/login.php?op=logout" class="nav-link tx-danger">
                        <i class="fa fa-sign-out mg-r-5"></i> Cerrar sesión
                    </a>
                </li>
            </ul>
        </div>

        <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Sistema de Ventas - UniNorte</label>
    </div>

    <div class="br-header">
        <div class="br-header-left">
            <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href="#"><i class="icon ion-navicon-round"></i></a></div>
        </div>
        <div class="br-header-right">
            <nav class="nav">
                <div class="dropdown">
                    <a href="#" class="nav-link nav-link-profile" data-toggle="dropdown">
                        <span class="logged-name hidden-md-down"><?php echo htmlspecialchars($nombreUsuario); ?></span>
                        <i class="fa fa-angle-down mg-l-5"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="controller/login.php?op=logout" class="dropdown-item"><i class="icon ion-power mg-r-10"></i> Cerrar sesión</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <div class="br-mainpanel">
        <div class="br-pageheader pd-y-15 pd-l-20">
            <nav class="breadcrumb pd-0 mg-0 tx-12">
                <span class="breadcrumb-item active">Sistema de Ventas</span>
            </nav>
        </div>

        <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
            <h4 class="tx-gray-800 mg-b-5">Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?></h4>
            <p class="mg-b-0">Resumen general del sistema de ventas.</p>
        </div>

        <div class="br-pagebody pd-x-20 pd-sm-x-30">
            <div class="row row-sm">
                <div class="col-sm-6 col-xl-3 mg-b-20">
                    <div class="bg-primary rounded overflow-hidden">
                        <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                            <i class="ion-bag tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-auto">
                                <p class="tx-white tx-uppercase tx-11 tx-mont tx-medium mg-b-0">Productos activos</p>
                                <h1 class="tx-white tx-lato tx-bold mg-b-0"><?php echo $productosActivos; ?></h1>
                            </div>
                        </div>
                        <div id="chartProductActive" class="ht-50 tr-y-1"></div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3 mg-b-20">
                    <div class="bg-danger rounded overflow-hidden">
                        <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                            <i class="ion-alert-circled tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-auto">
                                <p class="tx-white tx-uppercase tx-11 tx-mont tx-medium mg-b-0">Productos inactivos</p>
                                <h1 class="tx-white tx-lato tx-bold mg-b-0"><?php echo $productosInactivos; ?></h1>
                            </div>
                        </div>
                        <div id="chartProductInactive" class="ht-50 tr-y-1"></div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3 mg-b-20">
                    <div class="bg-info rounded overflow-hidden">
                        <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                            <i class="ion-cube tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-auto">
                                <p class="tx-white tx-uppercase tx-11 tx-mont tx-medium mg-b-0">Total productos</p>
                                <h1 class="tx-white tx-lato tx-bold mg-b-0"><?php echo $productosTotal; ?></h1>
                            </div>
                        </div>
                        <div id="chartProductTotal" class="ht-50 tr-y-1"></div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3 mg-b-20">
                    <div class="bg-success rounded overflow-hidden">
                        <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                            <i class="ion-person-stalker tx-60 lh-0 tx-white op-7"></i>
                            <div class="mg-l-auto">
                                <p class="tx-white tx-uppercase tx-11 tx-mont tx-medium mg-b-0">Usuarios activos</p>
                                <h1 class="tx-white tx-lato tx-bold mg-b-0"><?php echo $usuariosActivos; ?></h1>
                            </div>
                        </div>
                        <div id="chartUsers" class="ht-50 tr-y-1"></div>
                    </div>
                </div>
            </div>

            <div class="card shadow-base mg-t-10">
                <div class="card-header bg-white pd-x-20 pd-y-15">
                    <h6 class="mg-b-0 tx-inverse tx-uppercase tx-14 tx-bold">Accesos rápidos</h6>
                </div>
                <div class="card-body">
                    <a href="view/MntProducto/index.php" class="btn btn-primary mg-r-10 mg-b-10"><i class="fa fa-cube mg-r-5"></i> Gestionar productos</a>
                    <a href="view/MntUsuario/index.php" class="btn btn-outline-primary mg-b-10"><i class="fa fa-users mg-r-5"></i> Gestionar usuarios</a>
                </div>
            </div>
        </div>
    </div>

    <script src="public/lib/jquery/jquery.js"></script>
    <script src="public/lib/popper.js/popper.js"></script>
    <script src="public/lib/bootstrap/bootstrap.js"></script>
    <script src="public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="public/js/bracket.js"></script>
</body>
</html>