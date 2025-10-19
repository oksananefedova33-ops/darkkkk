<?php
$storee = new Store();
$store = $storee->getStore($_GET['store_id']); 

if($store['owner_id'] != $_SESSION['user_id']) {
    ?>
    <?php echo translate('Error'); ?>
    <?php
    return 1;
}
$product = $storee->getProduct($_GET['product']);

if($product['store_id'] != $_GET['store_id']) {
    ?>
    <?php echo translate('Error'); ?>
    <?php
    return 1;
}
?>
<style>
.select2-container--default .select2-selection--single {
    height: 46px;
    line-height: 46px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    height: 46px !important;
    line-height: 46px !important;
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js" integrity="sha512-SOoMq8xVzqCe9ltHFsl/NBPYTXbFSZI6djTMcgG/haIFHiJpsvTQn0KDCEv8wWJFu/cikwKJ4t2v1KbxiDntCg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<section class="container mx-auto py-8 px-4 bg-color2">
    <div class="container mx-auto mt-4 p-4">
        <h1 class="text-2xl font-bold mb-4"><?php echo translate('Create Offer'); ?></h1>
        <h4 style="font-size: 14px" class="text-2xl font-bold mb-4">
            <?php echo translate('Store'); ?>: <?php echo $store['name']?><br>
            <?php echo translate('Product'); ?>: <?php echo $product['name']?><br>
        </h4>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addProduct'])) {
            // Get data from the form
            $store_id = $_POST['store_id'];
            $product_id = $_POST['product_id'];
            $city = $_POST['city'];
            $hiding = $_POST['hiding'];
            $type = $_POST['type'];
            $quantity = $_POST['quantity'];
            $unit = $_POST['unit'];
            $amount = $_POST['amount'];

            // Create an instance of the Store class
            $store = new Store();

            // Call the addOffer method
            try {
                $productAdded = $store->addOffer($store_id, $product_id, $city, $type, $quantity, $unit, $amount, $hiding);
                if ($productAdded) {
                    // Product successfully added
                    alert("success", translate("Offer added"));
                    ?>
                    <script>   
                        setTimeout(function() {
                            location = "/?r=store&id=<?php echo $store_id?>&product=<?php echo $product_id?>";
                        }, 1000);
                    </script>
                    <?php
                } else {
                    // Error occurred while adding product
                    alert("warning", translate("An error occurred while adding the product"));
                }
            } catch (Exception $e) {
                alert("warning", $e->getMessage());
            }                
        }
        ?>

        <form class="w-full" method="post" enctype="multipart/form-data">
            <input type="hidden" name="addProduct">
            <input type="hidden" value="<?php echo $_GET['product'];?>" name="product_id">
            <input type="hidden" value="<?php echo $_GET['store_id'];?>" name="store_id">

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Country'); ?> <span style="color:red">*</span>
                    </label>
                    <select name="city" id="" required class="city max-w-lg appearance-none block w-full bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""><?php echo translate('- Select country -'); ?></option>
                        <?php
                        $id = 0;
                        include($_SERVER['DOCUMENT_ROOT'].'/cities.php');
                        foreach($cities as $city) {
                            ?>
                            <option value='<?php echo $id?>'><?php echo $city;?></option>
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
                        <option value=""><?php echo translate('- Select Delivery service -'); ?></option>
                        <option value="1"><?php echo translate('Mail delivery'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Order Type'); ?>
                    </label>
                    <select name="type" id="" class="max-w-lg appearance-none block w-full bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""><?php echo translate('- Select Order Type -'); ?></option>
                        <option value="1"><?php echo translate('Instant'); ?></option>
                        <option value="2"><?php echo translate('Pre-order'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Quantity'); ?>
                    </label>
                    <input name="quantity" id="" class="appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                    <select name="unit" id="" class="max-w-lg appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value=""><?php echo translate('- Select Unit -'); ?></option>
                        <option value="1"><?php echo translate('g'); ?></option>
                        <option value="2"><?php echo translate('mg'); ?></option>
                        <option value="3"><?php echo translate('ml'); ?></option>
                        <option value="4"><?php echo translate('pcs'); ?></option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray text-xs font-bold mb-2" for="grid-password">
                        <?php echo translate('Price, USD'); ?>
                    </label>
                    <input name="amount" id="" class="max-w-lg appearance-none inline w-25 bg-white text-gray-900 border border-color1 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-primary-color text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <?php echo translate('Create Offer'); ?>
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    $(".city").select2();
</script>
