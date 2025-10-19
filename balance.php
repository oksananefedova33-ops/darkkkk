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
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("Balance")?></a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <!-- <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("MONERO")?></a> -->

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>
</div>





<div class="content mx-auto px-[16px] py-[15px] flex flex-wrap gap-2" style="align-content: baseline;">
    <!-- navigation -->

   

    <!-- profile user search categories and adbanced search -->

    <?
    include("profile_action.php");
    ?>

    <div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-2">
<div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 rounded-md flex items-center justify-center gap-2">
    <i class="gg-credit-card"></i> <?=translate("Balance")?>
</div>

<div class="text-sm mx-auto text-center font-bold uppercase text-abacus">
    <?=translate("manage_balance_info")?>
</div>

<div class="flex flex-wrap items-center justify-center gap-2 font-bold mb-2">
    
<!-- <?if($settings['activewallet'] < 4) {?>
    <a class="px-4 py-2 text-base rounded-md text-white bg-[#F58D10] flex items-center justify-center gap-1" href="#">
        <div class="xmr-icon rounded-full bg-white" style="width: 24px; height: 24px; margin-right: 3px; background-color: #fff !important;" alt="XMR"></div>
        <?=translate("MONERO")?>
    </a><?} else {?>
    <a class="px-4 py-2 text-base rounded-md text-white bg-[#F58D10] flex items-center justify-center gap-1" href="#">
        <div class="usdt-icon rounded-full bg-white" style="width: 24px; height: 24px; margin-right: 3px; background-color: #fff !important;" alt="USDT"></div>
        <?=translate("USDT")?>
    </a>
    <?}?>
</div> -->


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
                <label for="bal-dep" class="w-full py-1 my-1 border-solid rounded-md border border-abacus text-center mx-auto flex items-center justify-center group-hover:text-white group-hover:bg-abacus text-abacus gap-2 text-base">
                    <i class="gg-arrow-bottom-right-r mobilehide"></i> <?php echo translate('Top Up Balance'); ?>
                </label>

                <div id="bal-dep-l" class="hidden 2xl:flex flex-wrap gap-y-0.5 items-center">
                    <div class="w-full flex flex-col items-center px-2 mx-auto gap-2">

                        <div class="flex items-center gap-1 flex-col 2xl:flex-row col-span-2">
                            <div class="font-bold"><?php echo translate('In your account'); ?>:</div>
                            <div class="bg-abacus bg-opacity-10 rounded-md px-1 py-1"><?=round($user['balance'], 2)?> USD</div>
                        </div>

                                    <?php if(!isset($_GET['id'])) {?>


<form action="" method="POST" id="topup" class="max-w-lg">
  <!-- Выбор валюты -->


  


  <!-- Ввод суммы -->
  <label for="amount" class="block mb-2 text-abacus">
    <?php echo translate('Enter the top-up amount in USD'); ?>:
  </label>
  <div class="flex">
    <input
      type="number"
      id="amount1"
      name="amount"
      step="0.1"
      class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] max-w-xl w-full hover:border-abacus2 text-abacus"
      required
    >
    <button
      type="submit"
      class="w-max ml-2 bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto"
    >
      <?php echo translate('Top Up'); ?>
    </button>
  </div>
</form>


            <?php } else {
                $topup = $users->getTopUp($_SESSION['user_id'], $_GET['id']);
                if($topup['status'] == -1) {
                $amount = $topup['rub_amount'];
                $monero_amount = $topup['monero_amount'];

                $monero_addr = $topup['monero_addr'];
                ?> 
                <div class="max-w-slgm mx-auto bg-abacus bg-opacity-10 border-solid border border-border rounded-md p-2">
                    <div class="rounded-md shadow-lg p-3 w-full text-center">
                    <p class="text-abacus text-lg mb-4"><?php echo translate('To top up your account with'); ?> <?php echo $amount; ?> USD, <?php echo translate('please transfer'); ?>:</p>
                    
                    <p class="text-green-400 text-2xl font-bold mb-4" style="cursor:pointer " onclick="copyToClipboard(<?php echo $monero_amount?>)"><?php echo $monero_amount;echo $monero_amount == $amount ? " USDT" : " XMR"; ?><i class="icon-copy ml-2 text-blue-200"></i></p>

                    <p class="text-abacus mb-4"><?php echo translate('to the following address'); ?>:</p>
                    <div class="flex items-center bg-color1 rounded-md p-2 mb-4">

                        <p class="select-all font-bold bg-abacus2 bg-opacity-10 text-abacus rounded-md px-2 py-1 text-sm 2xl:text-lg break-all text-center mx-auto  flex" style="cursor:copy;word-break: break-all;" onclick="copyToClipboard('<?php echo $monero_addr?>')"><?php echo $monero_addr; ?><i class="icon-copy ml-2 text-blue-200"></i></p>
                    </div>

                    <span id="check" style="display:none" class="mb-5 text-xs block"><?php echo translate('Payment verification is in progress'); ?>. <?php echo translate('You may close this page'); ?>, <?php echo translate('and once the verification is complete, the funds will be automatically credited to your account'); ?>.</span>

                    <div class="flex items-center justify-center">
                        <br>
                        <button type="button" id="pay" data-id="<?php echo $_GET['id']?>" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto">
                            <svg class="animate-spin mr-1 h-5 w-5 text-white" id="send" style=" display:none; margin-top:-4px;width: 10px;height: 10px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" style="
    opacity: 0.25;
"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg><?php echo translate('Transferred'); ?>
                        </button>
                    </div>
                </div>


    
    </div>

    <script>
        $("#pay").on("click", function() {
            $("#send").css("display", "inline");
            $("#check").show();

            $.ajax({
                type: "POST",
                url: `/?api&method=confirmPay`,
                data: {id: <?php echo $_GET['id']?>},
                dataType: 'json',
                success: function(response) {
                
                }
            });


        });
        function copyToClipboard(text) {
            new Noty({
                    text: '<?php echo translate('The value has been copied to the clipboard'); ?>',
                    type: 'success',
                    timeout: 3000
                    }).show();

    const el = document.createElement('textarea');
    el.value = text;
    el.setAttribute('readonly', '');
    el.style.position = 'absolute';
    el.style.left = '-9999px';
    document.body.appendChild(el);
    
    const selected =
        document.getSelection().rangeCount > 0 ? document.getSelection().getRangeAt(0) : false;
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
    
    if (selected) {
        document.getSelection().removeAllRanges();
        document.getSelection().addRange(selected);
    }
    }

    </script>

                <?php
            } else {

            }
        }
                ?>


                        <div class="px-3 text-center py-1 w-full">
                            <?php echo htmlspecialchars_decode($settings['deposite'])?>
                        </div>

                        
                        

                        

                        <input type="checkbox" checked name="qr" id="qr" class="hidden absolute peer" />

                        <style>
                            #zoom-plus {
                                display: unset;
                            }
                            #qr:checked ~ * #zoom-plus {
                                display: none;
                            }
                            #qr:checked ~ * img {
                                width: 320px;
                            }
                            #zoom-out {
                                display: none;
                            }
                            #qr:checked ~ * #zoom-out {
                                display: unset;
                            }
                        </style>

                      <div class="mx-auto bg-abacus bg-opacity-10 border-solid border border-border rounded-md p-2 text-xs text-center row-start-auto 2xl:row-start-2">
    <?=translate("deposit_info")?> <br />
    <b><?=translate("deposit_warning")?></b>
</div>



                        <div class="w-full mt-2" style="    overflow: auto;">
            <table class="w-full border-collapse border border-abacus responsive-table">
    <thead>
        <tr class="bg-abacus text-white">
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Date'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center"><?php echo translate('Amount, USD'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center"><?php echo translate('Amount, XMR'); ?></th>
            <th class="border border-abacus2 px-4 py-2 text-center"><?php echo translate('Status'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr class="bg-white">
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Date'); ?>"><?php echo timeAgo($transaction['date']); ?></td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Amount, USD'); ?>"><?php echo $transaction['rub_amount']; ?> USD</td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Amount, XMR'); ?>"><?php echo $transaction['monero_amount'];echo $transaction['monero_amount'] == $transaction['rub_amount'] ? " USDT" : " XMR" ?></td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Status'); ?>">
                    <?php 
                    if($transaction['status'] == 0) {
                        echo '<div class="text-xs rounded bg-yellow-500 py-1 px-2 ml-2 inline-block" style="color: white !important;">'.translate('Verification...').'</div>';
                    } else if($transaction['status'] == 1) {
                        echo '<div class="text-xs rounded bg-green-500 py-1 px-2 ml-2 text-white inline-block">'.translate('Confirmed').'</div>';
                    } else if($transaction['status'] == 2) {
                        echo '<div class="text-xs rounded bg-red-400 py-1 px-2 ml-2 inline-block">'.translate('Rejected').'</div>';
                    } else if($transaction['status'] == -1) {
                        echo '<div class="text-xs rounded bg-gray-500 py-1 px-2 ml-2 text-white inline-block">'.translate('Created, awaiting payment').'</div>';
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

        </div>
                    </div>
                </div>
            </div>

            <!-- withdraw funds and exact balance -->

            <input type="radio" name="balance-xmr" id="bal-wth" class="hidden absolute" />

            <form id="withdraw" class="w-full xl15:w-[49%] 2xl:w-full order-2 group mx-auto border-solid border-[1px] border-border hover:border-abacus2 rounded-md px-2 py-1" method="post" action="">
                <label for="bal-wth" class="w-full py-1 my-1 border-solid rounded-md border border-abacus text-center mx-auto flex items-center justify-center group-hover:text-white group-hover:bg-abacus text-abacus gap-2 text-base">
                    <i class="gg-arrow-top-right-r mobilehide"></i><?php echo translate('Withdraw Funds'); ?>
                </label>

                <div id="bal-wth-l" class="hidden 2xl:flex flex-col gap-y-2 items-center">

    <span class="font-bold"><?=translate("Monero address:")?></span>
    <input name="wallet" id="wallet" type="text" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] max-w-xl w-full hover:border-abacus2 text-abacus" />

    <span class="font-bold"><?=translate("Amount:")?></span>
    <div class="flex items-center">
        <input name="amount" id="amount" step="0.1" type="number" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] w-32 hover:border-abacus2 text-abacus" value="0.0" type="text" />
        <span>&nbsp;<?=translate("USD")?></span>
    </div>

    <span class="font-bold"><?=translate("Six-digit PIN:")?></span>
    <input name="pincode" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] w-[66px] hover:border-abacus2 text-abacus" maxlength="6" type="password" />
    
    <input name="withdraw" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto" value="<?=translate("Process Withdrawal")?>" type="submit" />
</div>

<br><br>
<? $transactions = $users->getWithdrawAllUser($_SESSION['user_id']);?>

<?if($transactions) {?>
                <!-- <h2 class="text-2xl mb-4 text-gray-900"><?php echo translate('Withdrawal History'); ?></h2> -->
                <div class="bg-color1 rounded-lg overflow-hidden shadow-lg" style="overflow: auto;    overflow: auto;">
                    <table class="w-full border-collapse border border-abacus responsive-table">
    <thead> 
        <tr class="bg-abacus text-white">
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Date'); ?></th>
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Amount, USD'); ?></th>
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Amount, XMR'); ?></th>
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Wallet'); ?></th>
            <th class="border border-abacus2 px-4 py-2"><?php echo translate('Status'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr class="bg-white">
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Date'); ?>"><?php echo timeAgo($transaction['date']); ?></td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Amount, USD'); ?>"><?php echo $transaction['amount_rub']; ?> USD</td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Amount, XMR'); ?>"><?php echo $transaction['amount_xmr']; ?> XMR</td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Wallet'); ?>"><?php echo $transaction['wallet']; ?></td>
                <td class="border border-abacus2 px-4 py-2 text-center" data-label="<?php echo translate('Status'); ?>">
                    <?php 
                    if($transaction['status'] == 0) {
                        echo '<div class="text-xs rounded bg-gray-500 py-1 px-2 ml-2 inline-block text-white" style="color: white !important;">'.translate('Processing').'</div>';
                    } else if($transaction['status'] == 1) {
                        echo '<div class="text-xs rounded bg-green py-1 px-2 ml-2 inline-block text-white">'.translate('Confirmed').'</div>';
                    } else if($transaction['status'] == 2) {
                        echo '<div class="text-xs rounded bg-red-400 py-1 px-2 ml-2 inline-block text-white">'.translate('Rejected').'</div>';
                    } else if($transaction['status'] == -1) {
                        echo '<div class="text-xs rounded bg-gray-500 py-1 px-2 ml-2 inline-block text-white">'.translate('Created, awaiting payment').'</div>';
                    }
                    ?> 
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

                </div>
            <?}?>
            </form>

            <!-- transactions -->

            <input type="radio" name="balance-xmr" id="bal-tx" class="hidden absolute" />



                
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


<script>
    $("#topup").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: `/?api&method=rubToXMR`,
            data: {amountRub: $("#amount1").val()},
            dataType: 'json',
            success: function(response) {
                console.log(response);
                new Noty({
                text: '<?php echo translate('Application for account replenishment created'); ?>',
                type: 'success',
                timeout: 3000
                }).show();
                setTimeout(function() {
                    location = "/?r=balance&id="+response.id;
                },1500);
            },
            error: function(xhr, status, error) {
                new Noty({
                    text: '<?php echo translate('An error has occurred'); ?>',
                    type: 'error',
                    timeout: 3000
                    }).show();
            }
        });
    });

    $(".d").on("click", function() {
        $(".d").removeClass("dactive");
        $(this).addClass("dactive");
        $("#withdraws").hide();
        $("#balance").hide();

        $("#" + $(this).attr('data-page')).show();
    });

    <?php if(isset($_GET['withdraw'])) { ?>
        $(".d").removeClass("dactive");
        $(".withdraw").addClass("dactive");
        $("[data-page='withdraws']").addClass("dactive");
        $("#balance").hide();
        $("#withdraws").show();
    <?php } ?>
</script>
