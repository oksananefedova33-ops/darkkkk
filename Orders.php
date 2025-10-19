<?php
class Order {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

   
    public function getAllOrders() {
        try {
           
            $stmt = $this->conn->prepare("SELECT * FROM orders ORDER BY id desc");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getUserOrders($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = :userId ORDER BY id desc");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function updateStatus($id, $status) {
        try {
            $stmt = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':status', $status, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getOrder($order_id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = :order_id");
            $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $res = $stmt->execute();
            if($res) return $stmt->fetch(PDO::FETCH_ASSOC);
            else {
                return false;
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function createOrder($user_id, $store_id, $product, $offer, $store, $address) {
        $stmt = $this->conn->prepare("INSERT INTO orders (user_id, store_id, product, offer, store, date, address) VALUES (:user_id, :store_id, :product, :offer, :store, CURRENT_TIMESTAMP(), :address)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':store_id', $store_id);
        $stmt->bindParam(':product', $product);
        $stmt->bindParam(':offer', $offer);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':store', $store);
        $res = $stmt->execute();
        if($res) return $this->conn->lastInsertId();
        else {
            return false;
        }
    }
    public function deleteOrder($order_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM orders WHERE id = :id");
            $stmt->bindParam(':id', $order_id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

   
    public function getTotalOrders($is_new = 0) {
        try {

            $stmt = $this->conn->query("SELECT COUNT(*) as total FROM orders ".(($is_new ? "WHERE status = 0" : "")));
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
   
    
    
}
?>
