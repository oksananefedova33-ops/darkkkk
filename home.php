<?php
$stores = new Store();
$users = new User();
global $cities;
function timeAgo($dateTime) {
    $time = strtotime($dateTime);
    $month_name = array(
        1 => translate('January'),
        2 => translate('February'),
        3 => translate('March'),
        4 => translate('April'),
        5 => translate('May'),
        6 => translate('June'),
        7 => translate('July'),
        8 => translate('August'),
        9 => translate('September'),
        10 => translate('October'),
        11 => translate('November'),
        12 => translate('December')
    );

    $month = $month_name[date('n', $time)];
    $day = date('j', $time);
    $year = date('Y', $time);
    $hour = date('G', $time);
    $min = date('i', $time);
    $date = $day . ' ' . $month . ' ' . $year . ' ' . $hour . ':' . $min; // Удалил "г. в"
    $dif = time() - $time;

    if ($dif < 60) {
        return $dif . " " . translate('seconds ago');
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate('minutes ago');
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate('hours ago');
    } else {
        return $date; // Откат к конкретной дате, если больше 1 дня
    }
}
?>


<div class="mx-auto min-h-full p-4 flex flex-wrap gap-2">


<div class="flex items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] py-1">
            <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
                <i class="gg-home"></i>
            </a>

            <i class="gg-chevron-right text-abacus opacity-30"></i>

            <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/"><?=translate("Home")?></a>

            <i class="gg-chevron-right text-abacus opacity-30"></i>

        </div>




<div class="w-full 2xl:w-[270px] flex flex-col items-center justify-start mx-2">
            

           <!-- user -->
<?
if(isset($_SESSION['user_id'])) {
?>
<div class="bg-white border-solid border-border border-[1px] rounded-md p-2 hover:!border-abacus2 w-full flex flex-wrap mb-2 ">

  <div class="w-[85px] flex" style="width: 85px !important;">

    <a class="m-auto" href="/?r=user&id=<?=$user['id']?>" target="_blank">
      <div class="picture picture-user w-[80px] !h-[80px] rounded-md" style="background-image: url(/uploads/avatars/<?=$user['avatar']?>);"></div>
    </a>

  </div>

  <div class="w-[calc(100%-85px)] p-1 flex flex-col items-center">

    <div class="text-xs text-left w-full text-abacus py-1">
    <a class="bstd w-full text-sm font-bold text-abacus rounded py-0.5" href="/?r=user&id=<?=$user['id']?>">
        <?=$user['username']?>
        <!-- <i class="px-0.5 rounded" style="background-color:#fff; font-size: 12px; color: green;">100%</i> -->
    </a>

    <div class="font-bold">
        <?=translate("Trust Level:")?><span class="ml-2 rounded bg-lvl<?=$user['trust_level']?> px-2 py-[1px] text-white">1</span>
    </div>
    <div class="font-bold">
        <?=translate("Balance:")?><span class="ml-2 rounded px-2 py-[1px] text-gray-900"><?=round($user['balance'], 2)?> USD</span>
    </div>
</div>


    

  </div>

  <div class="grid grid-cols-2 items-center justify-center gap-0.5 w-full pt-1.5">



    <a href="/?r=orders" class="h-8 text abacus hover:bg-abacus hover:text-white border-solid border border-abacus2  font-bold rounded py-2 px-1 w-full text-center flex items-center justify-center gap-3">
      <div class="scale-[90%]"><i class="gg-profile"></i></div><?=translate("My Purchases")?>
    </a>

    <a href="/logout" class="h-8 text abacus hover:bg-abacus hover:text-white border-solid border border-abacus2 font-bold rounded py-2 px-1 w-full text-center flex items-center justify-center gap-3">
      <div class="scale-[90%]"><i class="gg-log-out"></i></div><?=translate("Logout")?>
    </a>

  </div>


</div>

<?}?>

<?
include("quicksearch.php");
?>
    <div class="bg-white border-solid border-border border-[1px] rounded-md p-2 hover:!border-abacus2 w-full flex flex-wrap mb-2 ">

<label for="lastreviews" class="infoboxheader infoboxheaderstats" style="width: 100%;">
            <h1 class="infobox flex items-center justify-start 2xl:justify-center !text-abacus !bg-white 2xl:!bg-abacus 2xl:!text-white !rounded-md !border-none py-2">
                <?php echo translate('Latest reviews'); ?>
            </h1>
        </label>

        <ul class=" p-2" style="max-height: 370px;    padding-top: 0px;width: 100%;
    overflow-y: auto;">


            <?php
            $lastreviews = $stores->getLastReviews();
            foreach ($lastreviews as $review) {
                if($review['answerId']) continue;
                $user = $users->getUser($review['user_id']);
                $store = $stores->getStore($review['store_id']);
            ?>
            <li class="border-t border-gray-300 pt-2 border-solid border-0 border-t-[1px] border-abacus" style="border-color:rgb(227, 227, 227);font-size:14px">
                <div class="flex items-center justify-between mt-1">
                    <div sty>
                    <div class="text-xs inline text-gray-500"><?php echo timeAgo($review['date'])?></div> <a href="/?r=user&id=<?php echo $review['user_id']?>" class="text-gray-600 font-bold"><?php echo $user['username']?></a> 
                    </div>
                    <div style="text-align: right;">
                        <a href="/?r=store&id=<?php echo $store['id']?><?php if($review['product_id']) { ?>&product=<?php echo $review['product_id']; } ?>" class="text-gray-500 underline font-bold"><?php echo $store['name']?></a>
                    </div>
                </div>
                <p class="text-abacus font-bold"><?php echo $review['text']?></p>

            </li>
            <?php }?>
        </ul></div>   
       
<div class="bg-white border-solid border-border border-[1px] rounded-md p-2 hover:!border-abacus2 w-full flex flex-wrap mb-2 ">

<label for="newstores" class="infoboxheader infoboxheaderstats" style="width: 100%;">
            <h1 class="infobox flex items-center justify-start 2xl:justify-center !text-abacus !bg-white 2xl:!bg-abacus 2xl:!text-white !rounded-md !border-none py-2">
                <?php echo translate('New stores'); ?>
            </h1>
        </label>

        <ul class="space-y-3 p-2" style="max-height: 370px;padding-top: 0px;width: 100%;
    overflow-y: auto;">
            <?php
            $laststores = $stores->getLastStores();
            foreach ($laststores as $store) {
                $user = $users->getUser($store['owner_id']);
            ?>
            <li class="border-t border-gray-300 pt-1" style="border-color: rgb(227, 227, 227)">
                
                <div class="flex items-center justify-between">
                    <div>
                        <a href="/?r=store&id=<?php echo $store['id']?>" class="text-abacus font-bold"><?php echo $store['name']?></a>
                    </div>
                    <div>
                        <a href="/?r=user&id=<?php echo $store['owner_id']?>" class="text-gray-500 underline font-bold"><?php echo $user['username']?></a>
                    </div>
                </div>
            </li>
            <?php } ?>
        </ul></div>





        </div>





        <div class="w-full 2xl:w-[calc(100%-300px)] 6xl:w-[2600px] 7xl:w-[calc(100%-300px)] mx-auto flex flex-col gap-2">

        

            
                <!-- STARTS DREAD NOTIFICATION -->

                
                       

            

                        
            

            
            <!-- FEATURED LISTINGS -->

            <div class="bg-white border-solid border-[1px] border-border rounded-md px-[5px] py-3 m-0 w-full flex flex-wrap justify-around">

    <div class="min-w-full mb-[5px] font-bold">
        <span class="text-[13px] font-bold m-0 uppercase leading-9 flex items-center text-gray-600 rounded-md border-solid border border-border px-3">
            <i class="text-xl mr-2">★</i><?php echo translate("Featured Listings"); ?>
        </span>
    </div>

    <?php
    $items = $stores->getAllProductsLimit(); 

    foreach($items as $p) {
    ?>
    <div class="border-solid border-[1px] mx-[3px] mb-[3px] rounded-md p-[6px] group !flex flex-wrap justify-between flex-1 text-sm min-w-lg w-11/12 2xl:w-1/3 6xl:min-w-[15%] !border-border !bg-white hover:!bg-hover hover:!border-abacus2">

        <div class="w-full border-solid border-gray-200 border-[1px] rounded-md px-2 mb-1 py-1 flex items-center flex-wrap">
            <a class="text-xs font-bold" href="/?r=store&id=<?=$p['store_id']?>"><?=$p['name']?></a>
        </div>

        <div class="w-full grid grid-cols-[8.8em,auto]">
            <div class="p-1 w-[8.8em] h-[8.55em] my-1 bg-back border-solid border-[1px] border-border text-center inline-block rounded-md">
                <a style="font-size: 14px;" href="/?r=store&id=<?=$p['store_id']?>">
                    <img class="group-hover:scale-110 w-[7.8em] h-[7.8em] inline-block mx-auto my-0 rounded-md" style="object-fit: cover;" src="<?

                    // if(!file_exists("/uploads/products/".$p['avatar'])) {
                    //     echo "/uploads/logos/".$p['store_avatar'];
                    // } else {
                    //     echo "/uploads/products/".$p['avatar'];
                    // }
                    echo "/uploads/products/".$p['avatar'];
                    ?>">
                </a>
            </div>
            <div class="px-2 py-1 flex flex-col gap-1">

                <span class="text-black text-left !text-xs font-bold">
                    <?php echo translate("Category"); ?>:<a class="ml-1 font-normal" href="#"><?=$p['category_name']?></a>
                </span>

                <div class="text-black font-bold text-xs pb-1 border-solid border-0 border-b-[1px] border-abacus flex flex-wrap">
                    <?php echo translate("Sold"); ?>:<a class="ml-1 font-normal" href="/?r=store&id=<?=$p['store_id']?>"><?=$p['sold']?></a>
                </div>

                <div class="grid grid-cols-2 w-full text-xs text-abacus divide-solid divide-x divide-y-0 divide-abacus">
                    <div class="text-center">
                        <div class="text-black"><?php echo translate("Feedback"); ?></div>
                        <div class="text-white <?= getRatingClass($p['average_rating_percentage']) ?> w-max mx-auto rounded-md px-1">
                            <?= round($p['average_rating_percentage'], 2) ?> %
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-black"><?php echo translate("Vendor Lvl"); ?></div>
                        <span class="px-2 py-0.5 rounded bg-lvl<?=$p['vendor_level']?> text-white"><?=$p['vendor_level']?></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 items-center w-full border-solid border-0 border-t-[1px] border-abacus text-xs text-abacus divide-solid divide-x divide-y-0 pt-1 divide-abacus">
                    <span class="text-sm text-black font-bold w-full text-center pt-2">
                        <?php echo translate("USD"); ?> <?=round($p['price'], 2)?>
                    </span>

                    <div class="text-center flex flex-col items-center justify-center">
                        <div class="text-black"><?php echo translate("Ships From"); ?>:</div>
                        <span class="px-0.5 py-0.5 max-w-[fit-content] mx-1 flex items-center group-hover:bg-abacus rounded bg-abacus2 text-white text-[9px] leading-none break-normal font-bold">
                            <?=$cities[$p['city']]?>
                        </span>
                    </div>
                </div>

            </div>
            <a href="/?r=store&id=<?=$p['store_id']?>&product=<?=$p['id']?>" class="col-span-2 flex items-center justify-center gap-2 hover:gap-0.5 bg-abacus2 hover:bg-abacus text-white text-center rounded text-sm px-4 py-0.5 leading-none">
                <?php echo translate("View Product"); ?> <i class="gg-arrow-right ml-2"></i>
            </a>
        </div>

    </div> <?php } ?>

</div>

               





        </div>









</div>