<?php
$storee = new Store();
$store = $storee->getStore($_GET['id']); 

if($store['owner_id'] != $_SESSION['user_id']) {
    ?>
    <?php echo translate('Error'); ?>
    <?php
    return 1;
}

?>
<style type="text/css">
    .mb-6 {
        margin-bottom: 20px;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.9.2/tinymce.min.js"  crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<section class="py-8 px-4">     
    <div style="padding-top: 10px;">
        
<div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md mb-10"><?php echo translate('Editing a store'); ?></div>
           

        <?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveStore'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $shortdescription = $_POST['shortdescription'];
    $status = 0; 
  
    $deals = $store['deals'];
    $vendor_level = $store['vendor_level'];
    $whereId = $store['id']; 

    $logo = isset($_FILES['logo']) ? $_FILES['logo'] : null;
    $category = $_POST['category'];

    if (empty($name) || empty($description) || empty($shortdescription) || strlen($shortdescription) > 200) {
        alert('warning', translate('An error has occurred. Please fill in all form fields.'));
    } else {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $maxFileSize = 10 * 1024 * 1024;

        if ($logo && $logo['error'] === UPLOAD_ERR_OK) {
            $fileExtension = pathinfo($logo['name'], PATHINFO_EXTENSION);
            $fileSize = $logo['size'];

            if (!in_array(strtolower($fileExtension), $allowedExtensions) || $fileSize > $maxFileSize) {
                alert('warning', translate('An error occurred. Invalid file type or size. Only files with JPG, JPEG, PNG, GIF extensions are allowed and must be under 10 MB.'));
                return;
            }
        } else {
            $logo = null;
        }

        // if ($header && $header['error'] === UPLOAD_ERR_OK) {
        //     $fileExtension2 = pathinfo($header['name'], PATHINFO_EXTENSION);
        //     $fileSize2 = $header['size'];

        //     if (!in_array(strtolower($fileExtension2), $allowedExtensions) || $fileSize2 > $maxFileSize) {
        //         alert('warning', translate('An error occurred. Invalid file type or size. Only files with JPG, JPEG, PNG, GIF extensions are allowed and must be under 10 MB.'));
        //         return;
        //     }
        // } else {
        //     $header = null;
        // }

        $root = new Root();
        $user = new User();

        $user = $user->getUser($_SESSION['user_id']);
        $create = $storee->saveStore($name, $status, $description, $shortdescription, $logo, $category, $_SESSION['user_id'], $deals, $vendor_level, $whereId); // Исправил вызов функции

        if ($create) {
            $settings = $root->getSettings();

            if ($settings['noty_create_store']) {
                $bot = new Telegram($settings['telegram_token']);
                $bot->sendMessage($settings['telegram_chat'], "#store_id_" . $whereId . "\n\nПользователь <b>" . $user['username'] . "</b> отправил магазин <i>" . $name . "</i> на модерацию");
            }
            alert('success', translate('The store has been submitted for moderation. In the meantime, you can open') . ' <a href="?r=mystores" style="text-decoration: underline;color: black;">' . translate('my stores') . '</a>');
        } else {
            alert('error', translate('An error occurred'));
        }
    }
}



            // if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveStore'])) {
            //     $name = $_POST['name'];
            //     $description = $_POST['description'];
            //     $shortdescription = $_POST['shortdescription'];
            //     $logo = $_FILES['logo'];
            //     $header = $_FILES['header'];

            //     if (empty($name) || empty($description) || empty($shortdescription) || strlen($shortdescription) > 200) {
            //         alert('warning', translate('An error has occurred. Please fill in all form fields.'));
            //     } else {
            //         $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            //         $fileExtension = pathinfo($logo['name'], PATHINFO_EXTENSION);
            //         $fileSize = $logo['size'];

            //         $fileExtension2 = pathinfo($header['name'], PATHINFO_EXTENSION);
            //         $fileSize2 = $header['size'];
            //         $maxFileSize = 10 * 1024 * 1024;

            //         if (!in_array(strtolower($fileExtension), $allowedExtensions) || !in_array(strtolower($fileExtension2), $allowedExtensions)) {
            //             alert('warning', translate('An error occurred. Invalid file type. Only files with JPG, JPEG, PNG, GIF extensions are allowed.'));
            //         } elseif ($fileSize > $maxFileSize || $fileSize2 > $maxFileSize) {
            //             alert('warning', translate('An error has occurred. The file size exceeds the maximum allowed (10 MB).'));
            //         } else {
            //             $store = new Store(); 
            //             $root = new Root();
            //             $user = new User();
                        
            //             $user = $user->getUser($_SESSION['user_id']);
            //             $create = $store->saveStore($name, $description, $shortdescription, $logo, $header, $_SESSION['user_id']);
            //            if($create) {
            //                 $settings = $root->getSettings();

            //                 if($settings['noty_create_store']) {
            //                     $bot = new Telegram($settings['telegram_token']);
            //                     $bot->sendMessage($settings['telegram_chat'], "#store_id_".$create."\n\nПользователь <b>".$user['username']."</b> отправил магазин <i>".$name."</i> на модерацию");
            //                 }
            //                 alert('success', translate('The store has been submitted for moderation. In the meantime, you can open') . ' <a href="?r=mystores" style="text-decoration: underline;color: black;">' . translate('my stores') . '</a>');
            //             } else {
            //                 alert('error', translate('An error occurred'));
            //             }

            //         }
            //     }
            // }
        ?>

        <form class="w-full" method="post" enctype="multipart/form-data">
    <input type="hidden" name="saveStore">

    <div class="flex flex-wrap gap-y-4 mb-6">
        <div class="w-full">
            <span class="font-bold">
                <?php echo translate('Store Name'); ?>
            </span>
            <input value="<?php echo $store['name']?>" name="name" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
        </div>
    </div>

    <div class="flex flex-wrap gap-y-4 mb-6">
        <div class="w-full">
            <span class="font-bold">
                <?php echo translate('Logo'); ?>
            </span><br>
            <img class="w-full h-48 object-cover mb-3" style="width: 110px;height: 100px;object-fit: cover" src="/uploads/logos/<?php echo $store['logo']?>" alt="">
            <input id="avatar" name="logo" type="file" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
        </div>
    </div>

<!--     <div class="flex flex-wrap gap-y-4 mb-6">
        <div class="w-full">
            <span class="font-bold">
                <?php echo translate('Store Header'); ?>
            </span>
            <img class="w-full h-48 object-cover mb-3" style="height: 100px;object-fit: cover;" src="/uploads/headers/<?php echo $store['header']?>" alt="">
            <input id="header" name="header" type="file" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
        </div>
    </div> -->

<div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Category'); ?></span>
                    
                    <select name="category" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
                    <option value=""> - <?php echo translate('Select Category'); ?> - </option>
                    <?php
                    $stores = new Store();
                        $categories = $stores->getCategories();

                        foreach($categories as $category) {
                            ?>
                            <option value='<?php echo $category['id']?>' <?=$store['category'] == $category['id'] ? "selected" : ""?>> - <?php echo $category['name'.($_SESSION['lang'] == "ru" ? "" : ("_".$_SESSION['lang']))]?></option>
                            <?php

                         
                        }
                    ?>
                </select>
                </div>
            </div>


    <div class="flex flex-wrap gap-y-4 mb-6">
        <div class="w-full">
            <span class="font-bold">
                <?php echo translate('Short Description (up to 100 characters)'); ?>
            </span>
            <textarea maxlength="100" name="shortdescription" id="shortdescription" rows="4" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full"><?php echo $store['shortdescription']?></textarea>
        </div>
    </div>

    <div class="flex flex-wrap gap-y-4 mb-6">
        <div class="w-full">
            <span class="font-bold">
                <?php echo translate('Detailed Description'); ?>
            </span>
            <textarea name="description" id="description" cols="30" rows="10" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full"><?php echo $store['description']?></textarea>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <button type="submit" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto">
            <?php echo translate('Save'); ?>
        </button>
    </div>



</form>

    </div>
</section>

<script>
    tinymce.init({
        selector: '#description',
        plugins: 'advlist autolink lists link image charmap print preview anchor',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image'
    });
</script>
