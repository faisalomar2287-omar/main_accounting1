<?php
require_once('../../connection.php');
mysqli_set_charset($con , "utf8");
$output = '';
$item_id = $_GET['link'];
$cust_id = $_GET['cust_id'];

$query = "select *,
IFNULL((select oprice from items_report_for_orders where oitemid = items_vu.id and customers_id = '$cust_id' order by id desc Limit 1),0) as oprice 
from items_vu where name LIKE '%".$_GET['link']."%' and height != 0 order by stock ASC Limit 15";
$result = mysqli_query($con,$query);
$json_array=Array();
while ($row=mysqli_fetch_assoc($result))
{
    $json_array[]=$row;
}
echo json_encode($json_array);
?>