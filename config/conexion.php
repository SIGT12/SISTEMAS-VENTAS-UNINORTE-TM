<?php
// Conexión compatible con XAMPP y Railway.
class Conectar
{
    protected $dbh;

    // ==========================================
    // CONEXIÓN A LA BASE DE DATOS
    // ==========================================
    public function Conexion()
    {
        try {
            $mysqlUrl = getenv('MYSQL_URL') ?: getenv('MYSQL_PRIVATE_URL') ?: getenv('DATABASE_URL');

            if ($mysqlUrl) {
                $datos = parse_url($mysqlUrl);
                $host = $datos['host'] ?? 'localhost';
                $port = $datos['port'] ?? '3306';
                $dbname = isset($datos['path']) ? ltrim($datos['path'], '/') : 'railway';
                $user = isset($datos['user']) ? rawurldecode($datos['user']) : 'root';
                $password = isset($datos['pass']) ? rawurldecode($datos['pass']) : '';
            } else {
                $host = getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'localhost');
                $port = getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: '3306');
                $dbname = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'railway');
                $user = getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'root');
                $password = getenv('MYSQLPASSWORD') ?: (getenv('DB_PASS') ?: '');
            }

            $this->dbh = new PDO(
                "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
                $user,
                $password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                )
            );

            return $this->dbh;
        } catch (PDOException $e) {
            error_log('Error de conexión: ' . $e->getMessage());
            http_response_code(500);
            die('No se pudo conectar con la base de datos: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }

    // ==========================================
    // CONFIGURAR NOMBRES DE CARACTERES
    // ==========================================
    public function set_names()
    {
        return $this->dbh->query('SET NAMES utf8mb4');
    }
}
?>
