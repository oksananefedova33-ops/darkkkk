<?php
$stores = new Store();
$units[1] = translate("g");   // grams
$units[2] = translate("mg");  // milligrams
$units[3] = translate("ml");  // milliliters
$units[4] = translate("pcs"); // pieces




include($_SERVER['DOCUMENT_ROOT'].'/cities.php'); 
?>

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

<link rel="stylesheet" href="/static/fonts/fontawesome.css" />









<div class="contentcont bg-white border-solid border-[1px] border-border rounded-md w-full">

<div class="px-[16px] py-[15px]">
<div class="flex items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] py-1">
            <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
                <i class="gg-home"></i>
            </a>

            <i class="gg-chevron-right text-abacus opacity-30"></i>

            <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/"><?=translate("Home")?></a>

            <i class="gg-chevron-right text-abacus opacity-30"></i>
            <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/?r=products"><?=translate("Products")?></a>

        </div>

</div>
<div class="content mx-auto px-[16px] py-[15px] flex flex-wrap gap-2">

    <div class="w-full 2xl:w-[270px] flex flex-col items-center justify-start mx-2" >

        <!-- search -->
        <?php
        if(isset($_SESSION['user_id'])) {
            include("profile_action.php");
        }

        include("quicksearch.php");
        ?>
        <!-- search quick -->
    </div>

    <div class="w-full 2xl:w-[calc(100%-300px)] 6xl:w-[2600px] 7xl:w-[calc(100%-300px)] mx-auto flex flex-col gap-2">

        <div class="bg-white border-solid border-[1px] border-border rounded-md px-[5px] py-3 m-0 w-full flex flex-wrap justify-around">
        <?php
        $items = $stores->getAllProductsFilters(
            (!empty($_GET['city']) ? $_GET['city'] : null),
            (!empty($_GET['name']) ? $_GET['name'] : null),
            (!empty($_GET['min']) ? $_GET['min'] : null),
            (!empty($_GET['max']) ? $_GET['max'] : null)); 

        foreach($items as $p) {
            ?>
            <div class="border-solid border-[1px] mx-[3px] mb-[3px] rounded-md p-[6px] group !flex flex-wrap justify-between flex-1 text-sm min-w-lg w-11/12 2xl:w-1/3 6xl:min-w-[15%] !border-border !bg-white hover:!bg-hover hover:!border-abacus2">

              <div class="w-full border-solid border-gray-200 border-[1px] rounded-md px-2 mb-1 py-1 flex items-center flex-wrap">
                <a class="text-xs font-bold" href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>"><?=$p['name']?></a>
              </div>

              <div class="w-full grid grid-cols-[8.8em,auto]">
                <div class="p-1 w-[8.8em] h-[8.55em] my-1 bg-back border-solid border-[1px] border-border text-center inline-block rounded-md">
                  <a style="font-size: 14px;" href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>">
                    <img class="group-hover:scale-110 w-[7.8em] h-[7.8em] inline-block mx-auto my-0 rounded-md" src="<?

                    if(!file_exists("/uploads/products/".$p['avatar'])) {
                        echo "/uploads/logos/".$p['store_avatar'];
                    } else {
                        echo "/uploads/products/".$p['avatar'];
                    }

                    ?>">
                  </a>
                </div>
                <div class="px-2 py-1 flex flex-col gap-1">

                  <span class="text-black text-left !text-xs font-bold">
                    <?=translate("Category")?>:<a class="ml-1  font-normal" href="#"><?=$p['category_name']?></a>
                  </span>

                  <div class="text-black font-bold text-xs pb-1 border-solid border-0 border-b-[1px] border-abacus flex flex-wrap">
                    <?=translate("Sold by")?>:<a class="ml-1  font-normal" href="/?r=store&id=<?=$p['store_id']?>"><?=$p['store_name']?></a>
                  </div>

                  <div class="grid grid-cols-2 w-full text-xs text-abacus divide-solid divide-x divide-y-0 divide-abacus">
                    <div class="text-center">
                      <div class="text-black"><?=translate("Feedback")?></div>
                      <div class="text-white <?= getRatingClass($p['average_rating_percentage']) ?> w-max mx-auto rounded-md px-1">
                        <?= round($p['average_rating_percentage'], 2) ?> %
                      </div>
                    </div>
                    <div class="text-center">
                      <div class="text-black"><?=translate("Vendor Lvl")?></div>
                      <span class="px-2 py-0.5 rounded bg-lvl<?=$p['vendor_level']?> text-white"><?=$p['vendor_level']?></span>
                    </div>
                  </div>

                  <div class="grid grid-cols-2 items-center w-full border-solid border-0 border-t-[1px] border-abacus text-xs text-abacus divide-solid divide-x divide-y-0 pt-1 divide-abacus">
                    <span class="text-sm text-black font-bold  w-full text-center pt-2">USD <?=round($p['price'], 2)?></span>
                    <div class="text-center flex flex-col items-center justify-center">
                      <div class="text-black"><?=translate("Ships From")?>:</div>
                      <span class="px-0.5 py-0.5 max-w-[fit-content] mx-1 flex items-center group-hover:bg-abacus rounded bg-abacus2 text-white text-[9px] leading-none break-normal font-bold"><?=$cities[$p['city']]?></span>
                    </div>
                  </div>
                </div>
                <a href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>" class="col-span-2 flex items-center justify-center gap-2 hover:gap-0.5 bg-abacus2 hover:bg-abacus text-white text-center rounded text-sm px-4 py-0.5 leading-none"><?=translate("View Product")?> <i class="gg-arrow-right ml-2"></i></a>
              </div>

            </div> <?php } ?>

        </div>
    </div>
</div>
</div>










  

  
  

<script>
function scrollCarousel(carouselClass, direction) {
  const carousel = document.querySelector(carouselClass);
  const carouselItemWidth = carousel.querySelector('.carousel-item').offsetWidth;
  const scrollAmount = carouselItemWidth * direction;
  carousel.scrollTo({
    left: carousel.scrollLeft + scrollAmount,
    behavior: 'smooth'
  });
}



</script>


  <style>
    @media(max-width: 1280px) {
        .hidden1280 {
            display:none
        }
    }
    .carousel {
  width: calc(100% - 70px); /* Учитываем ширину двух кнопок для выравнивания */
}

.carousel button {
  position: absolute;
}

.carousel button:first-child {
  left: 0;
}

.carousel button:last-child {
  right: 0;
}

    .carousel-item {
  flex: 0 0 50%; /* Устанавливает ширину элементов на 50% */
}

    .cardStore {
      cursor: pointer;
      transition-duration: 300ms;
    }
    
    .cardStore:hover {
      box-shadow: 0 0 9px #000;
      transform: scale(1.01);
    }
    
    table tbody tr {
      transition: 300ms;
      border-radius: 3px;
      overflow: hidden;
    }
    
    table tbody tr:hover {
      cursor: pointer;
      background-color: #181d2773;
    }
    
    .imgactive > img {
      transition: 300ms;
      cursor: pointer;
      border-style: solid;
      border-color: #c3c3c3;
      border-width: 2px;
    }
  </style>

