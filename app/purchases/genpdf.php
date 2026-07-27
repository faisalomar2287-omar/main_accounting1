<?php
require_once('../../connection.php');

$pid = $_GET['id'];
$query = mysqli_query($con, "select * from purchase_list_vu where id = '$pid'");
$data = mysqli_fetch_array($query);
$comp_id = $data['companey_id'];

$query = mysqli_query($con, "select *,
(select currency from currency where id = c.currency) as currency_name
from companies as c where id = '$comp_id'");
$datac = mysqli_fetch_array($query);

$query = "select *,
(select discount from purchase_details where id = purchase_details_list_vu.id)as c_discount
from purchase_details_list_vu where pid='$pid'";
$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>بل خرید</title>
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
            <div><strong>نام کمپنی:</strong> <?= $data['name'] ?></div>
            <div class="d-flex gap-1">
                <div class="fw-bold">تاریخ:</div>
                <div class="ltr"><?= $data['date_shamsi'] ?></div>
            </div>
            <div><strong>ارز:</strong> <?= $datac['currency_name'] ?></div>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>نام جنس</th>
                    <th>تعداد</th>
                    <th>فیات</th>
                    <th>تخفیف</th>
                    <th>مجموع</th>
                </tr>
            </thead>
            <tbody>
                <?php $num = 1;
                $sum_total = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $sum_total += $total = $row['amount'] * $row['price'];
                    echo "<tr>
                        <td>$num</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . number_format($row['amount'], 2) . "</td>
                        <td>" . number_format($row['price'], 2) . "</td>
                        <td>" . number_format($row['discount'], 2) . "</td>
                        <td>" . number_format($total, 2) . "</td>
                    </tr>";
                    $num++;
                } ?>
            </tbody>
        </table>

        <hr>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>مجموع</th>
                    <th>بیلانس گذشته</th>
                    <th>جمله شد</th>
                </tr>
            </thead>
            <tbody>
                <?php $row = $con->query("select
                ifnull((select initial_belance from companies where id='$comp_id'), 0) as initial_belance,

                ifnull((select sum(total) from purchase_list_vu where companey_id='$comp_id'
                and (status=0 or status=1) and date_shamsi<'" . $data['date_shamsi'] . "'),0) as total,

                ifnull((select sum(amount) from purchase_reciepts where type='amad'
                and companey_id='$comp_id' and date_shamsi<'" . $data['date_shamsi'] . "'),0) as amad,

                ifnull((select sum(amount) from company_expans where company='$comp_id'
                and date<'" . $data['date_shamsi'] . "'),0) as c_masraf,

                ifnull((select sum(amount) from purchase_reciepts where type='raft'
                and companey_id='$comp_id' and date_shamsi<'" . $data['date_shamsi'] . "'),0) as raft,

                ifnull((select sum(total) from purchase_list_vu where companey_id ='$comp_id'
                and status=2 and date_shamsi<'" . $data['date_shamsi'] . "'),0) as total_mostarad

                ")->fetch_assoc();
                $last_balance = ($row['initial_belance'] + $row['total'] + $row['amad'] + $row['c_masraf']) - ($row['raft'] + $row['total_mostarad']);
                
                echo "<tr>
                        <td>" . number_format($sum_total, 2) . "</td>
                        <td class='ltr'>" . number_format($last_balance, 2) . "</td>
                        <td class='ltr'>" . number_format($last_balance + $sum_total, 2) . "</td>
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