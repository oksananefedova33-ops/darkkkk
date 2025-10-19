<?php
$users = new User();
$user = $users->getUser($_GET['id']); 


if(isset($_POST['subject'])) {
    $chat = new Chat();
    $id_chat = $chat->createChat($_SESSION['user_id'], $_GET['id'], $_POST['subject']);
    $chat->sendMessage($id_chat, $_SESSION['user_id'], $_POST['message']);
    ?>
    <script>
        location = "/?r=chat&id=<?php echo $id_chat;?>";
    </script>
    <?php
    exit();
}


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
        return $dif . " " . translate("seconds ago"); // seconds ago
    } elseif ($dif < 3600) {
        return round($dif / 60) . " " . translate("minutes ago"); // minutes ago
    } elseif ($dif < 86400) {
        return round($dif / 3600) . " " . translate("hours ago"); // hours ago
    } else {
        return $date; // fallback to a specific date if more than 1 day
    }
}
?>


<style>.comment_foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    margin-top: 0.5rem;
    font-size: .9em;
}.bg-color2 a {
    font-weight: 600 !important;
    font-size: 16px;
}
.bg-color2 a {
    font-weight: bold !important;
}
.over {
    display: block;
    max-width: 100%;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
}
.text-muted {
    color: #999;
}
.review-product-name {
    float: right;
    width: 50%;
    text-align: right;
}
.max-w-2xl {
    max-width: 42rem;
}
.mx-auto {
    margin-left: auto;
    margin-right: auto;
}
.rounded-lg {
    border-radius: .5rem;
}
.bg-white {
    --bg-opacity: 1;
    background-color: #fff;
    background-color: rgba(255, 255, 255, var(--bg-opacity));
}
.comment_cont  {
    margin-top: 30px;
}
:focus{outline:none!important;}
.comment{border-bottom:1px solid #eaeaea;}
.comment:after{clear:both;display:block;content:"";}
.comment_cont{overflow:hidden;padding-top:2px;}
.comment_top{margin-bottom:0.5rem;}
.comment_top>*{display:inline-block;}
.comment_top>.name{margin-right:20px;}
.comment_foot{display:flex;flex-wrap:wrap;align-items:center;margin-top:0.5rem;font-size:.9em;}
@media screen and (max-width:520px){
.comment{padding-left:61px;}
.comment .rating_star{zoom:.7;}
}
.review-product-name{float:right;width:50%;text-align:right;}
[class*=" i_"]:before{font-family:hydra!important;speak:none;font-style:normal;font-weight:400;font-variant:normal;text-transform:none;line-height:1;display:inline-block;text-decoration:none!important;text-align:center;vertical-align:middle;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}
.i_star:before{content:"\E922";}
@media screen and (max-width:520px){
#comments .comment .comment_cont{width:calc(100% + 32px);position:relative;left:-32px;overflow:visible;}
#comments .comment .comment_cont .comment_top{width:calc(100% - 68px);float:right;top:0;position:relative;}
.comment:after{display:none;}
}
@media screen and (max-width:400px){
#comments .comment .comment_cont .comment_top .text-muted{width:100%;}
#comments .comment .comment_cont .comment_top>*{line-height:14px;}
}
@media only screen and (max-width:550px){
.review-product-name{width:100%;text-align:left;}
}
/*! CSS Used fontfaces */
</style>
<style>.t{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border-width:0;}
.aa{position:absolute;}
.ab{position:relative;}
.ao{left:0px;right:0px;}
.cc{bottom:0px;}
.ft{margin:-0.625rem;}
.lu{display:block;}
.lv{display:inline-block;}
.lx{display:flex;}
.ly{display:inline-flex;}
.nh{height:2.5rem;}
.nz{height:1.25rem;}
.oi{height:2.25rem;}
.rj{width:2.5rem;}
.sb{width:1.25rem;}
.tn{width:100%;}
.tq{min-width:0px;}
.um{flex:1 1 0%;}
.up{flex-shrink:0;}
.xt{resize:none;}
.yx{align-items:flex-start;}
.yz{align-items:center;}
.ze{justify-content:center;}
.zf{justify-content:space-between;}
.abj > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1rem * var(--tw-space-x-reverse));margin-left:calc(1rem * calc(1 - var(--tw-space-x-reverse)));}
.abk > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1.25rem * var(--tw-space-x-reverse));margin-left:calc(1.25rem * calc(1 - var(--tw-space-x-reverse)));}
.adg{overflow:hidden;}
.ads{border-radius:9999px;}
.adt{border-radius:0.5rem;}
.adu{border-radius:0.375rem;}
.afa{border-width:0px;}
.ajr{--tw-bg-opacity:1;background-color:rgb(79 70 229 / var(--tw-bg-opacity));}
.alm{background-color:transparent;}
.arf{padding-left:0.75rem;padding-right:0.75rem;}
.arq{padding-top:0.375rem;padding-bottom:0.375rem;}
.arv{padding-top:0.5rem;padding-bottom:0.5rem;}
.asg{padding-top:1px;padding-bottom:1px;}
.atm{padding-left:0.75rem;}
.aua{padding-right:0.5rem;}
.awa{font-size:0.875rem;line-height:1.25rem;}
.awg{font-weight:600;}
.axp{--tw-text-opacity:1;color:rgb(156 163 175 / var(--tw-text-opacity));}
.axv{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity));}
.bah{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity));}
.bbn{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);}
.bbt{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);}
.bbx{--tw-ring-inset:inset;}
.bcf{--tw-ring-opacity:1;--tw-ring-color:rgb(209 213 219 / var(--tw-ring-opacity));}
.bgd::placeholder{--tw-text-opacity:1;color:rgb(156 163 175 / var(--tw-text-opacity));}
.bis:hover{--tw-bg-opacity:1;background-color:rgb(99 102 241 / var(--tw-bg-opacity));}
.bkx:hover{--tw-text-opacity:1;color:rgb(107 114 128 / var(--tw-text-opacity));}
.bnc:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(0px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);}

.cid{font-size:0.875rem;line-height:1.25rem;color:black}
.cif{line-height:1.5rem;}

div.content {
    min-height: unset;
}
</style>



<div class="contentcont bg-white border-solid border-[1px] border-border rounded-md w-full">
    <div class="content mx-auto px-[16px] py-[15px] flex flex-wrap gap-2">

    <!-- navigation -->
    <!-- 
    <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/">4</a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/">3</a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/">2</a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#">1</a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div> -->

    <!-- profile user search categories and advanced search -->
    <div class="w-full 2xl:w-[270px] flex flex-col items-center justify-start mx-2">
        <div class="w-full flex flex-col gap-2 mt-2 mb-0 2xl:mt-0 2xl:mb-2 order-last 2xl:order-first">
            <!-- about vendor -->
            <div class="bg-white border-solid border-[1px] border-border rounded-md p-2 hover:!border-abacus2 group mx-auto my-0 !w-full h-[fit-content]">
                <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1">
                    <i class="gg-user user mr-3"></i> <?=translate("About User")?>
                </h1>

                <div class="px-0.5 py-1 flex flex-col items-center gap-2 text-[13px]">
                    <a href="/?r=store&id=<?=$store['id']?>" target="blank" class="w-[86px] h-[86px] flex-shrink-0 rounded bg-abacus bg-opacity-10 p-0.5 overflow-hidden">
                        <img style="object-fit: cover; width: 100%; height: 100%;" class="flex-shrink-0 w-full rounded" src="/uploads/avatars/<?=$user['avatar']?>"/>
                    </a>

                    <div class="flex flex-col items-center gap-1 w-full">
                        <div class="flex items-center gap-0.5">
                            <a class="font-bold rounded-md flex items-center gap-1 break-all" href="/?r=store&id=<?=$store['id']?>"><?=$store['name']?></a>

                            <a onclick="openModal()" class="h-6 ml-2 w-8 flex-shrink-0 border-solid border-transparent flex items-center justify-center text-white hover:text-green-600 bg-green-600 hover:bg-white hover:border-green-600 border-2 rounded">
                                <i class="gg-mail"></i>
                            </a>


                        </div>

                        <!-- <div class="text-xs text-abacus flex flex-wrap gap-1">
                            <b><?=translate("Last seen online:")?></b>
                            <div>Aug 27, 2024</div>
                        </div> -->
                    </div>

                    <div class="flex items-center justify-center gap-2 flex-wrap relative">
                        <span class="text-center text-xs font-bold bg-lvl<?=$user['trust_level']?> text-white rounded px-1 py-[1px]">
                            <?=translate("Trust Level:")?> <?=$user['trust_level']?>
                        </span>
                    </div>

                    <div class="flex items-center justify-center gap-2 flex-wrap relative">
                        <span class="text-center text-xs font-bold bg-abacus2 text-white rounded px-1 py-[1px]">
                            <?=translate("Deals")?>: <?
                            $total_orders = $users->getTotalUserOrders($_GET['id']) ?? 0;
                            echo ($total_orders + $user['deals'])?>
                        </span>
                    </div>
                    <div class="flex items-center justify-center gap-2 flex-wrap relative">
                        <span class="text-center text-xs font-bold bg-abacus2 text-white rounded px-1 py-[1px]">
                            Deposit <?php echo $user['balance']?> USD
                        </span>
                    </div>
                  
                   
                </div>
            </div>
        </div>

        <!-- search -->
        <?php include("quicksearch.php"); ?>
        <!-- search quick -->
    </div>

    <div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-3 text-abacus text-xs">
<div class="p-2 w-full rounded-md 2xl:gap-3 border-solid border border-border hover:border-abacus2 group">

  <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1"><?=$user['username']?> - <?=translate("Latest reviews")?></h1>

  <div class="mt-2  lg:px-10 mt-10">
    <div class="mx-auto bg-white rounded-lg" style="    max-width: 810px;
    width: 100%;">

                <?php
                // $stores = new Store();
                $reviewss = $users->getReviewsFromUser($user['id']);

                $reviews = [];
                foreach($reviewss as $review) {
                    if($review['answerId'] == 0) {
                        $reviews[] = $review;
                        foreach($reviewss as $review2) {
                            if($review2['answerId'] == $review['id']) {
                                $reviews[] = $review2;
                            }
                        }
                    }
                }

                foreach($reviews as $review) {
                    $users = new User();
                    $product = $stores->getProduct($review['product_id']);
                    $user_review = $users->getUser($review['user_id']);
                    $username = (isset($user_review['username']) ? $user_review['username'] : translate('User_deleted'));
                    if($review['answerId'] != 0) {
                        $username = $store['name'];
                    }
                ?>
                    <div class="lx yx abj max-w-2xl mx-auto bg-white" style="max-width: 42rem;">
                        <div class="comment_cont mx-auto ml-8" style="width: calc(100% - 122px);
    max-width: 42rem;<?php if($review['answerId']) { echo "margin-left: 70px; padding-bottom: 14px;"; }?>">
                            <div class="up" style="display: inline; position: absolute; margin-left: -50px; width: 50px; height: 50px;">
                                <?php
                                if($review['answerId'] == 0) {
                                ?>
                                    <a href="/?r=user&amp;id=<?php echo $review['user_id']?>" target="_blank" class="cover avatar" style="background-image: url('/uploads/avatars/<?php echo $user_review['avatar']?>');width: 40px;height: 40px;"></a>
                                <?php } else { ?>
                                    <a href="/?r=store&amp;id=<?php echo $store['id']?>" target="_blank" class="cover avatar" style="background-image: url('/uploads/logos/<?php echo $store['logo']?>');width: 40px;height: 40px;"></a>
                                <?php } ?>
                            </div>
                            <div class="tq um">
                                <span class="name font-bold"><?php echo $username?></span>
                                <span class="date text-muted"><?php if($review['answerId'] == 0) { echo timeAgo($review['date']); } ?></span>
                                <a href="#" class="text-muted over review-product-name"><?php echo $product['name']?></a><div class="text">
                                <?php echo $review['text']?>
                                <div class="mt-2">
                                    <?php
                                if(strlen($review['files']) > 5) {
                                    $files = json_decode($review['files'], true);
                                    foreach($files as $file) {
                                ?>
                                    <a href="/uploads/reviews/<?php echo $file?>" target="_blank"><img style="max-width: 100px;border-radius: 4px;" src="/uploads/reviews/<?php echo $file?>"></a>
                                <?php
                                    }
                                }
                                ?>
                                </div>
                            </div>
                            <div class="comment_foot" <?php if($review['answerId']) echo "style='display:none'"; ?>>
                                <?=print_rate($review['rate'])?>
                                <?php
                                if($store['owner_id'] == $_SESSION['user_id']) {
                                ?>
                                    <div class="ml-5"><span style="cursor:pointer" onclick="$('#answerId1').val(<?php echo $review['id']?>);$('#answerText1').text('<?= translate('Reply_for')?> <?php echo $username?>');setTimeout(function(){window.scrollTo(0,9999);},100);"><?= translate('answer') ?></span></div>
                                <?php
                                }
                                ?>
                            </div>
                            </div>
                            
                        </div>
                    </div>
                <?php } ?>


            </div>
  </div>

</div>
    </div>
</div>



</div>


<div class="custom-modal-overlay hidden" id="myModal">
    <div class="custom-modal-container">
        <div class="custom-modal-header">
            <h3 class="custom-modal-title"><?php echo translate('Contact user') ?></h3>
        </div>
        <form method="post">
            <div class="custom-modal-body">
                <div class="custom-form-group">
                    <label for="subject" class="custom-form-label"><?php echo translate('Message Subject') ?></label>
                    <input id="subject" name="subject" type="text" class="custom-input" placeholder="<?php echo translate('Enter subject') ?>">
                </div>
                <div class="custom-form-group">
                    <label for="message" class="custom-form-label"><?php echo translate('Message') ?></label>
                    <textarea id="message" name="message" rows="3" class="custom-textarea" placeholder="<?php echo translate('Enter message') ?>"></textarea>
                </div>
            </div>
            <div class="custom-modal-footer">
                <button type="submit" class="custom-button-submit"><?php echo translate('Send') ?></button>
                <button type="button" class="custom-button-cancel" onclick="closeModal()"><?php echo translate('Cancel') ?></button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal() {
    const modal = document.getElementById('myModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.add('show');
    }, 10); // Небольшая задержка для запуска анимации появления
}

function closeModal() {
    const modal = document.getElementById('myModal');
    modal.classList.remove('show');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300); // Задержка для завершения анимации исчезновения
}


</script>


