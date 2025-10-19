<?
global $cities;
?>


<form method=GET action="/" class="w-full flex flex-col gap-2 mb-2 mt-2">
    <input type="hidden" name="r" value="products">
  
    <input type="checkbox" name="qck" id="qck" class="absolute peer hidden">
    <div id="qck-s" class="infobox hover:!border-abacus2 !w-full my-0 mx-auto h-[fit-content]">

        <label for="qck" class="infoboxheader infoboxheaderstats">
            <h1 class="infobox flex items-center justify-start 2xl:justify-center !text-abacus !bg-white 2xl:!bg-abacus 2xl:!text-white !rounded-md !border-none py-2">
                <i class="gg-search mr-3"></i><?php echo translate('Quick Search'); ?>
            </h1>
        </label>

        <div id="qck-cont" class="px-0.5 py-1 !text-abacus hidden 2xl:flex flex-col">

            <input type="checkbox" name="adv" id="adv" class="absolute peer hidden">

            <h3 class="std"><?php echo translate('Search by name'); ?>:</h3>
            <input class="std" value="<?php if(isset($_GET['name'])) echo $_GET['name']?>" name="name" size="30" placeholder="<?php echo translate('What are you looking for?'); ?>" type="text" style="border-radius: 6px; height: 25px;">

            <h3 class="peer-checked:flex anim anim-fadeIn std"><?php echo translate('Location'); ?>:</h3>
            <select name="city" class="peer-checked:flex anim anim-fadeIn std">
                <option value=""><?php echo translate('Select location'); ?></option>
                <?php
                $id = 0;
                foreach($cities as $city) {
                    ?>
                    <option value="<?php echo $id?>" <?php if(isset($_GET['city']) && $_GET['city'] == $id) echo "selected"?>><?php echo $city?></option>
                    <?php
                    $id++;
                }
                ?>
            </select>

            <h3 class="peer-checked:flex anim anim-fadeIn std"><?php echo translate('Category'); ?>:</h3>
            <select name="category" class="peer-checked:flex anim anim-fadeIn std">
                <option value=""><?php echo translate('Select category'); ?></option>
                <?php
                $categories = $stores->getCategories();
                foreach($categories as $category) {
                    if(!isset($category['name'])) continue;
                    ?>
                    <option value="<?php echo $category['id']?>" <?php if($_GET['category'] == $category['id']) echo "selected"?>><?php echo $category['name'.($_SESSION['lang'] == "ru" ? "" : ("_".$_SESSION['lang']))]?></option>
                    <?php
                    if(isset($category['children'])) {
                        foreach($category['children'] as $sub) {
                            ?>
                            <option value="<?php echo $sub['id']?>" <?php if($_GET['category'] == $sub['id']) echo "selected"?>> - <?php echo $sub['name']?></option>
                            <?php
                        }
                    }
                }
                ?>
            </select>

            <h3 class="inline-block peer-checked:flex anim anim-fadeIn std"><?php echo translate('Price range'); ?>:</h3>
            <span class="inline-block peer-checked:flex anim anim-fadeIn std w-full gap-2 justify-evenly flex">

                <div class="flex items-center inline-block w-1/2">
                    <?php echo translate('from'); ?>&nbsp;<input value="<?php if(isset($_GET['min'])) echo $_GET['min']?>" name="min" size="6" class="std w-4/10 text-right" value="0.00" type="text">&nbsp;USD
                </div>

                <div class="flex items-center inline-block w-1/2">
                    <?php echo translate('to'); ?>&nbsp;<input value="<?php if(isset($_GET['max'])) echo $_GET['max']?>" name="max" size="9" class="std w-1/2" value="99999.99" type="text">&nbsp;USD
                </div>

            </span>

            <div class="mx-auto flex gap-2 items-center" style="margin-top: 10px;">
                <input id="search-btn" class="bg-abacus2 hover:bg-abacus px-2 py-0.5 block text-white text-sm font-bold w-max rounded border-none" value="<?php echo translate('Search'); ?>" type="submit">
            </div>

        </div>
    </div>
</form>
