<?php
require_once('../../connection.php');
mysqli_set_charset($con, "utf8");
session_start();
$output = '';

$user_name = $con->query('select u_name from user where u_id=' . $_SESSION['u_id'])->fetch_assoc()['u_name'];

$item_id = $_GET['link'];
$cust_id = $_GET['cust_id'];

// $query = "select *,
// IFNULL((select oprice from items_report_for_orders where oitemid = items_vu.id and customers_id = '$cust_id' order by id desc Limit 1),0) as oprice 
// from items_vu where name LIKE '%".$_GET['link']."%' and height = 0 order by stock ASC Limit 15";

$query = "select * from (

    select
    id,
    name,
    amount as exist_qty,
    amount,
    'تعداد' as amount_label,
    type,
    '1' as n,
    stock_name,
    stock,
    last_price,
    company as detail,
    IFNULL((select oprice from items_report_for_orders where oitemid = items_vu.id and customers_id = '$cust_id' order by id desc Limit 1),0) as oprice
    from items_vu where (name LIKE '%" . $_GET['link'] . "%' or company='" . $_GET['link'] . "') and height=0

) as combined order by name,n asc limit 15";

$result = mysqli_query($con, $query);
$json_array = array();
while ($row = mysqli_fetch_assoc($result)) {
    if ($user_name != 'RAHIMI' || $row['stock'] == 1) {
        $json_array[] = $row;
    }
}
echo json_encode($json_array);

// union all

// select id, name,
// amount as exist_qty,
// (select amount2 from items where items.id=items_vu.id) as amount,
// concat('فی ', type) as amount_label,
// (select type2 from items where items.id=items_vu.id) as type,
// '2' as n,
// stock_name,
// IFNULL((select oprice from items_report_for_orders where oitemid = items_vu.id and customers_id = '$cust_id' order by id desc Limit 1),0) as oprice
// from items_vu where name LIKE '%" . $_GET['link'] . "%' and (select amount2 from items where items.id=items_vu.id) != 0

// union all

// select id, name,
// amount as exist_qty,
// (select amount3 from items where items.id=items_vu.id) as amount,
// concat('فی ', type) as amount_label,
// (select type3 from items where items.id=items_vu.id) as type,
// '3' as n,
// stock_name,
// IFNULL((select oprice from items_report_for_orders where oitemid = items_vu.id and customers_id = '$cust_id' order by id desc Limit 1),0) as oprice
// from items_vu where name LIKE '%" . $_GET['link'] . "%' and (select amount3 from items where items.id=items_vu.id) != 0
