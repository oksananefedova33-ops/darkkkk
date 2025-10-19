<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php
    $root = new Root();
    $settings = $root->getSettings();

    if(!isset($_GET['r'])) {
        if(!empty($settings['title'])) {
            echo "<title>".$settings['title']."</title>";
        } else {
            echo "<title>".$_GLOBALS['title']."</title>";
        }
        if(!empty($settings['description'])) {
            echo ' <meta name="description" content="'.$settings['description'].'">';
        } 
        if(!empty($settings['keywords'])) {
            echo ' <meta name="keywords" content="'.$settings['keywords'].'">';
        } 
    } else if($_GET['r'] == 'store'){
        $store = new Store();
        $store = $store->getStore($_GET['id']);
        $storeSettings['description'] = $store['description_page'];
        $storeSettings['keywords'] = $store['keywords'];
        $storeSettings['title'] = $store['title'];

        if(!empty($storeSettings['title'])) {
            echo "<title>".$storeSettings['title']."</title>";
        } else {
            echo "<title>".$_GLOBALS['title']."</title>";
        }
        if(!empty($storeSettings['keywords'])) {
            echo ' <meta name="keywords" content="'.$storeSettings['keywords'].'">';
        }
        if(!empty($storeSettings['description'])) {
            echo ' <meta name="description" content="'.$storeSettings['description'].'">';
        }


    } else {
        echo "<title>".$_GLOBALS['title']."</title>";
    }

    ?>
   
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/newstatic/media.css?v=v" rel="stylesheet">
    <link href="/newstatic/styles.css" rel="stylesheet">
    <script src="/static/scripts/jquery.js"></script>
    <link href="/static/styles/noty.css" rel="stylesheet">
    <script src="/static/scripts/noty.js"></script>

    <link href="/static/styles/select2.min.css" rel="stylesheet" />
    <script src="/static/scripts/select2.min.js"></script>
    <style>

.bg-gray-200 {
    background-color: #374151 !important;
}
.border-gray-200 {
    border-color: #4b5563;
}
.text-gray-700 {
    color: white;
}
section a.text-gray-700 {
    color: #2e4357 !important;
    transition: 300ms
}
section a.text-gray-700:hover {
    color: #2e4357 !important;
    text-decoration: underline;
}

    </style>

    <script type="text/javascript">
        var lang = "<?=$_SESSION['lang']?>";
    </script>
</head>

<body class="mx-auto my-0 overflow-y-scroll overflow-x-hidden">
    <input type="checkbox" class="absolute hidden" id="theme" <?=($_SESSION['light_mode'] == "off" ? "checked" : "")?>> <!-- checked dark theme -->
<div class="bg-back body">