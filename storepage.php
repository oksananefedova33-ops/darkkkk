
<style type="text/css">
    .btn-primary {
    background-color: #007bff; /* Основной цвет фона кнопки */
    color: #ffffff; /* Цвет текста */
    font-weight: bold;
    padding: 0.5rem 1rem; /* Отступы кнопки */
    border-radius: 0.375rem; /* Скругление углов */
    display: inline-flex;
    align-items: center;
    text-decoration: none; /* Убирает подчеркивание */
    transition: background-color 0.3s ease; /* Плавный переход фона */
}

.btn-primary:hover {
    background-color: #0056b3; /* Цвет фона при наведении */
}

</style>
<div class="p-2 w-full rounded-md 2xl:gap-3 border-solid border border-border hover:border-abacus2 group">

  <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1"><?=$store['name']?> - <?=translate("Description")?></h1>

  <div class="mt-10 px-5 lg:px-10 mt-10">
    <?
    echo htmlspecialchars_decode($store['description']);
    ?>
  </div>

</div>
<div class="p-2 w-full rounded-md 2xl:gap-3 border-solid border border-border hover:border-abacus2 group">

  <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1"><?=$store['name']?> - <?=translate("PRODUCTS")?></h1>

  <div class="flex flex-wrap -mx-2 mt-10 px-5 lg:px-10 mt-10">
    <?php
    $items = $stores->getProducts($_GET['id'], isset($_SESSION['user_id']) && $store['owner_id'] == $_SESSION['user_id']);

      include($_SERVER['DOCUMENT_ROOT'].'/cities.php'); 
      if($items) { 
        foreach($items as $p) { 
          $citiesList = [];
          $cities_product = $stores->getCities($item['store_id'], $item['id']);
          $min_product = $stores->getMinProduct($item['id']);
    ?>
    <!-- Карточка товара -->
    <div class="border-solid border-[1px] mx-[3px] mb-[3px] rounded-md p-[6px] group !flex flex-wrap justify-between flex-1 text-sm min-w-lg 2xl:w-1/3 6xl:min-w-[15%] !border-border !bg-white hover:!bg-hover hover:!border-abacus2" style="max-width: 300px;">

      <div class="w-full border-solid border-gray-200 border-[1px] rounded-md px-2 mb-1 py-1 flex items-center flex-wrap">
        <a class="text-xs font-bold" href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>"><?=$p['name']?></a>
      </div>

      <div class="w-full grid grid-cols-[8.8em,auto]">
        <div class="p-1 w-[8.8em] h-[8.55em] my-1 bg-back border-solid border-[1px] border-border text-center inline-block rounded-md">
          <a style="font-size: 14px;" href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>">
            <img style="object-fit: cover;" class="group-hover:scale-110 w-[7.8em] h-[7.8em] inline-block mx-auto my-0 rounded-md" src="<?php
              if(file_exists($_SERVER['DOCUMENT_ROOT']."/uploads/products/".$p['avatar'])) {
                echo "/uploads/products/".$p['avatar'];
              } else {
                echo "/uploads/logos/".$p['store_avatar'];
              }
            ?>">
          </a>
        </div>
        <div class="px-2 py-1 flex flex-col gap-1">

          <span class="text-black text-left !text-xs font-bold">
            <?=translate("Category")?>:<a class="ml-1  font-normal" href="#"><?=$p['category_name']?></a>
          </span>

          <div class="text-black font-bold text-xs pb-1 border-solid border-0 border-b-[1px] border-abacus flex flex-wrap">
            <?=translate("Sold")?>:<a class="ml-1  font-normal" href="/?r=store&id=<?=$p['store_id']?>"><?=$p['sold']?> <?
                    $units[1] = "g";   // grams
                    $units[2] = "mg";  // milligrams
                    $units[3] = "ml";  // milliliters
                    $units[4] = "pcs"; // pieces
                    echo translate($units[$p['unit']]);

                ?></a>  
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
            <span class="text-sm text-black font-bold  w-full text-center pt-2"><?=translate("USD")?> <?=round($p['price'], 2)?></span>
            <div class="text-center flex flex-col items-center justify-center">
              <div class="text-black"><?=translate("Ships From")?>:</div>
              <span class="px-0.5 py-0.5 max-w-[fit-content] mx-1 flex items-center group-hover:bg-abacus rounded bg-abacus2 text-white text-[9px] leading-none break-normal font-bold"><?=$cities[$p['city']]?></span>
            </div>
          </div>

        </div>
        <a href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>" class="col-span-2 flex items-center justify-center gap-2 hover:gap-0.5 bg-abacus2 hover:bg-abacus text-white text-center rounded text-sm px-4 py-0.5 leading-none"><?=translate("View Product")?> <i class="gg-arrow-right ml-2"></i></a>
      </div>

    </div>
    <?php
        }
      } else {
        alert("warning", translate("There are no products"));
      }
    ?>
  </div>

</div>
  