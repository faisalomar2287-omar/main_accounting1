<?php

require_once('../../connection.php');
mysqli_set_charset($con, "utf8");

$id = $_GET['link'];

// $id = explode('-', $_GET['link'])[0];
// $n = explode('-', $_GET['link'])[1];

// if ($n == 1) {
//     $mount = ", 1 as sub_amount";
//     $type = ", type as sub_type";
// } else {
//     $mount = ", (select amount$n from items where items.id=items_vu.id) as sub_amount";
//     $type = ", (select type$n from items where items.id=items_vu.id) as sub_type";
// }

$output = '';
$query = "select *,

1 as sub_amount1,
type as sub_type1,

(select amount2 from items where items.id=items_vu.id) as sub_amount2,
(select type2 from items where items.id=items_vu.id) as sub_type2,

(select amount3 from items where items.id=items_vu.id) as sub_amount3,
(select type3 from items where items.id=items_vu.id) as sub_type3

from items_vu where id=$id";
$result = mysqli_query($con, $query);
$json_array = array();
while ($row = mysqli_fetch_assoc($result)) {
    $json_array[] = $row;
}
echo json_encode($json_array);
