<?php
class Store {
    private $storeId;
    private $storeName;
    private $db;
    private $conn;
    private $ownerId; // Ссылка на владельца магазина
    private $products = []; // Массив товаров в магазине
    private $categories = []; // Массив категорий магазина

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    public function deleteCategory($categoryId) {
        
        try {
            // Удаление категории из базы данных
            $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = :categoryId");
            $stmt->bindParam(':categoryId', $categoryId);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            // Обработка ошибок при удалении категории
            return false;
        }
    }
    public function getAllProductsLimit() {
        try {


            $category_field = "name";
            if (!empty($_SESSION['lang']) && $_SESSION['lang'] !== "ru") {
                $category_field = "name_".$_SESSION['lang'];
            }

            $stmt = $this->conn->prepare("
                SELECT 
                    p.*, 
                    s.name AS store_name, 
                    s.logo AS store_avatar, 
                    s.vendor_level AS vendor_level, 
                    s.deals AS deals, 
                    c.".$category_field." AS category_name, 
                    u.trust_level,
                    COALESCE(AVG(r.rate) * 20, 0) AS average_rating_percentage
                FROM 
                    products AS p
                LEFT JOIN 
                    stores AS s ON s.id = p.store_id
                LEFT JOIN 
                    categories AS c ON c.id = p.category
                LEFT JOIN 
                    reviews AS r ON r.product_id = p.id
                LEFT JOIN 
                    users AS u ON s.owner_id = u.id
                WHERE 
                    s.status = 1 AND p.status=1
                GROUP BY 
                    p.id, s.name, s.logo, c.name
                ORDER BY 
                    p.id DESC
                LIMIT 30
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
public function getProducts($store_id, $all = false) {
    try {

        $category_field = "name";
        if (!empty($_SESSION['lang']) && $_SESSION['lang'] !== "ru") {
            $category_field = "name_".$_SESSION['lang'];
        }

        $stmt = $this->conn->prepare("
            SELECT p.*,
                   s.name AS store_name, 
                   s.logo AS store_avatar, 
                   s.vendor_level AS vendor_level, 
                   s.deals AS deals, 
                   c.".$category_field." AS category_name,
                   COALESCE(AVG(r.rate) * 20, 0) AS average_rating_percentage 
            FROM products p
            LEFT JOIN stores AS s ON s.id = p.store_id
            LEFT JOIN categories AS c ON c.id = p.category
            LEFT JOIN reviews AS r ON r.product_id = p.id
            WHERE p.store_id = :store_id ".($all ? '' : ' AND p.status=1')."
            GROUP BY p.id, s.name, s.logo, s.vendor_level, c.name
        ");
        $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}

    public function editCategory($categoryId, $newName) {

        try {
            // Редактирование названия категории в базе данных
            $stmt = $this->conn->prepare("UPDATE categories SET name = :newName WHERE id = :categoryId");
            $stmt->bindParam(':newName', $newName);
            $stmt->bindParam(':categoryId', $categoryId);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            // Обработка ошибок при редактировании категории
            return false;
        }
    }
    public function getCategories() {
    
        // Получаем все категории из базы данных
        $stmt = $this->conn->query("SELECT * FROM categories");
        $rawCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        // Создаем пустой массив, чтобы хранить категории по их id
        $categoriesById = [];
    
        // Заполняем массив категорий по их id для удобства доступа
        foreach ($rawCategories as $category) {
            $categoryId = $category['id'];
            $categoriesById[$categoryId] = [
                'id' => $categoryId,
                'name' => $category['name'],
                'name_en' => $category['name_en'],
                'name_fr' => $category['name_fr'],
                'name_de' => $category['name_de'],
                'name_pl' => $category['name_pl'],
                'parent_id' => $category['parent_id'],
                'children' => [] // Создаем пустой массив для дочерних категорий
            ];
        }
    
        // Создаем иерархическую структуру категорий
        $categories = [];
        foreach ($categoriesById as $categoryId => &$category) {
            $parentId = 0;
            try {
                if(isset($category['parent_id'])) $parentId = $category['parent_id'];
                else $parentId = 0;
            }
            catch (PDOException $e) {
                $parentId = 0;
            }

            if ($parentId == 0) {
                $categories[] = &$category;
            } else {
                $categoriesById[$parentId]['children'][] = &$category;
            }
        }
        return $categories;
    }



    public function getAverageRate($store_id) {
        try {
            $stmt = $this->conn->prepare("SELECT AVG(rate) AS average_rate FROM reviews WHERE store_id = :store_id AND status = 1");
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
            // Если среднее значение не пустое, возвращаем его
            if ($result['average_rate'] !== null) {
                return $result['average_rate'];
            } else {
                return 0; // Или другое значение по умолчанию
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getOtherProducts($store_id, $product_id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE store_id = :store_id AND id != :product_id");
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
            // Если среднее значение не пустое, возвращаем его
            if ($result) {
                return $result;
            } else {
                return array(); // Или другое значение по умолчанию
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return array();
        }
    }

    public function getAverageRateProduct($store_id, $product_id) {
        try {
            $stmt = $this->conn->prepare("SELECT AVG(rate) AS average_rate FROM reviews WHERE store_id = :store_id AND status = 1 AND product_id = :product_id");
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
            // Если среднее значение не пустое, возвращаем его
            if ($result['average_rate'] !== null) {
                return $result['average_rate'];
            } else {
                return 0; // Или другое значение по умолчанию
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    

    public function getTotalStoreOrders($storeId) {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM orders WHERE store_id = :storeId");
            $stmt->bindParam(':storeId', $storeId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getAllProducts() {
        try {
            $stmt = $this->conn->prepare("SELECT p.* FROM products as p LEFT JOIN stores as s ON s.id = p.store_id WHERE s.status = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getAllProductsFilters($cityId = null, $productName = null, $minPrice = null, $maxPrice = null) {
        try {

            $category_field = "name";
            if (!empty($_SESSION['lang']) && $_SESSION['lang'] !== "ru") {
                $category_field = "name_".$_SESSION['lang'];
            }

            $query = "SELECT p.*, c.".$category_field." as category_name, s.name as store_name, s.logo as store_avatar, s.vendor_level 
                      FROM products as p 
                      LEFT JOIN stores as s ON s.id = p.store_id 
                      LEFT JOIN categories as c ON c.id = p.category 
                      WHERE s.status = 1";
    
            // Добавляем условие фильтрации по городу
            if ($cityId !== null) {
                $query .= " AND p.city = :cityId";
            }
    
            // Добавляем условие фильтрации по названию товара
            if ($productName !== null) {
                $query .= " AND p.name LIKE :productName";
            }
    
            // Добавляем условие фильтрации по цене от и до
            if ($minPrice !== null) {
                $query .= " AND p.price >= :minPrice";
            }
            if ($maxPrice !== null) {
                $query .= " AND p.price <= :maxPrice";
            }
    
            // Группируем результаты по id товара
            $query .= " GROUP BY p.id";
    
            $stmt = $this->conn->prepare($query);
    
            // Привязываем параметры, если они заданы
            if ($cityId !== null) {
                $stmt->bindParam(':cityId', $cityId, PDO::PARAM_INT);
            }
            if ($productName !== null) {
                $productNameParam = "%{$productName}%";
                $stmt->bindParam(':productName', $productNameParam, PDO::PARAM_STR);
            }
            if ($minPrice !== null) {
                $stmt->bindParam(':minPrice', $minPrice, PDO::PARAM_INT);
            }
            if ($maxPrice !== null) {
                $stmt->bindParam(':maxPrice', $maxPrice, PDO::PARAM_INT);
            }
    
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
        
    
  public function getProduct($product_id) {
    try {

        $category_field = "name";
        if (!empty($_SESSION['lang']) && $_SESSION['lang'] !== "ru") {
            $category_field = "name_".$_SESSION['lang'];
        }

        $stmt = $this->conn->prepare("
            SELECT p.*,
                   c.".$category_field." as category_name,
                   s.deals as deals,
                   s.logo as store_avatar,
                   COALESCE(AVG(r.rate) * 20, 0) AS average_rating_percentage
            FROM products p
            LEFT JOIN categories c ON c.id = p.category
            LEFT JOIN stores s ON s.id = p.store_id
            LEFT JOIN reviews r ON r.product_id = p.id
            WHERE p.id = :product_id
            GROUP BY p.id, c.name, s.deals
        ");
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}


    public function getCategory($catId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id = :catId");
            $stmt->bindParam(':catId', $catId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getStoresUser($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM stores WHERE owner_id = :userId");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getStores() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM stores WHERE status = 1 ORDER BY id DESC");
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function createStore($storeName, $description, $shortdescription, $logo, $category, $ownerId, $title = "", $description_page = "", $keywords = "") {
        try {
            // Обработка загрузки логотипа
            $uploadDirectory = $_SERVER['DOCUMENT_ROOT'].'/uploads/logos/';
            $extension = pathinfo($logo['name'], PATHINFO_EXTENSION);
            $newFilename = 'shop_' . uniqid() . '.' . $extension;
            $targetPath = $uploadDirectory . $newFilename;



            // $uploadDirectory2 = $_SERVER['DOCUMENT_ROOT'].'/uploads/headers/';
            // $extension2 = pathinfo($header['name'], PATHINFO_EXTENSION);
            // $newFilename2 = 'shop_' . uniqid() . '.' . $extension2;
            // $targetPath2 = $uploadDirectory2 . $newFilename2;
            
            if (move_uploaded_file($logo['tmp_name'], $targetPath)) {
                // Если файл успешно загружен, добавляем данные магазина в базу данных
                $stmt = $this->conn->prepare("INSERT INTO stores (name, logo, category, description, shortdescription, owner_id, create_date, title, description_page, keywords) VALUES (:name, :logo, :category, :description, :shortdescription, :owner_id, CURRENT_TIMESTAMP(), :title, :description_page, :keywords)");
                $stmt->bindParam(':name', $storeName);
                $stmt->bindParam(':logo', $newFilename);
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':description_page', $description_page);
                $stmt->bindParam(':keywords', $keywords);
                $stmt->bindParam(':category', $category);
                $escapedDescription = htmlspecialchars($description);
                $stmt->bindParam(':description', $escapedDescription);
                $stmt->bindParam(':shortdescription', $shortdescription);
                $stmt->bindParam(':owner_id', $ownerId);
                
                $result = $stmt->execute();
    
                if ($result) {
                    $lastId = $this->conn->lastInsertId();
                    return $lastId; 
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } catch (PDOException $e) {
            // print_r();
            // Обработка ошибок при создании магазина
            return false;
        }
    }
    public function getMinProduct($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM offers WHERE product_id = :product_id ORDER BY amount ASC LIMIT 1");
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();

        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res;
    }
    public function getCities($store_id, $product_id) {
        $stmt = $this->conn->prepare("SELECT city FROM offers WHERE store_id = :store_id AND product_id = :product_id GROUP BY city");

        $stmt->bindParam(':store_id', $store_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();

        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $res;
    }

    public function getCitiesFromStore($store_id) {
        try {
            $stmt = $this->conn->prepare("SELECT DISTINCT city FROM offers WHERE store_id = :store_id");
    
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->execute();
    
            $res = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return $res;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getCategoriesFromStore($store_id) {
        try {
            $stmt = $this->conn->prepare("SELECT DISTINCT category FROM products WHERE store_id = :store_id");
    
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->execute();
    
            $res = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return $res;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getCategoriesFromProduct($productId) {
        try {
            $stmt = $this->conn->prepare("SELECT DISTINCT category FROM products WHERE product_id = :productId");
    
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
    
            $res = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return $res;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    
    public function updatePhotos($id, $photos) {
        $productUpdateQuery = "UPDATE products 
                            SET photos = :photos
                            WHERE id = :id";
    
        $stmt = $this->conn->prepare($productUpdateQuery);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':photos', $photos);

        $stmt->execute();
    }
    public function updateProduct($id, $name, $shortdescription, $description, $avatar, $photos, $category, $price, $city, $quantity, $unit, $hiding, $features, $sold = -1, $status = -1) {
        try {
            $product = $this->getProduct($id);
            if($sold == -1) $sold = $product['sold'];
            if($status == -1) $status = $product['status'];
            $avatarFileName = null;

            if($avatar['size']) {
                try {
                    $avatarFileName = $this->uploadFiles($avatar, $_SERVER['DOCUMENT_ROOT']."/uploads/products", "avatar", array("jpg", "png", "jpeg", "mpeg", "gif"), 20);
                    // print_r($avatarFileName);
                    // exit();
                    if(!count($avatarFileName)) {
                        $avatarFileName = $product['avatar'];
                    } else {
                        $avatarFileName = $avatarFileName[0];
                    }
                }
                catch (Exception $e) {
                    $avatarFileName = $product['avatar'];
                }
            } else {
                $avatarFileName = $product['avatar'];
            }
            
            $uploadedPhotoNames = null;

            if($photos['name'][0]) {
               // echo count($photos['name']);
                try {
                    $names = $this->uploadFiles($photos, $_SERVER['DOCUMENT_ROOT']."/uploads/products", "photos", array("jpg", "png", "jpeg", "mpeg", "gif", "mp4", "3gp"), 20);
                    $uploadedPhotoNames = array_merge(json_decode($product['photos']), $names);
                }
                catch (PDOException $e) {
                    $uploadedPhotoNames = json_decode($product['photos']);
                }
            } else {
                $uploadedPhotoNames = json_decode($product['photos']);
            }
            
            $photosJson = json_encode($uploadedPhotoNames);
    
            // Подготовка и выполнение запроса к базе данных для обновления записи
            $productUpdateQuery = "UPDATE products 
                                   SET name = :name, 
                                       shortdescription = :shortdescription, 
                                       description = :description, 
                                       avatar = :avatar, 
                                       photos = :photos, 
                                       price = :price, 
                                       city = :city, 
                                       quantity = :quantity, 
                                       unit = :unit, 
                                       hiding = :hiding, 
                                       sold = :sold, 
                                       status = :status, 
                                       features = :features, 
                                       category = :category
                                   WHERE id = :id";
            
            $stmt = $this->conn->prepare($productUpdateQuery);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':shortdescription', $shortdescription);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':avatar', $avatarFileName);
            $stmt->bindParam(':photos', $photosJson);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':unit', $unit);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':hiding', $hiding);
            $stmt->bindParam(':sold', $sold);
            $stmt->bindParam(':features', $features);
            $stmt->bindParam(':quantity', $quantity);
    
            if ($stmt->execute()) {
                return true; // Возвращаем успешное выполнение операции обновления продукта
            } else {
                throw new Exception('Ошибка выполнения запроса к базе данных #1');
            }
        } catch (PDOException $e) {
            throw new Exception('Ошибка выполнения запроса к базе данных #2');
        } 
    }
    

    public function addProduct($store_id, $name, $shortdescription, $description, $avatar, $photos, $category, $price, $city, $quantity, $unit, $hiding, $features, $sold = 0) {
        try {
            $avatarFileName = $uploadedPhotoNames = $this->uploadFiles($avatar, $_SERVER['DOCUMENT_ROOT']."/uploads/products", "avatar", array("jpg", "png", "jpeg", "mpeg", "gif"), 20);
            
            if(!count($avatarFileName)) {
                throw new Exception('Аватар не был загружен!');
            }

            // Проверка и обработка фотографий товара
            try {
                $uploadedPhotoNames = $this->uploadFiles($photos, $_SERVER['DOCUMENT_ROOT']."/uploads/products", "photos", array("jpg", "png", "jpeg", "mpeg", "gif", "mp4", "3gp"), 20);
            }
            catch (PDOException $e) {
                throw new Exception('Произошла ошибка при загрузке дополнительных файлов');
            }
            
    
            // Конвертация массива имен файлов в JSON
            $photosJson = json_encode($uploadedPhotoNames);

            // Подготовка и выполнение запроса к базе данных
            $productInsertQuery = "INSERT INTO products (store_id, name, sold, shortdescription, description, avatar, photos, category, price, city, quantity, unit, hiding, features, status) 
                                    VALUES (:store_id, :name, :sold, :shortdescription, :description, :avatar, :photos, :category, :price, :city, :quantity, :unit, :hiding, :features, 0)";
            $stmt = $this->conn->prepare($productInsertQuery);
            $stmt->bindParam(':store_id', $store_id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':shortdescription', $shortdescription);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':avatar', $avatarFileName[0]);
            $stmt->bindParam(':photos', $photosJson);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':sold', $sold);

            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':unit', $unit);
            $stmt->bindParam(':hiding', $hiding);
            $stmt->bindParam(':features', $features);
    
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            } else {
                throw new Exception('Ошибка выполнения запроса к базе данных #1');
            }
        } catch (PDOException $e) {print_r($e);
            throw new Exception('Ошибка выполнения запроса к базе данных #2');
        } catch (Exception $e) {
           // print_r($e);
            throw new Exception($e->getMessage());
        }
    }

    

    public function addOffer($store_id, $product_id,$city, $type, $quantity, $unit, $amount, $hiding) {
        $productInsertQuery = "INSERT INTO offers (store_id, product_id, city, type, quantity, unit, amount, hiding) 
                                    VALUES (:store_id, :product_id, :city, :type, :quantity, :unit, :amount, :hiding)";
        $stmt = $this->conn->prepare($productInsertQuery);
        $stmt->bindParam(':store_id', $store_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':unit', $unit);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':hiding', $hiding);

        if ($stmt->execute()) {
            return true; // Возвращаем успешное выполнение операции добавления товара
        } else {
            throw new Exception('Ошибка выполнения запроса к базе данных');
        }
    }
    public function deleteOffer($id) {
        $productInsertQuery = "DELETE FROM offers WHERE id = :id";
        $stmt = $this->conn->prepare($productInsertQuery);
        $stmt->bindParam('id', $id);
        $stmt->execute();
        return true;
    }

    public function getOffers($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM offers WHERE product_id = :product_id");

        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();

        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $res;
    }

    public function getOffer($offer_id) {
        $stmt = $this->conn->prepare("SELECT * FROM offers WHERE id = :offer_id");

        $stmt->bindParam(':offer_id', $offer_id);
        $stmt->execute();

        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res;
    }
                    
    public function updateOffer($city, $hiding, $type, $quantity, $unit, $amount, $offer_id) {

        $productInsertQuery = "UPDATE offers SET type = :type, quantity = :quantity, unit = :unit, amount= :amount, city= :city WHERE id = :id";
        $stmt = $this->conn->prepare($productInsertQuery);
        $stmt->bindParam(':id', $offer_id);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':unit', $unit);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':city', $city);
        $stmt->execute();   
        return true;
    }
    public function deleteProduct($id) {
        $productInsertQuery = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($productInsertQuery);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return true;
    }

    public function uploadFiles($files, $directory, $prefix, $allowedExtensions, $maxSizeMB) {
        $uploadedFileNames = [];
    
        // Проверяем, существует ли директория, иначе создаем ее
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
    
        $maxSizeBytes = $maxSizeMB * 1024 * 1024; // Размер в байтах
    
        if (is_array($files['tmp_name'])) {
            foreach ($files['tmp_name'] as $index => $tmpName) {
                $fileName = $files['name'][$index];
                $fileSize = $files['size'][$index];
                $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                if(empty($fileType)) continue;
                // Проверяем расширение файла и его размер
                if (in_array($fileType, $allowedExtensions) && $fileSize <= $maxSizeBytes) {
                    $newFileName = $prefix . '_' . uniqid() . '.' . $fileType;
                    $destination = $directory . '/' . $newFileName;
    
                    if (move_uploaded_file($tmpName, $destination)) {
                        $uploadedFileNames[] = $newFileName;
                    }
                } else {
                    //print_r($fileType);
                    throw new Exception('Максимальный размер файла: ' . $maxSizeMB . ' MB<br>Доступные расширения файлов: ' . json_encode($allowedExtensions));
                }
            }
        } else { // Если загружен только один файл
            $fileName = $files['name'];
            $fileSize = $files['size'];
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
            // Проверяем расширение файла и его размер
            if (in_array($fileType, $allowedExtensions) && $fileSize <= $maxSizeBytes) {
                $newFileName = $prefix . '_' . uniqid() . '.' . $fileType;
                $destination = $directory . '/' . $newFileName;
    
                if (move_uploaded_file($files['tmp_name'], $destination)) {
                    $uploadedFileNames[] = $newFileName;
                }
            } else {
                throw new Exception('Максимальный размер файла: ' . $maxSizeMB . ' MB<br>Доступные расширения файлов: ' . json_encode($allowedExtensions));
            }
        }
    
        return $uploadedFileNames;
    }
    
    
    public function saveStore($storeName, $status, $description, $shortdescription, $logoFile, $category, $ownerId, $deals, $vendor_level, $whereId, $title = "", $description_page = "", $keywords = "") {
        try {
            $store = $this->getStore($whereId);

            // Логотип
            if ($logoFile && $logoFile['error'] === UPLOAD_ERR_OK) {
                $uploadDirectory = $_SERVER['DOCUMENT_ROOT'].'/uploads/logos/';
                $extension = pathinfo($logoFile['name'], PATHINFO_EXTENSION);
                $newFilename = 'shop_' . uniqid() . '.' . $extension;
                $targetPath = $uploadDirectory . $newFilename;
                if (move_uploaded_file($logoFile['tmp_name'], $targetPath)) {
                    $logo = $newFilename;
                } else {
                    $logo = $store['logo'];
                }
            } else {
                $logo = $store['logo'];
            }

            // // Хедер
            // if ($headerFile && $headerFile['error'] === UPLOAD_ERR_OK) {
            //     $uploadDirectory = $_SERVER['DOCUMENT_ROOT'].'/uploads/headers/';
            //     $extension = pathinfo($headerFile['name'], PATHINFO_EXTENSION);
            //     $newFilename = 'shop_' . uniqid() . '.' . $extension;
            //     $targetPath = $uploadDirectory . $newFilename;
            //     if (move_uploaded_file($headerFile['tmp_name'], $targetPath)) {
            //         $header = $newFilename;
            //     } else {
            //         $header = $store['header'];
            //     }
            // } else {
            //     $header = $store['header'];
            // }

            // Обновление магазина
            $stmt = $this->conn->prepare("UPDATE stores SET name = :name, status = :status, logo = :logo, vendor_level = :vendor_level, category = :category, deals = :deals, description = :description, shortdescription = :shortdescription, owner_id = :owner_id, description_page = :description_page, keywords = :keywords, title = :title WHERE id = :whereId");
            $stmt->bindParam(':name', $storeName);
            $stmt->bindParam(':logo', $logo);
            $stmt->bindParam(':description_page', $description_page);
            $stmt->bindParam(':keywords', $keywords);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':status', $status);
            $escapedDescription = htmlspecialchars($description);
            $stmt->bindParam(':description', $escapedDescription);
            $stmt->bindParam(':shortdescription', $shortdescription);
            $stmt->bindParam(':owner_id', $ownerId);
            $stmt->bindParam(':whereId', $whereId);
            $stmt->bindParam(':deals', $deals);

            $stmt->bindParam(':vendor_level', $vendor_level);

            return $stmt->execute();
        } catch (PDOException $e) {
            print_r($e);
            error_log($e->getMessage());
            return false;
        }
    }
    


    // public function saveStore($storeName, $status, $description, $shortdescription, $logo, $header, $ownerId, $deals, $whereId, $title = "", $description_page = "", $keywords = "") {
    //     try {
    //         // Обработка загрузки логотипа
    //         $store = $this->getStore($whereId);
    //         if(!$logo) {
    //             $logo = $store['logo'];
    //         } else {
    //             $uploadDirectory = $_SERVER['DOCUMENT_ROOT'].'/uploads/logos/';
    //             $extension = pathinfo($logo['name'], PATHINFO_EXTENSION);
    //             $newFilename = 'shop_' . uniqid() . '.' . $extension;
    //             $targetPath = $uploadDirectory . $newFilename;
    //             if(move_uploaded_file($logo['tmp_name'], $targetPath)) {
    //                 $logo = $newFilename;
    //             } else{
    //                 $logo = $store['logo'];
    //             }
    //         }
    //         if(!$header) {
    //             $header = $store['header'];
    //         } else {
    //             $uploadDirectory = $_SERVER['DOCUMENT_ROOT'].'/uploads/headers/';
    //             $extension = pathinfo($header['name'], PATHINFO_EXTENSION);
    //             $newFilename = 'shop_' . uniqid() . '.' . $extension;
    //             $targetPath = $uploadDirectory . $newFilename;
    //             if(move_uploaded_file($header['tmp_name'], $targetPath)) {
    //                 $header = $newFilename;
    //             } else{
    //                 $header = $store['header'];
    //             }
    //         }
            

    //         $stmt = $this->conn->prepare("UPDATE stores SET name = :name, status = :status, logo = :logo, header = :header, deals = :deals, description = :description, shortdescription = :shortdescription, owner_id = :owner_id, description_page = :description_page, keywords = :keywords, title = :title WHERE id = :whereId");
    //         $stmt->bindParam(':name', $storeName);

    //         $stmt->bindParam(':logo', $logo);

    //         $stmt->bindParam(':description_page', $description_page);
    //         $stmt->bindParam(':keywords', $keywords);
    //         $stmt->bindParam(':title', $title);

    //         $stmt->bindParam(':header', $header);
    //         $stmt->bindParam(':status', $status);
    //         $escapedDescription = htmlspecialchars($description);
    //         $stmt->bindParam(':description', $escapedDescription);
    //         $stmt->bindParam(':shortdescription', $shortdescription);
    //         $stmt->bindParam(':owner_id', $ownerId);
    //         $stmt->bindParam(':whereId', $whereId);
    //         $stmt->bindParam(':deals', $deals);

            
    //         $result = $stmt->execute();

    //         if ($result) {
    //             return true;
    //         } else {
    //             return false;
    //         }
    //     } catch (PDOException $e) {
    //         print_r($e);
    //         return false;
    //     }
    // }
    

    public function addCategory($categoryName,$categoryNameEN,$categoryNameFR,$categoryNameDE,$categoryNamePL, $parentCategoryId = 0) {
        // Здесь предполагается использование подготовленного запроса для безопасности
        $stmt = $this->conn->prepare("INSERT INTO categories (name, name_en, name_fr, name_de, name_pl, parent_id) VALUES (:name, :name_en, :name_fr, :name_de, :name_pl, :parent_id)");
        $stmt->bindParam(':name', $categoryName);
        $stmt->bindParam(':name_en', $categoryNameEN);
        $stmt->bindParam(':name_fr', $categoryNameFR);
        $stmt->bindParam(':name_de', $categoryNameDE);
        $stmt->bindParam(':name_pl', $categoryNamePL);

        $stmt->bindParam(':parent_id', $parentCategoryId);

        $result = $stmt->execute();

        if ($result) {
            $this->getCategories(); // Обновляем категории из базы данных
            return true;
        } else {
            return false;
        }
    }





public function getAllStores($limit, $offset, $search) {
    try {
        $s = "";
        if(strlen($search)) {
            $s = "WHERE stores.name LIKE '%". $search ."%'"; // Уточняем, что фильтр по названию магазина
        }
        $stmt = $this->conn->prepare("
            SELECT stores.*, 
                   COUNT(products.id) AS moderation_count
            FROM stores
            LEFT JOIN products ON products.store_id = stores.id AND products.status = 0
            $s
            GROUP BY stores.id
            ORDER BY stores.id DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}


    public function getAllReviews($limit, $offset) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews ORDER BY id desc LIMIT :limit OFFSET :offset");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function getAllTopUps($limit, $offset) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM topup ORDER BY id desc LIMIT :limit OFFSET :offset");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getStore($storeId) {
        try {


            $category_field = "name";
            if (!empty($_SESSION['lang']) && $_SESSION['lang'] !== "ru") {
                $category_field = "name_".$_SESSION['lang'];
            }



            $stmt = $this->conn->prepare("SELECT stores.*, categories.".$category_field." as category_name FROM stores LEFT JOIN categories on categories.id=stores.category WHERE stores.id = :storeId");
            $stmt->bindParam(':storeId', $storeId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getReview($reviewId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE id = :reviewId");
            $stmt->bindParam(':reviewId', $reviewId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function deleteStore($storeId) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM stores WHERE id = :id");
            $stmt->bindParam(':id', $storeId, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function updateStoreLogo($storeId, $logoFile) {
        try {
            $stmt = $this->conn->prepare("UPDATE stores SET logo = :logo WHERE id = :id");
            $stmt->bindParam(':id', $storeId, PDO::PARAM_INT);
            $stmt->bindParam(':logo', $logoFile, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
public function getTotalStores($search = "", $is_new = 0) {
    try {
        $s = "";
        if(strlen($search)) {
            $s = "AND stores.name LIKE '%". $search ."%'"; // Уточняем фильтр для поиска по имени магазина
        }

        $storeCondition = ($is_new ? "WHERE stores.status = 0" : "WHERE 1") . " " . $s;
        
        // Фильтр для товаров, где есть связанные магазины
        $productCondition = "WHERE products.status = 0 AND products.store_id IN (SELECT id FROM stores " . $s . ")";

        $query = "
            SELECT 
                (SELECT COUNT(*) FROM stores $storeCondition) AS total_stores,
                (SELECT COUNT(*) FROM products $productCondition) AS total_products
        ";

        $stmt = $this->conn->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total_stores'] + $result['total_products'];
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}


    public function getTotalReviews($is_new = 0) {
        try {
            $stmt = $this->conn->query("SELECT COUNT(*) as total FROM reviews ".(($is_new ? "WHERE status = 0" : "")));
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function searchStores($q) {
        try {
            $searchTerm = '%' . $q . '%';
            $stmt = $this->conn->prepare("SELECT id, id AS value, name AS text FROM stores WHERE name LIKE :q");
            $stmt->bindParam(':q', $searchTerm, PDO::PARAM_STR); 
            $stmt->execute();
    
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    
    public function searchProduct($q, $store_id) {
        try {
            $searchTerm = '%' . $q . '%';
            $stmt = $this->conn->prepare("SELECT id, id AS value, name AS text FROM products WHERE name LIKE :q AND store_id = :store_id");
            $stmt->bindParam(':q', $searchTerm, PDO::PARAM_STR); 
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_STR);
            $stmt->execute();
    
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    

    public function createReview($user_id, $store_id, $product_id, $offer_id, $text, $files, $rate, $answerId, $status = 0, $date = 0) {
        try {
            

            $filesJson = "{}";
            if($files['error'][0] != UPLOAD_ERR_NO_FILE) {
                try {
                    $uploadedPhotoNames = $this->uploadFiles($files, $_SERVER['DOCUMENT_ROOT']."/uploads/reviews", "review", array('jpg', 'png', 'jpeg', 'gif', 'mpeg', 'mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv'), 20);
                    $filesJson = json_encode($uploadedPhotoNames);
                } catch (PDOException $e) { 
                    new Exception(''. $e->getMessage());
                }
            }
            

            $stmt = $this->conn->prepare("INSERT INTO reviews (user_id, answerId, date, store_id, product_id, offer_id, text, files, rate, status) VALUES (:user_id, :answerId, ".($date == 0 ? 'CURRENT_TIMESTAMP()' : "'".$date."'").", :store_id, :product_id, :offer_id, :text, :files, :rate, :status)");
            
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->bindParam(':store_id', $store_id, PDO::PARAM_INT);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->bindParam(':offer_id', $offer_id, PDO::PARAM_INT);
            $stmt->bindParam(':text', $text, PDO::PARAM_STR);
            $stmt->bindParam(':files', $filesJson, PDO::PARAM_STR);
            $stmt->bindParam(':rate', $rate, PDO::PARAM_INT);
            $stmt->bindParam(':status', $status, PDO::PARAM_INT);
            $stmt->bindParam(':answerId', $answerId, PDO::PARAM_INT);
            
            $stmt->execute();
            
        
            return $this->conn->lastInsertId(); 
        }
        catch (PDOException $e) {
            print_r($e);
            return $e->getMessage();
        }
    }
    public function getMostVisitedStores() {
        try {
            $stmt = $this->conn->prepare("
                SELECT stores.name, COUNT(logs.store_id) AS visit_count 
                FROM stores 
                INNER JOIN logs ON stores.id = logs.store_id 
                WHERE logs.type = 'store_visit' 
                GROUP BY stores.name 
                ORDER BY visit_count DESC
            ");
            
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    
    public function getReviewsFromProduct($productId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE product_id = :productId AND status = 1 ORDER BY date DESC");
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ($result) ? $result : [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    public function getLastReviews() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE status = 1 ORDER BY date DESC LIMIT 100");
            //$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ($result) ? $result : [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }
    public function getLastStores() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM stores WHERE status = 1 ORDER BY create_date DESC LIMIT 20");
            //$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ($result) ? $result : [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }
    
    public function getReviewsFromStore($storeId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE store_id = :storeId AND status = 1 ORDER BY date DESC");
            $stmt->bindParam(':storeId', $storeId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
            return ($result) ? $result : [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }
    
    public function updateReview($review_id, $updateData) {
        $setClause = [];
        foreach ($updateData as $key => $value) {
            $setClause[] = "$key = :$key";
        }
        $setClause = implode(', ', $setClause);
        $sql = "UPDATE reviews SET $setClause WHERE id = :review_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':review_id', $review_id, PDO::PARAM_INT);
        foreach ($updateData as $key => &$value) {
            $stmt->bindParam(":$key", $value);
        }
        return $stmt->execute(); 
    }
    
    public function deleteReview($review_id) {
        $stmt = $this->conn->prepare("DELETE FROM reviews WHERE id = :review_id");
        $stmt->bindParam(':review_id', $review_id, PDO::PARAM_INT);
        return $stmt->execute(); 
    }
    public function deleteTopup($topupId) {
        $stmt = $this->conn->prepare("DELETE FROM topup WHERE id = :topupId");
        $stmt->bindParam(':topupId', $topupId, PDO::PARAM_INT);
        return $stmt->execute(); 
    }
    
    
    
}
?>
