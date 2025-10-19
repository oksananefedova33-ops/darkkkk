<?php
$root = new Root();
$rates = $root->getXMRRates();
?>

<style>

    .newlogo {
  background-image: url('/dark.png');

}

/* когда где‑то есть отмеченный чекбокс #theme */
html:has(#theme:checked) .newlogo {
  background-image: url('/light.png');
}
</style>


<style>
    .avatar {
    width: 48px;
    height: 48px;
    display: inline-block;
    border-radius: 50%;
    position: relative;
}
.cover {
    background-position: 50% 50%;
    background-repeat: no-repeat;
    background-size: cover;
}

    /* Добавьте стили для мобильного меню */
    .mobile-menu {
        position: absolute;
        top: 228px;
        right: 0;
        left: 0;
        background-color: #333;
        z-index: 10;
    }

    .mobile-menu a {
        color: #fff;
        text-decoration: none;
    }

    .mobile-menu a:hover {
        background-color: #444;
    }
    .mobile-menu {
    /* Ваши текущие стили */
    
    transition: transform 0.3s ease;
    transform: translateY(-100%);
}

.mobile-menu.hidden {
    transform: translateY(-200%);
}
/* Стили для кнопки бургера */
.burger-button {
    background-color: transparent;
    border: none;
    cursor: pointer;
}

.burger-button svg {
    fill: none;
    stroke: #fff;
    stroke-width: 2;
}

/* Стили для мобильного меню */
.mobile-menu {
    background-color: #333;
}

.mobile-menu a {
    display: block;
    color: #fff;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.mobile-menu a:hover {
    background-color: #444;
}

nav > a {
    display: flex; align-items: center; text-decoration: none;
}
nav > div {
    display: flex; align-items: center; text-decoration: none;
}
nav > a > .avatar:hover {
    opacity: 0.8;
    transition: 300ms;
}

.dropdown-content {
    width: 200px;
    position: absolute; 
    display: none;  
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); 
    z-index: 1;
    background-color: #2d3748;
    border-radius: 10px;
    top:40px;
    right: 15px
}

ul.dropdown-content > li > a {
    display: block; 
    padding: 8px 16px; 
    text-decoration: none; 
    color: white;
    cursor: pointer;
    
}
.hlink:hover {
    background-color:#202020
}
nav a {
    font-weight: 500 !important;
}
.bg-color2 a {
    font-weight: 600 !important;
    font-size: 16px
}
/* .dropdown:hover .dropdown-content {
    display: block !important;
}

.dropdown-content:hover {
    display: block !important;
} */

.dropdown-content li {
    list-style-type: none;
}

.dropdown:hover > a > i  {
    transform: rotate(180deg);
}
.dropdown > a > i  {
    transition: 300ms;
}
ul.dropdown-content li a  {
    font-size: 14px;
    color: white;
}
ul.dropdown-content > li:hover {
    background: rgb(29, 36, 40);
    text-decoration: none;

}
@media(max-width: 1122px) {
    .rates {
        display:none
    }
}
.messagesCount {
    padding-left: 7px;
    padding-right: 7px;
    padding-top: 1px;
    padding-bottom: 1px;
    background: #444343;
    border-radius: 4px;
}
</style>


<style type="text/css">
    .logostyle {
        width: 120px;
        display:inline-block;
        filter: drop-shadow(0 0 10px rgba(153, 153, 153, 0.8));
    }

    @media(max-width: 650px) {     
        .logostyle {
            width: 90px;
            display:inline-block;
        }
    }
</style>


<div class="min-h-full w-[98%] 2xl:max-w-5xl mx-auto ">






<header class="bg-abacus 2xl:bg-back rounded-b-md w-full z-10 flex flex-col-reverse 2xl:flex-col sticky 2xl:static top-0 mb-2">

 <div class="h-[65px] my-0.5 hidden 2xl:block">

        <div class="h-[95%]  mx-auto w-full flex justify-between ">

              <div class="float-left text-left w-[485px] mt-6 ml-3">
                <a class="flex" href="/">
                                            <div style="max-width:295px;width:100%; height: 51px;" class="bg-center bg-contain bg-no-repeat picture-logo newlogo" style=""></div>
                                    </a>

            </div>

<?
if(isset($_SESSION['user_id'])) {
?>

<div class="float-left h-[95px] relative">
    <div class="h-16 px-3 py-1 rounded-md border-solid border-[1.5px] border-transparent flex justify-center items-center">
        <div class="" style="width:55px;">
            <a class="std" href="/?r=user&id=<?=$user['id']?>" target="_blank">
                <div style="width: 47px; height: 47px; border-radius:50%;background-image: url(/uploads/avatars/<?=$user['avatar']?>);" class="picture picture-user"></div>
            </a>
        </div>

        <div class="h-full flex flex-col items-start justify-center font-bold" style="width:220px;">
            <span><?php echo translate('Logged in as'); ?> <a class="hover:text-abacus2" href="/?r=user&id=<?=$user['id']?>"><?=(strlen($user['username']) > 7 ? mb_substr($user['username'], 0, 7)."..." : $user['username'])?></a>&nbsp; <a class="bg-abacus hover:bg-abacus2 text-white px-2 py-0.5 rounded" href="/?logout"><?php echo translate('Logout'); ?></a></span>
            <span><?php echo translate('Balance'); ?>: <a class="hover:text-abacus2" href="/?r=balance"><?=round($user['balance'], 2)?> USD</a></span>
        </div>
    </div>
</div>

            <?}?>
        </div>

    </div>



<input id="nav" type="checkbox" name="nav" class="absolute hidden">


    <!-- CURRENCIES PRICES -->
    
   <div style="padding: 8px;width: 300px;text-align: center;justify-content: space-around;" class="hidden overflow-hidden text-white text-xs z-20 2xl:flex bg-abacus px-1.5 py-3 2xl:py-0 2xl:rounded-b-none 2xl:rounded-t-md rounded-b-md rounded-t-none text-right w-auto self-end">
        <?php echo $rates; ?>
    </div>

    <!-- NAVIGATION MENU -->


 <div id="nav-menu" class="w-full hidden 2xl:flex flex-col 2xl:flex-row items-center justify-between bg-abacus rounded-b-md rounded-tl-md">

        
        
        <div class="flex flex-col gap-1 2xl:gap-0 w-full h-14 2xl:w-auto 2xl:flex-row items-start 2xl:items-center">

        <div class="flex 2xl:hidden w-full items-center justify-evenly mb-2.5">
                <a href="" class="h-[22px] w-[198px]">
                    <div class="bg-no-repeat bg-left logo-mobile bg-contain h-[22px] newlogo" style="   "></div>
                </a>
                <label for="nav" class="border-solid border-[1px] hover:rotate-90 text-white rounded-full scale-110"><i class="gg-close"></i></label>
            </div>

             <span class="block 2xl:hidden w-full h-[1px] bg-white">&nbsp;</span>

             <!-- user panel - mobile bar -->
<?
if(isset($_SESSION['user_id'])) {
?>
            <div class="w-full flex 2xl:hidden flex-col gap-1 items-center px-1 py-1.5 text-white bg-abacus">


<!-- USER PHOTO TRUST LEVEL AND USERNAME notifications too -->
                <div class="grid grid-cols-[65px,auto] space-y-2 items-center w-full h-full">


<a href="/?r=user&id=<?=$user['id']?>" class="h-[60px] w-[60px] border-solid border-white bg-white overflow-hidden rounded-full">
                                                <div class="picture picture-user h-full w-full" style="background-image: url(/uploads/avatars/<?=$user['avatar']?>);"></div>
                                            </a>

                    <div class="flex flex-col items-start px-1 w-auto overflow-x-hidden">
                        <a class="text-base text-white font-bold underline" href="/?r=user&id=<?=$user['id']?>"><?=$user['username']?></a>
                                                 <div class="flex items-center text-sm"><font _mstmutation="1">Trust Level:</font><span class="bg-lvl<?=$user['trust_level']?> text-abacus font-bold rounded px-1 py-0.5 mx-1"><?=$user['trust_level']?></span></div>
                                            </div>
                    

                </div>


 <!-- BALANCE -->

                <div class="w-full bg-white text-abacus rounded-md flex flex-col items-center">
                    <a href="/?r=balance" class="text-sm font-bold flex items-center gap-2">
                        <div class="scale-[90%]"><i class="gg-credit-card"></i></div>
                        <font _mstmutation="1"><?=translate("Balance")?> <?=round($user['balance'],2)?> USD</font> 
                    </a>

                   <span class="w-full h-[1px] bg-abacus"></span>

                    

                </div>

            </div>
<?}?>
            



            <span class="block 2xl:hidden w-full h-[1px] bg-white">&nbsp;</span>

<div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">
                <a onclick="$('#cats_list').toggle()" class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex" href="#">

                 <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-home justify-self-center"></i><font _mstmutation="1"> <?=translate("Categories")?></font></div>
             </a>
                 <div id="cats_list" class="hidden 2xl:group-hover:block z-10 bg-[#5f6266] rounded-b-md absolute min-w-[220px] w-[unset]">
                    <?php
                    $stores = new Store();
                    $categories = $stores->getCategories();
                    foreach($categories as $category) {
                        if(!isset($category['name'])) continue;
                        ?>
                        <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=products&category=<?=$category['id']?>"><?php 
                            if($_SESSION['lang'] == "ru") echo $category['name'];
                            else {
                                echo strlen($category["name_".$_SESSION['lang'].""]) ? $category["name_".$_SESSION['lang'].""] : $category['name'];
                            }
                         ?></a>
                        <?
                    }
                    ?>
                    
                </div>
            </div>

 <?

include("langs.php");
            ?>
<?
if(isset($_SESSION['user_id'])) {
?>

                <div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">
                    <a class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex" href="/?r=orders">
                    <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-tag justify-self-center"></i><font _mstmutation="1"> <?php echo translate('My Purchases'); ?></font></div> </a>

                
                </div>
                    
            <div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">        
                <a class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex" href="/?r=chat">
               <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-inbox justify-self-center"></i><font _mstmutation="1"> <?php echo translate('Messages'); ?> (<?php
                global $user;
    $messages = json_decode($user['messages'], true);
    $mess = 0;
    foreach ($messages as $message) {
        $mess += $message;
    }
    echo $mess;
    ?>)</font></div></a>
                
            </div>




                 <div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">
                <a onclick="$('#profile_list').toggle()" class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex" href="#">

                 <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-profile justify-self-center"></i><font _mstmutation="1"><?php echo translate('My Profile'); ?></font></div>
             </a>
                 <div id="profile_list" class="hidden 2xl:group-hover:block z-10 bg-[#5f6266] rounded-b-md absolute min-w-[220px] w-[unset]">
                   <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=balance"><?php echo translate('Balance'); ?></a> 

                   <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=settings"><?php echo translate('Settings'); ?></a>
                    
                    <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=orders"><?php echo translate('My orders'); ?></a>
                <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=mystores"><?php echo translate('My Stores'); ?></a>




                    <a class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?r=ref"><?php echo translate('Working with us'); ?></a>
                


                </div>
            </div>


<span class="block 2xl:hidden w-full h-[1px] bg-white">&nbsp;</span>

            <div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">
                <a onclick="openModalChatAdmin()"  class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex" href="#">
                    <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-support justify-self-center"></i><font _mstmutation="1"><?php echo translate('Help'); ?></font></div></a>

                <div class="hidden 2xl:group-hover:block z-10 bg-[#5f6266] rounded-b-md absolute min-w-[220px] w-[unset]">
                    <a onclick="openModalChatAdmin()" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="#"><?php echo translate('Contact Administration'); ?></a>
                </div>
            </div>


                        <a class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex w-full 2xl:w-auto" href="/?r=newstore">
                <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-user justify-self-center"></i><font _mstmutation="1"><?php echo translate('Open Store'); ?></font></div>
            </a>


             <a class="text-abacus text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase   hover:bg-abacus2 h-full flex 2xl:hidden bg-white hover:text-white w-full 2xl:w-auto" href="/?logout"><div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-log-off justify-self-center"></i><font _mstmutation="1"><?php echo translate('Logout'); ?></font></div></a>
<?} else {
?>
 <a class="text-white text-[13px] font-bold leading-[14px] px-[10px] py-[9px] uppercase 2xl:px-[14px] 2xl:py-[18px] hover:bg-abacus2 hover:rounded-l-md h-full flex w-full 2xl:w-auto" href="/?r=login">
                <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-log-in justify-self-center"></i><?php echo translate('Login in'); ?></div>
            </a>


              <a class="text-white text-[13px] font-bold leading-[14px] px-[10px] py-[9px] uppercase 2xl:px-[14px] 2xl:py-[18px] hover:bg-abacus2 h-full flex w-full 2xl:w-auto" href="/?r=register">
                <div class="grid grid-cols-[30px,auto] gap-1 items-center"><i class="gg-user-add justify-self-center"></i><?php echo translate('Register'); ?></div>
            </a>


           


<?
}?>



        </div>

<div class="flex items-center gap-1 relative mobile-hide">

            <!-- theme switch and pop to save var -->
            
            <label for="theme" class="themelb rounded-full hover:bg-white text-white hover:text-abacus p-2">
                <i class="gg-moon"></i>
                <i class="gg-sun !hidden"></i>
            </label>

                            <style>
                    #theme ~ * #pop-theme {
                    display: none !important;
                    }
                    #theme:checked ~ * #pop-theme {
                    display: flex !important;
                    }
                </style>

                <!-- <form id="pop-theme" class="anim anim-fadeIn absolute p-2 right-[50px] border-solid border-abacus2 flex-col items-center w-32 rounded-md bg-white text-abacus top-1/2 -translate-y-1/2 z-50">
                    <b class="text-xs">Keep change?</b>
                    <div class="flex gap-2 justify-center">
                                                    <a href="/?light_mode=<?=($_SESSION['light_mode'] == "off" ? "on" : "off")?>" class="bg-abacus text-white border-0 px-2 rounded py-1 text-xs">Yes</a>
                                                
                        <label class="bg-abacus text-white border-0 px-2 rounded py-1 text-xs" for="theme">No</label>
                    </div>

                </form> -->
            

            
                            
            



        </div>
        
    </div>

    
   <!-- LOGO & TOGGLE MOBILE -->
    <div class="flex flex-row-reverse items-center justify-between px-4 2xl:hidden">
        <a href="/" class="flex items-center">
            <div class="bg-center object-scale-down bg-contain bg-no-repeat logo-mobile-nav newlogo" style="width:226px; height: 51px;"></div>    
        </a>  

        <label for="nav" class="text-white h-[30px] border-solid border-transparent hover-border-white hover:bg-white hover:text-abacus flex items-center justify-center rounded">
            <i class="gg-menu"></i><font _mstmutation="1">&nbsp;Menu
        </font></label>
    </div>

</header>


<!-- <nav class="bg-color2 py-4 px-3 lg:px-0 mb-2">
  <div class="container mx-auto flex justify-between items-center">

    <div class="inline items-center">
      <a href="/" class="text-white text-lg font-bold mr-8 inline">
        <img src="/static/9fS2K9j0fsOzLO54K4IfzHt5Vy92rlahgfRpxBsq-preview-no-bg.png" class="logostyle" alt="">
      </a>

      <a href="/?r=products" class="text-white hover:text-gray-300 transition duration-300 hidden md:inline"><?php echo translate('Products'); ?></a>
      <a href="/?r=stores" class="ml-5 text-white hover:text-gray-300 transition duration-300 hidden md:inline"><?php echo translate('Stores'); ?></a>
      <a href="/?r=rules" class="ml-5 text-white hover:text-gray-300 transition duration-300 hidden md:inline"><?php echo translate('Rules'); ?></a>
    </div>

    <div class="relative hidden md:block">
      <span class="text-white px-2 py-2 border border-transparent rounded-md hlink transition duration-300 hidden:inline rates"> 
        <span class="text-white text-sm"><?php echo $rates; ?></span>
      </span>

      <?php if (isset($_SESSION['user_id'])) { ?>

      <a href="/?r=balance" class="text-white px-2 py-2 border border-transparent rounded-md hlink transition duration-300">
        <?php echo translate('Deposit'); ?>
      </a>
      <a href="/?r=chat" class="text-white px-2 py-2 border border-transparent rounded-md hlink transition duration-300">
        <?php echo translate('Messages'); ?>
        <?php
        $messages = json_decode($user['messages'], true);
        $mess = 0;
        foreach ($messages as $message) {
          $mess += $message;
        }
        if ($mess) {
          echo "<span class='messagesCount'>" . $mess . "</span>";
        }
        ?>
      </a>

      <div class="dropdown inline-block relative ml-2">
        <a href="#" class="flex items-center text-white focus:outline-none">
          <span class="mr-2"><?php echo $user['username']; ?></span>
          <i class="icon-caret-down mr-2"></i>
          <span class="cover avatar" style="background-image: url('/uploads/avatars/<?php echo $user['avatar']; ?>'); width: 30px; height: 30px;"></span>
        </a>
        <ul class="dropdown-content absolute hidden text-white py-2 rounded-md" style="transition:200ms;opacity:0;top:30px;border: 1px solid rgb(29, 36, 40); box-shadow: 0 5px 26px 0 rgb(0 0 0 / 32%); background: rgb(38, 46, 52); z-index: 9898989889898;">
          <li>
            <a href="/?r=balance" class="text-white px-4 py-2 mr-2 border border-transparent rounded-md transition duration-300">
              <i class="icon-usd mr-1 mt-1"></i> 
              <span><?php echo translate('Deposit') . ': ' . $user['balance'] . ' USD'; ?></span>
            </a>
          </li>

          <?php if ($user['garant'] == 0) { ?>
            <li>
              <a href="#" class="text-white garantEnable px-4 py-2 mr-2 border border-transparent rounded-md transition duration-300">
                <i class="icon-shield mr-1 mt-2"></i> <?php echo translate('Deal in escrow'); ?>
              </a>
            </li>
          <?php } ?>

          <li><a href="?r=orders" class=""><i class="icon-shopping-cart mr-1 mt-2"></i> <?php echo translate('My Purchases'); ?></a></li>
          <li><a href="?r=user&id=<?php echo $user['id']; ?>" class=""><i class="icon-user mr-1 mt-2"></i> <?php echo translate('My Profile'); ?></a></li>
          <li><a href="?r=mystores" class=""><i class="icon-shopping-bag mr-1 mt-2"></i> <?php echo translate('My Stores'); ?></a></li>
          <li><a href="?r=newstore" class=""><i class="icon-plus-square mr-1 mt-2"></i> <?php echo translate('Open Store'); ?></a></li>
          <li><a href="?r=settings" class=""><i class="icon-cog mr-1 mt-2"></i> <?php echo translate('Settings'); ?></a></li>
          <li><a href="#" onclick="openModalChatAdmin()"><i class="icon-comments mr-1 mt-2"></i> <?php echo translate('Help'); ?></a></li>
          <li><a href="/?logout" class=""><i class="icon-sign-out mr-1 mt-2"></i> <?php echo translate('Logout'); ?></a></li>
        </ul>
      </div>

      <?php } else { ?>
        <a href="/?r=login" class="text-white px-4 py-2 border border-transparent rounded-md hlink transition duration-300"><?php echo translate('Login'); ?></a>
        <a href="/?r=register" class="text-white px-4 py-2 border border-transparent rounded-md hlink transition duration-300"><?php echo translate('Register'); ?></a>
      <?php } ?>
    </div>
  </div>

  <div class="md:hidden w-full pt-5" id="mobile-menu" style="display: none;">
    <ul class="text-white w-full">
      <?php if (isset($_SESSION['user_id'])) { ?>
        <li><a href="/?r=chat" class="block py-2 px-4 hlink"><?php echo translate('Messages'); ?></a></li>
        <?php if ($user['garant'] == 0) { ?>
          <li><a href="#" class="block py-2 px-4 hlink garantEnable"><?php echo translate('Deal in escrow'); ?></a></li>
        <?php } ?>
        <li><a href="/?r=balance" class="block py-2 px-4 hlink"><?php echo translate('Deposit') . ' ' . $user['balance'] . ' USD'; ?></a></li>
        <li><a href="?r=settings" class="block py-2 px-4 hlink"><?php echo translate('Settings'); ?></a></li>
        <li><a href="?r=orders" class="block py-2 px-4 hlink"><?php echo translate('My Purchases'); ?></a></li>
        <li><a href="?r=mystores" class="block py-2 px-4 hlink"><?php echo translate('My Stores'); ?></a></li>
        <li><a href="/?r=products" class="block py-2 px-4 hlink"><?php echo translate('Products'); ?></a></li>
        <li><a href="/?r=stores" class="block py-2 px-4 hlink"><?php echo translate('Stores'); ?></a></li>
        <li><a href="/?r=newstore" class="block py-2 px-4 hlink"><?php echo translate('Open Store'); ?></a></li>
        <li><a href="/?r=rules" class="block py-2 px-4 hlink"><?php echo translate('Rules'); ?></a></li>
        <li><a href="/?logout" class="block py-2 px-4 hlink"><?php echo translate('Logout'); ?></a></li>
      <?php } else { ?>
        <li><a href="/?r=login" class="block py-2 px-4 hlink"><?php echo translate('Login'); ?></a></li>
        <li><a href="/?r=register" class="block py-2 px-4 hlink"><?php echo translate('Register'); ?></a></li>
      <?php } ?>
    </ul>
  </div>
</nav> -->

<link rel="stylesheet" href="/static/fonts/fontawesome.css">

<script>
  // JavaScript для отображения/скрытия выпадающего меню на мобильных устройствах
  const mobileMenuButton = document.getElementById('mobile-menu-button');
  const mobileMenu = document.getElementById('mobile-menu');

  mobileMenuButton.addEventListener('click', () => {
    mobileMenu.style.display = mobileMenu.style.display === 'none' ? 'block' : 'none';
  });

  // Скрытие мобильного меню при клике вне его области
  document.addEventListener('click', function(event) {
    const isClickInsideMobileMenu = mobileMenu.contains(event.target);
    const isClickInsideMainMenuButton = mobileMenuButton.contains(event.target);
    if (!isClickInsideMobileMenu && !isClickInsideMainMenuButton) {
      mobileMenu.style.display = 'none';
    }
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const dropdown = document.querySelector(".dropdown");
    const dropdownContent = document.querySelector(".dropdown-content");

    let isDropdownHovered = false;
    let isDropdownContentHovered = false;

    dropdown.addEventListener("mouseenter", function() {
      isDropdownHovered = true;
      dropdownContent.style.display = "block";
      setTimeout(function() {
        dropdownContent.style.opacity = "1";
        dropdownContent.style.top = "40px";
      }, 10);
    });

    dropdown.addEventListener("mouseleave", function() {
      isDropdownHovered = false;
      setTimeout(hideDropdownContent, 200);
    });

    dropdownContent.addEventListener("mouseenter", function() {
      isDropdownContentHovered = true;
    });

    dropdownContent.addEventListener("mouseleave", function() {
      isDropdownContentHovered = false;
      setTimeout(hideDropdownContent, 200);
    });

    function hideDropdownContent() {
      if (!isDropdownHovered && !isDropdownContentHovered) {
        dropdownContent.style.opacity = "0";
        dropdownContent.style.top = "30px";
        setTimeout(function() {
          dropdownContent.style.display = "none";
        }, 200);
      }
    }
  });
</script>

<section class="container mx-auto pt-1 px-1 bg-color1">
  <div class="container mx-auto pt-4 text-center">
    <?php
    $page = "home";
    if (isset($_GET['r'])) {
      $page = $_GET['r'];
    }
    $banners = $root->getAllBanners(); 
    foreach ($banners as $banner) {
      if ($banner['page'] == $page) {
        ?>
        <a target="blank" class="inline-block" href="<?php echo $banner['url']; ?>">
          <img style="max-width: 190px; display: inline-block;padding:5px" src="/uploads/banners/<?php echo $banner['file']; ?>" class="w-full pt-2">
        </a>
      <?php
      }
    }
    ?>
  </div>
</section>

<?php

if (isset($_POST['subjectChatAdmin'])) {
  $chat = new Chat();
  $id_chat = $chat->createChat($_SESSION['user_id'], 0, $_POST['subjectChatAdmin'], 0, 1);
  $chat->sendMessage($id_chat, $_SESSION['user_id'], $_POST['messageChatAdmin']);
  ?>
  <script>
    location = "/?r=chat&id=<?php echo $id_chat; ?>";
  </script>
  <?php
  exit();
}

?>

<div class="custom-modal-overlay hidden" id="myModalChatAdmin">
    <div class="custom-modal-container">
        <div class="custom-modal-header">
            <h3 class="custom-modal-title"><?=translate('Contact Administration')?></h3>
        </div>
        <form method="post">
            <div class="custom-modal-body">
                <div class="custom-form-group">
                    <label for="subjectChatAdmin" class="custom-form-label text-abacus"><?=translate('Subject')?></label>
                    <input id="subjectChatAdmin" name="subjectChatAdmin" type="text" class="custom-input" placeholder="<?=translate('Enter subject')?>">
                </div>
                <div class="custom-form-group">
                    <label for="messageChatAdmin" class="custom-form-label text-abacus"><?=translate('Message')?></label>
                    <textarea id="messageChatAdmin" name="messageChatAdmin" rows="3" class="custom-textarea" placeholder="<?=translate('Enter message')?>"></textarea>
                </div>
            </div>
            <div class="custom-modal-footer">
                <button type="submit" class="custom-button-submit bg-primary-color text-white"><?=translate('Send')?></button>
                <button type="button" class="custom-button-cancel" onclick="closeModalChatAdmin()"><?=translate('Cancel')?></button>
            </div>
        </form>
    </div>
</div>


<script>
function openModalChatAdmin() {
    const modal = document.getElementById('myModalChatAdmin');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);
}

function closeModalChatAdmin() {
    const modal = document.getElementById('myModalChatAdmin');
    modal.classList.remove('show');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}


</script>

<script>
    function toggleMenu(event) {
        event.preventDefault();
        const menu = event.currentTarget.nextElementSibling;
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const isClickInside = event.target.closest('.inline-block');
        if (!isClickInside) {
            document.querySelectorAll('.menu').forEach(menu => menu.classList.add('hidden'));
        }
    });
</script>

<div class="bg-white relative border-solid border-[1px] border-border rounded-md w-full"> 