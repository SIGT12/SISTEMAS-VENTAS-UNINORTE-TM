<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Obtiene todos los productos de la base de datos
    public function get_product()
    {
        // Establece la conexión con la base de datos
        $conectar = parent::Conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para obtener todos los productos
        $sql = $conectar->prepare(
            "SELECT prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est
             FROM tm_producto
             WHERE est = 1
             ORDER BY prod_nom ASC"
        );

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene y retorna todos los registros encontrados
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene un producto específico mediante su ID
    public function get_producto_x_id($prod_id)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::Conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL utilizando un parámetro
        $sql = $conectar->prepare(
            "SELECT prod_id, prod_nom
             FROM tm_producto
             WHERE prod_id = ? AND est = 1"
        );

        // Asigna el ID recibido al parámetro de la consulta
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene y retorna el resultado
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Elimina un producto según su ID
    public function delete_product($prod_id)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::Conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para eliminar el producto
        $sql = $conectar->prepare(
            "UPDATE tm_producto
             SET est = 0, fech_elim = NOW()
             WHERE prod_id = ? AND est = 1"
        );

        // Asigna el ID del producto al parámetro
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);

        // Ejecuta la consulta
        $sql->execute();

        // Obtiene el resultado de la operación
        return $sql->rowCount();
    }

    // Inserta un nuevo producto
    public function insert_product($prod_nom)
    {
        // Establece la conexión con la base de datos
        $conectar = parent::Conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para insertar un producto
        $sql = $conectar->prepare(
            "INSERT INTO tm_producto
             (prod_nom, fech_crea, fech_modi, fech_elim, est)
             VALUES (?, NOW(), NULL, NULL, 1)"
        );

        // Asigna el nombre del producto al parámetro
        $sql->bindValue(1, $prod_nom);

        // Ejecuta la consulta
        return $sql->execute();
    }

    public function update_product($prod_id, $prod_nom)
    {
        $conectar = parent::Conexion();
        parent::set_names();
        $sql = $conectar->prepare(
            "UPDATE tm_producto
             SET prod_nom = ?, fech_modi = NOW()
             WHERE prod_id = ? AND est = 1"
        );
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);

        return $sql->execute();
    }
}