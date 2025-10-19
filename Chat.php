<?php



class Chat {
    private $conn;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    // Метод для создания нового чата
    public function createChat($user_id1, $user_id2, $subject, $store_id = 0, $is_ticket = 0) {

        //проверка на существование этого чата
        $g = $this->getChatFromUser($user_id1, $user_id2);
        if($g) {
            return $g;
        }
        $g = $this->getChatFromUser($user_id2, $user_id1);
        if($g) {
            return $g;
        }

        $stmt = $this->conn->prepare("INSERT INTO chats (user_id1, user_id2, store_id, subject, created, is_ticket) VALUES (:user_id1, :user_id2, :store_id, :subject, CURRENT_TIMESTAMP(), :is_ticket)");
        $stmt->bindParam(':user_id1', $user_id1);
        $stmt->bindParam(':user_id2', $user_id2);
        $stmt->bindParam(':store_id', $store_id);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':is_ticket', $is_ticket);
        $stmt->execute();

         $lastid = $this->conn->lastInsertId();

        // $root = new Root();
        // $settings = $root->getSettings();
        // if(strlen($settings['messages']) > 3) {
        //     $jsonmessages = json_decode($settings['messages'], true);
        // }
        // else {
        //     $jsonmessages = array();
        // } 
        // $jsonmessages[$lastid] = (isset($jsonmessages[$lastid]) ? ($jsonmessages[$lastid] + 1) : 1);
        // $messjson['messages'] = json_encode($jsonmessages);
        // $root->saveSettings($messjson);

        
        return $lastid;
    }

    // Метод для отправки сообщения в чат
    public function sendMessage($chat_id, $sender, $message, $answerUserId = -1) {
        if(!$this->isUserInChat($sender, $chat_id) && $chat_id != -1) {
            return false;
        }
        if(strlen($message) < 1) return false;
        $message = htmlspecialchars($message);
        $stmt = $this->conn->prepare("INSERT INTO messages (chat_id, sender, message, datetime, answerUserId) VALUES (:chat_id, :sender, :message, CURRENT_TIMESTAMP(), :answerUserId)");
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->bindParam(':sender', $sender);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':answerUserId', $answerUserId);

        $stmt->execute();
        $lastid = $this->conn->lastInsertId();

        $root = new Root();
        $users = new User();

        
        $settings = $root->getSettings();
        $chat = $this->getChat($chat_id);

        $user1 = $users->getUser($sender);
        $user2 = $users->getUser(($sender == $chat['user_id2'] ? $chat['user_id1'] : $chat['user_id2']));

        if($answerUserId != -1) {
            $user3 = $users->getUser($answerUserId);
            $messages = array();
            if(strlen($user3['messages']) > 3) {
                $messages = json_decode($user3['messages'], true);
            }
            else {
                $messages = array();
            } 
            $messages["-1"] = (isset($messages["-1"]) ? ($messages["-1"] + 1) : 1);
            $users->setMessages($user3['id'], json_encode($messages));
        }
        else {
            $messages = json_decode($user2['messages'], true);
            $messages[$chat_id] = (isset($messages[$chat_id]) ? ($messages[$chat_id] + 1) : 1);
            $users->setMessages($user2['id'], json_encode($messages));
        }


        if($sender != 0) {
            $settings = $root->getSettings();
            if(strlen($settings['messages']) > 3) {
                $jsonmessages = json_decode($settings['messages'], true);
            }
            else {
                $jsonmessages = array();
            } 
            $jsonmessages[$chat_id] = (isset($jsonmessages[$chat_id]) ? ($jsonmessages[$chat_id] + 1) : 1);
            $messjson['messages'] = json_encode($jsonmessages);
            $root->saveSettings($messjson);
        } 

        $bot = new Telegram($settings['telegram_token']);
        $s = $bot->sendMessage($settings['telegram_chat'], "Новое сообщение в чате <b>".$chat['subject']."</b>\n\n".$user1['username']." написал пользователю ".$user2['username']."\n\n<i>".$message."</i>\n\n ID Чата: (".$chat_id.")");
        
        //print_r($s);
        
        return $lastid;
    }
    public function sendSystemMessage($chat_id, $message) {
        if(strlen($message) < 1) return false;
        $message = htmlspecialchars($message);
        $stmt = $this->conn->prepare("INSERT INTO messages (chat_id, sender, message) VALUES (:chat_id, -1, :message)");
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->bindParam(':message', $message);

        $res = $stmt->execute();
        if($res) return $this->conn->lastInsertId();
        else {
            return false;
        }
    }

    // Метод для получения всех сообщений в определенном чате
    public function getChatMessages($chat_id) {
        $stmt = $this->conn->prepare("SELECT messages.*, users.username, users.avatar, u2.username as answerUsername FROM messages LEFT JOIN users ON users.id = messages.sender LEFT JOIN users as u2 ON u2.id = messages.answerUserId  WHERE messages.chat_id = :chat_id");
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->execute();
    
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        // Обработка текста сообщений перед возвратом
        foreach ($messages as &$message) {
            $message['message'] = htmlspecialchars($message['message'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            // Дополнительная обработка других полей сообщений, если необходимо
        }
    
        return $messages;
    }
    
    public function editMessage($message_id, $new_text) {
        $stmt = $this->conn->prepare("UPDATE messages SET message = :new_text WHERE id = :message_id");
        $stmt->bindParam(':new_text', $new_text);
        $stmt->bindParam(':message_id', $message_id);
        $stmt->execute();
        
        // Вернуть true, если обновление прошло успешно, или false в противном случае
        return $stmt->rowCount() > 0;
    }
    
    public function getLastMessage($chat_id) {
        $stmt = $this->conn->prepare('SELECT * FROM messages WHERE chat_id = :chat_id ORDER BY id DESC LIMIT 1');
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res;
    }
    public function getLastChat($user_id) { 
        $stmt = $this->conn->prepare('SELECT * FROM chats WHERE user_id1 = :user_id OR user_id2 = :user_id ORDER BY id DESC LIMIT 1');
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
       try {
            if($res) {
                return $res['id'];
            } else {
                return false;
            }
       } 
       catch(PDOException $e) {
        return false;
       }
    }

    public function getLastChatAdmin($is_ticket) { 
        $stmt = $this->conn->prepare('SELECT * FROM chats WHERE is_ticket = '.$is_ticket.' ORDER BY id DESC LIMIT 1');

        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
       try {
            if($res) {
                return $res['id'];
            } else {
                return false;
            }
       } 
       catch(PDOException $e) {
        return false;
       }
    }
    public function getChat($chat_id) {
        $stmt = $this->conn->prepare("SELECT * FROM chats WHERE id = :chat_id");
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getChatFromUser($user_id1, $user_id2) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count, id as chat_id FROM chats WHERE (user_id1 = :user_id1 AND user_id2 = :user_id2) OR (user_id2 = :user_id1 AND user_id1 = :user_id2)");
        $stmt->bindParam(':user_id1', $user_id1);
        $stmt->bindParam(':user_id2', $user_id2);
        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        if($res['count']) {
            return $res['chat_id'];
        } else {
            return false;
        }
    }
    public function deleteMessage($message_id, $sender) {
        $stmt = $this->conn->prepare("DELETE FROM messages WHERE id = :message_id AND sender = :sender");
        $stmt->bindParam(':message_id', $message_id);
        $stmt->bindParam(':sender', $sender);
        $stmt->execute();
        return true;
    }
    public function deleteChat($chat_id) {
        if($chat_id != -1) {
            $stmt = $this->conn->prepare("DELETE FROM chats WHERE id = :chat_id");
            $stmt->bindParam(':chat_id', $chat_id);
            $stmt->execute();

            $stmt = $this->conn->prepare("DELETE FROM messages WHERE chat_id = :chat_id");
            $stmt->bindParam(':chat_id', $chat_id);
            $stmt->execute();
        }
        return true;
    }




    public function searchChatUser($username, $is_ticket = 0) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username LIKE '%". $username ."%'");
        $stmt->execute();
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $ids = [];
        $sql = "SELECT chats.*, 
        MAX(messages.datetime) AS last_message_date,
        u1.username as username1,
        u2.username as username2,
        u1.avatar as avatar1,
        u2.avatar as avatar2 FROM chats LEFT JOIN 
                messages ON chats.id = messages.chat_id  
            LEFT JOIN 
                users as u1 ON chats.user_id1 = u1.id  
            LEFT JOIN 
                users as u2 ON chats.user_id2 = u2.id WHERE chats.is_ticket = ".$is_ticket." AND ";
        foreach($res as $row) {
            $ids[] = "( user_id1 = '".$row['id']."' OR user_id2 = '".$row['id']."' )";   
        }

        $sql = $sql.implode(" OR ", $ids);

        $sql .= " GROUP BY chats.id ORDER BY last_message_date DESC";
        //$sql .= " GROUP BY chats.id ORDER BY MAX(messages.datetime) DESC";

        //echo $sql;



        $root = new Root();
        $users = new User();
        $settings = $root->getSettings();


        $usermessages = $settings['messages'];
        if(strlen($settings['messages']) < 3) {
            $usermessages = array();
        } else {
            $usermessages = json_decode($settings['messages'], true);
        }
        $html = "";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $chats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(empty($username)) {
            $chats = $this->getChatsAdmin($is_ticket);
        }

        foreach ($chats as $c) {
            $avatar = "";
            $username = "";
            $lastmessage = ""; 
            $lastmessage = $this->getLastMessage($c["id"]);
            if($c['store_id']) {
                $store = new Store();
                $store = $store->getStore($c['store_id']);
                if($store['owner_id'] == $_SESSION['user_id']) {
                    $avatar = "/uploads/avatars/".$c['avatar1'];
                    $username = $c['username1'];
                } else {
                    $avatar = "/uploads/logos/".$store['logo'];
                    $username = $store['name'];
                }
            } else {
                if($c['user_id1']) {
                    $avatar = "/uploads/avatars/".$c['avatar1'];
                    $username = $c['username1'];
                } else {
                    $avatar = "/uploads/avatars/".$c['avatar2'];
                    $username = $c['username2'];
                }
            }
            
            if($c['id'] == -1) {
                if(!$username && $lastmessage['sender'] == 0) {
                    $username = "Админ";
                } else {
                    $username = $users->getUser($lastmessage['sender']);
                    $username = $username['username'];
                }


                $avatar = "/uploads/avatars/default_user.png";
            }


            
            $html .= '<li data-v-68fed3d9="" class="pm_c" style="    list-style: none;">
                <span class="pm_c_leave ng-scope"><span href="#" style="cursor:pointer" class="text-muted deleteChat" data-id="'.$c['id'].'">Удалить чат</span></span>
                <span data-v-68fed3d9="" class="pm_c_date text-muted ng-binding">'.$c['last_message_date'].'</span>
              
                <a href="?page=chat&id='.$c['id'].'" class="cover avatar" style="background-image: url(\''.$avatar.'\');'.($c['id'] == -1 ? "background-blend-mode: screen;background-color: #ff4d00;" : "").'"></a>

                <div data-v-68fed3d9="" class="pm_c_cont">
                    <div data-v-68fed3d9="" class="title over ng-binding">
                        '.htmlspecialchars($c['subject']).'
                    </div>
                   
                    <div data-v-68fed3d9="" class="pm_c_cont_foo text-muted over ng-binding">
                        '.$username.': '.htmlspecialchars($lastmessage['message']).'
                    </div>

                    '.(isset($usermessages[$c['id']]) ? ($usermessages[$c['id']] > 0 ? '<div class="countnew">'.$usermessages[$c['id']].'</div>' : "") : "")
                    .'
                 
                    

                </div>
            </li>';


        }

        return $html;
    

    }
    public function deleteMessageAdmin($message_id) {
        $stmt = $this->conn->prepare("DELETE FROM messages WHERE id = :message_id");
        $stmt->bindParam(':message_id', $message_id);
        $stmt->execute();
        return true;
    }
    public function isUserInChat($user_id, $chat_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count, id as chat_id FROM chats WHERE (user_id1 = :user_id AND id = :chat_id) OR (user_id2 = :user_id AND id = :chat_id)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':chat_id', $chat_id);
        $stmt->execute();
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        if($res['count']) {
            return true;
        } else {
            return false;
        }
    }

    public function getChatsUser($user_id) {
        $stmt = $this->conn->prepare("
            SELECT 
                chats.*, 
                MAX(messages.datetime) AS last_message_date,
                u1.username as username1,
                u2.username as username2,
                u1.avatar as avatar1,
                u2.avatar as avatar2
            FROM 
                chats 
            LEFT JOIN 
                messages ON chats.id = messages.chat_id  
            LEFT JOIN 
                users as u1 ON chats.user_id1 = u1.id  
            LEFT JOIN 
                users as u2 ON chats.user_id2 = u2.id  
            WHERE 
                chats.user_id1 = :user_id OR chats.user_id2 = :user_id OR chats.id = -1
            GROUP BY 
                chats.id
            ORDER BY last_message_date DESC
        ");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChatsAdmin($is_ticket = 0) {
        $stmt = $this->conn->prepare("
            SELECT 
                chats.*, 
                MAX(messages.datetime) AS last_message_date,
                u1.username as username1,
                u2.username as username2,
                u1.avatar as avatar1,
                u2.avatar as avatar2
            FROM 
                chats 
            LEFT JOIN 
                messages ON chats.id = messages.chat_id  
            LEFT JOIN 
                users as u1 ON chats.user_id1 = u1.id  
            LEFT JOIN 
                users as u2 ON chats.user_id2 = u2.id  
            WHERE is_ticket = ".$is_ticket."
            GROUP BY 
                chats.id
            ORDER BY last_message_date DESC
        ");

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAllChatsAdmin() {
        $stmt = $this->conn->prepare("
            SELECT 
                chats.*, 
                MAX(messages.datetime) AS last_message_date,
                u1.username as username1,
                u2.username as username2,
                u1.avatar as avatar1,
                u2.avatar as avatar2
            FROM 
                chats 
            LEFT JOIN 
                messages ON chats.id = messages.chat_id  
            LEFT JOIN 
                users as u1 ON chats.user_id1 = u1.id  
            LEFT JOIN 
                users as u2 ON chats.user_id2 = u2.id  
            GROUP BY 
                chats.id
            ORDER BY last_message_date DESC
        ");

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    


}
