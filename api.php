<?php

if(isset($_GET['api'])) {
$method = $_GET['method'];
if ($method == 'login') {
    require_once 'classes/Database.php';
    require_once 'classes/User.php';

    $user = new User();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $response = null;

        // Логин пользователя
        $loggedInUser = $user->login($login, $password);

        if ($loggedInUser) {
            $response = array(
                'status' => 'success',
                'user' => $loggedInUser
            );
            $_SESSION['user_id'] = $loggedInUser;
            echo json_encode($response);
            exit();
        } else { 
            $response = array(
                'status' => 'error',
                'message' => translate('Authentication error')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
    }
}

if($method == 'register') {
    require_once 'classes/Database.php';
    require_once 'classes/User.php';

    $user = new User();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if(strlen($_POST['username']) < 4) {
            $response = array(
                'status'=> 'error',
                'message'=> translate('Username must be at least 4 characters long')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }

        if($user->checkUser($_POST['login'], $_POST['username'])) {
            $response = array(
                'status'=> 'error',
                'message'=> translate('This login or username is already taken')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
        if (!preg_match('/^[a-zA-Z0-9_]{4,}$/', $_POST['username'])) {
            $response = array(
                'status'=> 'error',
                'message'=> translate('The login must contain only Latin letters, numbers or underscores and be at least 4 characters long.')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
        
        if(strlen($_POST['password']) < 6) {
            $response = array(
                'status'=> 'error',
                'message'=> translate('Password must be at least 6 characters long')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
        if($_POST['password'] != $_POST['repeatpassword']) {
            $response = array(
                'status'=> 'error',
                'message'=> translate('Passwords do not match!')
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
        if(strlen($_POST['pincode']) != 6) {
            $response = array(
                'status'=> 'error',
                'message'=> 'Пинкод должен быть 6 значным'
            );
            http_response_code(401);
            echo json_encode($response);
            exit();
        }
        $username = $_POST['username'];
        $login = $_POST['login'];
        $password = $_POST['password'];
        $pincode = $_POST['pincode'];

        $response = null;

        // Регистрация пользователя
        if ($user->register($username, $login, $password, $pincode)) {
            // Редирект после успешной регистрации
            $response = array(
                'status'=> 'success'
            );
            echo json_encode($response);
            exit();
        } else {
            http_response_code(401);
            $response = array(
                'status'=> 'error'
            );
            echo json_encode($response);
        }
    }
}


    if(!isset($_SESSION['user_id'])) {
        exit();
    } else {
        $chatt = new Chat();
        require_once 'classes/Database.php';
        require_once 'classes/User.php';
        require_once 'classes/Root.php';
        require_once 'classes/Store.php';
        require_once 'classes/Telegram.php';

        $users = new User();
        $user = $users->getUser($_SESSION['user_id']);

        if($user['status'] == -1) {
         
            exit();
        }

if ($method === 'deleteMessage') {
    $db = new Database();
    $chat = new Chat();
    $result = $chat->deleteMessage($_POST['id'], $_SESSION['user_id']);
    
    if($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => translate('An error occurred while deleting')]);
    }
    exit();
}

if ($method === 'deleteOffer') {
    $db = new Database();
    $stores = new Store();
    $offer = $stores->getOffer($_POST['id']);
    $store = $stores->getStore($offer['store_id']);

    if($_SESSION['user_id'] == $store['owner_id']) {
        $result = $stores->deleteOffer($_POST['id']);
        
        if($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => translate('An error occurred while deleting')]);
        }
    }

    exit();
}

if ($method === 'deleteProduct') {
    $db = new Database();
    $stores = new Store();
    $offer = $stores->getProduct($_POST['id']);
    $store = $stores->getStore($offer['store_id']);

    if($_SESSION['user_id'] == $store['owner_id']) {
        $result = $stores->deleteProduct($_POST['id']);
        
        if($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => translate('An error occurred while deleting')]);
        }
    }

    exit();
}

if($method == "sendMessage") {
    if(!$chatt->isUserInChat($_SESSION['user_id'], $_POST['chatId']) && $_POST['chatId'] != -1) {
        echo translate("error");
        return false;
    }
    $stores = new Store();
    $file = "";
    $message = $_POST['message'];

    if(isset($_FILES['image'])) {
        $f = $stores->uploadFiles($_FILES['image'], $_SERVER['DOCUMENT_ROOT']."/uploads/messages", "message", array("jpg", "png", "jpeg", "gif"), 10);
        $file = $f[0];
        $message = $message."\n\nphoto:".$file;
    }
    
    $chatt->sendMessage($_POST['chatId'], $_SESSION['user_id'], $message);
    echo json_encode(array('status' => 'success', 'message' => translate('Message sent successfully')));
    exit();
}

if($method == "sendMessageNew") {
    if(!$chatt->isUserInChat($_SESSION['user_id'], $_POST['chatId']) && $_POST['chatId'] != -1) {
        echo translate("error");
        return false;
    }
    $stores = new Store();
    $file = "";
    $message = $_POST['message'];

    if(isset($_FILES['image'])) {
        $f = $stores->uploadFiles($_FILES['image'], $_SERVER['DOCUMENT_ROOT']."/uploads/messages", "message", array("jpg", "png", "jpeg", "gif"), 10);
        $file = $f[0];
        $message = $message."\n\nphoto:".$file;
    }
    
    $chatt->sendMessage($_POST['chatId'], $_SESSION['user_id'], $message);
    echo json_encode(array('status' => 'success', 'message' => translate('Message sent successfully')));
    exit();
}

if($method == "uploadFile") {
    if(!$chatt->isUserInChat($_SESSION['user_id'], $_POST['chatId']) && $_POST['chatId'] != -1) {
        echo translate("error");
        return false;
    }
    header("content-type: application/json");
    $stores = new Store();
    $file = "";
    $message = "";

    if(isset($_FILES['image'])) {
        $f = $stores->uploadFiles($_FILES['image'], $_SERVER['DOCUMENT_ROOT']."/uploads/messages", "message", array("jpg", "png", "jpeg", "gif"), 10);
        $file = $f[0];
        $message = "photo:".$file;
    }
    
    echo json_encode(array('status' => 'success', 'filename' => $message));
    exit();
}

if($method == "sendReview") {
    header("content-type: application/json");
    require_once 'classes/Store.php';
    require_once 'classes/Root.php';
    $root = new Root();
    $settings = $root->getSettings();

    if($settings['reviews_rule'] == 1) {
        $response = array(
            'status' => 'error',
            'message' => translate('Only users who have made a purchase can leave a review')
        );
        echo json_encode($response);
        exit();
    }
    $stores = new Store();
    $data = json_decode(file_get_contents('php://input'), true);

    function errorHandler($errno, $errstr, $errfile, $errline) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred: ') . $errstr
        );
        echo json_encode($response);
        exit();
    }
    
    set_error_handler("errorHandler");

    try {
        $stores->createReview(
            $_SESSION["user_id"], 
            $_POST['store_id'], 
            $_POST['product_id'], 
            isset($_POST['store_id']) ? $_POST['store_id'] : 0,
            $_POST['comment'],
            $_FILES['files'],
            $_POST['selectedRating'] ?? 5,
            $_POST['answerId']
        );
        $response = array(
            'status' => 'ok',
            'message' => translate('The review has been sent for review.')
        );
        echo json_encode($response);
    }
    catch(Exception $e) {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred: ') . $e->getMessage()
        );
        echo json_encode($response);
    }
    
    exit();
}



if ($method == "uploadFiles") {
    $uploadDirectory = $_SERVER['DOCUMENT_ROOT'] . "/uploads/"; // Замените на реальный путь

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $tempPath = $_FILES['file']['tmp_name'];
        $originalFileName = $_FILES['file']['name'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);

        // Создаем уникальное имя файла
        $uniqueFilename = uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDirectory . $uniqueFilename;

        $file = array();
        // Перемещаем загруженный файл в папку для загрузки
        if (move_uploaded_file($tempPath, $uploadPath)) {
            echo "/uploads/" . $uniqueFilename; // Замените на ваш URL
        } else {
            http_response_code(500);
            echo translate('Error moving file');
        }
        
    } else {
        http_response_code(500);
        echo translate('File upload error');
    }
}
if($method == "withdraw") {
    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    require_once 'classes/Telegram.php';

    $users = new User();
    $root = new Root();
    $settings = $root->getSettings();
    $telegram = new Telegram($settings['telegram_token']);
    $user = $users->getUser($_SESSION['user_id']);
    if($user['balance'] < $_POST['amount']) {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('There are insufficient funds in your account')
        );
        echo json_encode($response);
    } else {
        if($user['pincode'] != $_POST['pincode']) {
            http_response_code(401);
            $response = array(
                'status' => 'error',
                'message' => translate('Incorrect PIN code')
            );
            echo json_encode($response);
            exit();
        }

        $newbalance = $user['balance'] - $_POST['amount'];
        $users->updateUserBalance($user['id'], $newbalance);
        $xmr = $root->convertToXMR($_POST['amount']);

        $users->createWithdraw($user['id'], $_POST['wallet'], $_POST['amount'], $xmr);
        $response = array(
            'status' => 'ok',
            'message' => translate('Withdrawal request successfully created')
        );
        echo json_encode($response);

        $telegram->sendMessage($settings['telegram_chat'], $user['username']." ".translate("created a withdrawal request for")." ".$_POST['amount']." USD ".translate("to Monero address").": ".$_POST['wallet']);
        exit();
    }

    exit();
}

if($method == "withdrawDeposite") {
    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    require_once 'classes/Telegram.php';

    $users = new User();
    $root = new Root();
    $settings = $root->getSettings();
    $telegram = new Telegram($settings['telegram_token']);
    $user = $users->getUser($_SESSION['user_id']);
    if($user['deposite'] < $_POST['amount']) {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('There are insufficient funds in your account')
        );
        echo json_encode($response);
    } else {
        $newbalance = $user['withdrawDeposite'] + $_POST['amount'];
        $users->updateUserWithdrawDeposite($user['id'], $newbalance);
        $response = array(
            'status' => 'ok',
            'message' => translate('The application for withdrawal of the deposit has been created. This process will take about 2 weeks')
        );
        echo json_encode($response);

        $telegram->sendMessage($settings['telegram_chat'], $user['username']." ".translate("created a withdrawal request for")." <b>".translate('deposit')."</b> ".translate("of amount")." ".$_POST['amount']." RUB ".translate("to Monero address").": ".$_POST['wallet']);
        exit();
    }

    exit();
}

if($method == "topupDeposite") {
    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    require_once 'classes/Telegram.php';

    $users = new User();
    $root = new Root();
    $settings = $root->getSettings();
    $telegram = new Telegram($settings['telegram_token']);
    $user = $users->getUser($_SESSION['user_id']);
    if($user['balance'] < $_POST['amount']) {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('There are insufficient funds in your account')
        );
        echo json_encode($response);
    } else {
        $newbalance = $user['deposite'] + $_POST['amount'];
        $users->updateUserDeposite($user['id'], $newbalance);

        $newbalance = $user['balance'] - $_POST['amount'];
        $users->updateUserBalance($user['id'], $newbalance);

        $response = array(
            'status' => 'ok',
            'message' => translate('The deposit has been replenished')
        );
        echo json_encode($response);

        $telegram->sendMessage($settings['telegram_chat'], $user['username']." ".translate("replenished deposit for amount")." ".$_POST['amount']." RUB");
        exit();
    }

    exit();
}
if($method == "confirmPay") {
    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    require_once 'classes/Telegram.php';
    $root = new Root();
    $users = new User();
    
    $settings = $root->getSettings();
    $bot = new Telegram($settings['telegram_token']);

    $id = $_POST['id'];
    $userId = $_SESSION['user_id'];

    $user = $users->getUser($userId);
    $users->topupConfirmPay($userId, $id);
    $topup = $users->getTopUp($userId, $id);

    $text = translate("User <b>{username}</b> has paid {amount} XMR ({amount_rub} RUB)").replace("{username}", $user['username'])
        .replace("{amount}", $topup['monero_amount'])
        .replace("{amount_rub}", $topup['rub_amount']);

    if($settings['noty_confirmpay']) {
        $bot->sendMessage($settings['telegram_chat'], $text);
    }
    
    exit();
}
if($method == "garantEnable") {
    function errorHandler($errno, $errstr, $errfile, $errline) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred: ') . $errstr
        );
        echo json_encode($response);
        exit();
    }
    
    set_error_handler("errorHandler");

    require_once 'classes/User.php';
    $root = new Root();
    $users = new User();
    $user = $users->getUser($_SESSION['user_id']);
    $settings = $root->getSettings();

    if($user['garant'] == 1) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('The guarantor has already been activated')
        );
        echo json_encode($response);
        exit();
    } else {
        $amount = $settings['garant_sum'];
        if($user['balance'] < $amount) {
            http_response_code(401);
            $response = array(
                'status' => 'error',
                'message' => translate('Insufficient funds in the account!')
            );
            echo json_encode($response);
            exit();
        } else {
            $newbalance = $user['balance'] - $amount;
            $users->updateUserBalance($user['id'], $newbalance);
            $users->enableGarant($user['id']);

            $response = array(
                'status' => 'ok',
                'message' => translate('The guarantor has been activated')
            );
            echo json_encode($response);
        }
    }

    exit();
}
if($method == "addProduct") {
    header("content-type: application/json");
    require_once 'classes/User.php';
    require_once 'classes/Store.php';
    require_once 'classes/Root.php';

    // Получаем данные из формы
    $store_id = $_POST['store_id'];
    $name = htmlspecialchars($_POST['name']);
    $shortdescription = htmlspecialchars($_POST['shortdescription']);
    $description = str_replace("script", "", $_POST['description']);
    $avatar = $_FILES['avatar'];
    $photos = $_FILES['photos'];
    $category = $_POST['category'];
    $city = htmlspecialchars($_POST['city']);
    $hiding = $_POST['hiding'];
    $type = $_POST['type'];
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];
    $price = $_POST['price'];

    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];
    $hiding = $_POST['hiding'];
    $features = empty($_POST['features']) ? "" : $_POST['features'];

    // Создаем экземпляр класса Store
    $store = new Store();

    // Вызываем метод addProduct
    
    try {
        $productAdded = $store->addProduct($store_id, $name, $shortdescription, $description, $avatar, $photos, $category, $price, $city, $quantity, $unit, $hiding, $features);
        if ($productAdded) {
            $response = array(
                'status' => 'success',
                'message' => translate('Product successfully created!')
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => translate('An error occurred')
            );
        }
    } catch (Exception $e) {
        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred') . ': ' . $e->getMessage()
        );
    }
    echo json_encode($response);
}
if($method == "createStore") {
    // Получаем данные из формы
    header("content-type: application/json");
    require_once 'classes/User.php';
    require_once 'classes/Store.php';
    require_once 'classes/Root.php';

    $name = htmlspecialchars($_POST['name']);
    //$city = $_POST['city'];
    $description = str_replace("script", "", $_POST['description']);
    $shortdescription = htmlspecialchars($_POST['shortdescription']);
    $category = htmlspecialchars($_POST['category']);
    $logo = $_FILES['logo'];
    // $header = $_FILES['header'];

    // Проверяем все переменные на пустое значение
    if (empty($name) || empty($description) || empty($shortdescription) || strlen($shortdescription) > 200 || empty($logo['name'])) {
        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred. Please fill in all fields of the form.')
        );
        echo json_encode($response);
        exit();
    } else {
        // Проверяем тип и размер загружаемого файла
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif']; // Разрешенные расширения файлов
        $fileExtension = pathinfo($logo['name'], PATHINFO_EXTENSION);
        $fileSize = $logo['size']; // Размер файла в байтах

        // $fileExtension2 = pathinfo($header['name'], PATHINFO_EXTENSION);
        // $fileSize2 = $header['size']; // Размер файла в байтах

        $maxFileSize = 10 * 1024 * 1024; // 10 МБ в байтах

        if (!in_array(strtolower($fileExtension), $allowedExtensions) ) {
            $response = array(
                'status' => 'error',
                'message' => translate('An error occurred. Invalid file type. Only files with extensions JPG, JPEG, PNG, GIF are allowed.')
            );
            echo json_encode($response);
            exit();
        } elseif ($fileSize > $maxFileSize || $fileSize2 > $maxFileSize) {
            $response = array(
                'status' => 'error',
                'message' => translate('An error occurred. The file size exceeds the maximum allowed (10 MB).')
            );
            echo json_encode($response);
            exit();
        } else {
            $store = new Store(); 
            $root = new Root();
            $user = new User();
            
            $user = $user->getUser($_SESSION['user_id']);

            $create = $store->createStore($name, $description, $shortdescription, $logo, $category, $_SESSION['user_id']);
            if($create) {
                $settings = $root->getSettings();

                if($settings['noty_create_store']) {
                    $bot = new Telegram($settings['telegram_token']);
                    $bot->sendMessage($settings['telegram_chat'], "#store_id_".$create."\n\n".translate('User ')."<b>".$user['username']."</b> отправил магазин <i>".$name."</i> на модерацию");
                }
                $response = array(
                    'status' => 'ok',
                    "id" => $create,
                    'message' => translate('store_moder_success')
                );
                echo json_encode($response);
                exit();
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => translate('An error occurred when working with a database')
                );
                echo json_encode($response);
                exit();
            }
        }
    }
}
if($method == "buy") {

    function errorHandler($errno, $errstr, $errfile, $errline) {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred: ') . $errstr
        );
        echo json_encode($response);
        exit();
    }
    
    set_error_handler("errorHandler");

    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    require_once 'classes/Store.php';
    require_once 'classes/Chat.php';
    require_once 'classes/Orders.php';
    $root = new Root();
    $users = new User();
    $stores = new Store();
    
    // $hiding = $_POST['hiding'];
    $userId = $_SESSION['user_id'];

    $user = $users->getUser($userId);
    $product = $stores->getProduct($_POST['product_id']);
    $store = $stores->getStore($product['store_id']);

    $owner = $users->getUser($store['owner_id']);

    if($store['status'] != 1) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred #001')
        );
        echo json_encode($response);
        exit();
    }
    if($_POST['pincode'] != $user['pincode']) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('Incorrect PIN code')
        );
        echo json_encode($response);
        exit();
    }

    if($owner['status'] != 1 || $user['status'] != 1) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred #002')
        );
        echo json_encode($response);
        exit();
    }

    if($user['balance'] < $product['price']) {
        http_response_code(401);

        $response = array(
            'status' => 'error',
            'message' => translate('There are insufficient funds in your account!')
        );
        echo json_encode($response);
        exit();
    } else {
        //покупатель
        $newbalance = $user['balance'] - $product['price'];
        $users->updateUserBalance($userId, $newbalance);
        //продавец
        $newbalance = $owner['balance'] + $product['price'];
        $users->updateUserBalance($owner['id'], $newbalance);

        $order = new Order();
        try {
            $order_id = $order->createOrder($userId, $store['id'], json_encode($product), "", json_encode($store), $_POST['address']);
            $chat = new Chat();
            if($order_id) {
                $id_chat = $chat->createChat($_SESSION['user_id'], $store['owner_id'], translate("Product ").$product['name']);
                $chat->sendSystemMessage($id_chat, translate("order_id:").$order_id);

                $response = array(
                    'status' => 'ok',
                    'chatId' => $id_chat
                );
                echo json_encode($response);
                exit();
            }
        }
        catch(Exception $e) {
            http_response_code(401);

            $response = array(
                'status' => 'error',
                'message' => translate('An error occurred ')
            );
            echo json_encode($response);
            exit();
        }
    }
    
    exit();
}

if($method == "rubToXMR") {
    require_once 'classes/Root.php';
    require_once 'classes/User.php';
    $root = new Root();
    $users = new User();

    $settings = $root->getSettings();
    $rub = $_POST['amountRub'];
    $xmr = $root->convertToXMR($rub);

    if($settings['activewallet'] > 3) {
        $xmr = $rub;
    }

    $monero_addr = $settings['wallet'.$settings['activewallet']];
    if($settings['activewallet'] > 3) {
        $settings['activewallet'] -= 3;
        $monero_addr = $settings['wallet'.$settings['activewallet']."_usdt"];
    }

 
    $id = $users->createTopup($_SESSION['user_id'], $rub, $xmr, $monero_addr);

    if($id) {
        $response = array(
            'status' => 'ok',
            'id' => $id
        );
        echo json_encode($response);
    } else {
        http_response_code(401);
        $response = array(
            'status' => 'error',
            'message' => translate('An error occurred')
        );
        echo json_encode($response);
    }

    exit();
}

if($method == "getMessages") {
    if(!$chatt->isUserInChat($_SESSION['user_id'], $_POST['chatId']) && $_POST['chatId'] != -1) {
        echo "error";
        exit();
    }

    $messages = $chatt->getChatMessages($_POST['chatId']);
    echo json_encode($messages);
    exit;
}

    }
    exit();
}