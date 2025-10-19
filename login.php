
<html class="font-primary overflow-x-hidden" lang="en"><head>
        <title>Login</title>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
         <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="/static/scripts/jquery.js"></script>

        <link href="/newstatic/styles.css" rel="stylesheet" type="text/css">
        <link href="/newstatic/media.css" rel="stylesheet" type="text/css">


<link href="/static/styles/noty.css" rel="stylesheet">
    <script src="/static/scripts/noty.js"></script>



    <script type="text/javascript">
        var lang = "<?=$_SESSION['lang']?>";
    </script>
    </head>




<?
include("header.php");
?>

    <div class="mx-auto min-h-[calc(100vh-230px)] p-4 relative flex flex-col gap-2">

        <!-- navigation -->

        <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md  p-1">
                <i class="gg-home"></i>
            

            <i class="gg-chevron-right text-abacus opacity-30"></i>

            <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?php echo translate('Login'); ?></a>

            <i class="gg-chevron-right text-abacus opacity-30"></i>

        </div>
 



 <form id="loginForm" action="" method="post" class="w-full 2xl:w-11/12 m-auto border-solid border-[1px] hover:border-abacus2 border-border max-w-[700px] flex flex-col gap-2 p-2 items-center rounded-md text-abacus" style="margin: 2em auto;">

 <div class="bg-back w-full text-sm font-bold rounded-md px-2 py-1"><?php echo translate('Login'); ?></div>



        

<div class="w-full text-xs px-2" style="color: #4b4b4b;">
  <?=translate("Please login to access the marketplace.")?>
  <?=translate("If you do not have an account, you can")?>
  <a href="/?r=register" style="color: #084d71;"><?=translate("register")?></a>
  <?=translate("to get access to the listings. Registrations are free and open to everyone.")?>
</div>




            <div class="flex flex-col xl15:grid mx-auto items-center w-full max-w-[400px] gap-2 text-sm" style="align-items: baseline;">
                
                <div class=""><?php echo translate('Username'); ?>:</div>
                
                <input  id="login" name="login" value="" required="" autofocus="" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full" type="text" placeholder="Your private username, not the public one!">






    

 <div class=""><?=translate("Password")?>:</div>
                
                <input name="password" id="password"  value="" type="password" required="" class="border-solid rounded-md border-[1px] border-border px-2 py-[4px] hover:border-abacus2 text-abacus w-56 lg:w-80 xl15:w-full">


                <div class="col-span-2 mx-auto flex items-center">
                    <input class="bg-abacus2 text-white rounded-md border-none px-4 py-1 font-bold text-sm hover:bg-abacus" value="Login" type="submit">
                </div>


            </div>




        </form>



    </div>
</div>


       


<div class="w-full border-solid border-border border-[1px] bg-white rounded-t-md mt-2 px-2 py-2 flex flex-col 2xl:flex-row justify-between gap-1">

<div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md  p-1">
                <a class="text-abacus text-sm font-bold px-2 flex items-center" href="/">
                    <i class="gg-home"></i>
                </a>


                <i class="gg-chevron-right text-abacus opacity-30"></i>

                <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#">Login</a>

                <i class="gg-chevron-right text-abacus opacity-30"></i>

            </div>

            <div class="border-solid border-0 border-l border-border hover:border-abacus2">
                
            </div>

            <!-- UTC TIME -->

            <div class="flex items-center justify-center w-full 2xl:w-[fit-content] hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] py-1">
                <span class="text-abacus w-max text-sm font-bold px-2"> <?php echo gmdate('d.m.Y H:i') . ' (UTC)'; ?></span>
            </div>

        </div>
        </div>
</div>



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




    <script src="/static/scripts/script.js"></script>




</body></html>