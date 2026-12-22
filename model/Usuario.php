<?php

// La clase Usuario hereda las funciones de la clase Conectar
class Usuario extends Conectar
{
    // ==========================================
    // 1. OBTENER TODOS LOS USUARIOS (SELECT)
    // ==========================================
    public function get_usuarios()
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare(
            "SELECT usu_id AS user_id,
                    usu_nom AS user_nom,
                    usu_sesion AS user_usuario,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
             FROM tm_usuario
             WHERE est = 1
             ORDER BY usu_nom ASC"
        );
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // 2. OBTENER USUARIO POR ID (SELECT)
    // ==========================================
    public function get_usuarios_x_id($user_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare(
            "SELECT usu_id AS user_id,
                    usu_nom AS user_nom,
                    usu_sesion AS user_usuario
             FROM tm_usuario
             WHERE usu_id = ? AND est = 1"
        );
        $sql->bindValue(1, $user_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // 3. ELIMINAR USUARIO (DELETE LÓGICO)
    // ==========================================
    public function delete_usuario($user_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare(
            "UPDATE tm_usuario
             SET est = 0, fech_elim = NOW()
             WHERE usu_id = ? AND est = 1"
        );
        $sql->bindValue(1, $user_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->rowCount();
    }


    // ==========================================
    // 4. INSERTAR NUEVO USUARIO (INSERT)
    // ==========================================
    public function insert_usuario($user_nom, $user_usuario, $user_contra)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare(
            "INSERT INTO tm_usuario
             (usu_nom, usu_sesion, usu_clave, fech_crea, est)
             VALUES (?, ?, ?, NOW(), 1)"
        );

        $sql->bindValue(1, $user_nom);
        $sql->bindValue(2, $user_usuario);
        $sql->bindValue(3, password_hash($user_contra, PASSWORD_DEFAULT));

        return $sql->execute();
    }


    // ==========================================
    // 5. ACTUALIZAR USUARIO (UPDATE)
    // ==========================================
    public function update_usuario($user_id, $user_nom, $user_usuario, $user_contra)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        if ($user_contra !== "") {
            $sql = $conectar->prepare(
                "UPDATE tm_usuario
                 SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = NOW()
                 WHERE usu_id = ? AND est = 1"
            );
            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_usuario);
            $sql->bindValue(3, password_hash($user_contra, PASSWORD_DEFAULT));
            $sql->bindValue(4, $user_id, PDO::PARAM_INT);
        } else {
            $sql = $conectar->prepare(
                "UPDATE tm_usuario
                 SET usu_nom = ?, usu_sesion = ?, fech_modi = NOW()
                 WHERE usu_id = ? AND est = 1"
            );
            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_usuario);
            $sql->bindValue(3, $user_id, PDO::PARAM_INT);
        }

        return $sql->execute();
    }
}
