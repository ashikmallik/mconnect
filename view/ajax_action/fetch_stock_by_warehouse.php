<?php
include '../../model/oop.php';
include '../../model/Bill.php';
include('../../model/Mikrotik.php');

$obj = new Controller();

$warehouse_id = $_POST['warehouse_id'];

echo '<option value="">Select Item</option>';

foreach ($obj->view_all_by_cond("tbl_stock_item", "warehouse_id='$warehouse_id' group by warehouse_id, item_id") as $item) {
    $cat = $obj->details_by_cond('tbl_stock_category', "cat_id=".$item['cat_id'] . " group by cat_id");
    $itemDetails = $obj->details_by_cond('tbl_item', "item_id=".$item['item_id'] . " group by item_id");
    
    $cat_name = $cat['cat_name'] ?? '';
    $item_name = $itemDetails['item_name'] ?? '';
    
    echo "<option value='{$item['item_id']}' 
              data-cat-id='{$item['cat_id']}'>
              {$cat_name} :: {$item_name}
          </option>";
}
?>