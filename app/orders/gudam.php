<?php
require_once('../../connection.php');

$id = $_GET['id'];
$query = mysqli_query($con, "select *,
(select note_chek from orders where id = order_vu.id) as note_chek
from order_vu where id='$id'");
$data = mysqli_fetch_assoc($query);

$details = mysqli_query($con, "select *,
ifnull((select concat(amount2 ,',', type2 ,',', type) from items where id=o.item_id),'0,0,0') as item_info,
(select name from items_vu where id=o.item_id) as name,
(select stock_name from items_vu where id=o.item_id) as stock_name
from order_details as o 
where o_id='$id' and gudam_check = 1");

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>چک گدام</title>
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
            <div><strong>نام مشتری:</strong> <?= $data['cust_name'] ?></div>
            <div><strong>نمبر چک:</strong> <?= $data['id'] ?></div>
            <div class="d-flex gap-1">
                <div class="fw-bold">تاریخ:</div>
                <div class="ltr"><?= $data['date'] ?></div>
            </div>
            <div><strong>یادداشت:</strong> <?= $data['note_chek'] ?></div>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>نام گدام</th>
                    <th>نام جنس</th>
                    <th>تعداد </th>
             
                </tr>
            </thead>
            <tbody>
                <?php
                $num = 1;
                while ($row = mysqli_fetch_assoc($details)) {

                    $amount2 = explode(',', $row['item_info'])[0] * $row['pesh_amount'];
                    $type2 = explode(',', $row['item_info'])[1];
                    $type = explode(',', $row['item_info'])[2];

                    echo "<tr>
                        <td>$num</td>
                        <td>" . $row['stock_name'] . "</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['pesh_amount'] . " " . $type . "</td>
       
                    </tr>";
                    $num++;
                }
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