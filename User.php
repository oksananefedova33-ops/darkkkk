<?php
class User {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    public function register($username, $login, $password, $pincode) {
        $hashed_password = $password;//password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $this->conn->prepare("INSERT INTO users (username, login, password, pincode, registration_date, account_key, ref_proc, ref) VALUES (:username, :login, :password, :pincode, CURRENT_TIMESTAMP(), '', :ref_proc, :ref)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':login', $login);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':pincode', $pincode);

            $ref = isset($_SESSION['ref']) ? $_SESSION['ref'] : -1;

            $stmt->bindParam(':ref', $ref);
            
            $root = new Root();
            $settings = $root->getSettings();

            $stmt->bindParam(':ref_proc', $settings['ref_proc']);

            if($settings['noty_register_user']) {
                $bot = new Telegram($settings['telegram_token']);
                $bot->sendMessage($settings['telegram_chat'], "Зарегистрирован новый пользователь:\nUsername: ".$username."\nLogin: ".$login);
            }
            $res = $stmt->execute();
            return $this->conn->lastInsertId(); 
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function login($login, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE login = :login");
        $stmt->bindParam(':login', $login);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // $sss = password_hash($password, PASSWORD_DEFAULT);

        if ($user && $password == $user['password']) {
            return $user['id'];
        } else {
            return false;
        }
    }

    public function getReferralData($userId) {
        // Получение количества рефералов
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE ref = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $referralCount = $stmt->fetchColumn();
        
        // Получение суммы заработка
        $stmt = $this->conn->prepare("SELECT SUM(amount) FROM ref_topups WHERE user_id = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $totalEarnings = $stmt->fetchColumn();
        
        // Получение списка рефералов
        $stmt = $this->conn->prepare("SELECT ref_topups.*, users.username FROM ref_topups LEFT JOIN users ON users.id=ref_topups.ref_id WHERE ref_topups.user_id = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        $referralList = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'referral_count' => $referralCount,
            'total_earnings' => $totalEarnings,
            'referral_list'  => $referralList
        ];
    }

    public function addRefTopup($userId, $refId, $amount, $origAmount, $proc) {
        $stmt = $this->conn->prepare("
            INSERT INTO ref_topups (user_id, ref_id, date, amount, orig_amount, proc)
            VALUES (:userId, :refId, CURRENT_TIMESTAMP(), :amount, :origAmount, :proc)
        ");

        // Связываем параметры
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':refId', $refId);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':origAmount', $origAmount);
        $stmt->bindParam(':proc', $proc);

        // Выполняем запрос и возвращаем результат
        return $stmt->execute();
    }



    public function checkUser($login, $username) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE login = :login OR username = :username");
        $stmt->bindParam(':login', $login);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
    
        $count = $stmt->fetchColumn();
    
        return $count > 0; // Если count > 0, значит пользователь с таким логином существует
    }
    
    public function createTopup($user_id, $rub_amount, $monero_amount, $monero_addr) {
        $stmt = $this->conn->prepare("INSERT INTO topup (user_id, monero_addr, monero_amount, rub_amount, date) VALUES (:user_id, :monero_addr, :monero_amount, :rub_amount, CURRENT_TIMESTAMP())");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':monero_addr', $monero_addr);
        $stmt->bindParam(':monero_amount', $monero_amount);
        $stmt->bindParam(':rub_amount', $rub_amount);

        $result = $stmt->execute();

        if ($result) {
            return $this->conn->lastInsertId(); 
        } else {
            return false;
        }
    }

    
    public function updatePassword($username, $currentPassword, $newPassword) {
        // Проверяем соответствие текущего пароля пользователя
        $user = $this->login($username, $currentPassword);
      
        if ($user) {
            // Хэшируем новый пароль
            $hashedNewPassword = $newPassword;//password_hash($newPassword, PASSWORD_DEFAULT);
    
            try {
                // Обновляем пароль пользователя в базе данных
                $stmt = $this->conn->prepare("UPDATE users SET password = :password WHERE username = :username");
                $stmt->bindParam(':password', $hashedNewPassword);
                $stmt->bindParam(':username', $username);
                $stmt->execute();
    
                // Возвращаем успешный результат
                return true;
            } catch (PDOException $e) {
                // Обработка ошибки при обновлении пароля
                echo "Error: " . $e->getMessage();
                return false;
            }
        } else {
            // Если текущий пароль не совпадает, возвращаем false
            return false;
        }
    }
    
    public function updatePincode($user_id, $curr_pin, $new_pin) {
        // Проверяем соответствие текущего пароля пользователя
        $user = $this->getUser($user_id);
      
        if ($user['pincode'] == $curr_pin) {
            
            try {
                // Обновляем пароль пользователя в базе данных
              $stmt = $this->conn->prepare("UPDATE users SET pincode = :pincode WHERE id = :id");
                $stmt->bindParam(':pincode', $new_pin);
                $stmt->bindParam(':id', $user_id); // Изменено с :user_id на :id
                $stmt->execute();

    
                // Возвращаем успешный результат
                return true;
            } catch (PDOException $e) {
                // Обработка ошибки при обновлении пароля
                print_r($e);
                echo "Error: " . $e->getMessage();
                return false;
            }
        } else {
            // Если текущий пароль не совпадает, возвращаем false
            return false;
        }
    }
    
    public function getAllUsers($limit, $offset, $search) {
        try {
            $s = "";
            if(strlen($search)) {
                $s = "WHERE login LIKE '%". $search ."%' OR username LIKE '%". $search ."%'";
            }
            $stmt = $this->conn->prepare("SELECT * FROM users ".$s." ORDER BY id desc LIMIT :limit OFFSET :offset");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getTopUps($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM topup WHERE user_id = :userId ORDER BY date DESC");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getTopUp($userId, $id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM topup WHERE user_id = :userId AND id = :id");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getTopUpAdmin($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM topup WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function topUpUpdateStatus($id, $status) {
        try {
            $stmt = $this->conn->prepare("UPDATE topup SET status = :status WHERE status = 0 AND id = :id");

            $stmt->bindParam(':status', $status, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $res = $stmt->execute();
            if($res) return true;
            else return false;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function topupConfirmPay($userId, $id) {
        try {
            $currentTime = date('Y-m-d H:i:s', time());
            $stmt = $this->conn->prepare("UPDATE topup SET status = 0, pay_date = :pay_date WHERE status = -1 AND user_id = :userId AND id = :id");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':pay_date', $currentTime, PDO::PARAM_STR);
            $res = $stmt->execute();

            if($res) return true;
            else return false;

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    
    public function deleteUser($user_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function deleteWithdraw($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM withdraw WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function updateUserAvatar($userId, $avatarFilename) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':avatar', $avatarFilename, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function updateTheme($userId, $light_mode) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET light_mode = :light_mode WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':light_mode', $light_mode, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getTotalTopUps($is_new = 0) {
        try {
            $stmt = $this->conn->query("SELECT COUNT(*) as total FROM topup ".(($is_new ? "WHERE status = 0" : "")));
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getTotalWithdraw($is_new = 0) {
        try {
            $stmt = $this->conn->query("SELECT COUNT(*) as total FROM withdraw ".(($is_new ? "WHERE status = 0" : "")));
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getTotalUserOrders($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = :userId");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getWithdrawAllUser($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM withdraw WHERE user_id = :userId ORDER BY id DESC");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getWithdrawAll() {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM withdraw ORDER BY id DESC");
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function createWithdraw($userId, $wallet, $amountRub, $amountXmr) {
        try {
            $stmt = $this->conn->prepare("INSERT INTO withdraw (user_id, wallet, amount_rub, amount_xmr, date) VALUES (:user_id, :wallet, :amountRub, :amountXmr, CURRENT_TIMESTAMP())");
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':wallet', $wallet);
            $stmt->bindParam(':amountRub', $amountRub);
            $stmt->bindParam(':amountXmr', $amountXmr);
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function updateWithdrawStatus($id, $status) {
        try {
            // echo $id;
            // echo $status;
            $stmt = $this->conn->prepare("UPDATE withdraw SET status = :status WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':status', $status);
            $stmt->execute();
            
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function getAllWithdraw($limit, $offset) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM withdraw ORDER BY id desc LIMIT :limit OFFSET :offset");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function searchUsers($q) {
        try {
            // Добавим символы `%` к переменной $q здесь, перед использованием в запросе
            $searchTerm = '%' . $q . '%';
            
            $stmt = $this->conn->prepare("SELECT id, id AS value, username AS text, login FROM users WHERE username LIKE :q1 OR login LIKE :q2");
            $stmt->bindParam(':q1', $searchTerm, PDO::PARAM_STR); 
            $stmt->bindParam(':q2', $searchTerm, PDO::PARAM_STR); 
            $stmt->execute();
    
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    



    public function updateUserBalance($userId, $newbalance) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET balance = :newbalance WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':newbalance', $newbalance, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function updateUserDeposite($userId, $newbalance) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET deposite = :newbalance WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':newbalance', $newbalance, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }


    public function updateUserWithdrawDeposite($userId, $newbalance) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET withdrawDeposite = :newbalance WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':newbalance', $newbalance, PDO::PARAM_STR); // Assuming 'avatar' is the column in the database to store avatar filenames
            
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function enableGarant($userId) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET garant = 1 WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function getUser($user_id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    public function setMessages($userId, $messages) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET messages = :messages WHERE id = :id");
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':messages', $messages);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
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


    public function getReviewsFromUser($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE user_id = :userId AND status = 1 ORDER BY date DESC");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ($result) ? $result : [];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }



    public function editUser($data) {
    try {
        $user = $this->getUser($data["id"]);

        // $avatar_name = $user['avatar'];
        $password = $user['password'];

        if(!empty($data['newpass']) && strlen($data['newpass']) > 1) {
            $password = $data['newpass']; // Закомментированная часть оставлена на твоё усмотрение
        }

        // if (isset($_FILES['avatar'])) {
        //     // Используем функцию uploadFiles для загрузки аватара
        //     $uploadedAvatars = $this->uploadFiles(
        //         $_FILES['avatar'], // передаем файлы
        //         $_SERVER['DOCUMENT_ROOT']."/uploads/avatars", // директория для загрузки
        //         'avatar', // префикс для названия файла
        //         ['jpg', 'jpeg', 'png', 'gif'], // разрешенные расширения
        //         2 // максимальный размер файла в MB
        //     );

        //     // Если загружен аватар, берем первый файл (так как это одиночный файл)
        //     if (!empty($uploadedAvatars)) {
        //         $avatar_name = $uploadedAvatars[0]; // сохраняем только имя файла с расширением
        //     }
        // }

        $stmt = $this->conn->prepare("UPDATE users SET login = :login, password = :password, ref_proc = :ref_proc, username = :username, trust_level = :trust_level, balance = :balance, deals = :deals, status = :status WHERE id = :id");
        $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
        $stmt->bindParam(':login', $data['login'], PDO::PARAM_STR);
        $stmt->bindParam(':username', $data['username'], PDO::PARAM_STR);
        $stmt->bindParam(':balance', $data['balance'], PDO::PARAM_INT);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);
        // $stmt->bindParam(':avatar', $avatar_name, PDO::PARAM_STR); // записываем только имя файла
        $stmt->bindParam(':deals', $data['deals'], PDO::PARAM_INT);
        $stmt->bindParam(':trust_level', $data['trust_level'], PDO::PARAM_INT);
        $stmt->bindParam(':ref_proc', $data['ref_proc']);
        $stmt->execute();

        return true;
        
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}

    public function getTotalUsers($search) {
        try {
            $s = "";
            if(strlen($search)) {
                $s = "WHERE login LIKE '%". $search ."%' OR username LIKE '%". $search ."%'";
            }
            $conn = $this->db->connect();
            $stmt = $conn->query("SELECT COUNT(*) as total FROM users ".$s);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['total'];
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    
    
}
?>
