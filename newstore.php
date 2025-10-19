<style type="text/css">
    .mb-6 {
        margin-bottom: 20px;
    }
</style><section class=" py-8 px-4 bg-color2">
    <div class=" mt-4">


<div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md mb-10"><?php echo translate('Create Store'); ?></div>
        <div id="result"></div>

        <form class="w-full" method="post" id="createStore" enctype="multipart/form-data">
            <input type="hidden" name="createStore">

            <!-- Store Name -->
            <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Store Name'); ?></span>
                    <input id="storeName" name="name" type="text" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full" placeholder="<?php echo translate('Enter store name'); ?>">
                </div>
            </div>

            <!-- Logo -->
            <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Logo'); ?></span>
                    <input id="storeLogo" name="logo" type="file" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
                </div>
            </div>
            <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Category'); ?></span>
                    
                    <select name="category" required id="" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
                    <option value=""> - <?php echo translate('Select Category'); ?> - </option>
                    <?php
                    $stores = new Store();
                        $categories = $stores->getCategories();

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
                </div>
            </div>

            <!-- Header Image -->
<!--             <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Store Header'); ?></span>
                    <input id="storeHeader" name="header" type="file" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full">
                </div>
            </div> -->

            <!-- Short Description -->
            <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Short Description (up to 100 characters)'); ?></span>
                    <textarea id="shortDescription" name="shortdescription" maxlength="100" rows="4" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full" placeholder="<?php echo translate('Enter short description'); ?>"></textarea>
                </div>
            </div>

            <!-- Full Description -->
            <div class="flex flex-wrap gap-y-4 mb-6">
                <div class="w-full">
                    <span class="font-bold"><?php echo translate('Full Description'); ?></span>
                    <textarea id="fullDescription" name="description" rows="10" class="border-solid rounded-md border-[1px] border-border2 px-2 py-2 hover:border-abacus2 text-abacus w-full" placeholder="<?php echo translate('Enter full description'); ?>"></textarea>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress hidden mb-6">
                <div class="progress-bar bg-primary-color" role="progressbar" style="width: 0%; height: 5px; transition: 300ms; border-radius: 2px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="w-max bg-abacus2 hover:bg-abacus text-white px-2 py-1 rounded-md border-0 font-bold uppercase mx-auto">
                    <svg class="animate-spin mr-1 h-5 w-5 text-white" id="send" style=" display:none; margin-top:-4px;width: 10px;height: 10px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" style="
    opacity: 0.25;
"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                    <?php echo translate('Submit for Review'); ?>
                </button>
            </div>
        </form>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.9.2/tinymce.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    tinymce.init({
        selector: '#fullDescription',
        plugins: 'media image',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | upload image | media',
        file_picker_types: 'media | image',
        file_picker_callback: function (callback, value, meta) {
            if (meta.filetype === 'media') {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'video/*');

                input.onchange = function () {
                    var file = this.files[0];
                    var formData = new FormData();
                    formData.append('file', file);

                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', '/?api&method=uploadFiles', true);
                    xhr.onload = function () {
                        if (xhr.status === 200) {
                            callback(xhr.responseText, { text: file.name });
                        } else {
                            alert('<?php echo translate('Error loading video'); ?>');
                        }
                    };
                    xhr.send(formData);
                };
                input.click();
            }
            if (meta.filetype === 'image') {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');

                input.onchange = function () {
                    var file = this.files[0];
                    var formData = new FormData();
                    formData.append('file', file);

                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', '/?api&method=uploadFiles', true);
                    xhr.onload = function () {
                        if (xhr.status === 200) {
                            callback(xhr.responseText, { text: file.name });
                        } else {
                            alert('<?php echo translate('Loading error'); ?>');
                        }
                    };
                    xhr.send(formData);
                };
                input.click();
            }
        }
    });
</script>
