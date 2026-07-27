<?php

include('../../connection.php');
include('../home/php.php');

$all_id = '';
if (isset($_GET['ids'])) {
    $ids = $_GET['ids'];
    foreach ($ids as $id) {
        if (!($id == 'on' || $id == 'all')) {
            $all_id .= $id . ',';
        }
    }
    $all_id = rtrim($all_id, ',');
}

$customers = $con->query("select GROUP_CONCAT(DISTINCT customers.name SEPARATOR ' - ') as names from orders
join customers on customers.id=orders.customers_id
where orders.id in ($all_id)")->fetch_assoc()['names'];

$sum_amount = 0;
$sum_palet = 0;
$select = $con->query("select *,
(select sum(bill_id) from orders where id in ($all_id)) as palet,
sum(order_details.amount) as amount_item
from orders
join order_details on order_details.o_id=orders.id
join items on order_details.item_id=items.id
where orders.id in ($all_id)
group by order_details.item_id");

$date = $con->query("select date_shamsi from orders
where orders.id in ($all_id)")->fetch_assoc()['date_shamsi'];

?>
<html>

<head>
    <link rel="stylesheet" href='../../assets/bootstrap/bootstrap.rtl.min.css'>
    <style>
        * {
            direction: rtl;
        }

        @media print {
            .no_print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="text-center m-1"><button class="btn btn-warning no_print" onclick="print();">چاپ</button></div>

    <div class="">
        <div class="d-flex">
            <div class="px-2"><b>تاریخ:</b></div>
            <div><?php echo $date; ?></div>
        </div>
        <div class="d-flex">
            <div class="px-2"><b>مشتریان:</b></div>
            <div class="text-center"><?php echo $customers; ?></div>
        </div>

    </div>
    <div class="border m-2">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>نام جنس</th>
                    <th>تعداد کارتن</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($read = $select->fetch_assoc()) {
                    $sum_amount += $read['amount_item'];
                    $sum_palet = $read['palet'];
                    echo '<tr>
            			<td>' . $read['name'] . '</td>
            			<td>' . my_number_format($read['amount_item']) . '</td>
            		</tr>';
                } ?>
                <tr>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <th>مجموع تعداد</th>
                    <th><?php echo my_number_format($sum_amount); ?></th>
                </tr>
                <tr>
                    <th>مجموع پلیت</th>
                    <th><?php echo my_number_format($sum_palet); ?></th>
                </tr>
            </tbody>
        </table>
    </div>

</body>
<script src='../../assets/bootstrap/bootstrap.bundle.min.js'></script>

</html>