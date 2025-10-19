
            <div class="w-full space-y-3">
                <div class="p-2 flex-col 2xl:flex-row flex-wrap grid grid-cols-1 2xl:grid-cols-[250px,auto] 45xl:grid-cols-[250px,500px,auto] w-full rounded-md 2xl:gap-3 border-solid border border-border hover:border-abacus2 group">
                    <!-- photos -->

                    <div class="w-full 2xl:w-[250px] mx-auto 2xl:mx-0 flex flex-col justify-evenly"><!-- HTML -->
<!-- HTML -->
<!-- HTML -->
<div class="slider">
    <!-- Radio buttons for each image -->
    <?php
    $photos = json_decode($product['photos']);
    $id = 1;

    echo '<input type="radio" style="display:none" id="in'.$id.'" name="slider" checked>';
   
    $id++;
    foreach ($photos as $photo) {
        echo '<input type="radio" style="display:none" id="in'.$id.'" name="slider">';
        $id++;
    }
    ?>

    <!-- Main image container -->
    <div class="image-container">
        <?php
        $id = 1;

        $src = '/uploads/products/' . $product['avatar'];
        echo '<img id="img'.$id.'" src="'.$src.'" alt="" style="cursor: pointer" onclick="openImageInNewTab(\''.$src.'\')">';
        $id++;

        foreach ($photos as $photo) {
            $src = '/uploads/products/' . $photo;
            echo '<img id="img'.$id.'" src="'.$src.'" alt="" style="cursor: pointer" onclick="openImageInNewTab(\''.$src.'\')">';
            $id++;
        }
        ?>

        <script>
            function openImageInNewTab(src) {
                window.open(src, '_blank');
            }
        </script>
    </div>

    <!-- Thumbnail menu -->
    <div class="thumbnail-container">
        <?php
        $id = 1;

        $src = '/uploads/products/' . $product['avatar'];
        echo '<label for="in'.$id.'" class="thumbnail">';
        echo '<img class="w-[40px] bg-abacus p-0.5 rounded-md" src="'.$src.'" alt="" />';
        echo '</label>';
        $id++;

        foreach ($photos as $photo) {
            $src = '/uploads/products/' . $photo;
            echo '<label for="in'.$id.'" class="thumbnail">';
            echo '<img class="w-[40px] bg-abacus p-0.5 rounded-md" src="'.$src.'" alt="" />';
            echo '</label>';
            $id++;
        }
        ?>
    </div>
</div>

<!-- CSS -->
<style>
    .slider {
        position: relative;
        width: 100%;
    }

    .image-container {
        width: 100%;
        overflow: hidden;
    }

    .image-container img {
        display: none;
        width: 100%;
        height: auto;
    }

    #in1:checked ~ .image-container #img1,
    #in2:checked ~ .image-container #img2,
    #in3:checked ~ .image-container #img3,
    #in4:checked ~ .image-container #img4,
    #in5:checked ~ .image-container #img5,
    #in6:checked ~ .image-container #img6,
    #in7:checked ~ .image-container #img7,
    #in8:checked ~ .image-container #img8,
    #in9:checked ~ .image-container #img9,
    #in10:checked ~ .image-container #img10,
    #in11:checked ~ .image-container #img11 {
        display: block;
    }

    .thumbnail-container {
        display: flex;
        overflow-x: auto;
        white-space: nowrap;
        padding: 10px 0;
        gap: 5px;
    }

    .thumbnail {
        cursor: pointer;
        display: inline-block;
        width: 50px; /* Adjust size as needed */
        height: 50px; /* Adjust size as needed */
    }

    .thumbnail img {
        width: 100%;
        height: auto;
        opacity: 0.5;
        transition: opacity 0.3s;
    }

    .thumbnail img:hover,
    #in1:checked ~ .thumbnail-container #lb-1 img,
    #in2:checked ~ .thumbnail-container #lb-2 img,
    #in3:checked ~ .thumbnail-container #lb-3 img,
    #in4:checked ~ .thumbnail-container #lb-4 img,
    #in5:checked ~ .thumbnail-container #lb-5 img,
    #in6:checked ~ .thumbnail-container #lb-6 img,
    #in7:checked ~ .thumbnail-container #lb-7 img,
    #in8:checked ~ .thumbnail-container #lb-8 img,
    #in9:checked ~ .thumbnail-container #lb-9 img,
    #in10:checked ~ .thumbnail-container #lb-10 img,
    #in11:checked ~ .thumbnail-container #lb-11 img,
    #in12:checked ~ .thumbnail-container #lb-12 img {
        opacity: 1;
    }
</style>

</div>

                    <!-- product info -->

                    <div class="2xl:self-start w-full h-full">
    <form class="w-full rounded-md px-2 py-1 flex flex-col justify-center gap-x-2 gap-y-0.5 h-full" style="    row-gap: 0.725rem;" action="/" method="get">
        <!-- product name -->
        <input type="hidden" name="r" value="buy">
        <input type="hidden" name="id" value="<?=$product['id']?>">

        <div class="w-full flex gap-0.5 items-center text-sm font-bold justify-center 2xl:justify-start py-1 leading-tight">
            <?=translate('Product Name')?>: <?=$product['name']?>
        </div>
        <!-- feedback rating -->
        <div class="w-full flex items-center justify-center 2xl:justify-start gap-2 font-bold">
            <div class="bg-abacus rounded-md px-1 py-0.5 text-white"><?=translate('Item Price')?>:</div>
            <div class="flex items-center text-black">
                <div>USD <?=$product['price']?></div>
            </div>
        </div>

        <div class="w-full flex flex-wrap items-center justify-center 2xl:justify-start gap-1">
            <div class="rounded bg-abacus text-white px-1 py-0.5 flex items-center font-bold"><?=translate('Item Rating')?>:</div>
            <span class="rounded text-abacus px-1 flex items-center">
                <?=print_rate($product['rate'])?>
                <div class="text-center text-black">&nbsp;|&nbsp;<b class="underline"><?=translate('Reviews')?></b></div>
            </span>
        </div>

        <!-- <div class="w-full flex flex-wrap items-center justify-center 2xl:justify-start gap-1">
            <div class="flex items-center gap-1">
                <div class="rounded bg-abacus text-white px-1 py-0.5 flex items-center font-bold"><?=translate('Deals')?>:</div>
                <div class="px-1 text-center flex text-black"><b class="underline"><?=$product['deals']?></b></div>
            </div>
        </div>
         -->
        <div class="w-full flex flex-wrap items-center justify-center 2xl:justify-start gap-1">
            <div class="flex items-center gap-1">
                <div class="rounded bg-abacus text-white px-1 py-0.5 flex items-center font-bold"><?=translate('Category')?>:</div>
                <div class="px-1 text-center flex text-black"><b class="underline"><?=$product['category_name']?></b></div>
            </div>
        </div>

        <div class="w-full flex flex-wrap items-center justify-center 2xl:justify-start gap-1">
            <div class="flex items-center gap-1">
                <div class="rounded bg-abacus text-white px-1 py-0.5 flex items-center font-bold"><?=translate('Sold')?>:</div>
                <div class="px-1 text-center flex text-black"><b class="underline"><?=$product['sold']?> <?
                    $units[1] = "g";   // grams
                    $units[2] = "mg";  // milligrams
                    $units[3] = "ml";  // milliliters
                    $units[4] = "pcs"; // pieces
                    echo " ".translate($units[$product['unit']]);

                ?></b> </div>
            </div>
        </div>


<div class="space-y-1.5">

                      


                      <style>
                        input#prlist1:checked ~ * #price-calc-fiat::after {
  content: "<?php echo number_format($product['price'], 2, '.', ','); ?>";
}

                        
                        input#prlist1:checked~* #price-calc-xmr::after {
                          content: "<?=round($root->convertToXMR(round($product['price'], 2)), 8);?>";
                        }
                        
                        input#prlist1:checked~* label[for="prlist1"] {
                          background-color: #047857;
                          border-color: #047857;
                          color: #fff;
                          font-weight: 700;
                          order: -99;
                          width: 100%;
                          animation: slctd 1s .2s ease-in-out forwards;
                        }
                        
                        @keyframes slctd {
                          0% {
                            transform: scale(1);
                          }
                          50% {
                            transform: scale(1.02);
                          }
                          100% {
                            transform: scale(1);
                          }
                        }
                        
                        input#prlist1:checked~* label[for="prlist1"] br {
                          display: none;
                        }
                      </style>

                      <input type="radio" id="prlist1" name="postageid" value="post1" class="hidden absolute" checked="checked">

                      <style>
                        input#prlist2:checked~* #price-calc-fiat::after {
                          content: "47.14";
                        }
                        
                        input#prlist2:checked~* #price-calc-btc::after {
                          content: "0.00076071";
                        }
                        
                        input#prlist2:checked~* #price-calc-xmr::after {
                          content: "0.28997762";
                        }
                        
                        input#prlist2:checked~* label[for="prlist2"] {
                          background-color: #047857;
                          border-color: #047857;
                          color: #fff;
                          font-weight: 700;
                          order: -99;
                          width: 100%;
                          animation: slctd 1s .2s ease-in-out forwards;
                        }
                        
                        @keyframes slctd {
                          0% {
                            transform: scale(1);
                          }
                          50% {
                            transform: scale(1.02);
                          }
                          100% {
                            transform: scale(1);
                          }
                        }
                        
                        input#prlist2:checked~* label[for="prlist2"] br {
                          display: none;
                        }
                      </style>

                      <input type="radio" id="prlist2" name="postageid" value="post2" class="hidden absolute">

                      <style>
                        input#prlist3:checked~* #price-calc-fiat::after {
                          content: "48.16";
                        }
                        
                        input#prlist3:checked~* #price-calc-btc::after {
                          content: "0.00077713";
                        }
                        
                        input#prlist3:checked~* #price-calc-xmr::after {
                          content: "0.29623613";
                        }
                        
                        input#prlist3:checked~* label[for="prlist3"] {
                          background-color: #047857;
                          border-color: #047857;
                          color: #fff;
                          font-weight: 700;
                          order: -99;
                          width: 100%;
                          animation: slctd 1s .2s ease-in-out forwards;
                        }
                        
                        @keyframes slctd {
                          0% {
                            transform: scale(1);
                          }
                          50% {
                            transform: scale(1.02);
                          }
                          100% {
                            transform: scale(1);
                          }
                        }
                        
                        input#prlist3:checked~* label[for="prlist3"] br {
                          display: none;
                        }
                      </style>

                      <input type="radio" id="prlist3" name="postageid" value="post3" class="hidden absolute">

                      <style>
                        input#prlist4:checked~* #price-calc-fiat::after {
                          content: "40.7";
                        }
                        
                        input#prlist4:checked~* #price-calc-btc::after {
                          content: "0.00065673";
                        }
                        
                        input#prlist4:checked~* #price-calc-xmr::after {
                          content: "0.25034039";
                        }
                        
                        input#prlist4:checked~* label[for="prlist4"] {
                          background-color: #047857;
                          border-color: #047857;
                          color: #fff;
                          font-weight: 700;
                          order: -99;
                          width: 100%;
                          animation: slctd 1s .2s ease-in-out forwards;
                        }
                        
                        @keyframes slctd {
                          0% {
                            transform: scale(1);
                          }
                          50% {
                            transform: scale(1.02);
                          }
                          100% {
                            transform: scale(1);
                          }
                        }
                        
                        input#prlist4:checked~* label[for="prlist4"] br {
                          display: none;
                        }
                      </style>

                      <input type="radio" id="prlist4" name="postageid" value="post4" class="hidden absolute">

                     <!--  <div class="flex flex-col h-7 relative">

                        <style>
                          input[id="expand"]:checked ~ * h2 {
                            display: block !important;
                          }
                        </style>

                        <input type="checkbox" id="expand" class="hidden absolute peer">

                        <label for="expand" class="anim anim-FadeIn h-full w-full fixed hidden peer-checked:block top-0 left-0 bg-transparent z-40">&nbsp;</label>

                        

                        <div class="relative peer-checked:hidden -top-7" style="width: -moz-available;">
                          <label class="absolute" for="expand" style="width: -moz-available;">
                            <i class="gg-chevron-down float-right text-white"></i>
                          </label>
                        </div>

                      </div> -->

                      <!-- listing prices -->

                      <div class="text-center flex flex-wrap justify-center gap-x-2 4xl:gap-x-6 gap-y-1">
                        <div class="w-full"><!-- 
                          <div class="bg-abacus text-white rounded px-1 py-0.5 w-max mx-auto font-bold"><?=translate("Price")?>:</div> -->
                        </div>

                        <div class="bg-abacus text-white flex items-center justify-center gap-1 pl-0.5 pr-2 py-0.5" style="border-radius: 20px 20px 20px 20px;">
                          <div class="w-[24px] h-[24px] overflow-hidden rounded-full flex justify-center">
                            <div class="flag-usd"></div>
                          </div>
                          <div id="price-calc-fiat" class="font-bold pl-3 -ml-3 pr-1 py-0.5 text-xs">USD
                          </div>
                        </div>

                        

                        <div id="price-calc-xmr" class="font-bold pl-0.5 pr-2 py-0.5 text-xs text-white bg-[#505050] flex items-center justify-center gap-1" style="border-radius: 20px 20px 20px 20px;">
                          <div class="xmr-icon rounded-full bg-white" style="width: 24px; height: 24px; margin-right: 3px; background-color: #fff !important;" alt="XMR"></div>MONERO
                        </div>

                        <div id="price-calc-fiat" class="font-bold pl-0.5 pr-2 py-0.5 text-xs text-white bg-[#505050] flex items-center justify-center gap-1" style="border-radius: 20px 20px 20px 20px;">
                          <div class="usdt-icon rounded-full bg-white" style="width: 24px; height: 24px; margin-right: 3px; background-color: #fff !important;" alt="USDT"></div>USDT
                        </div>

                      </div>

                    </div>
        <div class="lg:px-2 mt-2 text-center mx-auto">
            <button type="submit" class="h-6 flex items-center justify-center gap-2 hover:!gap-1 px-4 py-1 rounded bg-green-800 hover:bg-green-700 text-white border-transparent font-bold">
                <div class="btn-cart transform"><i class="gg-shopping-cart"></i></div>
                <?=translate('Buy')?>
            </button>
        </div>

        <?php if (isset($_SESSION['user_id']) && $store['owner_id'] == $_SESSION['user_id']) { ?>
            <div class="lg:px-10 mt-10">
                <a href="/?r=editproduct&id=<?php echo $product['id']?>" class="inline-block mt-2 bg-abacus2 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i style="margin-right: 10px;" class="icon-edit"></i><?=translate('Edit Product')?>
                </a>

                <a href="#" data-id="<?php echo $product['id']?>" class="inline-block mt-2 deleteProduct ml-2 bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i style="margin-right: 10px;" class="icon-trash"></i><?=translate('Remove Item')?>
                </a>
            </div>
        <?php } ?>
    </form>
</div>

<div class="2xl:col-span-full 45xl:col-span-1 flex flex-col self-center h-full gap-2 items-center 2xl:w-full 5xl:min-w-xl px-2 pb-1 pt-3 border-solid border-0 2xl:border-b-0 45xl:!border-l group-hover:border-abacus2 border-border ">

                  <div class="text-center font-bold text-sm bg-abacus text-white rounded-md w-full py-1"><?=translate("Short Product Description")?></div>

                  <div class="m-2 p-2 text-black"><?=str_replace("\n", "<br>", $product['shortdescription'])?></div>

                  <div class="items-center mx-auto w-full">
                    <div class="col-span-full mb-2">
                      <div class="text-center font-bold text-sm bg-abacus text-white rounded-md w-full py-1"><?=translate("Features")?></div>
                    </div>
<table style="all:unset">
  <?
  if(strlen($product['features']) > 5) {
      $features = json_decode($product['features'], true);
      foreach($features as $f) {
          ?>
          <tr>
              <td style="min-width: 150px;padding-top:10px"><div class="font-bold"><?=$f['name']?></div></td>
              <td style="padding-top:10px"><div class="text-black"><?=$f['value']?></div></td>
          </tr>
          <?
      }
  } else {
      ?><div class="text-center"><?=translate("No features")?></div><?
  }
  ?>
</table>


                  </div>

                </div>

                    

                    <!-- features and description -->

                    
                </div>
            </div>

            <style>
                button:hover div.btn-cart {
                    transform: rotate(-6deg);
                }

                input[id="tab1"]:checked ~ * label[for="tab1"],
                input[id="tab2"]:checked ~ * label[for="tab2"],
                input[id="tab3"]:checked ~ * label[for="tab3"],
                input[id="tab4"]:checked ~ * label[for="tab4"],
                input[id="tab5"]:checked ~ * label[for="tab5"],
                input[id="tab1"]:hover ~ * label[for="tab1"],
                input[id="tab2"]:hover ~ * label[for="tab2"],
                input[id="tab3"]:hover ~ * label[for="tab3"],
                input[id="tab4"]:hover ~ * label[for="tab4"],
                input[id="tab5"]:hover ~ * label[for="tab5"] {
                    font-weight: 700;
                    margin-bottom: -1px;
                    border-color: rgb(13, 110, 158);
                }

                /* dark theme */

                #theme:checked ~ * [id="tab1"]:checked ~ * label[for="tab1"],
                #theme:checked ~ * [id="tab2"]:checked ~ * label[for="tab2"],
                #theme:checked ~ * [id="tab3"]:checked ~ * label[for="tab3"],
                #theme:checked ~ * [id="tab4"]:checked ~ * label[for="tab4"],
                #theme:checked ~ * [id="tab5"]:checked ~ * label[for="tab5"],
                #theme:checked ~ * label[for="tab1"]:hover,
                #theme:checked ~ * label[for="tab2"]:hover,
                #theme:checked ~ * label[for="tab3"]:hover,
                #theme:checked ~ * label[for="tab4"]:hover,
                #theme:checked ~ * label[for="tab5"]:hover {
                    border-color: #3787b3 !important;
                }

                input[id="tab1"]:checked ~ * div[id="tab1"],
                input[id="tab2"]:checked ~ * div[id="tab2"],
                input[id="tab3"]:checked ~ * div[id="tab3"],
                input[id="tab4"]:checked ~ * div[id="tab4"],
                input[id="tab5"]:checked ~ * div[id="tab5"] {
                    display: flex;
                    width: 100%;
                }
            </style>

            <input type="radio" id="tab1" name="orders" class="absolute hidden" checked="checked" />
            <input type="radio" id="tab2" name="orders" class="absolute hidden" />
            <input type="radio" id="tab3" name="orders" class="absolute hidden" />
            <input type="radio" id="tab4" name="orders" class="absolute hidden" />
            <input type="radio" id="tab5" name="orders" class="absolute hidden" />

            <div class="">
    <!-- LISTING MENU -->
    <div class="px-5 pb-3 4xl:py-0 flex flex-wrap 4xl:flex-nowrap gap-2 justify-center 4xl:justify-start">
        <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none" for="tab1"><?= translate('DESCRIPTION') ?></label>
        <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none" for="tab2"><?= translate('FEEDBACK') ?></label>
        <!-- <label class="px-5 py-3 flex items-center border-solid 4xl:border-b-0 bg-white border border-border rounded-md 4xl:rounded-b-none" for="tab3"><?= translate('REFUND_POLICY') ?></label> -->
    </div>

    <div class="bg-white border-solid border-[1px] border-abacus2 rounded-md px-[5px] py-3">
        <!-- tab1 DESCRIPTION -->
        <div id="tab1" class="hidden gap-2 flex-col w-0 p-3 anim anim-FadeIn">
            <!-- tab1 content -->
            <div class="w-full flex flex-col items-center justify-center gap-2 py-2">
                <h2 class="text-abacus"><?= translate('Product_Description') ?></h2>
                <div class="text-xs w-full text-left text-black" id="description-translate">
                    <?=$product['description']?>
                </div>
            </div>

           <a href="#" id="translateButton" class="text-blue-500 hover:underline"><?=translate("Translate")?></a>


        </div>

        <style type="text/css">
         
    #translateButton {
        display: inline-block;
        margin-left: auto;
        font-size: 14px;
        text-decoration: none;
        color: #007bff;
    }

    #translateButton:hover {
        text-decoration: underline;
    }

        </style>
<script>
    document.getElementById('translateButton').addEventListener('click', async () => {
        const targetLang = '<?= $_SESSION['lang'] ?>'; // Получаем язык из PHP сессии
        const textElements = document.querySelectorAll('#description-translate');
        
        for (const element of textElements) {
            const originalText = element.textContent;
            console.log(originalText);
            const translatedText = await translateText(originalText, targetLang);
            
            if (translatedText) {
                element.textContent = translatedText;
            }
        }
    });
</script>

        <!-- tab2 FEEDBACK -->
        <div id="tab2" class="hidden gap-2 flex-col w-0 anim anim-FadeIn">
            <!-- tab2 content -->
            <div class="mx-auto bg-white rounded-lg" style="    max-width: 810px;
    width: 100%;">
                <div class="block text-abacus font-bold text-xl py-10 px-10 mx-auto text-center text-abacus m-2"><?= translate('Latest_product_reviews') ?></div><br><br>
                <?php
                $stores = new Store();
                $reviewss = $stores->getReviewsFromProduct($product['id']);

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
    max-width: 42rem;<?php if($review['answerId']) { echo "    width: calc(100% - 165px);
    max-width: 42rem;
    margin-left: 106px;
    padding-bottom: 14px;"; }?>">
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


                <?php if(isset($_SESSION['user_id'])) {?>
        <div class="block text-gray-900 py-3 px-1 lg:py-3 lg:px-10  mx-auto bg-white">
            <div class="lx yx abj max-w-2xl mx-auto bg-white" style="padding: 11px; border-radius: 8px; padding-top: 15px;border-style: solid;
  border-width: 1px;">
                <div class="up"><img style="object-fit: cover;" class="lv nh rj ads" src="/uploads/avatars/<?php echo $user['avatar']?>" alt="" /></div>
                <div class="tq um">
                    <form action="#" class="ab" id="reviewsend1" enctype="multipart/form-data">
                        <div class="adg adt bbn bbt bbx bcf bgz bhe">
                            <label for="comment" class="t"><?=translate("Your review...")?></label>
                            <textarea rows="3" required name="comment" id="comment1" class="lu tn xt afa alm arq axv bgd bnc cid cif" placeholder="<?=translate("Your review..")?>"></textarea>
                            <div class="arv" aria-hidden="true">
                                <div class="asg">
                                    <div class="oi"></div>
                                </div>
                            </div>
                        </div>

                        <div class="block" style="top: -37px; position: relative;    overflow: hidden;" id="answerText1">
                            <span class="text-xs"><?=translate("Your rating: ")?></span>
                            <div class="ml-2 rating_star_grey inline" id="ratingStars1">
                                <select name="selectedRating" style="width: 40px;">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                            </div>
                            
                        </div>
                        <!-- <input type="hidden" id="selectedRating1" name="selectedRating" value="0" /> -->
                            <input type="hidden" id="answerId1" name="answerId" value="0" />
                            <input type="hidden" name="store_id" value="<?php echo $_GET['id']?>" />
                            <input type="hidden" name="product_id" value="<?php echo (isset($_GET['product']) ? $_GET['product'] : 0)?>" />
        
                        <div class="aa ao cc lx zf arv atm aua" style="padding-left: 0px;">
                            <div class="lx yz abk">
                                <div class="lx yz">
                                    <label for="file-upload1" class="cursor-pointer flex items-center space-x-2 text-xs">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="nz sb">
                                            <path
                                                fill-rule="evenodd"
                                                d="M15.621 4.379a3 3 0 00-4.242 0l-7 7a3 3 0 004.241 4.243h.001l.497-.5a.75.75 0 011.064 1.057l-.498.501-.002.002a4.5 4.5 0 01-6.364-6.364l7-7a4.5 4.5 0 016.368 6.36l-3.455 3.553A2.625 2.625 0 119.52 9.52l3.45-3.451a.75.75 0 111.061 1.06l-3.45 3.451a1.125 1.125 0 001.587 1.595l3.454-3.553a3 3 0 000-4.242z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span><?=translate("Select files")?></span>
                                    </label>
                                    <span id="file-count" class="text-gray-600 text-xs ml-3"></span>
                                    <input id="file-upload1" type="file" class="hidden" name="files[]" accept=".jpg, .png, .jpeg, .gif, .mpeg, .mp4, .avi, .mov, .wmv, .flv, .mkv" multiple />
                                </div>
                            </div>

                            <div class="up">
                                <button type="submit" class="bg-abacus2 text-white text-white py-1 px-3 rounded focus:outline-none focus:shadow-outline" style="font-size: 14px;border:none;border:unset">
                                    <svg style="margin-top: -3px; display: none;" class="animate-spin inline -ml-1 mr-1 h-4 w-4 text-white" id="send1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span style="font-variant: all-small-caps;color:white"><?=translate("Send review")?></span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="progress" style="display: none;">
                        <div class="progress-bar" role="progressbar" style="width: 0%; height: 5px; background: #3182ce; transition: 300ms; border-radius: 2px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                   

                    <script>
                        const ratingStars1 = document.getElementById("ratingStars1");
                        const stars1 = ratingStars1.querySelectorAll("i");
                        const ratingInput1 = document.getElementById("selectedRating1");

                        stars1.forEach((star, index) => {
                            star.addEventListener("click", () => {
                                const rating = index + 1;

                                // Установка класса 'active' для выбранной звездочки и удаление его у остальных
                                stars1.forEach((s, i) => {
                                    if (i < rating) {
                                        s.classList.add("active");
                                    } else {
                                        s.classList.remove("active");
                                    }
                                });

                                ratingInput1.value = rating; // Обновляем значение скрытого input
                            });
                        });
                    </script>

                    <script>
                        document.getElementById("file-upload1").addEventListener("change", function (event) {
                            const files = event.target.files;
                            const validExtensions = ["jpg", "png", "jpeg", "gif", "mpeg", "mp4", "avi", "mov", "wmv", "flv", "mkv"];
                            const invalidFiles = [];
                            const maxFilesAllowed = 10;

                            if (files.length > maxFilesAllowed) {
                                event.target.value = ""; // Сбрасываем значение input, чтобы файлы не загружались
                                alert(`Maximum number of files to upload - ${maxFilesAllowed}`);
                                return;
                            }

                            for (let i = 0; i < files.length; i++) {
                                const file = files[i];
                                const fileExtension = file.name.split(".").pop().toLowerCase();

                                if (!validExtensions.includes(fileExtension)) {
                                    invalidFiles.push(file.name);
                                }
                            }

                            if (invalidFiles.length > 0) {
                                event.target.value = ""; // Сбрасываем значение input, чтобы файлы не загружались
                                alert(`Invalid files: ${invalidFiles.join(", ")}`);
                                return;
                            }

                            const validFiles = Array.from(files).filter((file) => validExtensions.includes(file.name.split(".").pop().toLowerCase()));
                            document.getElementById("file-count").textContent = `Files selected: ${validFiles.length}`;
                        });
                    </script>
                </div>
            </div>
        </div>
        <?php
        }?>
            </div>
        </div>

        <!-- tab3 REFUND POLICY -->
        <div id="tab3" class="hidden gap-2 flex-col w-0 p-3 anim anim-FadeIn">
            <div class="w-full flex flex-col items-center justify-center gap-2 py-2">
                <h2 class="text-abacus"><?= translate('Refund_Policy') ?></h2>
                <div class="text-xs w-full text-left text-black"></div>
            </div>
        </div>

        <!-- tab4 HARM REDUCTION -->
    </div>
</div>


            <!-- more from this vendor -->

            <div class="w-full space-y-2">
    <div class="bg-abacus text-white text-base font-bold rounded-md w-full p-1 text-center"><?= translate('EVEN_MORE_FROM_THIS_STORE') ?></div>

    <div class="w-full flex overflow-x-scroll p-4 rounded-md border-solid border border-border" style="scrollbar-color: #084d71 #e6edf1;">

        <?
        $items = $stores->getProducts($_GET['id']); 
        foreach($items as $item) {
        ?>
        <div class="border-solid border-[1px] !border-border mx-[3px] my-[5px] rounded-md p-[6px] text-sm !grid grid-cols-1 grid-rows-[50px,135px] min-w-lg flex-1 w-11/12 max-h-[210px] 2xl:w-1/3 6xl:min-w-[15%] !bg-white hover:!bg-hover hover:!border-abacus2" style="max-width: 300px !important;">
                
            <div class="w-full border-solid border-gray-200 border-0 border-b-[1px] px-2 mb-1 pb-1 flex items-center flex-wrap">
                <a class="text-xs font-bold inline-block" href="/?r=store&id=<?=$item['store_id']?>&product=<?=$item['id']?>"><?=$item['name']?></a>
            </div>

            <div class="w-full grid grid-cols-[8.8em,auto]">
                <a class="w-[109px] h-[109px] m-auto" href="/?r=store&id=<?=$item['store_id']?>&product=<?=$item['id']?>">
                    <img class="group-hover:scale-110 w-[7.8em] h-[7.8em] inline-block mx-auto my-0 rounded-md" src="/uploads/products/<?=$item['avatar']?>">
                </a>
                <div class="px-2 flex flex-col text-abacus justify-evenly">
                    <div class="font-bold text-xs pb-1 border-solid border-0 py-[2px] border-b-[1px] flex flex-wrap text-black">
                        <?= translate('SOLD_BY') ?>: 
                        <a class="ml-1 font-normal" href="/?r=store&id=<?=$item['store_id']?>"><?=$item['store_name']?></a>
                    </div>

                    <div class="text-xs border-solid border-0 py-[2px] border-b-[1px] text-black">
                        <?= translate('VENDOR_LVL') ?>: 
                        <span class="rounded bg-lvl4 text-white px-1 py-[2px]"><?=$item['vendor_level']?></span>
                    </div>

                    <div class="text-xs border-solid border-0 py-[2px] border-b-[1px] text-black">
                        <?= translate('FEEDBACK') ?>: 
                        <span class="text-white <?= getRatingClass($item['average_rating_percentage']) ?> rounded-md px-1">
                            <?= round($item['average_rating_percentage'], 2) ?> %
                        </span>
                    </div>

                    <div class="grid grid-cols-[auto,auto,30px] gap-1 items-center justify-items-center">
                        <!-- <div class="text-center flex flex-col items-center justify-center">
                            <div class="text-xs text-black"><?= translate('SHIPS_FROM') ?>:</div>
                            <span class="px-0.5 py-0.5 max-w-[fit-content] mx-1 flex items-center rounded bg-abacus2 text-white text-[9px] leading-none break-normal font-bold">
                                <?= translate('GERMANY') ?>
                            </span>
                        </div> -->
                        
                        <div class="text-sm underline text-center text-black font-bold leading-none">USD <?=$item['price']?></div>

                        <a href="/?r=store&id=<?=$item['store_id']?>&product=<?=$item['id']?>" class="bg-abacus2 text-white hover:bg-abacus rounded text-sm w-max px-[2px] py-[4px] leading-none self-center">
                            <i class="gg-chevron-right"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <? } ?>
    </div>
</div>

        