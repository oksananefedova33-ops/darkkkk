<?php
class Database {
    private $host = '127.0.0.1';
    private $dbname = 'market';
    private $username = 'market';
    private $password = 'rfQZtU1FpDk7PH5z';
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Убираем режим ONLY_FULL_GROUP_BY на уровне сессии
            $this->conn->exec("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
            
        } catch(PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>
