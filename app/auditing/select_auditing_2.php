<?php
// $con = mysqli_connect("localhost", "root", "", "main_accounting");
// mysqli_set_charset($con, "utf8");
include '../../connection.php';
include '../home/php.php';

// $row_number = '';
// $show_row = '';

if (isset($_POST["name"])) {
    if ($_POST["name"] == "All") {
        $page_number = 1;
        $row_number = $s_paging;
        if (isset($_POST['row_number']) || isset($_POST['page_number'])) {
            if ($_POST['page_number'] == '' || $_POST['page_number'] < 1) {
                $page_number = 1;
            } else {
                $page_number = $_POST['page_number'];
            }
            if ($_POST['row_number'] == '' || $_POST['row_number'] < 1) {
                $row_number = 1;
            } else {
                $row_number = $_POST['row_number'];
            }
        }
        $show_row = $row_number * ($page_number - 1);

        if (!$con) {
            die("con failed: " . mysqli_connect_error());
        }

        $idSearch = '';
        if (isset($_POST["idSearch"]) && $_POST["idSearch"] != '') {
            $idSearch = $_POST["idSearch"];
            $idSearch = " and a.row_id like'%" . $_POST["idSearch"] . "%'";
        }

        $tableSearch = '';
        if (isset($_POST["tableSearch"]) && $_POST["tableSearch"] != '') {
            $tableSearch = $_POST["tableSearch"];
            $tableSearch = " and a.table_name like'%" . $_POST["tableSearch"] . "%'";
        }

        $userSearch = '';
        if (isset($_POST["userSearch"]) && $_POST["userSearch"] != '') {
            $userSearch = $_POST["userSearch"];
            $userSearch = " and user.u_name like '%" . $_POST["userSearch"] . "%'";
        }
         $crud_type = '';
        if(isset($_POST["crud_type"])){
            $crud_type = $_POST["crud_type"];
            $crud_type = " and a.action like '%" . $_POST["crud_type"] . "%'";
        }

        $edit_id_search = '';
        if (isset($_POST["edit_id"])) {
            $edit_id_search = $_POST["edit_id"];
            $edit_id_search = " and edit_id = $edit_id_search";
        }

       

        $sql = "SELECT 
        a.*,
        c_old.name as old_customer_name,
        c_new.name as new_customer_name,

        comp_old.name as old_company_name,
        comp_new.name as new_company_name,

        new_curr.currency as new_currency,
        old_curr.currency as old_currency,

        user.u_name as user_name
    
        FROM auditing a
        LEFT JOIN customers c_old ON c_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.customer')) AS UNSIGNED)
        LEFT JOIN customers c_new ON c_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.customer')) AS UNSIGNED)

        LEFT JOIN companies comp_old ON comp_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.company')) AS UNSIGNED)
        LEFT JOIN companies comp_new ON comp_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.company')) AS UNSIGNED)

        LEFT JOIN currency new_curr on new_curr.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.fname')) AS UNSIGNED)
        LEFT JOIN currency old_curr on old_curr.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.fname')) AS UNSIGNED)
        
        LEFT JOIN user  ON user.u_id = a.changed_by
    
        where 1=1 
        $idSearch 
        $userSearch 
        $tableSearch
        $edit_id_search
        $crud_type

        ORDER BY a.event_time DESC
        limit $row_number offset $show_row
        ";

        $tr = '';
        $container = '';
        $edit_id = '';
        $merge_container = '';
        $div = '';
        $merge_counter = 0;
        $id_counter = 0;
        $result = mysqli_query($con, $sql);
        // First, fetch all results into an array
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        // Count occurrences of each edit_id
        $edit_id_counts = [];
        foreach ($rows as $row) {
            $edit_id = $row["edit_id"];
            $edit_id_counts[$edit_id] = ($edit_id_counts[$edit_id] ?? 0) + 1;
        }

        // Now build the table
        $tr = '';
        $last_edit_id = null;
        $rowspan_used = false;

        foreach ($rows as $index => $row) {
        $action = $row["action"];
        if($action == 0){
            $th = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'] . ','. $row["new_currency"])[0];
            $td = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name']. ','. $row["new_currency"])[1];

            $old_th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name']. ','. $row["old_currency"])[0];
            $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name']. ','. $row["old_currency"])[1];
        } else if($action == 1){

            $th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name']. ','. $row["old_currency"])[0];
            $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name']. ','. $row["old_currency"])[1];
        }

            $table_name = '';
            if ($row["table_name"] == "order_details") {
                $table_name = "جزئیات سفارش";
            } else if ($row["table_name"] == "orders") {
                $table_name = "سفارشات";
            } else if ($row["table_name"] == "receipts") {
                $table_name = "رسیدها";
            } else {
                $table_name = $row["table_name"];
            }

            $action_id = $row["action"];
            $icon = '';
            if ($action_id == 0) {
                $action = 'ویرایش';
                $icon = "<i class='fas fa-edit me-1 text-warning'></i>";
            } else if ($action_id == 2) {
                $action = 'جدید';
                $icon = "<i class='fas fa-plus me-1 text-success'></i>";
            } else if ($action_id == 1) {
                $action = 'حذف';
                $icon = "<i class='fas fa-trash me-1 text-danger'></i>";
            } else {
                $action = '';
                $icon = '';
            }

            $current_edit_id = $row["edit_id"];
            $is_same_as_previous = ($current_edit_id == $last_edit_id);

            if ($current_edit_id !== $last_edit_id) {
                // Close previous group's border (if any)
                if ($last_edit_id !== null) {
                    $tr .= "</div>";   // close previous border

                    $last_edit_id = $current_edit_id;
                }

                // Open a new border for the new group
                $tr .= "<div class='card group-wrapper shadow-sm  mb-3 border' style='border-radius: 10px; padding:0px;'>";
            }

            $tr .= '<div name="edit"  class="d-flex justify-content-center align-items-center row inner_container">';

            if (!$is_same_as_previous) {
                $tr .= '<div class=" card-header  row container text-muted d-flex justify-content-center align-items-center text-center" style="border-radius: 10px; padding:0px 0px !important;">';

                $tr .= "<div class='col-2 d-flex gap-1'>$icon<div>$action</div></div>";
                $tr .= '<input type="hidden" name="" value="' . $row["table_name"] . ',' . $row["edit_id"] . '" >';
                $tr .= '<div class="col-2">' . ++$id_counter . ' <i class="fas fa-id-card"></i></div>';
                $tr .= '<div class="col-2">' . $table_name . ' <i class="fas fa-table"></i></div>';
                $tr .= '<div class="row_id col-1" value="' . $row["table_name"] . ',' . $row["edit_id"] . '" ><div >' . $row['row_id'] . '</div></div>';
                $tr .= '<div class="col-2">' . $row['event_time'] . ' <i class="fas fa-clock"></i></div>';
                $tr .= '<div class="col-2">' . $row['user_name'] . ' <i class="fas fa-user"></i></div>';

                $tr .= "<div class='position-relative col-1 ' style='border-radius: 10px;'>";
                $tr .= "<img src='../../assets/image/dropup.png' style='width:20px; cursor:pointer;' class='close_img toggle-btn'   >";
                $tr .= "<img src='../../assets/image/dropdown.png' style='width:30px; cursor:pointer;' class='open_img  toggle-btn'  >";
                $tr .= "</div>";

                $tr .= '</div>';
            }


            if ($action_id == 0) {
                $tr .= '<div class="col-10 card-body">
                            <table class="table table-sm ">
                            <tr style="background-color:white !important;"><th></th><th>' . $th . '</th></tr>
                            <tr class="text-danger" style="background-color: !important;"><th>گذشته</th><td>' . $old_td . '</td></tr>
                            <tr class="text-success"><th>جدید</th><td>' . $td . '</td></tr>
                            </table>
                        </div>';
            } else if ($action_id == 2) {
                $tr .= '<div class="col-10 card-body">
                            <table class="table table-sm ">
                            <tr style="background-color:white !important;"><th></th><th>' . $th . '</th></tr>
                            <tr class="text-success"><th>جدید</th><td>' . $td . '</td></tr>
                            </table>
                        </div>';
            } else if ($action_id == 1) {
                $tr .= '<div class="col-10 card-body">
                            <table class="table table-sm ">
                            <tr style="background-color:white !important;"><th></th><th>' . $th . '</th></tr>
                            <tr class="text-danger" style="background-color: !important;"><th>گذشته</th><td>' . $old_td . '</td></tr>
                            </table>
                        </div>';
            }

            $tr .= '</div>';

            if (!$is_same_as_previous) {
            }

            //    if ($last_edit_id !== null) {
            //         $tr .= "</div>";
            //     }

            if (isset($_POST["edit_id"])) {
                // $div .= '
                //         <div class="row"><div class="col-2"></div>' . $th . '</div>
                //         <div class="row"><div class="col-2">گذشته</div>' . $old_td . '</div>
                //         <div class="row"><div class="col-2">جدید</div>' . $td . '</div>
                //     ';
            }

            $last_edit_id = $current_edit_id;
        }

        if (isset($_POST["edit_id"])) {
            // echo $div;
        } else {
            echo $tr;
        }
        // echo $tr;
    }
}

function parsing_values($values, $check_values)
{
    $check_values = explode(",", $check_values);
    $th = '';
    $td = '';
    $div_key = '';
    $div_value = '';

    $val = json_decode($values);
    foreach ($val as $key => $value) {
        if ($key == "customer") {
            $value = $check_values[0] ? $check_values[0] : $value;
            $key = "مشتری";
        } else if ($key == 'company') {
            $value = $check_values[1] ? $check_values[1] : $value;
            $key = "کمپنی ها";
        } else if($key == 'fname'){
            $value = $check_values[2];
            $key = 'ارز';
        }
        // else if ($key == "Item ID") {
        //     $value = $check_values[1] ? $check_values[1] : $value;
        // }
        $th .= "<th>$key</th>";
        $td .= "<td>$value</td>";
        $div_key .= "<div class='col-lg-1'>$key</div>";
        $div_value .= "<div class='col-lg-1'>$value</div>";
    }

    return [$th, $td, $div_key, $div_value];
}


include '../home/javascript.php';


?>

<script>
    $(document).ready(function() {
        // Example: after you append the response, call initToggleStates()
        // Or use MutationObserver to detect new content.
    });
</script>