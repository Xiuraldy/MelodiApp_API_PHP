<?php

class Database {
    private $host = "localhost"; 
    private $db_name = "melodiapp";
    private $username = "postgres"; 
    private $password = "postgresql";
    private $port = "5432";
    public $conn;

    /**
     * Obtiene la conexión a la base de datos
     * @return PDO Objeto de conexión PDO
     */
    public function getConnection() {
    $this->conn = null;

    try {
        $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
        $this->conn = new PDO($dsn, $this->username, $this->password);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $exception) {
            error_log("Error de conexión a la base de datos: " . $exception->getMessage());
            // ¡ESTA LÍNEA ES LA QUE DEBE ESTAR CAMBIADA!
            die("Error de conexión a la base de datos: " . $exception->getMessage()); 
        }

        return $this->conn;
    }
}

?>