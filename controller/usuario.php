<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../model/Usuario.php');

$usuario = new Usuario();

header("Content-Type: application/json; charset=utf-8");

$op = $_GET["op"] ?? "";

try {
    switch ($op) {
        case "listar":
            $datos = $usuario->get_usuarios();
            $data = array();

            foreach ($datos as $row) {
                $data[] = array(
                    htmlspecialchars($row["user_nom"]),
                    htmlspecialchars($row["user_usuario"]),
                    '<button type="button" onClick="editar(' . (int)$row["user_id"] . ');" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>',
                    '<button type="button" onClick="eliminar(' . (int)$row["user_id"] . ');" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>'
                );
            }

            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ), JSON_UNESCAPED_UNICODE);
            break;

        case "guardaryeditar":
            $user_id = trim($_POST["user_id"] ?? "");
            $user_nom = trim($_POST["user_nom"] ?? "");
            $user_usuario = trim($_POST["user_usuario"] ?? "");
            $user_contra = $_POST["user_contra"] ?? "";

            if ($user_nom === "" || $user_usuario === "") {
                echo json_encode(array("status" => "error", "message" => "Complete el nombre y el usuario."));
                break;
            }

            if ($user_id === "" && trim($user_contra) === "") {
                echo json_encode(array("status" => "error", "message" => "La contraseña es obligatoria para registrar."));
                break;
            }

            if ($user_id === "") {
                $resultado = $usuario->insert_usuario($user_nom, $user_usuario, $user_contra);
            } else {
                $resultado = $usuario->update_usuario($user_id, $user_nom, $user_usuario, $user_contra);
            }

            echo json_encode(array(
                "status" => $resultado ? "success" : "error",
                "message" => $resultado ? "El usuario se guardó correctamente." : "No se pudo guardar el usuario."
            ), JSON_UNESCAPED_UNICODE);
            break;

        case "mostrar":
            $user_id = $_POST["user_id"] ?? "";
            $datos = $usuario->get_usuarios_x_id($user_id);

            if (count($datos) > 0) {
                echo json_encode($datos[0], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(array("status" => "error", "message" => "No se encontró el usuario."));
            }
            break;

        case "eliminar":
            $user_id = $_POST["user_id"] ?? "";
            if ($user_id === "") {
                echo json_encode(array("status" => "error", "message" => "No se recibió el ID del usuario."));
                break;
            }

            $resultado = $usuario->delete_usuario($user_id);
            echo json_encode(array(
                "status" => $resultado ? "success" : "error",
                "message" => $resultado ? "El usuario fue eliminado correctamente." : "No se pudo eliminar el usuario."
            ), JSON_UNESCAPED_UNICODE);
            break;

        default:
            echo json_encode(array("status" => "error", "message" => "Operación no válida."));
            break;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());

    if (str_contains($e->getMessage(), "Duplicate entry")) {
        echo json_encode(array("status" => "error", "message" => "El nombre de usuario ya está registrado."));
    } else {
        echo json_encode(array("status" => "error", "message" => "Error al procesar la operación de usuario."));
    }
}
