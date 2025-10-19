<div class="w-full 2xl:w-[270px] flex flex-col items-center justify-start mx-2">
        <div class="w-full flex flex-col gap-2">
            <div class="w-full 2xl:w-[270px] flex flex-col items-center justify-start mx-2">
                <div class="w-full flex flex-col gap-2">
                    <!-- PROFILE ACTIONS -->

                    <div class="bg-white border-solid border-[1px] border-border rounded-md p-2 hover:!border-abacus2 mx-auto my-0 !w-full h-[fit-content]">
                        <h1 class="text-[13px] font-bold pl-[10px] m-0 uppercase flex items-center justify-start 2xl:justify-center bg-abacus text-white rounded-md border-none py-2 mb-1">
                            <i class="gg-user user mr-3"></i> <?=translate("Profile Actions")?>
                        </h1>

                        <div class="px-0.5 py-1 grid grid-cols-2 xl15:flex xl15:flex-row 2xl:flex-col flex-1 flex-wrap justify-center gap-2 text-[13px] 2xl:gap-[2px]">
                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/"><?=translate("Home")?></a>
                            </div>


                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/?r=balance"><?=translate("Balance")?></a>
                            </div>


                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/?r=mystores"><?=translate("My Stores")?></a>
                            </div>


                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/?r=orders"><?=translate("My orders")?></a>
                                <!-- <span class="group-hover:text-white mr-3">(0)</span> -->
                            </div>

                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/?r=settings"><?php echo translate("Account settings")?></a>
                            </div>
                            <div
                                class="flex flex-shrink-0 last:col-span-2 border-solid border-[1px] 2xl:border-0 2xl:border-b-[1px] border-abacus 2xl:border-border hover:border-transparent items-center justify-between hover:bg-abacus rounded-md group"
                            >
                                <a class="px-2 py-[3px] group-hover:text-white rounded-md" href="/?r=ref"><?php echo translate("Working with us")?></a>
                            </div>


                         
                        </div>
                    </div>

                    <input type="checkbox" name="pr1" id="pr1" class="hidden absolute" />

                    

            
                </div>
            </div>
        </div>
    </div>