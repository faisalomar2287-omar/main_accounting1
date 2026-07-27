<?php
    require_once('../../connection.php');
    mysqli_set_charset($con,"utf8");
    $query = "select * from items where id=".$_GET['link'];
    $result = mysqli_query($con,$query);
    $json_array=Array();
    while ($row=mysqli_fetch_assoc($result))
    {
        $json_array[]=$row;
    }
    echo json_encode($json_array);
?>