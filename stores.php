<?php
$storee = new Store();
$stores = $storee->getStores(); 
?>
<section class="container mx-auto">
    <div class="container mx-auto lg:flex">
  
        <!-- Левая колонка с категориями -->
        <div class="lg:mt-10 lg:w-1/5 xs:w-full bg-white p-3 rounded-lg shadow-lg">
            <h2 class="text-gray-900 text-lg font-bold mb-2"><?php echo translate('Filters'); ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="r" value="products">
                <div class="mt-4">
                    <div>
                        <div>
                            <input type="text" value="<?php if(isset($_POST['search'])) echo htmlspecialchars($_POST['search']); ?>" name="search" class="w-full mt-4 rounded border-color1 border bg-white text-gray-900 p-2 text-sm" placeholder="<?php echo translate('Search by name'); ?>">
                        </div>
                        <div>
                            <select name="city" class="w-full rounded border-color1 border bg-white text-gray-900 p-2 text-sm mt-4">
                                <option value=""><?php echo translate('Select a location'); ?></option>
                                <?php
                                    $id = 0;
                                    include($_SERVER['DOCUMENT_ROOT'].'/cities.php');
                                    foreach($cities as $city) {
                                        ?>
                                        <option <?php if(isset($_POST['city']) && $_POST['city'] == $id) echo "selected"; ?> value='<?php echo $id; ?>'><?php echo $city; ?></option>
                                        <?php
                                        $id++;
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <div>
                        <select name="category" class="w-full rounded border-color1 border bg-white text-gray-900 p-2 text-sm">
                            <option value=""><?php echo translate('Select category'); ?></option>
                            <?php
                                $categories = $storee->getCategories();
                                foreach($categories as $category) {
                                    if(!isset($category['name'])) continue;
                                    ?>
                                    <option <?php if(isset($_POST['category']) && $_POST['category'] == $category['id']) echo "selected"; ?> value='<?php echo $category['id']; ?>'> - <?php echo $category['name'.($_SESSION['lang'] == "ru" ? "" : ("_".$_SESSION['lang']))]; ?></option>
                                    <?php
                                    foreach($category['children'] as $sub) {
                                        ?>
                                        <option <?php if(isset($_POST['category']) && $_POST['category'] == $sub['id']) echo "selected"; ?> value='<?php echo $sub['id']; ?>'> -- <?php echo $sub['name']; ?></option>
                                        <?php
                                    }
                                }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="mt-10">
                    <button type="submit" class="w-full bg-primary-color text-white font-bold py-2 px-4 rounded text-sm">
                        <?php echo translate('Apply'); ?>
                    </button>
                </div>
            </form>
        </div>

        <div class="container mx-auto p-4 mt-10 bg-white lg:mt-10 lg:w-4/5 lg:ml-3 xs:w-full shadow-lg" style="border-radius: 10px; min-height: 100vh;">
            <h2 class="text-gray-900 text-lg font-bold mb-4"><?php echo translate('Shops'); ?></h2>
            <div class="flex flex-wrap -mx-2">
                <?php
                foreach ($stores as $store) {
                    if(isset($_POST['city']) && $_POST['city']) {
                        $cities = $storee->getCitiesFromStore($store['id']);
                        $continue = true;
                        foreach($cities as $city) {
                            if($city == $_POST['city']) {
                                $continue = false;
                            }
                        }

                        if($continue) {
                            continue;
                        }
                    }

                    if(isset($_POST['search']) && $_POST['search']) {
                        $continue = true;
                        
                        if(strstr($store['name'], $_POST['search'])) {
                            $continue = false;
                        }
                        if(strstr($store['shortdescription'], $_POST['search'])) {
                            $continue = false;
                        }
                        if($continue) {
                            continue;
                        }
                    }
                    if(isset($_POST['category']) && $_POST['category']) {
                        $categories = $storee->getCategoriesFromStore($store['id']);
                        $continue = true;

                        foreach($categories as $cat) {
                            if($cat == $_POST['category']) {
                                $continue = false;
                            }
                        }

                        if($continue) {
                            continue;
                        }
                    }
                    ?>
                    <div class="w-1/2 md:w-1/3 lg:w-1/4 px-2 mb-4">
                        <div onclick="location='?r=store&id=<?php echo $store['id']; ?>'" class="bg-white rounded-lg overflow-hidden shadow-md cardStore">
                            <img src="/uploads/logos/<?php echo $store['logo']; ?>" alt="<?php echo translate('Store'); ?>" class="w-full h-24 md:h-48 lg:h-48 object-cover">
                            <div class="p-4" style="padding-bottom: 0;">
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo $store['name']; ?></h3>
                                <p class="text-gray-900" style="-webkit-line-clamp: 2; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $store['shortdescription']; ?></p>
                            </div>
                            <div class="mx-auto text-center mt-2">
                                <div class="rating_star">
                                    <div style="width: <?php
                                    $rate = $storee->getAverageRate($store['id']);
                                    $percentage = ($rate / 5) * 100;
                                    echo $percentage;
                                    ?>%;" class="rating_star_yellow">
                                        <i class="rs_1 icon-s_"></i><i class="rs_2 icon-s_"></i><i class="rs_3 icon-s_"></i><i class="rs_4 icon-s_"></i><i class="rs_5 icon-s_"></i>
                                    </div>
                                    <div class="rating_star_grey">
                                        <i class="rs_1 icon-s_"></i><i class="rs_2 icon-s_"></i><i class="rs_3 icon-s_"></i><i class="rs_4 icon-s_"></i><i class="rs_5 icon-s_"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <?php
                } 
                if(!$stores) {
                    alert("warning", translate("Empty"));
                }
                ?>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="/static/fonts/fontawesome.css" />
<style>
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
     #ratingStars > i {
                            cursor: pointer;
                        }

                        .icon-s_.active {
                            color: #ffb600;
                            text-shadow: 0 0 1px #ffb600;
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


    .rating_star {
        margin: -2px 10px 0 -2px;
    }
    .rating_star_grey {
        color: #ccc;
    }
    .rating_star * {
        color: #febf38;
    }
    .rating_star_grey {
        opacity: 0.5;
    }
</style>


<style>
    .cardStore {
        cursor: pointer;
        transition-duration: 300ms;
            height: 100%;
            padding: 7px;
    }

    .cardStore:hover {
        box-shadow: 0 0 9px #9d9d9d;
        transform: scale(1.01);
    }
</style>

<style>
    /* Пример стилей для темной темы Select2 */
.select2-container--dark .select2-selection--single {
  background-color: #2d3748;
  color: #fff;
  border-color: #4a5568;
  padding: 0.375rem 1.25rem; /* Измените отступы по вашему выбору */
  border-radius: 0.375rem; /* Измените радиус скругления границ */
}

.select2-container--dark .select2-selection__arrow {
  border-color: #fff;
}

.select2-container--dark .select2-selection__rendered {
  color: #fff;
}

.select2-container--dark .select2-results__option {
  color: #fff;
  background-color: #2d3748;
  padding: 0.5rem; /* Измените отступы по вашему выбору */
}

.select2-container--dark .select2-results__option--highlighted {
  background-color: #4a5568;
}

/* Стили для выпадающего списка */
.select2-container--dark .select2-dropdown {
  background-color: #2d3748;
  border-color: #4a5568;
}

.select2-container--dark .select2-results {
  max-height: 200px; /* Измените максимальную высоту по вашему выбору */
  overflow-y: auto;
}

.select2-container--dark .select2-search--dropdown .select2-search__field {
  background-color: #4a5568;
  color: #fff;
  border: 1px solid #4a5568;
}
/* Стили для множественного выбора */
.select2-container--dark .select2-selection--multiple {
  background-color: #2d3748;
  color: #fff;
  border-color: #4a5568;
  padding: 0.375rem 1.25rem; /* Измените отступы по вашему выбору */
  border-radius: 0.375rem; /* Измените радиус скругления границ */
}

.select2-container--dark .select2-selection__choice {
  background-color: #4a5568;
  border-color: #4a5568;
  color: #fff;
  padding: 0.25rem 0.5rem; /* Измените отступы по вашему выбору */
  margin: 0.25rem; /* Измените отступы по вашему выбору */
}

.select2-container--dark .select2-selection__choice__remove {
  color: #fff;
}

/* Стили для выпадающего списка */
.select2-container--dark .select2-dropdown {
  background-color: #2d3748;
  border-color: #374151;
}

.select2-container--dark .select2-results {
  max-height: 200px; /* Измените максимальную высоту по вашему выбору */
  overflow-y: auto;
}

.select2-container--dark .select2-search--dropdown .select2-search__field {
  background-color: #374151;
  color: #fff;
  border: 1px solid #374151;
}

.select2-search__field {

background: transparent;
    color: white;
    border-color: unset;
    border-image: unset;
    border-style: none;
    border-width: 0px;
    outline: none;
}

</style>
<script>
    // $('#city').select2({
    //     theme: "dark"    
    // });
</script>