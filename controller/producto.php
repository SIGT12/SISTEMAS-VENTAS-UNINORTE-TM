<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../model/Producto.php');

$producto = new Producto();
header("Content-Type: application/json; charset=utf-8");

$op = $_GET['op'] ?? '';

try {
    switch ($op) {
        case 'listar':
            $datos = $producto->get_product();
            $data = array();

            foreach ($datos as $row) {
                $data[] = array(
                    htmlspecialchars($row['prod_nom']),
                    '<button type="button" onClick="editar(' . (int)$row['prod_id'] . ');" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>',
                    '<button type="button" onClick="eliminar(' . (int)$row['prod_id'] . ');" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>'
                );
            }

            echo json_encode(array(
                'sEcho' => 1,
                'iTotalRecords' => count($data),
                'iTotalDisplayRecords' => count($data),
                'aaData' => $data
            ), JSON_UNESCAPED_UNICODE);
            break;

        case 'guardaryeditar':
            $prod_id = trim($_POST['prod_id'] ?? '');
            $prod_nom = trim($_POST['prod_nom'] ?? '');

            if ($prod_nom === '') {
                echo json_encode(array('status' => 'error', 'message' => 'Ingrese el nombre del producto.'));
                break;
            }

            $resultado = $prod_id === ''
                ? $producto->insert_product($prod_nom)
                : $producto->update_product($prod_id, $prod_nom);

            echo json_encode(array(
                'status' => $resultado ? 'success' : 'error',
                'message' => $resultado ? 'El producto se guardó correctamente.' : 'No se pudo guardar el producto.'
            ), JSON_UNESCAPED_UNICODE);
            break;

        case 'mostrar':
            $prod_id = $_POST['prod_id'] ?? '';

            if ($prod_id === '') {
                echo json_encode(array('status' => 'error', 'message' => 'No se recibió el ID del producto.'));
                break;
            }

            $datos = $producto->get_producto_x_id($prod_id);

            if (count($datos) > 0) {
                echo json_encode($datos[0], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'No se encontró el producto.'));
            }
            break;

        case 'eliminar':
            $prod_id = $_POST['prod_id'] ?? '';

            if ($prod_id === '') {
                echo json_encode(array('status' => 'error', 'message' => 'No se recibió el ID del producto.'));
                break;
            }

            $resultado = $producto->delete_product($prod_id);
            echo json_encode(array(
                'status' => $resultado ? 'success' : 'error',
                'message' => $resultado ? 'El producto se eliminó correctamente.' : 'No se pudo eliminar el producto.'
            ), JSON_UNESCAPED_UNICODE);
            break;

        default:
            echo json_encode(array('status' => 'error', 'message' => 'Operación no válida.'));
            break;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo json_encode(array('status' => 'error', 'message' => 'Error al procesar la operación del producto.'));
}