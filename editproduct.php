<?php
$storee = new Store();
$product = $storee->getProduct($_GET['id']);
$store = $storee->getStore($product['store_id']); 

if($store['owner_id'] != $_SESSION['user_id']) {
    ?>
    Error
    <?php
    return 1;
}

if(isset($_POST['deletePhoto'])) {
    $deleteValue = $_POST['deletePhoto']; 

    $photos = json_decode($product['photos'], true);
    $photos = array_filter($photos, function($photo) use ($deleteValue) {
        return $photo !== $deleteValue;
    });
    $photos = json_encode(array_values($photos)); 

    $storee->updatePhotos($product['id'], $photos);
    exit(); 
}

?>

<section class="py-8 px-4 bg-color2">
    <div class=" mt-4 ">

<div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md mb-10"><?php echo translate('Editing a product'); ?></div>

        <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveProduct'])) {
                $id = $_POST['id'];
                $name = $_POST['name'];
                $shortdescription = $_POST['shortdescription'];
                $description = $_POST['description'];
                $avatar = $_FILES['avatar'];
                $photos = $_FILES['photos'];
                $category = $_POST['category'];
                $features = $_POST['features'];


                $quantity = $_POST['quantity'];
                $unit = $_POST['unit'];
                $hiding = $_POST['hiding'];
                            
                $price = $_POST['price'];
                $city = htmlspecialchars($_POST['city']);

                try {
                    $productAdded = $storee->updateProduct($id, $name, $shortdescription, $description, $avatar, $photos, $category, $price, $city, $quantity, $unit, $hiding, $features);
                    if ($productAdded) {
                        alert("success", translate("The product has been saved successfully."));
                        ?>
                        <script>   
                            setTimeout(function() {
                                location = "/?r=store&id=<?php echo $store['id']?>";
                            }, 1000);
                        </script>
                        <?php
                    } else { 
                        alert("warning", translate("There was an error adding the product"));
                    }
                } catch (Exception $e) {
                    alert("warning", $e->getMessage());
                }                
            }
        ?>

        <form id="set-pr-l" method="post" enctype="multipart/form-data">
    <input type="hidden" name="saveProduct">
    <input type="hidden" name="id" value="<?php echo $product['id']?>">
<div id="set-pr-l" class="grid grid-cols-[100px,calc(100%-100px)] gap-y-2 items-center" style="row-gap: 1.25rem;align-items: start;">
    <span class="font-bold"><?php echo translate('Product Name'); ?>:</span>
    <input name="name" value="<?php echo $product['name']?>" id="productName" required class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" type="text" placeholder="<?php echo translate('Enter product name'); ?>">

    <span class="font-bold"><?php echo translate('Short Product Description'); ?>:</span>
    <textarea name="shortdescription" maxlength="100" required class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full h-40" placeholder="<?php echo translate('Enter short product description'); ?>"><?php echo $product['shortdescription']?></textarea>

    <span class="font-bold"><?php echo translate('Product Description'); ?>:</span>
    <textarea name="description" maxlength="1000" required class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full h-40" placeholder="<?php echo translate('Enter product description'); ?>"><?php echo $product['description']?></textarea>

    <span class="font-bold"><?php echo translate('Product Image'); ?>:</span>
    <div>
        <!-- <img class="w-full h-48 object-cover mb-3" style="width: 110px;height: 100px;" src="/uploads/products/<?php echo $product['avatar']?>" alt=""> -->
        <input name="avatar" id="productImage" class="rounded-md px-2 py-[4px] hover:border-abacus2 text-abacus" type="file">
    </div>

    <span class="font-bold"><?php echo translate('Additional Product Images'); ?>:</span>
    <div>
        <?php
        $photos = json_decode($product['photos']);
        foreach($photos as $photo) {
            ?>
            <div title="<?php echo translate('Delete'); ?> <?php echo $photo?>" class="inline deleteImage" data-image="<?php echo $photo?>">
                <img class="inline h-48 object-cover m-3" style="width: 110px;height: 100px;" src="/uploads/products/<?php echo $photo?>" alt="">
            </div>
            <?php
        }
        ?>
        <input name="photos[]" id="additionalImages" class="rounded-md px-2 py-[4px] hover:border-abacus2 text-abacus w-full" type="file" multiple>
    </div>


            <span class="font-bold"><?php echo translate('Country'); ?>:</span>
        <select name="city" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Country'); ?> - </option>
            <?php
                $id = 0;
                include($_SERVER['DOCUMENT_ROOT'].'/cities.php');

                foreach($cities as $city) {
                    ?>
                    <option <?php if($id == $product['city']) echo "selected"?> value='<?php echo $id?>'><?php echo $city;?></option>
                    <?php
                    $id++;
                }
            ?>
        </select>



    <span class="font-bold"><?php echo translate('Category'); ?>:</span>
    <select name="category" required class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus bg-white">
        <option value=""> - <?php echo translate('Select category'); ?> - </option>
        <?php
            $categories = $storee->getCategories();
            foreach($categories as $category) {
                ?>
                <option <?php if($product['category'] == $category['id']) echo "selected"?> value='<?php echo $category['id']?>'> - <?php echo $category['name'.($_SESSION['lang'] == "ru" ? "" : ("_".$_SESSION['lang']))]?></option>
                <?php
                foreach($category['children'] as $sub) {
                    ?>
                    <option <?php if($product['category'] == $sub['id']) echo "selected"?> value='<?php echo $sub['id']?>'> -- <?php echo $sub['name']?></option>
                    <?php
                }
            }
        ?>
    </select>



            <!-- Delivery Service -->
        <span class="font-bold"><?php echo translate('Delivery service'); ?>:</span>
        <select name="hiding" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Delivery service'); ?> - </option>
            <option value="1" <?if($product['hiding'] == 1) echo "selected";?>><?php echo translate('Mail delivery'); ?></option>
        </select>


        <!-- Quantity -->
        <span class="font-bold"><?php echo translate('Quantity'); ?>:</span>
        <input value="<?=$product['quantity']?>" name="quantity" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline" type="number">

        <span class="font-bold"><?php echo translate('Unit'); ?>:</span>
        <select name="unit" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline bg-white">
            <option value=""> - <?php echo translate('Select Unit'); ?> - </option>
            <option value="1" <?if($product['unit'] == 1) echo "selected";?>><?php echo translate('g'); ?></option>
            <option value="2" <?if($product['unit'] == 2) echo "selected";?>><?php echo translate('mg'); ?></option>
            <option value="3" <?if($product['unit'] == 3) echo "selected";?>><?php echo translate('ml'); ?></option>
            <option value="4" <?if($product['unit'] == 4) echo "selected";?>><?php echo translate('pcs'); ?></option>
        </select>



        <span class="font-bold"><?php echo translate('Price, USD'); ?>:</span>
        <input name="price" value="<?=$product['price']?>" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline" type="number">



        <span class="font-bold"><?php echo translate('Features'); ?>:</span>
        <div>
            <div class="col-span-2 text-right">
                <div id="functionsList" class=""></div>

                <!-- Кнопка для открытия модального окна -->
                
            </div><button type="button" class="bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold" onclick="openModal()">
                    + <?php echo translate('Add features'); ?>
                </button>
        </div>

        <input type="hidden" name="features" value="">




    <!-- <span class="font-bold"><?php echo translate('Change avatar'); ?>:</span>
    <input id="avatar" name="avatar" type="file" class="rounded-md px-2 py-[4px] hover:border-abacus2 text-abacus">
 -->
    <div class="col-span-2 text-right">
        <center><button type="submit" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto">
            <?php echo translate('Save Changes'); ?>
        </button></center>

    </div>
    </div>
</form>

    </div>
</section>

<div class="custom-modal-overlay hidden" id="myModal">
    <div class="custom-modal-container">
        <div class="custom-modal-header">
            <h3 class="custom-modal-title"><?php echo translate('Add features') ?></h3>
        </div>
        <form id="functionForm">
            <div id="functionFields" class="custom-modal-body">
                <!-- Поля добавляются здесь через JS -->
            </div>

            <div class="custom-modal-footer">
                
                <button type="button" class="custom-button-add  bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold" onclick="addFunctionField()">+ <?=translate("Add")?></button>
            </div>
            
            <div class="custom-modal-footer">
                <button type="button" class="custom-button-submit  bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase" onclick="saveFunctions()"><?php echo translate('Save') ?></button>
                <button type="button" class="custom-button-cancel  bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase" onclick="closeModal()"><?php echo translate('Cancel') ?></button>
            </div>
        </form>
    </div>
</div>



<script>
let functionsList = <?=(!strlen($product['features']) ? "[]" : $product['features'])?>;
// const fields_tmp = document.querySelectorAll('#functionFields > div');

const mainFormContainer2 = document.getElementById('functionsList');
mainFormContainer2.innerHTML = '';

functionsList.forEach((func, index) => {
    const listItem = document.createElement('div');
    listItem.classList.add('flex', 'justify-between', 'items-center', 'mb-2');

    const nameSpan = document.createElement('span');
    nameSpan.innerText = `${func.name}: ${func.value}`;
    listItem.appendChild(nameSpan);

    mainFormContainer2.appendChild(listItem);
});
$("[name='features']").val(JSON.stringify(functionsList));

function addFunctionField(name = '', value = '') {
    const container = document.getElementById('functionFields');

    const fieldContainer = document.createElement('div');
    fieldContainer.classList.add('grid', 'grid-cols-[1fr_1fr_auto]', 'gap-x-2', 'mb-2');
    fieldContainer.style.display = "flex";
    fieldContainer.style.justifyContent = "space-between";

    const nameField = document.createElement('input');
    nameField.type = 'text';
    nameField.placeholder = '<?=translate("Name")?>';
    nameField.value = name;
    nameField.classList.add('border-solid', 'border', 'rounded', 'p-2');
    fieldContainer.appendChild(nameField);

    const valueField = document.createElement('input');
    valueField.type = 'text';
    valueField.placeholder = '<?=translate("Description")?>';
    valueField.value = value;
    valueField.classList.add('border-solid', 'border', 'rounded', 'p-2');
    fieldContainer.appendChild(valueField);

    const removeButton = document.createElement('button');
    removeButton.innerText = '- <?=translate("Remove")?>';
    removeButton.type = 'button';
    removeButton.classList.add('text-red-500', 'ml-2', 'bg-abacus2', 'hover:bg-abacus', 'text-white', 'px-2', 'py-1', 'rounded-md', 'border-0', 'font-bold');
    removeButton.onclick = function() {
        container.removeChild(fieldContainer);
    };
    fieldContainer.appendChild(removeButton);

    container.appendChild(fieldContainer);
}

function saveFunctions() {
    functionsList = [];
    const fields = document.querySelectorAll('#functionFields > div');

    fields.forEach(field => {
        const nameField = field.querySelector('input[type="text"]:nth-child(1)');
        const valueField = field.querySelector('input[type="text"]:nth-child(2)');
        const name = nameField.value;
        const value = valueField.value;
        if (name && value) {
            functionsList.push({ name, value });
        }
    });

    $("[name='features']").val(JSON.stringify(functionsList));

    updateMainForm();
    closeModal();
}


function updateMainForm() {
    const mainFormContainer = document.getElementById('functionsList');
    mainFormContainer.innerHTML = '';

    functionsList.forEach((func, index) => {
        const listItem = document.createElement('div');
        listItem.classList.add('flex', 'justify-between', 'items-center', 'mb-2');

        const nameSpan = document.createElement('span');
        nameSpan.innerText = `${func.name}: ${func.value}`;
        listItem.appendChild(nameSpan);

        mainFormContainer.appendChild(listItem);
    });
}

function openModal() {
    const modal = document.getElementById('myModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);

    // Очищаем контейнер полей перед добавлением
    const container = document.getElementById('functionFields');
    container.innerHTML = '';

    // Добавляем поля в модальное окно на основе существующих данных
    functionsList.forEach((func) => {
        addFunctionField(func.name, func.value);
    });
}


function closeModal() {
    const modal = document.getElementById('myModal');
    modal.classList.remove('show');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300); 
}
</script>



<style>
    .deleteImage {
        transition: 300ms;
    }
    .deleteImage:hover {
        cursor: pointer;
        opacity: 0.7;
    }

    .deleteImage:hover:before {
        width: 20px;
        height: 20px;
        line-height: 20px;
        text-align: center;
        color: red;
        z-index: 99;
        background-color: white;
        position: absolute;
        content: 'x';
    }
</style>

<script>
    $(".deleteImage").on("click", function() {
        $file = $(this).attr('data-image');
        $t = this;
        
        if(confirm('<?php echo translate("Delete file"); ?> ' + $file + '?')) {
            $.ajax({
                url: "/?r=editproduct&id=<?php echo $_GET['id']?>",
                method: 'POST',
                data: { deletePhoto: $file },
                success: function(response) {
                    $($t).remove();
                    console.log(response);
                }
            });
        }
    });
</script>
