<!--    🚩🚩🚩
        First Of All read the comment below
        🚩🚩🚩
-->
<!-- Past show type if the updated one crashed use this  -->

<?php
// $con = mysqli_connect("localhost", "root", "", "main_accounting");
// mysqli_set_charset($con, "utf8");
include '../../connection.php';
include '../home/php.php';

// $row_number = '';
// $show_row = '';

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

    ORDER BY a.event_time DESC

    limit $row_number offset $show_row

    ";

$tr = '';
$container = '';
$edit_id = '';
$merge_container = '';
$merge_counter = 0;
$result = mysqli_query($con, $sql);
$rows[] = '';
// if(mysqli_num_rows($result) > 0){
//     while($row = mysqli_fetch_assoc($result)){
//         $rows[] = $row;
//     }
// }
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        $th = '';
        $td = '';
        $th = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[0];
        $td = parsing_values($row["new_value"], $row['new_customer_name'] . ',' . $row['new_company_name'])[1];

        $old_value = $row['old_value'];
        $old_th = '';
        $old_td = '';

        $old_th = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[0];
        $old_td = parsing_values($row["old_value"], $row['old_customer_name'] . ',' . $row['old_company_name'])[1];
        // $old_div_key = parsing_values($row["old_value"], $row['old_customer_name'] . "," . $row['old_item_name'])[2];
        // $old_div_value = parsing_values($row["old_value"], $row['old_customer_name'] . "," . $row['old_item_name'])[3];

        // $container .=   "<div class='container d-flex'>
        //                     $old_div_key 
        //                 </div>";
       
        

        $tr .= '<tr class="">
                    <td>' . $row['id'] . '</td>
                    <td>' . $row['table_name'] . '</td>
                    <td>' . $row['row_id'] . '</td>
                    <td><table class="table table-bordered  table-sm text-center">
                    <tr class="">
                        <th></th>
                        ' . $th . '
                    </tr>
                    <tr class="">
                        <td>گذشته</td>
                        ' . $old_td . '
                    </tr>
                    <tr class="">
                        <th>جدید</th>
                        ' . $td . '
                    </tr>
                    </table></td>
                    <td>' . $row['event_time'] . '</td>
                    <td>' . $row['user_name'] . '</td>
                    <td>' . $row['edit_id'] . '</td>
                    <!-- <td class=""><div class="btn btn-sm btn-light" value="' . $row["id"] . '" data-bs-toggle="modal" data-bs-target="#detailed_container">Details</div></td> -->
                </tr>';
    }
}


echo $tr;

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
        // $div_key .= "<div class=' p-3 bg-success text-center'>$key</div>";
        // $div_value .= "<div class='container p-3 bg-success'>$value</div>";
    }

    return [$th, $td, $div_key, $div_value];
}
