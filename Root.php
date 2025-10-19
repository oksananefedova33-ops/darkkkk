<?php
class Root {
   
    private $db;
    private $conn;
    

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    public function getSettings() {
        $stmt = $this->conn->prepare("SELECT * FROM settings");
        // $stmt->bindParam(':name', $categoryName);
        // $stmt->bindParam(':parent_id', $parentCategoryId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function convertToXMR($amountInDollars) {
        $cacheFile = $_SERVER['DOCUMENT_ROOT'].'/xmr_cache.json';
        $cacheDuration = 600; // Время кеширования в секундах (10 минут)
    
        if (file_exists($cacheFile) && time() - filemtime($cacheFile) < $cacheDuration) {
            $cachedData = file_get_contents($cacheFile);
            $data = json_decode($cachedData, true);
        } else {
            $url = 'https://api.coingecko.com/api/v3/simple/price?ids=monero&vs_currencies=btc,usd';
            $response = file_get_contents($url);
            $data = json_decode($response, true);
    
            if ($data && isset($data['monero'])) {
                // Сохраняем данные в кеш
                file_put_contents($cacheFile, json_encode($data));
            }
        }
    
        // Получение курса XMR из данных
        if ($data && isset($data['monero'])) {
            $xmrUSD = $data['monero']['usd'];
    
            // Пересчет в XMR
            if ($xmrUSD > 0) {
                $xmrAmount = $amountInDollars / $xmrUSD;
                return $xmrAmount;
            } else {
                return "NONE";
            }
        } else {
            return "NULL";
        }
    }
    
    public function getXMRRates() {
        $cacheFile = $_SERVER['DOCUMENT_ROOT'].'/xmr_cache.json';
        $cacheDuration = 600; // Время кеширования в секундах (10 минут)
    
        if (file_exists($cacheFile) && time() - filemtime($cacheFile) < $cacheDuration) {
            $cachedData = file_get_contents($cacheFile);
            $data = json_decode($cachedData, true);
        } else {
            $url = 'https://api.coingecko.com/api/v3/simple/price?ids=monero&vs_currencies=btc,usd';
            $response = file_get_contents($url);
            $data = json_decode($response, true);
    
            if ($data && isset($data['monero'])) {
                // Сохраняем данные в кеш
                file_put_contents($cacheFile, json_encode($data));
            }
        }
    
        // Получение курсов из данных
        if ($data && isset($data['monero'])) {
            $xmrBTC = $data['monero']['btc'];
            $xmrUSD = $data['monero']['usd'];
            return "1 XMR = $xmrBTC BTC = $xmrUSD USD";
        } else {
            return "Не удалось получить курсы XMR";
        }
    }
        
    public function saveSettings($settings) {
        try {
            $updateString = '';
            $values = [];

            // Формируем часть запроса для обновления каждого параметра
            foreach ($settings as $key => $value) {
                $updateString .= $key . ' = :' . $key . ', ';
                $values[':' . $key] = $value;
            }
    
            // Удаляем последнюю запятую и пробел в строке обновления
            $updateString = rtrim($updateString, ', ');
    
            // Подготавливаем запрос для обновления настроек
            $stmt = $this->conn->prepare("UPDATE settings SET $updateString");
            $stmt->execute($values);
    
            return true; // или что-то еще, что указывает на успешное выполнение операции
        } catch (PDOException $e) {
            // Обработка ошибок при сохранении настроек
            return false;
        }
    }



    public function deleteBanner($bannerId) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM banners WHERE id = :id");
            $stmt->bindParam(':id', $bannerId, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function deleteAllChats() {
        try {
            $stmt = $this->conn->prepare("DELETE FROM messages");
            $stmt->execute();

            $stmt = $this->conn->prepare("DELETE FROM chats");
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function addLog($type, $store_id) {
        try {
            $stmt = $this->conn->prepare("INSERT INTO logs (type, store_id, date) VALUES (:type, :store_id, CURRENT_TIMESTAMP())");
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getUserRegistrationStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS user_count FROM users WHERE registration_date BETWEEN :start_date AND :end_date");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['user_count'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getDailyUserRegistrationStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("
                SELECT DATE(registration_date) AS date, COUNT(*) AS user_count 
                FROM users 
                WHERE registration_date BETWEEN :start_date AND :end_date 
                GROUP BY DATE(registration_date)
                ORDER BY DATE(registration_date)
            ");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getDailySiteVisitsStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("
                SELECT DATE(date) AS date, COUNT(*) AS visit_count 
                FROM logs 
                WHERE type = 'visit' AND date BETWEEN :start_date AND :end_date
                GROUP BY DATE(date)
                ORDER BY DATE(date)
            ");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getDailyStoreVisitsStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("
                SELECT DATE(date) AS date, COUNT(*) AS store_visit_count 
                FROM logs 
                WHERE type = 'store_visit' AND date BETWEEN :start_date AND :end_date
                GROUP BY DATE(date)
                ORDER BY DATE(date)
            ");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getMostVisitedStores($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("
                SELECT stores.name, stores.id, COUNT(logs.store_id) AS visit_count 
                FROM stores 
                INNER JOIN logs ON stores.id = logs.store_id 
                WHERE logs.type = 'store_visit' 
                AND logs.date BETWEEN :start_date AND :end_date
                GROUP BY stores.name 
                ORDER BY visit_count DESC 
                LIMIT 20
            ");
    
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    

    public function getSiteVisitsStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS visit_count FROM logs WHERE type = 'visit' AND date >= :start_date AND date <= :end_date");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
        
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['visit_count'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    

    public function getStoreVisitsStats($start_date, $end_date) {
        try {
            $end_date .= " 23:59:59";
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS store_visit_count FROM logs WHERE type = 'store_visit' AND date BETWEEN :start_date AND :end_date");
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
            
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['store_visit_count'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function addBanner($file, $page, $sort, $url) {
        try {
            $stmt = $this->conn->prepare("INSERT INTO banners (file, page, sort, created, url) VALUES (:file, :page, :sort, UNIX_TIMESTAMP(), :url)");
            $stmt->bindParam(':file', $file, PDO::PARAM_STR);
            $stmt->bindParam(':page', $page, PDO::PARAM_STR);
            $stmt->bindParam(':url', $url, PDO::PARAM_STR);
            $stmt->bindParam(':sort', $sort, PDO::PARAM_INT);


            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function getAllBanners() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM banners ORDER BY sort DESC");
            //$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            //$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    
   
}
?>
