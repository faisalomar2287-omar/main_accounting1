<?php

session_start();
$_SESSION['title'] = 'حذف رسید';
include('../home/menu.php');


if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
}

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
