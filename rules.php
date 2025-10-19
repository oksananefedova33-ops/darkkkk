<?php
$root = new Root();
$settings = $root->getSettings();

?>

<section class="container mx-auto py-8 px-4 bg-color2">     
    <div class="container mx-auto mt-4 p-4" style="min-height: 100vh;">
        <h1 class="text-2xl font-bold mb-4"><?php echo translate('Rules / escrow'); ?></h1>

        <iframe srcdoc='
<!DOCTYPE html>
<html>
<head>
    <style>
        /* Стили, которые хотите применить внутри iframe */
        body {
            font-family: Arial, sans-serif;
            color: black;
            margin:unset;
            padding:unset
        }
    </style>
</head>
<body>
<?php echo $settings['rules']?>
</body>
</html>
'; frameborder="0" width="100%" height="300"></iframe>
      
    </div>
</section>

<style> 
    @media(min-width: 650px) {
        .rules {
        /* line-height: 40px */
    }
    }
</style>
