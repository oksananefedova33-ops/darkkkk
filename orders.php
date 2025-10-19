<?php
$users = new User();
$orderss = new Order();

$orders = $orderss->getUserOrders($_SESSION['user_id']);

$root = new Root();
$settings = $root->getSettings();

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
    $date = $day . ' ' . $month . ' ' . $year . ' ' . $hour . ':' . $min; // Удалено "г. в"
    $dif = time() - $time;

    if ($dif < 60) {
        return $dif . " " . translate("sec. ago");
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate("min. ago");
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate("hour(s) ago");
    } elseif ($dif <= 432000) {
        return round($dif / 86400) . " " . translate("day(s) ago");
    } else {
        return  date('Y-m-d', time() - $dif); // Если старше 5 дней
    }
}

?>
<div class="px-[16px] py-[15px] ">
<div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>
<i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("My Profile")?></a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?php echo translate('My orders'); ?></a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>
</div>


<div class="content mx-auto min-h-[calc(100vh-230px)] px-[16px] py-[15px] flex flex-wrap gap-2" style="align-content: baseline;">
    <!-- navigation -->

    
    <!-- profile user search categories and advanced search -->

    <?
    include("profile_action.php");
    ?>

    <div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-4 text-abacus text-xs">
        <div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 rounded-md flex items-center justify-center gap-2"><i class="gg-copy"></i> <?php echo translate('My orders'); ?></div>

        <!-- <div class="mx-auto mt-2 py-1 px-2 text-center text-black bg-abacus bg-opacity-10 rounded-md font-bold">Here, you can view your order history.</div> -->

        <style>
            input[id="tab1"]:checked ~ * label[for="tab1"],
            input[id="tab2"]:checked ~ * label[for="tab2"],
            input[id="tab3"]:checked ~ * label[for="tab3"],
            input[id="tab4"]:checked ~ * label[for="tab4"],
            input[id="tab5"]:checked ~ * label[for="tab5"],
            input[id="tab6"]:checked ~ * label[for="tab6"],
            input[id="tab7"]:checked ~ * label[for="tab7"],
            input[id="tab1"]:hover ~ * label[for="tab1"],
            input[id="tab2"]:hover ~ * label[for="tab2"],
            input[id="tab3"]:hover ~ * label[for="tab3"],
            input[id="tab4"]:hover ~ * label[for="tab4"],
            input[id="tab5"]:hover ~ * label[for="tab5"],
            input[id="tab6"]:hover ~ * label[for="tab6"],
            input[id="tab7"]:hover ~ * label[for="tab7"] {
                font-weight: 700;
                margin-bottom: -1px;
                border-color: rgb(13, 110, 158);
            }

            /* dark theme */

            #theme:checked ~ * input[id="tab1"]:checked ~ * label[for="tab1"],
            #theme:checked ~ * input[id="tab2"]:checked ~ * label[for="tab2"],
            #theme:checked ~ * input[id="tab3"]:checked ~ * label[for="tab3"],
            #theme:checked ~ * input[id="tab4"]:checked ~ * label[for="tab4"],
            #theme:checked ~ * input[id="tab5"]:checked ~ * label[for="tab5"],
            #theme:checked ~ * input[id="tab6"]:checked ~ * label[for="tab6"],
            #theme:checked ~ * input[id="tab7"]:checked ~ * label[for="tab7"],
            #theme:checked ~ * label[for="tab1"]:hover,
            #theme:checked ~ * label[for="tab2"]:hover,
            #theme:checked ~ * label[for="tab3"]:hover,
            #theme:checked ~ * label[for="tab4"]:hover,
            #theme:checked ~ * label[for="tab5"]:hover,
            #theme:checked ~ * label[for="tab6"]:hover,
            #theme:checked ~ * label[for="tab7"]:hover {
                border-color: #3787b3 !important;
            }

            input[id="tab1"]:checked ~ * div[id="tab1"],
            input[id="tab2"]:checked ~ * div[id="tab2"],
            input[id="tab3"]:checked ~ * div[id="tab3"],
            input[id="tab4"]:checked ~ * div[id="tab4"],
            input[id="tab5"]:checked ~ * div[id="tab5"],
            input[id="tab6"]:checked ~ * div[id="tab6"],
            input[id="tab7"]:checked ~ * div[id="tab7"] {
                display: flex;
                width: 100%;
            }
        </style>

        <input type="radio" id="tab1" name="css-tabs" class="absolute hidden" checked="" />
        <input type="radio" id="tab2" name="css-tabs" class="absolute hidden" />
        <input type="radio" id="tab3" name="css-tabs" class="absolute hidden" />
        <input type="radio" id="tab4" name="css-tabs" class="absolute hidden" />
        <input type="radio" id="tab5" name="css-tabs" class="absolute hidden" />
        <input type="radio" id="tab6" name="css-tabs" class="absolute hidden" />
        <input type="radio" id="tab7" name="css-tabs" class="absolute hidden" />

        <div class="my-2">
            <!-- <div class="px-5 pb-5 4xl:py-0 flex flex-wrap gap-2 justify-center 4xl:justify-start">
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab1">PENDING (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab2">ACCEPTED (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab3">SHIPPED (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab4">FINALIZED (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab5">DISPUTED (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab6">CANCELED (0)</label>
                <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none w-32 justify-center" for="tab7">UNPAID (0)</label>
            </div> -->

            <div class="bg-white border-solid border-[1px] border-abacus2 rounded-md px-[5px] py-3">
                <!-- tab1 pending -->

                <div id="tab1" class="hidden gap-2 flex-col w-0 p-3">
                    <!-- search -->
                    <!-- <form class="flex flex-col 2xl:flex-row gap-2 justify-center 2xl:justify-start items-center">
                        <div class="text-sm">Search:</div>

                        <input name="terms" size="60" type="text" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full 2xl:w-64" />
                        <input name="orders" value="pending" type="hidden" />

                        <select name="filter" class="std">
                            <option selected="selected" value="">Filter by</option>
                            <option value="f1">Vendor</option>
                        </select>

                        <input class="bstd" value="Search" type="submit" />
                    </form> -->

                    <!-- tab1 content -->
                    <?if($orders) {?>
                    <div class="w-full mt-2" style="    overflow: auto;">
                        <table class="w-full border-collapse border border-abacus responsive-table">
    <thead>
        <tr>
            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?php echo translate('Date'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?php echo translate('Product'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?php echo translate('Store'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?php echo translate('Amount, USD'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?php echo translate('Status'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order):  
            $store = json_decode($order['store'], true);
            $product = json_decode($order['product'], true);
            $offer = json_decode($order['offer'], true); ?>
            <tr>
                <td class="py-2 px-4 text-center bg-white" data-label="<?php echo translate('Date'); ?>"><?php echo timeAgo($order['date']); ?></td>
                <td class="py-2 px-4 text-center bg-white" data-label="<?php echo translate('Product'); ?>">
                    <a class="primary-color" href="/?r=store&id=<?php echo $store['id']; ?>&product=<?php echo $product['id']; ?>">
                        <?php echo $product['name']; ?>
                    </a>
                </td>
                <td class="py-2 px-4 text-center bg-white" data-label="<?php echo translate('Store'); ?>">
                    <a class="primary-color" href="/?r=store&id=<?php echo $store['id']; ?>">
                        <?php echo $store['name']; ?>
                    </a>
                </td>
                <td class="py-2 px-4 text-center bg-white" data-label="<?php echo translate('Amount, USD'); ?>"><?php echo $product['price']; ?> USD</td>
                <td class="py-2 px-4 text-center bg-white" data-label="<?php echo translate('Status'); ?>">
                    <?php
                    if ($order['status'] == 0) {
                        echo '<span class="text-xs inline-block rounded bg-gray-500 py-1 px-2 ml-2 text-white">' . translate('Processing') . '</span>';
                    } elseif ($order['status'] == 1) {
                        echo '<span class="text-xs inline-block rounded bg-green-500 py-1 px-2 ml-2 text-white">' . translate('Completed') . '</span>';
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<style type="text/css">@media (max-width: 768px) {
  .responsive-table {
    display: block;
    overflow-x: auto;
    width: 100%;
  }
  .responsive-table thead {
    display: none;
  }
  .responsive-table tbody, .responsive-table tr {
    display: block;
    width: 100%;
  }
  .responsive-table tr {
    margin-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
  }
  .responsive-table td {
    display: flex;
    justify-content: space-between;
    padding: 10px;
  }
  .responsive-table td:before {
    content: attr(data-label);
    font-weight: bold;
    margin-right: 10px;
  }
}
</style>
                    </div>
                    <?} else {?>

                    <div class="border-solid border-0 border-t border-b border-border2 w-full flex flex-col gap-2 py-2">
                        <div class="w-full bg-abacus bg-opacity-10 rounded-md font-bold text-center py-3 px-1"><?=translate("NO ORDERS FOUND")?></div>
                    </div>
                    <?}?>
                </div>

                <!-- tab2 accepted -->

                

                <!-- tab3 shipped -->

                </div>

                
            </div>
        </div>
    </div>
</div>

