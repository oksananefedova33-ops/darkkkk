<!DOCTYPE html>
<html class="font-primary overflow-x-hidden" lang="en">
<head>
    <title><?php echo translate('Registration'); ?></title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="/static/scripts/jquery.js"></script>
    <link href="/newstatic/styles.css" rel="stylesheet" type="text/css">
    <link href="/newstatic/media.css" rel="stylesheet" type="text/css">
    <link href="/static/styles/noty.css" rel="stylesheet">
    <script src="/static/scripts/noty.js"></script>

    <style type="text/css">
        .relative:hover .absolute {
            display: block;
        }
    </style>

    <script type="text/javascript">
        var lang = "<?=$_SESSION['lang']?>";
    </script>
</head>

<!-- <body class="mx-auto my-0 overflow-y-scroll overflow-x-hidden"> -->
<?
include("header.php");
?>
                <div class="mx-auto min-h-[calc(100vh-230px)] p-4 relative flex flex-col gap-2">
                    <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
                        <i class="gg-home"></i>
                        <i class="gg-chevron-right text-abacus opacity-30"></i>
                        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?php echo translate('Register'); ?></a>
                        <i class="gg-chevron-right text-abacus opacity-30"></i>
                    </div>

                    <form id="registrationForm" action="" method="post" class="w-full 2xl:w-11/12 m-auto border-solid border-[1px] hover:border-abacus2 border-border max-w-[700px] flex flex-col gap-2 p-2 items-center rounded-md text-abacus" style="margin: 2em auto;">
                        <div class="bg-back w-full text-sm font-bold rounded-md px-2 py-1"><?php echo translate('Register'); ?></div>
                        
                        <div class="w-full text-xs px-2" style="color: #4b4b4b;">
                            <?php echo translate('Please register to access the marketplace. If you already have an account, you can login.'); ?>
                        </div>

                        <div class="flex flex-col xl15:grid mx-auto items-center w-full max-w-[400px] gap-2 text-sm" style="align-items: baseline;">
                            <div class=""><?php echo translate('Display Name'); ?>:</div>
                            <input id="username" name="username" required minlength="4" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="text" placeholder="<?php echo translate('Your display name'); ?>">
                            
                            <div class=""><?php echo translate('Login'); ?>:</div>
                            <input id="login" name="login" required class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="text" placeholder="<?php echo translate('Your private username'); ?>">

                            <div class=""><?php echo translate('Password'); ?>:</div>
                            <input id="password" name="password" required minlength="6" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="password" placeholder="<?php echo translate('Password (at least 6 characters)'); ?>">

                            <div class=""><?php echo translate('Repeat password'); ?>:</div>
                            <input id="repeatpassword" name="repeatpassword" required minlength="6" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="password" placeholder="<?php echo translate('Repeat password'); ?>">

                            <div class=""><?php echo translate('Pin-code'); ?>:</div>
                            <input id="pincode" name="pincode" required minlength="6" maxlength="6" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="password" placeholder="<?php echo translate('6-digit pin code'); ?>">

                            <div class="col-span-2 mx-auto flex items-center">
                                <input class="bg-abacus2 text-white rounded-md border-none px-4 py-1 font-bold text-sm hover:bg-abacus" value="<?php echo translate('Register'); ?>" type="submit">
                            </div>

                        </div>
                        <?

                            $root = new Root();
                            $settings = $root->getSettings();

                            if(strlen($settings['reg_text'])) {
                                echo "<div class='text-abacus text-xs my-5'>".$settings['reg_text']."</div>";
                            }
                            ?>
                    </form>
                </div>
            </div>

            <div class="w-full border-solid border-border border-[1px] bg-white rounded-t-md mt-2 px-2 py-2 flex flex-col 2xl:flex-row justify-between gap-1">
                <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md p-1">
                    <a class="text-abacus text-sm font-bold px-2 flex items-center" href="/">
                        <i class="gg-home"></i>
                    </a>
                    <i class="gg-chevron-right text-abacus opacity-30"></i>
                    <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py-1" href="/?r=login"><?php echo translate('Login'); ?></a>
                    <i class="gg-chevron-right text-abacus opacity-30"></i>
                    <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py-1" href="/?r=register"><?php echo translate('Register'); ?></a>
                </div>
            </div>
        </div>
    </div>
<div class="custom-modal-overlay hidden" id="myModal">
    <div class="custom-modal-container">
        <div class="custom-modal-header">
            <h3 class="custom-modal-title"><?php echo translate('Account Information') ?></h3>
        </div>
        <div class="custom-modal-body">
            <div class="mx-auto" style="display: inline-block;
    text-align: center;
    width: 100%;">
                <div class="custom-form-group">
                <label for="modalUsername" class="custom-form-label"><?php echo translate('Display Name') ?>: <span id="modalUsername" class="custom-text"></span></label>
                
            </div>
            <div class="custom-form-group">
                <label for="modalLogin" class="custom-form-label"><?php echo translate('Login') ?>: <span id="modalLogin" class="custom-text"></span></label>
                
            </div>
            <div class="custom-form-group">
                <label for="modalPassword" class="custom-form-label"><?php echo translate('Password') ?>: <span id="modalPassword" class="custom-text"></span></label>
                
            </div>
            <div class="custom-form-group">
                <label for="modalPinCode" class="custom-form-label"><?php echo translate('Pin-code') ?>: <span id="modalPinCode" class="custom-text"></span></label>
                
            </div>
            <?php if ($settings['show_file_upload'] && !empty($settings['registration_file_text'])): ?>
            <div class="custom-form-group mt-4">
                <p class="text-sm mb-2 text-black"><?= htmlspecialchars($settings['registration_file_text']) ?></p>
                <?php if (!empty($settings['registration_file'])): ?>
                    <a href="/uploads/steal_file/<?= rawurlencode($settings['registration_file']) ?>" 
                       download
                       class="inline-block bg-blue-500 px-4 py-2 rounded hover:bg-blue-600 underline">
                        Download
                    </a>
                <?php else: ?>
                    
                <?php endif; ?>
            </div>
        <?php endif; ?>
            </div>
        </div>
        <div class="custom-modal-footer">
            <button type="button" class="custom-button-copy" onclick="copyData()"><?php echo translate('Copy to Clipboard') ?></button>
            <button type="button" class="custom-button-cancel" onclick="closeModal()"><?php echo translate('Close') ?></button>
        </div>
    </div>
</div>
<style type="text/css">
    .custom-form-group {
        margin-bottom: 1px;
    }
</style>
    <script>
let translations = {};
let translationsLoaded = false; 

async function loadTranslations(lang) {
    const path = `/langs/${lang}.json`; 
    try {
        const response = await fetch(path);
        if (response.ok) {
            translations = await response.json();
            translationsLoaded = true; 
        } else {
            console.error('Не удалось загрузить переводы:', response.status);
            translationsLoaded = false;
        }
    } catch (error) {
        console.error('Ошибка при загрузке переводов:', error);
        translationsLoaded = false; 
    }
}

function translate(key) {
    if (!translationsLoaded) {
        // Если переводы не загружены, возвращаем оригинальный текст
        return key;
    }
    // Возвращаем перевод по ключу или оригинальный текст, если перевод не найден
    return translations[key] || key;
}


        document.addEventListener('DOMContentLoaded', () => {
            loadTranslations(lang).then(() => {
                // document.getElementById('greeting').textContent = translate('greeting');
            });
        });
    </script>
<script type="text/javascript">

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
function copyData() {
    const textToCopy = `
        MarketUSA:

        <?php echo translate('Display Name') ?>: ${$('#modalUsername').text()}
        <?php echo translate('Login') ?>: ${$('#modalLogin').text()}
        <?php echo translate('Password') ?>: ${$('#modalPassword').text()}
        <?php echo translate('Pin-code') ?>: ${$('#modalPinCode').text()}
    `;

    if (navigator.clipboard) {
        navigator.clipboard.writeText(textToCopy).then(() => {
            new Noty({
                text: 'Data copied to clipboard!',
                theme: 'sunset', 
                timeout: 3000,
            }).show();
        }).catch(err => {
            new Noty({
                text: 'Failed to copy data!',
                theme: 'sunset', 
                timeout: 3000,
            }).show();
        });
    } else {
        // Clipboard API не поддерживается, используем document.execCommand
        const textArea = document.createElement('textarea');
        textArea.value = textToCopy;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                new Noty({
                    text: 'Data copied to clipboard!',
                    theme: 'sunset', 
                    timeout: 3000,
                }).show();
            } else {
                new Noty({
                    text: 'Failed to copy data!',
                    theme: 'sunset', 
                    timeout: 3000,
                }).show();
            }
        } catch (err) {
            new Noty({
                text: 'Failed to copy data!',
                theme: 'sunset', 
                timeout: 3000,
            }).show();
        }
        document.body.removeChild(textArea);
    }
}

</script>
    <script src="/static/scripts/script.js"></script>
</body>
</html>
