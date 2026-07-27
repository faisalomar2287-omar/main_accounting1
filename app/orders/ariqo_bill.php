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

        <div class="d-flex justify-content-center gap-2 p-2 no_print">
            <div><button class="btn btn-danger toggle_logo">لوگو</button></div>
            <div><button class="btn btn-info toggle_qrcode">QR Code</button></div>
            <div><button class="btn btn-warning" onclick="print();">چاپ</button></div>
        </div>

        <div class="logo_div text-center"><img src="../../assets/image/ariqo_logo.jpg"></div>

        <table class="table table-bordered text-center align-middle">
            <tbody>
                <tr>
                    <td>بل نمبر</td>
                    <td><?= $data['id'] ?></td>
                </tr>
                <tr>
                    <td>بل مشتری</td>
                    <td><?= $data['cust_name'] ?></td>
                </tr>
                <tr>
                    <td>تاریخ</td>
                    <td><?= $data['date_shamsi'] ?></td>
                </tr>
                <tr>
                    <td>آدرس</td>
                    <td><?= $datac['location'] ?></td>
                </tr>
                <tr>
                    <td>شماره</td>
                    <td><?= $datac['phone'] ?></td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered text-center align-middle">
            <tbody>
                <tr>
                    <td>جنس</td>
                    <td>تعداد</td>
                    <td>فیات</td>
                </tr>
                <?php $sum_total = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $sum_total += $row['amount'] * $row['price'];
                    echo "<tr>
                        <td>" . $row['name'] . "</td>
                        <td>" . number_format($row['amount'], 2) . "</td>
                        <td>" . number_format($row['price'], 2) . "</td>
                    </tr>";
                } ?>
            </tbody>
        </table>

        <div class="text-center">مجموع: <?= number_format($sum_total, 2); ?></div>

        <div class="qrcode_div text-center"><img style="width: 2cm; height: 2cm;" src="../../assets/image/ariqo_qrcode.jpeg"></div>

    </div>

    <script src="../../assets/js/jquery.js"></script>
    <script>
        $(document).on('click', '.toggle_logo', function() {
            $('.logo_div').toggle();
        });

        $(document).on('click', '.toggle_qrcode', function() {
            $('.qrcode_div').toggle();
        });
        
        print();
    </script>
</body>

</html>