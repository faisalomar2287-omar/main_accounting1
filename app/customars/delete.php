<?php

ob_start();
session_start();
$_SESSION['title'] = 'حذف';
include('../home/menu.php');

if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
    $cust_id = $_GET['cust_id'];
}

$query = "delete from lock_balance where lock_balance_id = '$deleteid'";
$result = mysqli_query($con, $query);

if ($result) {
    header("location:lock_balance.php?id=$cust_id");
}