<?php

$userData = $user;

?>

<style>
    
    h1 {
        font-size: 2em;
        margin: 0.67em 0;
    }
    img {
        border: 0;
    }
    figure {
        margin: 1em 40px;
    }
    @media print {
        * {
            text-shadow: none !important;
            color: #000 !important;
            background: transparent !important;
            box-shadow: none !important;
        }
        a,
        a:visited {
            text-decoration: underline;
        }
        a[href]:after {
            content: " (" attr(href) ")";
        }
        img {
            page-break-inside: avoid;
        }
        img {
            max-width: 100% !important;
        }
    }
    *,
    :after,
    :before {
        box-sizing: border-box;
    }

    
    a:focus {
        outline: thin dotted;
        outline: 5px auto -webkit-focus-ring-color;
        outline-offset: -2px;
    }
    figure {
        margin: 0;
    }
    img {
        vertical-align: middle;
    }
    h1 {
        font-family: inherit;
        font-weight: 500;
        line-height: 1.1;
        color: inherit;
    }
    h1 {
        margin-top: 20px;
        margin-bottom: 10px;
    }
    h1 {
        font-size: 36px;
    }
    .text-muted {
        color: #999;
    }
   
    .caret {
        display: inline-block;
        width: 0;
        height: 0;
        margin-left: 2px;
        vertical-align: middle;
        border-top: 4px solid;
        border-right: 4px solid transparent;
        border-left: 4px solid transparent;
    }
   
    .pull-right {
        float: right !important;
    }
    .far,
    .fas {
        -moz-osx-font-smoothing: grayscale;
        -webkit-font-smoothing: antialiased;
        display: inline-block;
        font-style: normal;
        font-variant: normal;
        text-rendering: auto;
        line-height: 1;
    }
    .fa-comment-dots:before {
        content: "\F4AD";
    }
    .fa-info-circle:before {
        content: "\F05A";
    }
    .fa-store:before {
        content: "\F54E";
    }
    .far {
        font-weight: 400;
    }
    .far,
    .fas {
        font-family: Font Awesome\5 Free;
    }
    .fas {
        font-weight: 900;
    }
    h1 {
        margin-top: 0;
    }
    .over {
        display: block;
        max-width: 100%;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }
    .i_crown:before {
        font-size: 16px;
    }
    .rating_star {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        width: 100px;
        height: 20px;
        line-height: 20px;
        font-size: 14px;
        overflow: hidden;
    }
    .rating_star * {
        cursor: default;
    }
    .rating_star_grey {
        color: #bfbfbf;
        position: absolute;
        width: 100%;
        top: 0;
    }
    .rating_star_yellow {
        color: #febf38;
        overflow: hidden;
        position: relative;
    }
    .rating_star > div {
        height: 20px;
        text-align: center;
    }
    .rating_star > div > i {
        line-height: inherit;
        position: absolute;
        width: 20px;
    }
    .rating_star > div > i:before {
        margin: -2px 0 0 !important;
    }
    .rating_star_yellow > i {
        z-index: 1;
    }
    .rating_star > div > i.rs_1 {
        left: 0;
    }
    .rating_star > div > i.rs_2 {
        left: 20px;
    }
    .rating_star > div > i.rs_3 {
        left: 40px;
    }
    .rating_star > div > i.rs_4 {
        left: 60px;
    }
    .rating_star > div > i.rs_5 {
        left: 80px;
    }
    :focus {
        outline: none !important;
    }
    ol, ul {
        
        /*all: revert;*/
    }
    .wrp {
        max-width: 1200px;
        padding-left: 30px;
        padding-right: 30px;
        margin: 0 auto;
        background-color: #2f3037;
    }
    @media only screen and (max-width: 1030px) {
        .wrp {
            padding-left: 20px;
            padding-right: 20px;
        }
    }
    .logo {
        display: block;
        max-width: 200px;
        max-height: 200px;
        margin: 0 auto;
        text-align: center;
    }
    .logo > img {
        max-width: 100%;
        vertical-align: top;
    }
    .header_shop {
        overflow: hidden;
    }
    .header_shop .wrp {
        padding-top: 30px;
    }
    .header_shop__top {
        padding-bottom: 20px;
        border-bottom: 1px solid #4d4f5a;
    }
    .header_shop__top .logo {
        float: left;
        width: 124px;
        height: 124px;
        border: 1px solid #e5e5e5;

        margin-right: 25px;
        position: relative;
        z-index: 1;
        border-radius: 50%;
        overflow: hidden;
    }
    .header_shop__top .rating_star {
        margin: -2px 10px 0 -2px;
    }
    .header_shop__top .rating_star_grey {
        color: #ccc;
    }
    .header_shop.bg .header_shop__top {
        padding: 30px 20px 20px;
        border-bottom-width: 0;
        position: relative;

        background-repeat: no-repeat;
        background-position: 100% 0;
        background-size: cover;
        color: #fff;
    }
    .header_shop.bg .header_shop__top:after {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        bottom: 0;
        width: 100%;
        background-image: linear-gradient(180deg, transparent, rgba(0, 0, 0, 0.3));
    }
  
    .header_shop.bg .header_shop__top .text-muted {
        color: #fff;
    }
    .header_shop.bg .header_shop__top .rating_star * {
        color: #febf38;
    }
    .header_shop.bg .header_shop__top .rating_star_grey {
        opacity: 0.5;
    }
    .header_shop__info {
        overflow: hidden;
        position: relative;
        z-index: 0;
    }
    .header_shop__info > .title {
        margin-top: 4px;
        font-size: 2em;
    }
    .header_shop__top ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .header_shop__top ul > li {
        display: inline-block;
        margin-right: 4%;
    }
    .header_shop__top ul > li:last-child {
        margin-left: 0;
    }
    .header_shop__top ul > li i:before {
        margin: -2px 10px 0 0;
    }
    .header_shop__top ul > li a:hover {
        color: #fff;
        text-decoration: none;
    }
    .header_shop__second {
        overflow: hidden;
        height: 60px;
        display: block;
    }
   
    
 
    
    .header_shop__second > a {
        float: left;
        color: inherit;
        display: inline-block;
        position: relative;
        padding: 19px 15px;
        text-decoration: none !important;
        line-height: 22px;
        height: 60px;
    }
    .header_shop__second > a.first {
        margin-left: -15px;
    }
    .header_shop__second > a:before,
    .header_shop__second > a i:before {
        margin: -2px 10px 0 0;
    }
    .header_shop__second > a.active {
        color: #fff;
    }
    .header_shop__second > a:after {
        content: "";
        position: absolute;
        left: 15px;
        right: 15px;
        bottom: 0;
        height: 0;
        background-color: transparent;
        transition: height 0.2s ease-out;
    }
    .header_shop__second > a.active:after {
        height: 3px;
        background-color: #fff;
    }

    @media only screen and (max-width: 992px) {
        .header_shop__top .logo {
            width: 60px;
            height: 60px;
            float: none;
            display: block;
            margin: 0 0 20px;
        }
        .header_shop__second {
            margin: 0 -20px;
            white-space: nowrap;
            overflow: hidden;
            -webkit-overflow-scrolling: touch;
        }
        .header_shop__second > a.first {
            margin-left: 5px;
        }
        .header_shop__second > a:last-child {
            margin-right: 5px;
        }
    }
    @media only screen and (max-width: 700px) {
        .header_shop__top ul {
            font-size: 0.9em;
        }
    }
    @media only screen and (max-width: 650px) {
        .header_shop__top ul > li {
            display: block;
            margin-top: 5px;
        }
    }
    @media only screen and (max-width: 400px) {
        .header_shop__top .rating_star {
            display: block;
        }
        .header_shop__top ul > li:first-child {
            margin-bottom: 20px;
        }
    }
    .header_shop__top .logo {
        background-color: #fff;
    }
    .page > * {
        flex: 0 0 auto;
    }
    .bg .header_shop__info {

    }
    [class*=" icon-_"]:before,
    [class^="icon-_"]:before {
        font-family: hydra !important;
        speak: none;
        font-style: normal;
        font-weight: 400;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        display: inline-block;
        text-decoration: none !important;
        text-align: center;
        vertical-align: middle;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    .icon-s_:before {
        content: "\F005";
    }
</style>
<div class="p-4">   

<div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>
<i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/?r=settings"><?=translate("My Profile")?></a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/?r=settings"><?=translate("Settings")?></a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>

</div>
<div class="mx-auto min-h-[calc(100vh-230px)] p-4 flex flex-wrap gap-2" style="align-content: baseline;">
    <!-- navigation -->

    

    <?
    include("profile_action.php");
    ?>

    <form name="formProfile" action="" method="post" enctype="multipart/form-data" class="w-full 2xl:w-[calc(100%-300px)]">

            <?php
                // Обработка отправки формы
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateSettings'])) {
                    $userId = $_SESSION['user_id']; // Предполагается, что у вас есть идентификатор пользователя в сессии
                    $avatarDir = $_SERVER['DOCUMENT_ROOT'].'/uploads/avatars/'; // Папка для сохранения аватаров

                    // Проверяем, был ли загружен файл
                    $users = new User();
                    if(isset($_POST['oldpass']) && strlen($_POST['oldpass']) ) {
                        if(strlen($_POST['newpass']) >= 6) {
                            if($_POST['newpass'] == $_POST['repeatpass']) {
                                if($users->updatePassword($user['username'], $_POST['oldpass'], $_POST['newpass'])) {
                                    alert("success", translate("Password successfully changed!"));
                                } else {
                                    alert("warning", translate("The password has not been changed."));
                                }
                            } else {
                                alert("error", translate("Passwords do not match!"));
                            }
                        } else {
                            alert("error", translate("The password length must be at least 6 characters."));
                        }
                    }
                   
                    if(isset($_POST['new_pin']) && strlen($_POST['new_pin']) ) {
                        if(strlen($_POST['new_pin']) == 6) {
                            if($_POST['new_pin'] == $_POST['repeat_pin']) {
                                if($users->updatePincode($userId, $_POST['curr_pin'], $_POST['new_pin'])) {
                                    alert("success", translate("Pincode successfully changed!"));
                                } else {
                                    alert("warning", translate("Pincode has not been changed."));
                                }
                            } else {
                                alert("error", translate("Pincodes do not match!"));
                            }
                        } else {
                            alert("error", translate("The PIN code must be 6 digits."));
                        }
                    }

                    if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                        $tmpFile = $_FILES['avatar']['tmp_name'];
                        $avatarName = $userId.'_avatar'.uniqid();
                        $avatarPath = $avatarDir . $avatarName;
                        
                        $fileExtension = strtolower(pathinfo(basename($_FILES['avatar']['name']), PATHINFO_EXTENSION));

                        $allowedExtensions = array("jpg", "jpeg", "png", "gif");
                        if (in_array($fileExtension, $allowedExtensions)) {
                            if (move_uploaded_file($tmpFile, $avatarPath.".".$fileExtension)) {
                                if ($users->updateUserAvatar($userId, $avatarName.".".$fileExtension)) {
                                    alert("success", translate("Avatar updated"));
                                } else {
                                    alert("error", translate("There was an error updating your avatar."));
                                }
                            } else {
                                alert("error", translate("An error occurred while updating avatar #2"));
                            }
                        } else {
                            alert("error", translate("Invalid file extension. Please upload files with extensions: jpg, jpeg, png, gif."));
                        }
                    } else {
                        // alert("error", translate("An error occurred while updating avatar #3"));
                    }
                }
            ?>
            <input type="hidden" name="updateSettings">


        <div class="flex flex-wrap gap-1 px-0.5 py-2 rounded-md w-full text-abacus">
            <div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md"><?php echo translate("Account settings")?></div>

           

            <style>
                @media (max-width: 1000px) {
                    #thm-pr:checked ~ #thm-pr-cont,
                    #srh-pr:checked ~ #srh-pr-cont,
                    #mul-pr:checked ~ #mul-pr-cont,
                    #pas-pr:checked ~ #pas-pr-cont,
                    #pin-pr:checked ~ #pin-pr-cont,
                    #sec-pr:checked ~ #sec-pr-cont,
                    #set-pr:checked ~ #set-pr-cont,
                    #vet-pr:checked ~ #vet-pr-cont,
                    #set-pr-cont:focus > #set-pr-l {
                        height: auto;
                        width: 100% !important;
                    }
                    #thm-pr:checked ~ #thm-pr-cont #thm-pr-l,
                    #srh-pr:checked ~ #srh-pr-cont #srh-pr-l,
                    #mul-pr:checked ~ #mul-pr-cont #mul-pr-l,
                    #pas-pr:checked ~ #pas-pr-cont #pas-pr-l,
                    #pin-pr:checked ~ #pin-pr-cont #pin-pr-l,
                    #set-pr:checked ~ #set-pr-cont #set-pr-l,
                    #vet-pr:checked ~ #vet-pr-cont #vet-pr-l {
                        display: grid !important;
                    }
                    #sec-pr:checked ~ #sec-pr-cont #sec-pr-l,
                    #set-pr-cont:focus > #set-pr-l {
                        display: flex !important;
                    }
                }
            </style>

            <input type="checkbox" name="settings" id="set-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="sec-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="mul-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="pas-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="pin-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="thm-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="srh-pr" class="hidden absolute" />
            <input type="checkbox" name="settings" id="vet-pr" class="hidden absolute" />

            <!-- profile informaion -->

<div class="w-full p-2 mb-2 border-solid border-0 border-b border-t border-abacus2 mt-5 font-bold text-base flex items-center gap-2 justify-center">
    <i class="gg-user"></i> <?php echo translate("PROFILE SETTINGS SECTION"); ?>
</div>

<div id="set-pr-cont" class="w-full xl15:w-[49%] 2xl:w-full group mx-auto border-solid border-[1px] border-border hover:border-abacus2 rounded-md px-2 py-1">
    <label for="set-pr" class="w-full py-1 my-1 border-solid rounded-md border border-abacus text-center mx-auto flex items-center justify-center group-hover:text-white group-hover:bg-abacus text-abacus gap-2">
        <i class="gg-bookmark"></i> <?php echo translate("Avatar"); ?>
    </label>

    <div id="set-pr-l" class="hidden 2xl:grid grid-cols-[100px,calc(100%-100px)] gap-y-2 items-center">
        <span class="font-bold"><?php echo translate("Change avatar:"); ?></span>
        <input id="avatar" name="avatar" type="file" class="rounded-md px-2 py-[4px] hover:border-abacus2 text-abacus" />
    </div>
</div>

            <!-- security settings -->

            

            <!-- password -->

<div id="pas-pr-cont" class="w-full xl15:w-[49%] 2xl:w-[calc(50%-4px)] group mx-auto border-solid border-[1px] border-border hover:border-abacus2 rounded-md px-2 py-1">
    <label for="pas-pr" class="w-full py-1 my-1 border-solid rounded-md border border-abacus text-center mx-auto flex items-center justify-center group-hover:text-white group-hover:bg-abacus text-abacus gap-2">
        <i class="gg-key mr-2"></i><?php echo translate("Password Information"); ?>
    </label>

    <div id="pas-pr-l" class="hidden 2xl:grid grid-cols-[100px,calc(100%-100px)] items-center gap-y-2">
        <span class="font-bold"><?php echo translate("Old Password"); ?></span>
        <input value="" type="password" name="oldpass" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" size="60" />

        <span class="font-bold"><?php echo translate("New Password"); ?></span>
        <input value="" type="password" name="newpass" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" size="60" />

        <span class="font-bold"><?php echo translate("Repeat password"); ?></span>
        <input value="" type="password" name="repeatpass" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" size="60" />
    </div>
</div>

<div id="pin-pr-cont" class="w-full xl15:w-[49%] 2xl:w-[calc(50%-4px)] group mx-auto border-solid border-[1px] border-border hover:border-abacus2 rounded-md px-2 py-1">
    <label for="pin-pr" class="ww-full py-1 my-1 border-solid rounded-md border border-abacus text-center mx-auto flex items-center justify-center group-hover:text-white group-hover:bg-abacus text-abacus gap-2">
        <i class="gg-dialpad mr-1"></i><?php echo translate("Six-digit PIN Information"); ?>
    </label>

    <div id="pin-pr-l" class="hidden 2xl:grid grid-cols-[100px,calc(100%-100px)] items-center gap-y-2">
        <span class="font-bold"><?php echo translate("Current PIN:"); ?></span>
        <input name="curr_pin" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-max" size="10" value="" maxlength="6" type="password" />

        <span class="font-bold"><?php echo translate("New PIN:"); ?></span>
        <input name="new_pin" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-max" size="10" value="" maxlength="6" type="password" />

        <span class="font-bold"><?php echo translate("Confirm:"); ?></span>
        <input name="repeat_pin" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-max" size="10" value="" maxlength="6" type="password" />
    </div>
</div>

<div class="w-full text-center mt-4 mb-2">
    <input name="update" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto" value="<?php echo translate("Save"); ?>" type="submit" />
</div>
        </div>
    </form>
</div>
















<style>
    .cardStore {
        cursor: pointer;
        transition-duration: 300ms;
    }

    .cardStore:hover {
        box-shadow: 0 0 9px #ffffff;
        transform: scale(1.01);
    }
</style>
