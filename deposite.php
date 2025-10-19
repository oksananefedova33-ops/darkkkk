<?php
$users = new User();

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
    $date = $day. ' '.$month. ' '.$year. ' '.$hour. ':'.$min;
    $dif = time() - $time;
    if ($dif < 60) {
        return $dif . " " . translate('seconds ago');
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate('minutes ago');
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate('hours ago');
    } else {
        return $date;
    }
}
?>
<section class="container mx-auto py-8 px-4 bg-color2">     
    <div class="container mx-auto mt-4 p-4">
        <h1 class="text-3xl text-white mb-4"><?php echo translate('Deposit Balance'); ?></h1>
       
        <div class="text-white py-7 rounded-md mb-6">
            <p class="text-md"><?php echo translate('Deposit Account Balance'); ?>:</p>
            <p class="text-xl font-bold"><?php echo $user['deposite']?> USD</p>

            <p class="text-md mt-2"><?php echo translate('In Withdrawal Process'); ?>:</p>
            <p class="text-xl font-bold"><?php echo $user['withdrawDeposite']?> USD</p>
           
        </div>
        <form action="" method="POST" id="withdrawDeposite" class="mt-5 max-w-lg">
            <div class="flex">
                <input type="text" placeholder="<?php echo translate('Monero Wallet'); ?>" id="wallet" name="wallet" class="flex-1 px-4 py-2 rounded-md bg-color1 text-white" required>
            </div>
            <div class="flex mt-2">
                <input type="number" placeholder="<?php echo translate('Amount, USD'); ?>" id="amount" name="amount" class="flex-1 px-4 py-2 rounded-l-md bg-color1 text-white" required>
                <button type="submit" class="bg-primary-color text-white px-6 py-2 rounded-r-md"><?php echo translate('Withdraw'); ?></button>
            </div>
        </form>

        <p class="text-xl pt-10"><?php echo translate('Top Up Deposit'); ?></p>
        <form action="" method="POST" id="topupDeposite" class="max-w-lg">
            <label for="amount" class="block mb-2 text-md text-white"><?php echo translate('Enter the deposit top-up amount in USD'); ?>:</label>
            <div class="flex">
                <input type="number" id="amount1" name="amount" class="flex-1 px-4 py-2 rounded-l-md bg-color1 text-white" required>
                <button type="submit" class="bg-primary-color text-white px-6 py-2 rounded-r-md"><?php echo translate('Top Up'); ?></button>
            </div>
        </form>
        
        <br>
        <hr>
        <br>
        <div class="mt-8"></div>
    </div>
</section>

<script>
    $("#topupDeposite").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: `/?api&method=rubToXMR`,
            data: {amountRub: $("#amount1").val()},
            dataType: 'json',
            success: function(response) {
                console.log(response);
                new Noty({
                text: '<?php echo translate('Request Created'); ?>',
                type: 'success',
                timeout: 3000
                }).show();
                setTimeout(function() {
                    location = "/?r=balance&id="+response.id;
                }, 1500);
            },
            error: function(xhr, status, error) {
                new Noty({
                    text: '<?php echo translate('An Error Occurred'); ?>',
                    type: 'error',
                    timeout: 3000
                    }).show();
            }
        });
    });
</script>
