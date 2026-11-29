<?php
class Database {
    private $host = "localhost";
    private $db_name = "saberweb";
    private $username = "root";
    private $password = "";
    private $conn;

    // Obtener la conexión a la BD
    public function getConnection() {
        $this->conn = null;

        try {
            // Instancia de PDO para MySQL
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            // Configurar el modo de error de PDO a excepción
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // El detalle técnico va al registro del servidor; al usuario solo se le da un mensaje general
            error_log('SaberWeb - error de conexión a la BD: ' . $exception->getMessage());
            http_response_code(500);
            exit('No se pudo conectar con la base de datos. Verifica que MySQL esté encendido en XAMPP y que los datos de app/config/database.php sean correctos.');
        }

        return $this->conn;
    }
}
?>
