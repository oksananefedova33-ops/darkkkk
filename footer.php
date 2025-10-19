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
<style>
.footer {
  width: 100%;
  background-color: #333;
  color: white;
  text-align: center;
  padding: 10px;
  bottom: 0;
}
html,body {
    min-height: 100vh;
}
</style>



<div class="w-full border-solid border-border border-[1px] bg-white  mt-2 px-2 py-2 flex flex-col 2xl:flex-row justify-between gap-1">

<!-- <div class="flex flex-wrap items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md  p-1">
                <a class="text-abacus text-sm font-bold px-2 flex items-center" href="/">
                    <i class="gg-home"></i>
                </a>


                <i class="gg-chevron-right text-abacus opacity-30"></i>

                <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#">Home</a>

                <i class="gg-chevron-right text-abacus opacity-30"></i>

            </div> -->

            <div class=" hover:border-abacus2">
                
            </div>

            <!-- UTC TIME -->

           <div class="flex items-center justify-center w-full 2xl:w-[fit-content] rounded-md h-[38px] py-1">
    <span class="text-abacus w-max text-sm font-bold px-2">
        <?php echo gmdate('d.m.Y H:i') . ' (UTC)'; ?>
    </span>
</div>


        </div>

</div>

</div>





<!-- <div class="bg-color2 text-white py-6 mt-10 footer">
    
<nav class="bg-color2 py-4 px-3 lg:px-0">
  <div class="container mx-auto flex justify-between items-center">

    <div class="inline items-center">
        <a href="/" class="text-white text-lg font-bold mr-8 inline">
            <img src="/static/9fS2K9j0fsOzLO54K4IfzHt5Vy92rlahgfRpxBsq-preview-no-bg.png" class="logostyle" alt="">
        </a>

        <a href="/?r=products" class="text-white hover:text-gray-300 transition duration-300 hidden md:inline">
            <?php echo translate('Products'); ?>
        </a>
        <a href="/?r=stores" class="ml-5 text-white hover:text-gray-300 transition duration-300 hidden md:inline">
            <?php echo translate('Stores'); ?>
        </a>
        <a href="/?r=newstore" class="ml-5 text-white hover:text-gray-300 transition duration-300 hidden md:inline">
            <?php echo translate('Open Store'); ?>
        </a>
        <a href="/?r=rules" class="ml-5 text-white hover:text-gray-300 transition duration-300 hidden md:inline">
            <?php echo translate('Rules'); ?>
        </a>

    </div>

    <div class="relative hidden md:block">
        <span class="text-white px-4 py-2 border border-transparent rounded-md hlink transition duration-300 hidden:inline rates"> 
            <span class="text-white text-sm"><?php echo $rates?></span>
        </span>
    </div>

  </div>
</nav>

</div> -->
</div>



</body>

</html>
