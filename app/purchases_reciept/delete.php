<?php

session_start();
$_SESSION['title'] = 'حذف رسید';
include('../home/menu.php');


if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
}
$query = "select * from purchase_reciepts_vu where id='$deleteid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['descripition'];
$amount = $row['amount'];
$date = $row['date_meladi'];
$date_shamsi = $row['date_shamsi'];
$currency = $row['currency'];
$cid = $row['companey_id'];
$amount_from = $row['amount_from'];
$dakhl2 = $row['cur_from'];
$type = $row['type'];
$cur_from = $row["cur_from"];


$query1 = "select * from purchase_reciepts where id='$deleteid'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$dakhl = $row1['dakhl'];
$company = $row1['companey_id'];
// $cur_from = $row1['cur_for'];
$amount = $row1["amount"];
$pid = $row1["pid"];

$company_name = get_name('name', 'employees', 'id', $company);
if ($type == 'raft') {
    $type = 'رفت';
} else if ($type == 'amad') {
    $type = 'آمد';
}

if($cur_from == null){
    $cur_from = '';
}

$old_update = [
    'تفصیل' => $description,
    'مقدار' => $amount,
    'پرداخت از دخل' => $dakhl,
    'نوع رسید' => $type,
    'مربوط خرید گدام' => $pid,
    'کمپنی' => $company_name,
    'پول معادل' => $amount_from,
    'انتخاب دخل پول معادل' => $cur_from,
    'تاریخ' => $date_shamsi
];

$new_update = [
    'تفصیل' => '',
    'مقدار' => '',
    'پرداخت از دخل' => '',
    'نوع رسید' => '',
    'مربوط خرید گدام' => $pid,
    'کمپنی' => '',
    'پول معادل' => '',
    'انتخاب دخل پول معادل' => '',
    'تاریخ' => ''
];

insert_audit("رسیدات کمپنی", $deleteid, $new_update, $old_update, $_SESSION["u_id"], select_last_id() + 1, 1);




$query = "delete from purchase_reciepts where id = '$deleteid'";
$result = mysqli_query($con, $query);

$query = "delete from transactions where r_id = '$deleteid' and type = 'pr'";
$result = mysqli_query($con, $query);

echo "
    <script>
        function redirect(){
            window.location='list.php';
        }
        
        setTimeout('redirect()',0);
    </script>
 ";
