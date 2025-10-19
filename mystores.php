<?php
$storee = new Store();
$stores = $storee->getStoresUser($_SESSION['user_id']);
?>



<div class="px-[16px] py-[15px]"> <div class="flex items-center w-full hover:!border-abacus2 border-solid border-[1px] border-border rounded-md h-[38px] mb-3 py-1">
        <a class="text-abacus text-sm font-bold px-2 py3 flex items-center" href="/">
            <i class="gg-home"></i>
        </a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("My Profile")?></a>
        <i class="gg-chevron-right text-abacus opacity-30"></i>
        <a class="text-abacus hover:text-white hover:bg-abacus rounded text-sm font-bold px-2 py3" href="#"><?=translate("My Stores")?></a>

        <i class="gg-chevron-right text-abacus opacity-30"></i>
    </div>
</div>




<div class="content mx-auto px-[16px] py-[15px] block flex flex-wrap gap-2" style="align-content: baseline;">
    <!-- navigation -->

   

    <!-- profile user search categories and adbanced search -->

    <?
    include("profile_action.php");
    ?>


    <div class="w-full 2xl:w-[calc(100%-300px)] flex flex-col mx-auto justify-start gap-2 border-solid border-[1px] border-border rounded-md p-2 hover:!border-abacus2" style="overflow: auto;">


<div class="w-full text-lg font-bold text-center text-white bg-abacus uppercase px-2 py-1 mb-2 rounded-md"><?=translate("My Stores")?></div>
  

    <table class="w-full border-collapse border border-abacus responsive-table">
  <thead>
    <tr class="bg-abacus text-white ">
      <th class="border border-abacus2 px-4 py-2 "><?php echo translate('Logo'); ?></th>
      <th class="border border-abacus2 px-4 py-2"><?php echo translate('Store Name'); ?></th>
      <th class="border border-abacus2 px-4 py-2"><?php echo translate('Description'); ?></th>
      <th class="border border-abacus2 px-4 py-2"><?php echo translate('Status'); ?></th>
      <th class="border border-abacus2 px-4 py-2"><?php echo translate('Action'); ?></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($stores as $store) { ?>
      <tr class="bg-white">
        <td class="border border-abacus2 px-4 py-2 text-center text-abacus text-xs" data-label="<?php echo translate('Logo'); ?>" style="text-align: ;">
          <img src="/uploads/logos/<?php echo $store['logo']; ?>" alt="<?php echo translate('Store'); ?>" class="h-10 w-10 object-cover" style="border-radius: 4px;">
        </td>
        <td class="border border-abacus2 px-4 py-2 text-center text-abacus text-xs" data-label="<?php echo translate('Store Name'); ?>">
          <a href="/?r=store&id=<?php echo $store['id']; ?>"><?php echo $store['name']; ?></a>
        </td>
        <td class="border border-abacus2 px-4 py-2 text-center text-abacus text-xs" data-label="<?php echo translate('Description'); ?>">
          <?php echo $store['shortdescription']; ?>
        </td>
        <td class="border border-abacus2 px-4 py-2 text-center text-abacus text-xs" data-label="<?php echo translate('Status'); ?>">
          <?php if ($store['status'] == 0) { ?>
            <span class="text-xs inline-block rounded bg-gray-500 text-white py-1 px-2 ml-2"><?php echo translate('Under moderation'); ?></span>
          <?php } elseif ($store['status'] == 1) { ?>
            <span class="text-xs inline-block rounded bg-green py-1 px-2 ml-2 text-white"><?php echo translate('Active'); ?></span>
          <?php } ?>
        </td>
        <td class="border border-abacus2 px-4 py-2 text-center text-abacus text-xs" data-label="<?php echo translate('Action'); ?>">
          <span onclick="location='?r=editstore&id=<?php echo $store['id']; ?>'" style="font-size: .75rem !important;" class="text-xs inline-block rounded bg-abacus2 py-1 px-2 ml-2 text-white" style="border:none !important;border-style: solid !important;border-width: 0px;">
            <?php echo translate('Edit'); ?>
          </span>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>
<style type="text/css">@media (max-width: 768px) {
  .responsive-table {
    display: block;
    overflow-x: auto;
    width: 100%;
  }
  .responsive-table thead {
    display: none;
  }
  .responsive-table tbody, .responsive-table tr {
    display: block;
    width: 100%;
  }
  .responsive-table tr {
    margin-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
  }
  .responsive-table td {
    display: flex;
    justify-content: space-between;
    padding: 10px;
  }
  .responsive-table td:before {
    content: attr(data-label);
    font-weight: bold;
    margin-right: 10px;
  }
}
</style>

</div>

</div>














