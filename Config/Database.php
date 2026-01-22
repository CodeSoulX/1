<?php
class Database {
    private $host = 'localhost';
    private $db = 'inventarios';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db);

        if ($this->conn->connect_error) {
            die('Error de conexión: ' . $this->conn->connect_error);
        }

        // Configurar charset UTF-8
        $this->conn->set_charset("utf8");
        
        return $this->conn;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
