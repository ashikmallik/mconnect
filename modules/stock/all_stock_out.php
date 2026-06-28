<?php
date_default_timezone_set('Asia/Dhaka');
$date_time = date('Y-m-d g:i:sA');
$ip_add = $_SERVER['REMOTE_ADDR'];
$userid = isset($_SESSION['UserId']) ? $_SESSION['UserId'] : NULL;

// Get selected warehouse
$selected_warehouse = isset($_GET['warehouse_id']) ? $_GET['warehouse_id'] : '';

// ========== Delete Function Start =================
if ($obj->userWorkPermission($acc, 'delete')) {
    if (isset($_GET['dltoken']) && !empty($_GET['dltoken'])) {
        $dltoken = $_GET['dltoken'];
       
        if ($obj->Delete_data("tbl_stock", "id='$dltoken'")) {
            $obj->notificationStore('Delete Successfull', 'success');
        } else {
            $obj->notificationStore('Sorry ! Delete Failed. Try Again');
        }
        $redirect = "?q=all_stock_out";
        if (!empty($selected_warehouse)) {
            $redirect .= "&warehouse_id=" . $selected_warehouse;
        }
        echo '<script> window.location = "' . $redirect . '"; </script>';
        exit;
    }
}
// ========== Delete Function End =================
?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css">

<div class="row">
    <div class="col-md-12 bg-teal-800" style="margin-bottom: 15px; padding:10px 0px 3px 15px; font-size:16px; font-family:Lucida Sans Unicode;">
        <div class="col-md-4">
            <b>Stock Out Information (Link Name Wise)</b>
        </div>
        <div class="col-md-3">
            <form method="get" style="margin:0;">
                <input type="hidden" name="q" value="all_stock_out">
                <select name="warehouse_id" class="form-control" onchange="this.form.submit()" style="width: 100%;">
                    <option value="">All Warehouses</option>
                    <?php
                    foreach ($obj->view_all("tbl_warehouse") as $wh) {
                        $selected = ($selected_warehouse == $wh['warehouse_id']) ? 'selected' : '';
                        echo "<option value='{$wh['warehouse_id']}' {$selected}>{$wh['warehouse_name']}</option>";
                    }
                    ?>
                </select>
            </form>
        </div>
        <div class="col-md-5">
            <?php if ($ty == 'SA' || $ty == 'EO') { ?>
                <a class="btn btn-primary btn-sm pull-right" href="?q=stock_out">
                    STOCK OUT <span class="glyphicon glyphicon-plus"></span>
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <?php $obj->notificationShowRedirect(); ?>
    </div>
</div>

<div class="row" style="padding:10px; font-size: 12px;">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped" id="example">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Link Name</th>
                    <th>Total Out Item Count</th>
                    <th>Total Quantity</th>
                    <th>Warehouse</th>
                   
                </tr>
                </thead>
                <?php
                $i = 0;

                // Raw SQL দিয়ে Link Name Wise Summary
                $sql = "SELECT 
                            s.ag_id,
                            a.link_name,
                            a.ag_name,
                            w.warehouse_name,
                            COUNT(*) as total_count,
                            SUM(s.item_qty) as total_qty,
                            GROUP_CONCAT(s.id) as all_ids
                        FROM tbl_stock s
                        LEFT JOIN tbl_agent a ON a.ag_id = s.ag_id
                        LEFT JOIN tbl_warehouse w ON w.warehouse_id = s.warehouse_id
                        WHERE s.status = '0' AND s.item_qty > 0";

                if (!empty($selected_warehouse)) {
                    $sql .= " AND s.warehouse_id = " . (int)$selected_warehouse;
                }

                $sql .= " GROUP BY s.ag_id, a.link_name, a.ag_name, w.warehouse_name
                          ORDER BY a.link_name ASC";

                $link_wise_data = $obj->raw_sql($sql);

                foreach ($link_wise_data as $row) {
                    $i++;
                    $link_display = !empty($row['link_name']) ? $row['link_name'] : $row['ag_name'];
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td>
                            <a href="?q=view_individual_cus&token=<?php echo $row['ag_id']; ?>">
                                <strong><?php echo htmlspecialchars($link_display); ?></strong>
                            </a>
                        </td>
                        <td class="text-center"><strong><?php echo $row['total_count']; ?></strong></td>
                        <td class="text-center">
                            <strong><?php echo number_format($row['total_qty']); ?></strong> 
                            <small>pcs/meter</small>
                        </td>
                        <td><?php echo htmlspecialchars($row['warehouse_name'] ?? 'All'); ?></td>
                        
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: ['print'],
        order: [[1, 'asc']]   // Link Name ascending
    });
});
</script>

<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>