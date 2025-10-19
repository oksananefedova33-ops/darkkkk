<?php
$users = new User();

$transactions = $users->getTopUps($_SESSION['user_id']);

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
    $date = $day . ' ' . $month . ' ' . $year . ' ' . $hour . ':' . $min; // Удалил "г. в"
    $dif = time() - $time;

    if ($dif < 60) {
        return $dif . " " . translate('seconds_ago');
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate('minutes_ago');
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate('hours_ago');
    } else {
        return $date; // fallback to a specific date if more than 1 day
    }
}
?>

<div class="px-[16px] py-[15px]">
    <div class="flex items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] mb-3 py-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>
<i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("My Profile")?></a>


        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>
</div>





<div class="content mx-auto px-[16px] py-[15px] flex flex-wrap gap-2" style="align-content: baseline;">
    <!-- navigation -->

    <!-- profile user search categories and advanced search -->

    <?
    include("profile_action.php");
    ?>

    <?php
// Предположим, что у вас есть идентификатор пользователя, например, $userId
$referralData = $users->getReferralData($_SESSION['user_id']);
?>

<div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-2">
    <div class="text-xs flex flex-wrap gap-1 rounded-md w-full text-abacus">
        <style>
            @media (max-width: 1000px) {
                #bal-dep:checked ~ #bal-dep-cont,
                #bal-wth:checked ~ #bal-wth-cont,
                #bal-tx:checked ~ #bal-tx-cont {
                    height: auto;
                    width: 100%;
                    order: 1;
                }
                #bal-wth:checked ~ #bal-wth-cont #bal-wth-l,
                #bal-dep:checked ~ #bal-dep-cont #bal-dep-l,
                #bal-tx:checked ~ #bal-tx-cont #bal-tx-l {
                    display: flex;
                }
            }

            @media(max-width: 650px) {
                .mobilehide {
                    display: none;
                }
            }
        </style>

        <!-- deposit funds address generator -->

        <input type="radio" name="balance-xmr" id="bal-dep" checked class="hidden absolute" />

        <div id="bal-dep-cont" class="w-full xl15:w-[49%] 2xl:w-full order-2 group mx-auto border-solid border-[1px] border-border hover:border-abacus2 rounded-md px-2 py-1">
            <!-- Referral section -->
            <div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 rounded-md flex items-center justify-center gap-2">
                <i class="gg-link"></i> <?=translate("Working with us")?>
            </div>
            <div class="mt-2 bg-white rounded-md border border-border p-4">
                <h3 class="text-lg font-semibold text-abacus"><?=translate("Referral Link")?>:</h3>
                <p class="text-sm text-gray-600"><?=translate("Your unique referral link")?>:</p>
                <input type="text" readonly class="w-full border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus" value="https://<?=$_SERVER['HTTP_HOST']?>/?ref=<?=$user['id']?>">
                
                <div class="mt-4 border border-gray-300 rounded-md p-3">
                    <p class="text-sm text-gray-600 "><?=translate("Current Earnings Percentage")?>: <span class="font-semibold"><?=$user['ref_proc']?>%</span></p>
                    <p class="text-sm text-gray-600 "><?=translate("Total Referrals")?>: <span class="font-semibold"><?= $referralData['referral_count'] ?></span></p>
                    <p class="text-sm text-gray-600"><?=translate("Total Earnings")?>: <span class="font-semibold">$<?= number_format($referralData['total_earnings'], 2) ?></span></p>
                </div>

                <h3 class="text-lg font-semibold text-abacus mt-4"><?=translate("Referral Earnings")?>:</h3>
                <table class="w-full border-collapse border border-abacus responsive-table">
                    <thead>
                        <tr>
                            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?=translate("Date")?></th>
                            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?=translate("Username")?></th>
                            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?=translate("Amount, USD")?></th>
                            <th class="border border-abacus2 px-4 py-2 text-center bg-abacus text-white"><?=translate("Status")?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($referralData['referral_list'] as $referral): ?>
                            <tr>
                                <td class="py-2 px-4 text-center bg-white" data-label="<?=translate("Date")?>"><?= $referral['date'] ?></td>
                                <td class="py-2 px-4 text-center bg-white" data-label="<?=translate("Username")?>">
                                    <a class="primary-color" href="/?r=user&id=<?=$referral['ref_id']?>"><?=$referral['username']?></a>
                                </td>
                                <td class="py-2 px-4 text-center bg-white" data-label="<?=translate("Amount, USD")?>">$<?= number_format($referral['amount'], 2) ?></td>
                                <td class="py-2 px-4 text-center bg-white" data-label="<?=translate("Confirmed")?>">
                                    <span class="text-xs inline-block rounded bg-green-500 py-1 px-2 ml-2 text-white"><?=translate("Confirmed")?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- Add more rows as needed -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>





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



    .dactive {
        color: #262e34 !important;
    }
    .d {
        cursor:pointer;
        transition: 300ms;
        color: #262e34b5;
    }
</style>



