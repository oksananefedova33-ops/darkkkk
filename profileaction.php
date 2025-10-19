<div class="w-full flex flex-col gap-2 mt-2 mb-0 2xl:mt-0 2xl:mb-2 order-last 2xl:order-first">
                <!-- about vendor -->

                <div class="bg-white border-solid border-[1px] border-border rounded-md p-2 hover:!border-abacus2 group mx-auto my-0 !w-full h-[fit-content]">
                    <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1"><i class="gg-user user mr-3"></i> <?=translate("About Store")?></h1>

                    <div class="px-0.5 py-1 flex flex-col items-center gap-2 text-[13px]">
                        <a
                            href="/?r=store&id=<?=$store['id']?>"
                            target="blank"
                            class="w-[86px] h-[86px] flex-shrink-0 rounded bg-abacus bg-opacity-10 p-0.5 overflow-hidden"
                        >
                            <img
                            style="    object-fit: cover;
    width: 100%;
    height: 100%;"
                                class="flex-shrink-0 w-full rounded"
                                src="/uploads/logos/<?=$store['logo']?>"
                            />
                        </a>

                        <div class="flex flex-col items-center gap-1 w-full">
                            <div class="flex items-center gap-0.5">
                                <a class="font-bold rounded-md flex items-center gap-1 break-all" href="/?r=store&id=<?=$store['id']?>"><?=$store['name']?></a>

                                <a
                                    onclick="openModal()"
                                    class="h-6 ml-2 w-8 flex-shrink-0 border-solid border-transparent flex items-center justify-center text-white hover:text-green-600 bg-green-600 hover:bg-white hover:border-green-600 border-2 rounded"
                                >
                                    <i class="gg-mail"></i>
                                </a>
                            </div>

                            <!-- <div class="text-xs text-abacus flex flex-wrap gap-1">
                                <b>Last seen online:</b>
                                <div>Aug 27, 2024</div>
                            </div> -->
                        </div>

                        <div class="flex items-center justify-center gap-2 flex-wrap relative">
                            <span class="text-center text-xs font-bold bg-lvl<?=$store['vendor_level']?> text-white rounded px-1 py-[1px]"><?=translate("Vendor Lvl")?> <?=$store['vendor_level']?></span>

                        </div>
                    </div>
                </div>
            </div>