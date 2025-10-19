<?
$lang_settings = json_decode(file_get_contents($_SERVER['DOCUMENT_ROOT']."/langs.json"), true);
?><div class="inline-block relative h-full hover:bg-abacus2 hover:w-full group 2xl:hover:w-[unset] w-full 2xl:w-auto">
                            <a onclick="$('#langs').toggle()" class="text-white text-[13px] font-bold leading-[14px] px-[5px] py-[9px] uppercase hover:bg-abacus2 h-full flex" href="#">
                                <div class="grid grid-cols-[30px,auto] gap-1 items-center">
                                    <svg style="    margin-left: 7px;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline-block mr-2" width="18" height="18">
  <circle cx="12" cy="12" r="10"></circle>
  <line x1="2" y1="12" x2="22" y2="12"></line>
  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10A15.3 15.3 0 0 1 12 2z"></path>
</svg>
<font><?=translate("Language")?></font>
                                </div>
                            </a>

                            <div id="langs" class="hidden 2xl:group-hover:block z-10 bg-[#5f6266] rounded-b-md absolute min-w-[220px] w-[unset]">
                                <a style="<?= !$lang_settings['ru'] ? 'display: none !important;' : ''; ?>" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?lang=ru">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 18 12" class="inline-block mr-2">
                                        <rect width="18" height="4" fill="#fff"/>
                                        <rect y="4" width="18" height="4" fill="#0039a6"/>
                                        <rect y="8" width="18" height="4" fill="#d52b1e"/>
                                    </svg>
                                    Русский
                                </a>
                                <a style="<?= !$lang_settings['en'] ? 'display: none !important;' : ''; ?>" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?lang=en">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 7410 3900" class="inline-block mr-2">
                                        <rect width="7410" height="3900" fill="#b22234"/>
                                        <path d="M0 450h7410v300H0zm0 600h7410v300H0zm0 600h7410v300H0zm0 600h7410v300H0zm0 600h7410v300H0zm0 600h7410v300H0zm0 600h7410v300H0z" fill="#fff"/>
                                        <rect width="2964" height="2100" fill="#3c3b6e"/>
                                        <g fill="#fff">
                                            <g id="s18">
                                                <g id="s9">
                                                    <g id="s5">
                                                        <g id="s4">
                                                            <path id="s" d="M247 90 294 222h148l-120 87 46 142-120-87-120 87 46-142-120-87h148z"/>
                                                            <use href="#s" y="420"/>
                                                            <use href="#s" y="840"/>
                                                            <use href="#s" y="1260"/>
                                                        </g>
                                                        <use href="#s" y="1680"/>
                                                    </g>
                                                    <use href="#s4" x="247" y="210"/>
                                                </g>
                                                <use href="#s9" x="494"/>
                                            </g>
                                            <use href="#s18" x="988"/>
                                            <use href="#s18" x="1976"/>
                                        </g>
                                    </svg>
                                    English
                                </a>

                                <a style="<?= !$lang_settings['pl'] ? 'display: none !important;' : ''; ?>" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?lang=pl">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 18 12" class="inline-block mr-2">
                                        <rect width="18" height="6" fill="#fff"/>
                                        <rect y="6" width="18" height="6" fill="#dc143c"/>
                                    </svg>
                                    Polski
                                </a>
                                <a style="<?= !$lang_settings['fr'] ? 'display: none !important;' : ''; ?>" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?lang=fr">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 18 12" class="inline-block mr-2">
                                        <rect width="6" height="12" fill="#0055a4"/>
                                        <rect x="6" width="6" height="12" fill="#fff"/>
                                        <rect x="12" width="6" height="12" fill="#ef4135"/>
                                    </svg>
                                    Français
                                </a>
                                <a style="<?= !$lang_settings['de'] ? 'display: none !important;' : ''; ?>" class="text-left text-white block text-[13px] font-bold leading-[14px] py-[8px] px-[14px] hover:bg-abacus2" href="/?lang=de">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 18 12" class="inline-block mr-2">
                                        <rect width="18" height="4" fill="#000"/>
                                        <rect y="4" width="18" height="4" fill="#d00"/>
                                        <rect y="8" width="18" height="4" fill="#ffce00"/>
                                    </svg>
                                    Deutsch
                                </a>
                            </div>
                        </div>