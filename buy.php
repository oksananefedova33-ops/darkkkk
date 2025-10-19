<?php
$storee = new Store();

// $offer = $storee->getOffer($_GET['id']); 
$product = $storee->getProduct($_GET['id']); 
$store = $storee->getStore($offer['store_id']); 

?>
<div class="content mx-auto min-h-[calc(100vh-230px)] px-[16px] py-[15px] flex flex-wrap gap-2">
    <!-- navigation -->

    <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("Create Order")?></a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>

        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="/?r=store&id=<?=$product['store_id']?>&product=<?=$product['id']?>"> <?=translate($product['name'])?> </a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>

    <!-- profile user search categories and advanced search -->

    <?
    include("profile_action.php");
    ?>

    <div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-4 text-abacus text-xs">
        
        <div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 rounded-md flex items-center justify-center gap-2">
            <i class="gg-shopping-cart"></i> <?=translate("Purchase Item")?>
        </div>

        <div class="flex flex-col items-center w-full mx-auto gap-2 px-5 py-2 my-2 text-abacus border-solid border-border2 hover:border-abacus2 rounded-md border">
            <div class="grid grid-cols-[80px,auto] items-center gap-3 p-1">
                <a class="bg-hover rounded-md p-1 border-solid border-[1px] border-border w-[80px] mx-auto" href="/?r=store&id=<?=$product['store_id']?>&product=<?=$product['id']?>">
                    <img
                        class="rounded-md"
                        src="/uploads/products/<?=$product['avatar']?>"
                        alt=""
                        width="70"
                        height="70"
                    />
                </a>

                <div class="p-3 rounded-md bg-abacus bg-opacity-5">
                    <a class="font-bold text-base leading-tight" href="/?r=store&id=<?=$product['store_id']?>&product=<?=$product['id']?>"><?=translate($product['name'])?></a>

                    <div><b><?=translate("Price")?>:</b> <b class="text-black"><?php echo number_format($product['price'], 2, '.', ','); ?> USD</b></div>
                    <div><b><?=translate("Category")?>:</b> <b class="text-black"><?=translate($product['category_name'])?></b></div>
                    <div><b><?=translate("Sold")?>:</b> <b class="text-black"><?=translate($product['sold'])?></b> <?
                    $units[1] = "g";   // grams
                    $units[2] = "mg";  // milligrams
                    $units[3] = "ml";  // milliliters
                    $units[4] = "pcs"; // pieces
                    echo translate($units[$product['unit']]);

                ?></div>
                    <div><b><?=translate("Rating")?>:</b> <b class="text-black"><span class="text-white <?= getRatingClass($product['average_rating_percentage']) ?> rounded-md px-1">
    <?= round($product['average_rating_percentage'], 2) ?> %
</span></b></div>
                </div>
            </div>

            <div class="border-solid border-0 border-b border-abacus2 p-2 mx-auto text-base uppercase font-bold text-center w-full mt-5"><?=translate("Confirm order")?></div>

            <div class="space-y-2 w-full relative">
                <div class="bg-abacus font-bold bg-opacity-10 w-[fit-content] mx-auto px-2 py-1 rounded"><?=translate("It is time to confirm your order.")?></div>

                <form class="grid grid-cols-[110px,auto] items-center gap-y-2" method="post">
                    <input type="hidden" name="product_id" value="<?=$product['id']?>">
                    <div class="font-bold"><?=translate("Unit Sale Price")?>:</div>
                    <div class="text-black"><?=translate("USD")?> <?php echo number_format($product['price'], 2, '.', ','); ?></div>

                    <div class="font-bold"><?=translate("Quantity")?>:</div>
                    <div class="text-black"><?
                    $units[1] = "g";   // grams
                    $units[2] = "mg";  // milligrams
                    $units[3] = "ml";  // milliliters
                    $units[4] = "pcs"; // pieces
                    echo $product['quantity']." ".translate($units[$product['unit']]);

                ?></div>

                    <div class="font-bold"><?=translate("Order Total")?>:</div>
                    <div class="text-black"><?=translate("USD")?> <?php echo number_format($product['price'], 2, '.', ','); ?></div>

                    <div class="font-bold"><?=translate("Payment Method")?>:</div>
                    <div class="flex items-center gap-1">
                        <select name="payment" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full xl15:w-max bg-white">
                            <option value="1"><?=translate("Escrow")?></option>
                        </select>
                    </div>

                    <div class="col-span-2 font-bold mt-3"><?=translate("Note or Shipping Address")?>:</div>

                    <textarea
                        placeholder="<?=translate("Shipping address or encrypted message to the vendor goes here. If you are buying a physical product and you do not send an encrypted message, it will be encrypted automatically. Although we will always recommend you to encrypt manually your address.")?>"
                        name="shipping_address"
                        class="col-span-2 border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] w-full hover:border-abacus2 text-abacus h-28"
                    ></textarea>

                    <div id="pgp" class="col-span-2 font-bold mt-3"><?=translate("Vendor's Policy")?>:</div>

                    <textarea readonly="" class="col-span-2 border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] w-full hover:border-abacus2 text-abacus h-56"><?=$settings['vendor_policy']?></textarea>

                    <div class="flex flex-col items-center col-span-2 gap-1 border-solid border border-border2 hover:border-abacus2 w-[fit-content] mx-auto rounded-md my-5 mt-8 p-3 group">
                        <div class="w-[fit-content] -mt-8 text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 rounded-md flex items-center justify-center gap-2">
                            <div class="group-hover:-rotate-6"><i class="gg-shopping-cart"></i></div>
                            <?=translate("Purchase Item")?>
                        </div>

                        <label class="px-2 uppercase py-1 flex w-max items-center gap-1 rounded col-span-2 ml-5 mt-2 border-solid border border-border2 focus-within:border-abacus2">
                            <input required class="peer" type="checkbox" name="vendor_policy" value="1" />
                            <div class="peer-checked:font-bold"><?=translate("I accept vendor Policy")?></div>
                        </label>

                        <div class="flex items-center gap-1">
                            <div class="font-bold"><?=translate("Your Pin")?>:</div>
                            <input name="pincode" id="pincode" required type="password" placeholder="<?=translate("Your Pin")?>" class="w-24 border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus bg-white" />
                        </div>

                        <?
                        if($product['price'] > $user['balance']) {
                            ?>
                            <div class="w-full">
                            <p class="error"><?=translate("You do not have enough money to buy this product.")?></p>
                        </div>
                            <?
                        }
                        ?>

                        <div class="flex mx-auto gap-2 py-2 px-2 hover:scale-105">
                            <input
                            id="confirmBuy"
                                name="confirm_purchase"
                                type="button"
                                value="<?=translate("Buy")?>"
                                formmethod="post"
                                class="w-max bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto flex items-center gap-2"
                            />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js" integrity="sha512-SOoMq8xVzqCe9ltHFsl/NBPYTXbFSZI6djTMcgG/haIFHiJpsvTQn0KDCEv8wWJFu/cikwKJ4t2v1KbxiDntCg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<style>
    .offer {

    padding: 10px;
    background: white;


    }
    @media (max-width: 650px) {
        .sm-mx-auto {
            margin: 0 auto
        }
        .sm-mx-auto > img {
            text-align: center;
            margin: 0 auto;
            margin-bottom: 15px;
        }
    }

.shadow-lg {
    border-style: solid;
  box-shadow: 0 0 9px #e8e8e8 !important;
  border-width: 1px;
}

b{font-weight:700;}

.btn{display:inline-block;margin-bottom:0;font-weight:400;text-align:center;vertical-align:middle;cursor:pointer;background-image:none;border:1px solid transparent;white-space:nowrap;padding:6px 12px;font-size:14px;line-height:1.42857;border-radius:4px;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;}
.btn:active:focus,.btn:focus{outline:thin dotted;outline:5px auto -webkit-focus-ring-color;outline-offset:-2px;}
.btn:focus,.btn:hover{color:#a0a0a0;text-decoration:none;}
.btn:active{outline:0;background-image:none;box-shadow:inset 0 3px 5px rgba(0,0,0,.125);}
.btn-primary{color:#fff;background-color:#144827;border-color:#0e341c;}
.btn-primary:active,.btn-primary:focus,.btn-primary:hover{color:#fff;background-color:#092011;border-color:#010402;}
.btn-primary:active{background-image:none;}
.btn-sm{padding:5px 10px;font-size:12px;line-height:1.5;border-radius:3px;}
:focus{outline:none!important;}
.order_foot:after{clear:both;display:block;content:"";}
.order_foot>*{vertical-align:top;margin-right:13px;}
.order_foot__price{display:inline-block;height:48px;padding:11px 20px;line-height:24px;font-size:18px;font-weight:700;}
.widget_balance{display:inline-block;border-radius:2px;height:48px;padding:9px;}
.widget_balance>span{padding:4px;display:inline-block;vertical-align:middle;}
.widget_balance>.btn{margin-left:15px;}
@media screen and (max-width:860px){
.order_foot>*{margin-top:10px;}
}
@media screen and (max-width:530px){
.widget_balance{margin-right:0;padding:0;background:none;height:auto;}
.widget_balance>span{padding:0;margin:10px 10px 10px 0;}
.widget_balance>.btn{margin-left:0;}
}
</style>




<style> 
    @media(min-width: 650px) {
        .rules {
        /* line-height: 40px */
    }
    }
</style>