<?php
require_once('../../connection.php');

mysqli_set_charset($con , "utf8");

if($_GET['link'] == ""){
    $result = $con->query("select * from  companies");
} else {
    $result = $con->query("select * from  companies where name LIKE '%".$_GET['link']."%'");
}
$json_array=Array();
while ($row=$result->fetch_assoc())
{
    $json_array[]=$row;
}
echo json_encode($json_array);
?>