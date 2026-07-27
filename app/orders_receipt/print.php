<?php

require_once('../../connection.php');

$id = $_GET['id'];

$query = mysqli_query($con, "select *,
(select currency from currency where currency.id=cur_id) as currency_name
from reciepts_vu as c where id = '$id'");
$data = mysqli_fetch_array($query);
$cust_id = $data['customer_id'];
$amount2 = $data['amount'];
$type = $data['type'];

$searchquery = mysqli_query($con, "select * from customer_bal_vu where id = '$cust_id'") or die(mysqli_error($con));
$row = mysqli_fetch_assoc($searchquery);
$initial_belance = $row['initial_belance'];
$total = $row['total'];
$total_mostaradi = $row['total_mostaradi'];
$total_kharid = $row['total_kharid'];
$raft = $row['raft'];
$amad = $row['amad'];
$currency = $row['cur_name'];
$date = $row['date'];
$fesadi_pardakht = $row['fesadi_pardakht'];
$remain = ($initial_belance + $total + $amad) - ($raft + $total_mostaradi + $total_kharid);

if ($type == 0) {
    $last_balance = $remain + $amount2;
} else if ($type == 2) {
    $last_balance = $remain - $amount2;
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>چک رسید</title>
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

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>چک رسید</th>
                    <th><?= $id; ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>اسم مشتری</td>
                    <td><?= $data['name']; ?></td>
                </tr>
                <tr>
                    <td>تفصیلات</td>
                    <td><?= $data['description']; ?></td>
                </tr>
                <tr>
                    <td>ارز</td>
                    <td><?= $data['currency_name']; ?></td>
                </tr>
                <tr>
                    <td>تاریخ</td>
                    <td><?= $data['date']; ?></td>
                </tr>
                <tr>
                    <td>باقیات گذشته</td>
                    <td><?= number_format($last_balance, 2); ?></td>
                </tr>
                <tr>
                    <td>مقدار رسید</td>
                    <td><?= number_format($data['amount'], 2); ?></td>
                </tr>
                <tr>
                    <td>مناصفه رسید</td>
                    <td><?= number_format($data['amount'] / 2, 2); ?></td>
                </tr>
                <tr>
                    <td>صرف باقی بعد از رسید هذا</td>
                    <td><?= number_format($remain, 2); ?></td>
                </tr>
            </tbody>
        </table>

    </div>

    <div class="fixed-bottom">
        <div><img src="../../assets/image/bill_design.png"></div>
    </div>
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