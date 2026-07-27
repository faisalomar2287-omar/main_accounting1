<?php
require_once('../../connection.php');

$id = $_GET['id'];
$con->query('update orders set print=1 where id = ' . $id);

$query = mysqli_query($con, "select *,
taim_daqiq as time_daqiq
from order_vu where id = '$id'");
$data = mysqli_fetch_array($query);
$cust_id = $data['customers_id'];
$time_daqiq = $data['time_daqiq'];

$query = mysqli_query($con, "select *,
(select currency from currency where id = c.type) as currency
from customers as c where id = '$cust_id'");
$datac = mysqli_fetch_array($query);

$query = "select *,
(select bill_id from orders where id = order_details_list_vu.o_id)as bill_id,
(select c_discount from order_details where id = order_details_list_vu.id)as c_discount,
(select checkbox from order_details where id = order_details_list_vu.id)as checkbox,
(select date from items where items.id =item_id)as expire_date,
(select type_frosh from order_details where id = order_details_list_vu.id)as type_frosh,
(select amount2 from items where items.id=order_details_list_vu.item_id)as amount2
from order_details_list_vu where o_id='$id'";
$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>بل فروش</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/image/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/bootstrap/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="../../assets/bs-select/css/bootstrap-select.css">
    <link rel="stylesheet" href="../../assets/icon/all.min.css">
    <?php echo "<style> :root {
    --theme: $s_demo;
    --theme_light: " . $s_demo . "aa;
    } </style>";
    include('../lib/style.php'); ?>
</head>

<body>

    <div class="paper Pinar bg-white-opacity">

        <?php include('../../bill_header.php'); ?>

        <hr class="my-1">

        <div class="d-flex flex-wrap justify-content-around p-2 my-2">
            <div><strong>بل نمبر:</strong> <?= $data['id'] ?></div>
            <div><strong>نام مشتری:</strong> <?= $data['cust_name'] ?></div>
            <div class="d-flex gap-1">
                <div class="fw-bold">تاریخ:</div>
                <div class="ltr"><?= $data['date_shamsi'] ?></div>
            </div>
            <div><strong>ارز:</strong> <?= $datac['currency'] ?></div>
            <div><strong>تفصیلات:</strong> <?= $data['description'] ?></div>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <?= $s_checkbox == 1 ? '<th></th>' : '';  ?>
                    <th>نام جنس</th>
                    <?= $s_tarikh_inqiza == 1 ? '<th>انقضاء</th>' : '';  ?>
                    <th hidden>تعداد کارتن</th>
                    <th>تعداد</th>
                    <th>واحد</th>
                    <th>فیات</th>
                    <?= $s_takhfif_frosh == 1 ? '<th>تخفیف</th>' : '';  ?>
                    <th>مجموع</th>
                </tr>
            </thead>
            <tbody>
                <?php $num = 1;
                $sum_amount = 0;
                $sum_bill_id = 0;
                while ($row = mysqli_fetch_assoc($result)) {

                    $checkbox = '';
                    if ($s_checkbox == 1) {
                        $checkbox = $row['checkbox'] == 1 ? '+' : '';
                        $checkbox = "<td>$checkbox</td>";
                    }

                    $expire_date = $s_tarikh_inqiza == 1 ? "<td>" . $row['expire_date'] . "</td>" : '';
                    $c_discount = $s_takhfif_frosh == 1 ? "<td>" . number_format($row['c_discount'], 2) . "</td>" : '';

                    $total = $row['amount'] * $row['price'];
                    $sum_amount += $row['amount'];

                    $bill_id = $row['bill_id'];

                    $amount2 = $row['amount2'] < 1 ? '' : number_format($row['amount'] / $row['amount2'], 2);

                    echo "<tr>
                        <td>$num</td>
                        $checkbox
                        <td>" . $row['name'] . "</td>
                        $expire_date
                        <td hidden>" . $amount2 . "</td>
                        <td>" . number_format($row['amount'], 2) . "</td>
                        <td>" . $row['type_frosh'] . "</td>
                        <td>" . number_format($row['price'], 2) . "</td>
                        $c_discount
                        <td>" . number_format($total, 2) . "</td>
                    </tr>";
                    $num++;
                } ?>
            </tbody>
        </table>

        <hr>

        <?php $total_c_discount = $s_takhfif_frosh == 1 ? "<td>" . number_format($data['total_c_discount'], 2) . "</td>" : '';

        $query = mysqli_query($con, "select initial_belance from customers where id = '$cust_id'");
        $datai = mysqli_fetch_array($query);

        $query = mysqli_query($con, "select sum(total+extra_price) as total_l, sum(total_c_discount) as takhfif_l from order_vu where customers_id = '$cust_id' and (status = 0 or status = 1) and id < '$id'");
        $data2 = mysqli_fetch_array($query);

        $query12 = mysqli_query($con, "select sum(total+extra_price) as total_mustaradi, sum(total_c_discount) as takhfif_mustaradi from order_vu where customers_id = '$cust_id' and status = 2 and id < '$id'");
        $data12 = mysqli_fetch_array($query12);

        $query13 = mysqli_query($con, "select sum(total+extra_price) as total_khaid, sum(total_c_discount) as takhfif_khaid from order_vu where customers_id = '$cust_id' and status = 3 and id < '$id'");
        $data13 = mysqli_fetch_array($query13);

        $date = $data['date'];
        $shamsi_date = $data['date_shamsi'];
        $query = mysqli_query($con, "select sum(amount) as receipt from receipts where customer = '$cust_id' and (shamsi_date < '$shamsi_date' or (shamsi_date = '$shamsi_date' and time_daqiq < '$time_daqiq')) and type = 0");
        $data3 = mysqli_fetch_array($query);

        $query = mysqli_query($con, "select sum(amount) as receipt from receipts where customer = '$cust_id' and (shamsi_date < '$shamsi_date' or (shamsi_date = '$shamsi_date' and time_daqiq < '$time_daqiq')) and type = 2");
        $data_cust_greft = mysqli_fetch_array($query);

        $data['total'] += $data['extra_price'];

        if (isset($_GET['states'])) {
            $baqeiat_l = 0;
            $baqeiat_td = '';
            $total_belance = '';
        } else {
            $baqeiat_l = ($datai['initial_belance'] + $data2['total_l'] + $data_cust_greft['receipt'] + $data12['takhfif_mustaradi']) - ($data2['takhfif_l'] + $data3['receipt'] + $data12['total_mustaradi'] + $data13['total_khaid'] - $data13['takhfif_khaid']);
            $baqeiat_td = "<td>" . number_format($baqeiat_l, 2) . "</td>";
            $total_belance = "<td>" . number_format($baqeiat_l + $data['total'] - $data['total_c_discount'] + $data['expan'], 2) . "</td>";
        }

        $total_final = $data['total'] + $baqeiat_l + $data['expan'] - ($data['total_c_discount'] + $data['receipt']); ?>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>بل نمبر</th>
                    <th>مجموع تعداد</th>
                    <th>مجموع بل</th>
                    <?= $data['expan'] == 0 ? '' : '<th>مصرف بل</th>';  ?>
                    <?= $data['extra_price'] == 0 ? '' : '<th>مبلغ اضافه</th>';  ?>
                    <?= $s_takhfif_frosh == 1 ? '<th>مجموع تخفیف</th>' : '';  ?>
                    <?= isset($_GET['states']) ? '' : '<th>باقیات گذشته</th>';  ?>
                    <?= isset($_GET['states']) ? '' : '<th>مجموع حسابات</th>';  ?>
                    <th>مقدار رسید</th>
                    <th>باقی مانده</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $expan = $data['expan'] == 0 ? '' : "<td>" . number_format($data['expan'], 2) . "</td>";
                $extra_price = $data['extra_price'] == 0 ? '' : "<td>" . number_format($data['extra_price'], 2) . "</td>";

                echo "<tr>
                        <td>" . number_format($bill_id, 2) . "</td>
                        <td>" . number_format($sum_amount, 2) . "</td>
                        <td>" . number_format($data['total'], 2) . "</td>
                        " . $expan . "
                        " . $extra_price . "
                        $total_c_discount
                        $baqeiat_td
                        $total_belance
                        <td>" . number_format($data['receipt'], 2) . "</td>
                        <td>" . number_format($total_final, 2) . "</td>
                    </tr>";
                ?>
            </tbody>
        </table>

    </div>

    <div class="fixed-bottom"><div><img src="../../assets/image/bill_design.png"></div></div>
    <div class="fixed-bottom pb-5 px-3 ltr"><b class="bg-white"><?php echo date('Y-m-d | h:i:s A'); ?></b></div>
    <div class="d-flex justify-content-between text-white fixed-bottom w-100 py-1 px-3">
        <div>سند هذا بدون مهر و امضاء مدار اعتبار نیست.</div>
        <div>دیتابیس حسابداری ریان - 0785240730</div>
    </div>

    <script>
        print();
    </script>
</body>

</html>