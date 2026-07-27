<?php
require_once('../../connection.php');
mysqli_set_charset($con , "utf8");
$output = '';
$item_id = $_GET['link'];

$query = "select * from customer_bal_vu where name LIKE '%".$_GET['link']."%' order by id ASC Limit 15";
$result = mysqli_query($con,$query);
$json_array=Array();
while ($row=mysqli_fetch_assoc($result))
{
    $json_array[]=$row;
}
echo json_encode($json_array);
?>