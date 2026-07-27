<?php

session_start();
$_SESSION['title'] = 'حذف';
include('../home/menu.php');

if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
}

$query = "delete from reminder where reminder_id = '$deleteid'";
$result = mysqli_query($con, $query);

$_GET['page'] == 'orders_receipt' ? $page = '../orders_receipt/' : $page = '';

echo "<script>
    function redirect(){
        window.location='" . $page . "list.php?id=" . $_GET['customer_id'] . "&customer_id=" . $_GET['customer_id'] . "';
    }
    setTimeout('redirect()',0);
</script>";
