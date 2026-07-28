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
        user.u_name as user_name
    
        FROM auditing a
        LEFT JOIN customers c_old ON c_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.customer')) AS UNSIGNED)
        LEFT JOIN customers c_new ON c_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.customer')) AS UNSIGNED)
        LEFT JOIN companies comp_old ON comp_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.company')) AS UNSIGNED)
        LEFT JOIN companies comp_new ON comp_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.company')) AS UNSIGNED)
        LEFT JOIN user  ON user.u_id = a.changed_by
    
        where 1=1 
        $idSearch 
        $userSearch 
        $tableSearch
        $edit_id_search
    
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
            $th = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[0];
            $td = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[1];

            $old_th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[0];
            $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[1];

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

            $current_edit_id = $row["edit_id"];
            $is_same_as_previous = ($current_edit_id == $last_edit_id);


            $tr .= '<tr name="edit" class="">';

            // Table name column with merging
            if (!$is_same_as_previous) {
                $rowspan = $edit_id_counts[$current_edit_id];
                $tr .= '<input type="hidden" name="" value="' . $row["table_name"] . ',' . $row["edit_id"] . '" >';
                $tr .= '<td rowspan="' . $rowspan . '">' . ++$id_counter . '</td>';
                $tr .= '<td rowspan="' . $rowspan . '">' . $table_name . '</td>';
                $tr .= '<td rowspan="' . $rowspan . '" class="row_id" value="' . $row["table_name"] . ',' . $row["edit_id"] . '" data-bs-toggle="modal" data-bs-target="#details"><div class="btn">' . $row['row_id'] . '</div></td>';
            }

            $tr .= '<td><table class="table table-bordered table-sm text-center">
                <tr><th></th>' . $th . '</tr>
                <tr><td>گذشته</td>' . $old_td . '</tr>
                <tr><td>جدید</td>' . $td . '</tr>
                </table></td>';
            if (!$is_same_as_previous) {
                $rowspan = $edit_id_counts[$current_edit_id];
                $tr .= '<td rowspan="' . $rowspan . '">' . $row['event_time'] . '</td>';
                $tr .= '<td rowspan="' . $rowspan . '">' . $row['user_name'] . '</td>';
            }

            $tr .= '</tr>';

            if (isset($_POST["edit_id"])) {
                // $select_query_table = "SELECT * FROM " . $row["table_name"] . " WHERE id = " . $row["row_id"];
                // $select_result_table = mysqli_query($con, $select_query_table);
                // $current_table_data = mysqli_fetch_assoc($select_result_table);

                // foreach ($current_table_data as $key => $value) {
                //     if ($key == "customer") {
                //         $value = $row['new_customer_name'] ? $row['new_customer_name'] : $value;
                //     } else if ($key == 'company') {
                //         $value = $row['new_company_name'] ? $row['new_company_name'] : $value;
                //     }
                //     $div .= "<div class='container p-3 bg-success'>$key: $value</div>";
                // }

                $div .= '
                        <table class="table table-bordered table-sm text-center">
                        <tr><th></th>' . $th . '</tr>
                        <tr><td>گذشته</td>' . $old_td . '</tr>
                        <tr><td>جدید</td>' . $td . '</tr>
                        </table>
                    ';
            }

            $last_edit_id = $current_edit_id;
        }

        if (isset($_POST["edit_id"])) {
            echo $div;
        } else {
            echo $tr;
        }
        // echo $tr;
    }

    if (isset($_POST["table_name"])) {
        if ($_POST["table_name"] == "فروشات") {


            $div = '';

            $table_name = "orders";
            $child_table = "order_details";
            $row_id = $_POST["edit_id"];

            $query = "SELECT o.*,od.*,
            o.id,
            o.customers_id,
            o.rate,
            o.date,
            o.date_shamsi,
            o.visitor,
            o.discount,
            o.total_general_discount,
            o.description,
            o.status,
            o.taim_daqiq,
            o.bill_id,
            o.note_chek,
            o.a_bill,
            o.e_bill,
            o.d_bill,
            o.file,
            o.extra_price,

            od.id as od_id,
            od.o_id,
            od.amount1,
            od.item_id,
            od.amount,
            od.buy_price,
            od.price,
            od.discount,
            od.c_discount,
            od.pesh_amount,
            od.gudam_check,
            od.type_frosh,
            od.cust_kameshan,
            od.checkbox,




            items.name as item_name,
            customers.name
            FROM $table_name as o 
            left join $child_table od on od.o_id = o.id
            left join customers on customers.id = o.customers_id
            left join items on items.id = od.item_id
            WHERE o.id = $row_id";
            $select_from_orders = $con->query($query);
            

            $order_div = '';
            // $order_tr = '<tr>
            //                 <th>آیدی</th>
            //                 <th>مشتری</th>
            //                 <th>نرخ</th>
            //                 <th>تاریخ</th>
            //                 <th>دخل</th>
            //                 <th>آیدی</th>
            //                 <th>آیدی</th>
            //                 <th>آیدی</th>
            //                 <th>آیدی</th>
            //                 <th>آیدی</th>
            //                 <th>آیدی</th>
            //             </tr>';
            if($select_from_orders->num_rows > 0){
                while($orders_data = $select_from_orders->fetch_assoc()){
                    $order_tr .= "<tr>
                                    <td>". $orders_data["o_id"] ."</td>
                                </tr>";
                }
            }

            $order_div .= '
                        <table class="table table-bordered table-sm text-center">
                        </table>
                    ';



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
            user.u_name as user_name
        
            FROM auditing a
            LEFT JOIN customers c_old ON c_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.customer')) AS UNSIGNED)
            LEFT JOIN customers c_new ON c_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.customer')) AS UNSIGNED)
            LEFT JOIN companies comp_old ON comp_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.company')) AS UNSIGNED)
            LEFT JOIN companies comp_new ON comp_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.company')) AS UNSIGNED)
            LEFT JOIN user  ON user.u_id = a.changed_by
        
            where 1=1 
            $edit_id_search
        
            ORDER BY a.event_time DESC
        
            limit $row_number offset $show_row
        
            ";

            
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
            $last_edit_id = null;

            foreach ($rows as $index => $row) {
                $th = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[0];
                $td = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[1];

                $old_th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[0];
                $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[1];

                $current_edit_id = $row["edit_id"];
                $is_same_as_previous = ($current_edit_id == $last_edit_id);


                if (isset($_POST["edit_id"])) {
                    $div .= '
                        <table class="table table-bordered table-sm text-center">
                        <tr><th></th>' . $th . '</tr>
                        <tr><td>گذشته</td>' . $old_td . '</tr>
                        <tr><td>جدید</td>' . $td . '</tr>
                        </table>
                    ';
                }

                $last_edit_id = $current_edit_id;
            }


            if (isset($_POST["edit_id"])) {
                echo $div;
            }
        } 
        else {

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
            user.u_name as user_name
        
            FROM auditing a
            LEFT JOIN customers c_old ON c_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.customer')) AS UNSIGNED)
            LEFT JOIN customers c_new ON c_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.customer')) AS UNSIGNED)
            LEFT JOIN companies comp_old ON comp_old.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.old_value,'$.company')) AS UNSIGNED)
            LEFT JOIN companies comp_new ON comp_new.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(a.new_value,'$.company')) AS UNSIGNED)
            LEFT JOIN user  ON user.u_id = a.changed_by
        
            where 1=1 
            $edit_id_search
        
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
            $last_edit_id = null;

            foreach ($rows as $index => $row) {
                $th = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[0];
                $td = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[1];

                $old_th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[0];
                $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[1];

                $current_edit_id = $row["edit_id"];
                $is_same_as_previous = ($current_edit_id == $last_edit_id);


                if (isset($_POST["edit_id"])) {
                    $div .= '
                        <table class="table table-bordered table-sm text-center">
                        <tr><th></th>' . $th . '</tr>
                        <tr ><td>گذشته</td>' . $old_td . '</tr>
                        <tr><td>جدید</td>' . $td . '</tr>
                        </table>
                    ';
                }

                $last_edit_id = $current_edit_id;
            }


            if (isset($_POST["edit_id"])) {
                echo $div;
            }
        }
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
        } else if ($key == 'نوعیت') {
            $value = $value == 0 ? "آمد" : "رفت";
            $key = "نوعیت";
        } else if ($key == 'dakhl') {
            $value = $value == 0 ? 'رسید کمیشن' : 'هیچ دخل';
            $key = "دخل";
        } else if ($key == 'company') {
            $value = $check_values[1] ? $check_values[1] : $value;
            $key = "کمپنی ها";
        } else if ($key == 'دخل') {
            $value = $value == 2 ? 'دالری' : "افغانی";
            $key = " دخل";
        } else if ($key == 'نوعیت رسید کمپنی ها') {
            $value = $value == 'raft' ? 'آمد' : "رفت";
            $key = "نوعیت";
        }
        // else if ($key == "Item ID") {
        //     $value = $check_values[1] ? $check_values[1] : $value;
        // }
        $th .= "<th>$key</th>";
        $td .= "<td>$value</td>";
        $div_key .= "<div class=' p-3 bg-success text-center '>$key</div>";
        $div_value .= "<div class='container p-3 bg-success'>$value</div>";
    }

    return [$th, $td, $div_key, $div_value];
}
