<?php
date_default_timezone_set('Asia/Dhaka');
$date_time = date('Y-m-d g:i:sA');
$ip_add = $_SERVER['REMOTE_ADDR'];
$userid = isset($_SESSION['UserId']) ? $_SESSION['UserId'] : NULL;
$intoken = isset($_GET['intoken']) ? $_GET['intoken'] : NULL;
$actoken = isset($_GET['actoken']) ? $_GET['actoken'] : NULL;

// ========== Delete Function Start =================
if ($obj->userWorkPermission($acc, 'delete')) {
    $dltoken = isset($_GET['dltoken']) ? $_GET['dltoken'] : NULL;
    if (!empty($dltoken)) {
        if ($obj->Delete_data("tbl_marketing_agent", "ag_id='$dltoken'")) {
            $obj->notificationStore('Survey Deleted Successfully', 'success');
            echo '<script>window.location = "?q=view_all_client";</script>';
        } else {
            $obj->notificationStore('Delete Failed', 'danger');
            echo '<script>window.location = "?q=view_all_client";</script>';
        }
    }
}

$permissionLinkEdit = '';
$permissionLinkDelete = '';

if ($obj->userWorkPermission($acc, 'edit')) {
    $permissionLinkEdit = '<a target="_blank" class="btn btn-xs btn-primary" style="padding:5px;" href="?q=edit_client&token=\' + data + \'"><span class="glyphicon glyphicon-edit"></span></a>';
}
if ($obj->userWorkPermission($acc, 'delete')) {
    $permissionLinkDelete = '<a onclick="return confirmDelete()" href="?q=view_all_client&dltoken=\' + data + \'" class="btn btn-xs btn-danger" style="padding:5px;"><span class="glyphicon glyphicon-remove"></span></a>';
}
?>

<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css">
<style>
    #datatable_view_agent_filter input {
        height: 30px;
        border-radius: 5px;
        padding: 5px;
    }
</style>

<div class="row">
    <div class="col-md-12 padding_5_px">
        <?php $obj->notificationShowRedirect(); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12 bg-teal-800" style="margin-bottom: 15px; padding:10px 0px 3px 15px; font-size:16px; font-family:Lucida Sans Unicode;">
        <div class="col-md-4">
            <b>View All Surveys</b>
        </div>
        <div class="col-md-8">
            <?php if ($ty == 'SA' || $ty == 'EO') { ?>
                <a class="btn btn-primary btn-sm pull-right" href="?q=add_client">
                    ADD NEW SURVEY <span class="glyphicon glyphicon-plus"></span>
                </a>
            <?php } ?>
        </div>
    </div>
</div>



<!-- All Surveys Table -->
<div id="div_all" class="row" style="padding:10px; font-size: 12px;">
    <div class="col-md-12">
        <div class="table-responsive">
            <table style="margin-left:-15px;" class="agentAllData table table-bordered table-hover table-striped"
                   id="datatable_view_client">
                <thead>
                <tr class="bg-grey-800">
                    <th class="col-md-1">Survey ID</th>
                    <th class="col-md-2">Link Name</th>
                    <th class="col-md-2">Path Address</th>
                    <th class="col-md-1">Pole Req.</th>
                    <th class="col-md-1">TOTAL E.Pole</th>
                    <th class="col-md-1">Others</th>
                    <th class="col-md-1">Fiber Req.</th>
                    <th class="col-md-1">Road Cross</th>
                    <th class="col-md-1">Rail Cross</th>
                    <th class="col-md-1">Open Cut</th>
                    <?php if ($obj->userWorkPermission($acc, 'edit') || $obj->userWorkPermission($acc, 'delete')) {
                        echo '<th class="col-md-1">Action</th>';
                    } ?>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this survey?');
    }

    $(document).ready(function () {
        var table = $('#datatable_view_client').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'print',
                    text: 'Print Survey List',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    },
                    title: 'All Surveys List',
                    customize: function (win) {
                        $(win.document.body).css('font-size', '12px');
                        $(win.document.body).find('h1').addClass('text-center').css('font-size', '20px');
                        $(win.document.body).find('table').removeClass('table-bordered').css('font-size', 'inherit');
                    }
                }
            ],
            "processing": true,
            "ajax": 'modules/marketing/ajax_view_client.php',
            "deferRender": true,
            "order": [[0, 'asc']],
            "columns": [
                { "data": 'ag_id' },
                { "data": 'link_name' },
                { "data": 'path_address' },
                { "data": 'e_pole_req' },
                { "data": 'total_epole' },
                { "data": 'others' },
                { "data": 'fiber_req' },           // Assuming zone_name comes from join
                { "data": 'di_road_cross' },
                { "data": 'rail_cross' },
                { "data": 'open_cut' },            // From contact_by (open_cut)
                <?php if ($obj->userWorkPermission($acc, 'edit') || $obj->userWorkPermission($acc, 'delete')) { ?>
                {
                    "data": 'ag_id',
                    "render": function (data, type, row, meta) {
                        return '<?php echo $permissionLinkEdit; ?>' +
                               '<?php echo $permissionLinkDelete; ?>';
                    }
                }
                <?php } ?>
            ]
        });

        // Zone Filter
        $('select[name="zone"]').on('change', function () {
            var zoneId = $(this).val();
            if (zoneId != 'x' && zoneId != '') {
                table.ajax.url('modules/marketing/ajax_view_client.php?zone=' + zoneId).load();
            } else {
                table.ajax.url('modules/marketing/ajax_view_client.php').load();
            }
        });
    });
</script>

<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>