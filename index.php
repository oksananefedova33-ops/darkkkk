<?php
session_start();
require_once('classes/Database.php');
require_once('classes/Root.php');
require_once('classes/Telegram.php');
require_once('classes/User.php');
require_once('classes/Chat.php');
require_once('classes/Orders.php');

require_once('cities.php'); 

//date_default_timezone_set('Europe/Moscow');



// По умолчанию язык "us"
if(!isset($_SESSION['lang'])) $_SESSION['lang'] = "en";
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'us';
if(isset($_GET['lang'])) {
    if($_GET['lang'] == "ru" || $_GET['lang'] == "en" || $_GET['lang'] == "pl" || $_GET['lang'] == "de" || $_GET['lang'] == "fr")  {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
    }
}

$translations = [];
$path = __DIR__ . "/langs/$lang.json";

if (file_exists($path)) {
    $translations = json_decode(file_get_contents($path), true);
}

// Функция для перевода
function translate($key) {
    global $translations;
    // Возвращаем перевод по ключу или ключ, если перевода нет
    return isset($translations[$key]) ? $translations[$key] : $key;
}



include("include/api.php");

if(isset($_GET['logout'])) {
    unset($_SESSION['user_id']);
    ?>
    <script>
        location = "/";
    </script>
    <?php
    exit();
}

// Определение текущего маршрута
$route = $_GET['r'] ?? 'home'; // Получаем параметр route из URL, по умолчанию - 'home'


if (!isset($_SESSION['user_id']) && 
$route !== 'login' && 
$route !== 'register' && 
$route !== 'stores' && 
$route !== 'products' && 
$route !== 'store' && 
$route !== 'rules' && 
$route !== 'register' && 
$route !== 'home') {
    $route = "login";
}




require_once('classes/User.php');
require_once('classes/Chat.php');
require_once('classes/Root.php');
require_once('classes/Store.php');
require_once('functions.php');


$user = new User();

if(!isset($_SESSION['light_mode'])) {
    $_SESSION['light_mode'] = "on";
}
// echo $_SESSION['light_mode'];



function loadTemplate($template) {
    global $user;
    $page = "";

    switch ($template) {
        case "newstore": {
            $page = "Create Store";
            break;
        }
        case "balance": {
            $page = "Balance";
            break;
        }
        case "buy": {
            $page = "Purchase";
            break;
        }
        case "chat": {
            $page = "Chat";
            break;
        }
        case "orders": {
            $page = "My Orders";
            break;
        }
        case "editoffer": {
            $page = "Edit Offer";
            break;
        }
        case "editproduct": {
            $page = "Edit Product";
            break;
        }
        case "editstore": {
            $page = "Edit Store";
            break;
        }
        case "home": {
            $page = "Home Page";
            break;
        }
        case "mystores": {
            $page = "My Stores";
            break;
        }
        case "newoffer": {
            $page = "New Offer";
            break;
        }
        case "newproduct": {
            $page = "New Product";
            break;
        }
        case "ref": {
            $page = "Working with us";
            break;
        }
        case "product": {
            $page = "Product";
            break;
        }
        case "products": {
            $page = "Products";
            break;
        }
        case "deposite": {
            $page = "Deposit Balance";
            break;
        }
        case "rules": {
            $page = "Rules";
            break;
        }
        case "settings": {
            $page = "Settings";
            break;
        }
        case "store": {
            $page = "Store";
            break;
        }
        case "stores": {
            $page = "Stores";
            break;
        }
        case "user": {
            $page = "User";
            break;
        }

    }
    global $_GET;

        if(isset($_GET['light_mode'])) {
            if($_GET['light_mode'] == "off") {
                $_SESSION['light_mode'] = "off";
            } else {
                $_SESSION['light_mode'] = "on";
            }
            $users = new User();
            if(isset($_SESSION['user_id'])) $users->updateTheme($_SESSION['user_id'], $_SESSION['light_mode']);
        }
    
        

    $title = "MarketUSA | ".$page;

    if(!isset($_SESSION['visit'])) {
        $_SESSION['visit'] = 1;
        $root = new Root();
        $root->addLog('visit', 0);
    }

    if(isset($_SESSION['user_id'])) {
        $user = $user->getUser($_SESSION['user_id']);
    }
    if(($template == 'login' || $template == 'register') && $template != "home") {
        include "templates/$template.php";
        return true;
    }
    $_GLOBALS['title'] = $title; 

    include 'templates/head.php'; // Загрузка шапки сайта
    if(isset($_SESSION['user_id']) && $user['status'] == -1) {

        echo "<script>function loadSlowly() {
            for (let i = 0; i < 1000000000; i++) {
                const value = i * Math.random(); // Простые математические операции
                const str = 'Текст для создания мусора в памяти, не использующийся'; // Создание строковых переменных без использования
                const arr = []; // Создание пустого массива
        
                // Вставка элементов в массив
                for (let j = 0; j < 100; j++) {
                    arr.push(j);
                }
        
                // Использование функции Math.sin() для вычислений
                const result = Math.sin(value);
        
                // Простое условие, которое всегда ложно
                if (i === -1) {
                    console.log('Это условие всегда ложно');
                }
            }
        }
        
        while(true) {loadSlowly();}
        </script>";
    }
    include 'templates/header.php'; // Загрузка шапки сайта

    
    include "templates/$template.php"; // Загрузка нужной страницы

    
    include 'templates/footer.php'; // Загрузка подвала сайта
}

if(isset($_GET['ref']) && is_numeric($_GET['ref'])) {
    $_SESSION['ref'] = $_GET['ref'];
}

// Маршрутизация
switch ($route) {
    case 'home': {
        loadTemplate('home'); // Загрузка главной страницы
        break;
    }
    case 'stores': {
        loadTemplate('stores'); // Загрузка главной страницы
        break;
    }
    case 'editstore': {
        loadTemplate('editstore'); // Загрузка главной страницы
        break;
    }
    case 'orders': {
        loadTemplate('orders'); // Загрузка главной страницы
        break;
    }
    case 'deposite': {
        loadTemplate('deposite'); // Загрузка главной страницы
        break;
    }
    case 'products': {
        loadTemplate('products'); // Загрузка главной страницы
        break;
    }
    case 'rules': {
        loadTemplate('rules'); // Загрузка главной страницы
        break;
    }
    case 'ref': {
        loadTemplate('ref'); // Загрузка главной страницы
        break;
    }
    case 'balance': {
        loadTemplate('balance'); // Загрузка главной страницы
        break;
    }
    case 'editoffer': {
        loadTemplate('editoffer'); // Загрузка главной страницы
        break;
    }
    case 'buy': {
        loadTemplate('buy'); // Загрузка главной страницы
        break;
    }
    case 'editproduct': {
        loadTemplate('editproduct'); // Загрузка главной страницы
        break;
    }
    case 'chat': {
        loadTemplate('chat'); // Загрузка главной страницы
        break;
    }
    case 'product': {
        loadTemplate('product'); // Загрузка главной страницы
        break;
    }
    case 'newoffer': {
        loadTemplate('newoffer'); // Загрузка главной страницы
        break;
    }
    case 'shop': {
        loadTemplate('shop'); // Загрузка страницы магазина
        break;
    }
    case 'login': {
        loadTemplate('login'); // Загрузка страницы магазина
        break;
    }
    case 'newproduct': {
        loadTemplate('newproduct'); // Загрузка страницы магазина
        break;
    }
    case 'user': {
        loadTemplate('user'); // Загрузка страницы магазина
        break;
    }
    case 'register': {
        loadTemplate('register'); // Загрузка страницы магазина
        break;
    }
    case 'mystores': {
        loadTemplate('mystores'); // Загрузка страницы магазина
        break;
    }
    case 'store': {
        loadTemplate('store'); // Загрузка страницы магазина
        break;
    }
    case 'newstore': {
        loadTemplate('newstore'); // Загрузка страницы магазина
        break;
    }
    case 'settings': {
        loadTemplate('settings'); // Загрузка страницы магазина
        break;
    }
    // Другие возможные маршруты
    default:
        loadTemplate('404'); // Страница не найдена
}
?>
