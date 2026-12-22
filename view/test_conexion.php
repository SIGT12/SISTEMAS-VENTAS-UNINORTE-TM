<?php

require_once(__DIR__ . '/../config/conexion.php');

class PruebaConexion extends Conectar
{
    public function probar()
    {
        return parent::Conexion();
    }
}

$prueba = new PruebaConexion();
$conexion = $prueba->probar();

if ($conexion) {
    echo "¡Conexión exitosa con la base de datos!";
}

?>