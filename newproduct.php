<?php
$storee = new Store();
$store = $storee->getStore($_GET['store_id']); 

if($store['owner_id'] != $_SESSION['user_id']) {
    ?>
    Error
    <?php
    return 1;
}
?>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js" integrity="sha512-SOoMq8xVzqCe9ltHFsl/NBPYTXbFSZI6djTMcgG/haIFHiJpsvTQn0KDCEv8wWJFu/cikwKJ4t2v1KbxiDntCg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
<style>

.select2-container--default .select2-selection--single {
  
    height: 46px;
    line-height: 46px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
   
    height: 46px !important;
    line-height: 46px !important;
}


/* Change the caret down arrow symbol to white */
.select2-container--bootstrap-5 .select2-selection--single {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='white' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
}


</style>
<section class=" mx-auto py-8 px-4 bg-color2">
    <div class=" mt-4 p-4"><div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md mb-10"><?php echo translate('Create Product'); ?></div>
<div id="result"></div>

<?
if(isset($_GET['first'])) {
    alert("success", translate("Create your first product"));
}
?>

<form class="w-full" id="addProduct" method="post" enctype="multipart/form-data">
    <input type="hidden" name="addProduct">
    <input type="hidden" name="store_id" value="<?php echo $_GET['store_id']?>">

    <div id="set-pr-l" class="grid grid-cols-[100px,calc(100%-100px)] gap-y-2 items-center" style="row-gap: 1.25rem;align-items: start;">
        <!-- Product Name -->
        <span class="font-bold"><?php echo translate('Product Name'); ?>:</span>
        <input name="name" id="productName" required class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" type="text" placeholder="<?php echo translate('Enter product name'); ?>">

        <!-- Short Description -->
        <span class="font-bold"><?php echo translate('Short Product Description'); ?>:</span>
        <textarea maxlength="100" name="shortdescription" required id="productDescription" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" placeholder="<?php echo translate('Enter short product description'); ?>" rows="6"></textarea>

        <!-- Full Description -->
        <span class="font-bold"><?php echo translate('Product Description'); ?>:</span>
        <textarea name="description" maxlength="1000" required id="productDescription" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" placeholder="<?php echo translate('Enter product description'); ?>" rows="6"></textarea>

        <!-- Product Image -->
        <span class="font-bold"><?php echo translate('Product Image'); ?>:</span>
        <input name="avatar" id="productImage" required class="rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" type="file">

        <!-- Additional Product Images -->
        <span class="font-bold"><?php echo translate('Additional Product Images'); ?>:</span>
        <input name="photos[]" id="additionalImages" class="rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full" type="file" multiple>

        <!-- Country -->
        <span class="font-bold"><?php echo translate('Country'); ?>:</span>
        <select name="city" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Country'); ?> - </option>
            <?php
                $id = 0;
                include($_SERVER['DOCUMENT_ROOT'].'/cities.php');

                foreach($cities as $city) {
                    ?>
                    <option value='<?php echo $id?>'><?php echo $city;?></option>
                    <?php
                    $id++;
                }
            ?>
        </select>

        <!-- Category -->
        <span class="font-bold"><?php echo translate('Category'); ?>:</span>
        <select name="category" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Category'); ?> - </option>
            <?php
                $categories = $storee->getCategories();

                foreach($categories as $category) {
                    ?>
                    <option value='<?php echo $category['id']?>'> - <?php echo $category['name'.($_SESSION['lang'] == "ru" ? "" : ("_".$_SESSION['lang']))]?></option>
                    <?php

                    foreach($category['children'] as $sub) {
                        ?>
                        <option value='<?php echo $sub['id']?>'> -- <?php echo $sub['name']?></option>
                        <?php
                    }
                }
            ?>
        </select>

        <!-- Delivery Service -->
        <span class="font-bold"><?php echo translate('Delivery service'); ?>:</span>
        <select name="hiding" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Delivery service'); ?> - </option>
            <option value="1"><?php echo translate('Mail delivery'); ?></option>
        </select>

        <!-- Order Type -->
        <!-- <span class="font-bold"><?php echo translate('Order Type'); ?>:</span>
        <select name="type" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-full bg-white">
            <option value=""> - <?php echo translate('Select Order Type'); ?> - </option>
            <option value="1"><?php echo translate('Instant'); ?></option>
            <option value="2"><?php echo translate('Pre-order'); ?></option>
        </select> -->

        <!-- Quantity -->
        <span class="font-bold"><?php echo translate('Quantity'); ?>:</span>
        <input name="quantity" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline" type="number">

        <span class="font-bold"><?php echo translate('Unit'); ?>:</span>
<select name="unit" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline bg-white">
            <option value=""> - <?php echo translate('Select Unit'); ?> - </option>
            <option value="1"><?php echo translate('g'); ?></option>
            <option value="2"><?php echo translate('mg'); ?></option>
            <option value="3"><?php echo translate('ml'); ?></option>
            <option value="4"><?php echo translate('pcs'); ?></option>
        </select>
        <!-- Price -->
        <span class="font-bold"><?php echo translate('Price, USD'); ?>:</span>
        <input name="price"  required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-[4px] hover:border-abacus2 text-abacus w-25 inline" type="number">
       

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

        <!-- Progress Bar -->
        <div class="progress col-span-2 text-xs w-full px-3 py-1 rounded-md bg-abacus bg-opacity-10 border-solid border-[1px] border-border text-center" style="display: none;">
            <div class="progress-bar bg-primary-color" role="progressbar" style="width: 0%; height: 5px; transition: 300ms; border-radius: 2px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div><br>

        <!-- Submit Button -->
        <div class="col-span-2 text-right">
            <button type="submit" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto">
                <svg class="animate-spin mr-1 h-5 w-5 text-white" id="send" style="display:none; margin-top:-4px;width: 10px;height: 10px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" style="opacity: 0.25;"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg> <?php echo translate('Create Product'); ?>
            </button>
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
    $(".city").select2();
</script>



<script>
let functionsList = [];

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
        const name = field.children[0].value;
        const value = field.children[1].value;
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
}

function closeModal() {
    const modal = document.getElementById('myModal');
    modal.classList.remove('show');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300); 
}
</script>
