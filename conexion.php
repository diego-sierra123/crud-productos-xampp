<?php
// ============================================
//  conexion.php — Conexión a MySQL con PDO
// ============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_productos');
define('DB_USER', 'root');       // Cambia por tu usuario
define('DB_PASS', '');           // Cambia por tu contraseña
define('DB_CHARSET', 'utf8mb4');

function getConexion(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST
             . ";dbname=" . DB_NAME
             . ";charset=" . DB_CHARSET;

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            // En producción, loguea el error en vez de mostrarlo
            die(json_encode([
                'error' => true,
                'mensaje' => 'Error de conexión: ' . $e->getMessage()
            ]));
        }
    }

    return $pdo;
}