<?php
class Noty {
    
    private $db;


    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

}
?>
