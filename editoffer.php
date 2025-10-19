<?php
$storee = new Store();

$offer = $storee->getOffer($_GET['id']); 
$store = $storee->getStore($offer['store_id']); 

if($store['owner_id'] != $_SESSION['user_id']) {
    ?>
    Error
    <?php
    return 1; 
}
$product = $storee->getProduct($offer['product_id']);


if($product['store_id'] != $offer['store_id']) {
    ?>
    Error
    <?php
    return 1;
}
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js" integrity="sha512-SOoMq8xVzqCe9ltHFsl/NBPYTXbFSZI6djTMcgG/haIFHiJpsvTQn0KDCEv8wWJFu/cikwKJ4t2v1KbxiDntCg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<section class="container mx-auto py-8 px-4 bg-color2">     
    <div class="container mx-auto mt-4 p-4">
        <h1 class="text-2xl font-bold mb-4"><?php echo translate('Editing a offer'); ?></h1>
        <h4 style="font-size: 14px" class="text-2xl font-bold mb-4">
            <?php echo translate('Store'); ?>: <?php echo $store['name']?><br>    
            <?php echo translate('Product'); ?>: <?php echo $product['name']?><br>    
        </h4>

        <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editOffer'])) {
                $offer_id = $_POST['id'];
                $city = $_POST['city'];
                $hiding = $_POST['hiding'];
                $type = $_POST['type'];
                $quantity = $_POST['quantity'];
                $unit = $_POST['unit'];
                $amount = $_POST['amount'];

                $store = new Store();
 
                try { 
                    $productAdded = $store->updateOffer($city, $hiding, $type, $quantity, $unit, $amount, $offer_id);
                    if ($productAdded) {
                        alert("success", translate("Offer saved"));
                        ?>
                        <script>   
                            setTimeout(function() {
                                location = "/?r=store&id=<?php echo $offer['store_id']?>&product=<?php echo $product['id']?>";
                            }, 1000);
                        </script>
                        <?php
                    } else { 
                        alert("warning", translate("An error occurred while adding the product"));
                    }
                } catch (Exception $e) {
                    alert("warning", $e->getMessage());
                }                
            }
        ?>

        <form class="w-full" method="post" enctype="multipart/form-data">
            <input type="hidden" name="editOffer">
            <input type="hidden" value="<?php echo $offer['id'];?>" name="id">

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Location'); ?> <span style="color:red">*</span>
                    </label>
                    <select name="city" id="" required class="max-w-lg appearance-none block w-full bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""> - <?php echo translate('Select location'); ?> - </option>
                        <?php
                            $id = 0;
                            include($_SERVER['DOCUMENT_ROOT'].'/cities.php');
                            foreach($cities as $city) {
                                ?>
                                <option <?php if($offer['city'] == $id) echo "selected";?> value='<?php echo $id?>'><?php echo $city;?></option>
                                <?php
                                $id ++;
                            }
                        ?>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Delivery service'); ?> <span style="color:red">*</span>
                    </label>
                    <select name="hiding" required id="" class="max-w-lg appearance-none block w-full bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""> - <?php echo translate('Select delivery service'); ?> - </option>
                        <option <?php if($offer['hiding'] == 1) echo "selected";?> value="1"><?php echo translate('Mail delivery'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Order Type'); ?>
                    </label>
                    <select name="type" id="" class="max-w-lg appearance-none block w-full bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""> - <?php echo translate('Select order type'); ?> - </option>
                        <option <?php if($offer['type'] == 1) echo "selected";?> value="1"><?php echo translate('Instant'); ?></option>
                        <option <?php if($offer['type'] == 2) echo "selected";?> value="2"><?php echo translate('Pre-order'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Quantity'); ?>
                    </label>
                    <input name="quantity" value="<?php echo $offer['quantity'];?>" id="" class="appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                    <select name="unit" id="" class="max-w-lg appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""> - <?php echo translate('Select unit'); ?> - </option>
                        <option <?php if($offer['unit'] == 1) echo "selected";?> value="1"><?php echo translate('g'); ?></option>
                        <option <?php if($offer['unit'] == 2) echo "selected";?> value="2"><?php echo translate('mg'); ?></option>
                        <option <?php if($offer['unit'] == 3) echo "selected";?> value="3"><?php echo translate('ml'); ?></option>
                        <option <?php if($offer['unit'] == 4) echo "selected";?> value="4"><?php echo translate('pcs'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Price, USD'); ?>
                    </label>
                    <input name="amount" value="<?php echo $offer['amount'];?>" id="" class="max-w-lg appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-primary-color text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i class="icon-save"></i> <?php echo translate('Save changes'); ?>
                </button>
            </div>
        </form>
    </div>
</section>
