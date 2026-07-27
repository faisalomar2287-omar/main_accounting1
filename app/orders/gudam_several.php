<?php

require_once('../../connection.php');

$id = $_GET['order_id'];
$order = mysqli_fetch_assoc(mysqli_query($con, "SELECT *,
(SELECT note_chek FROM orders WHERE id = order_vu.id) AS note_chek
FROM order_vu WHERE id = '$id'"));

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

        <!-- Order Info -->
        <div class="d-flex flex-wrap justify-content-around p-2 my-2">
            <div><strong>نام مشتری:</strong> <?= $order['cust_name'] ?></div>
            <div><strong>نمبر چک:</strong> <?= $order['id'] ?></div>
            <div class="d-flex gap-1">
                <div class="fw-bold">تاریخ:</div>
                <div class="ltr"><?= $order['date'] ?></div>
            </div>
            <div><strong>یادداشت:</strong> <?= $order['note_chek'] ?></div>
        </div>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>شماره</th>
                    <th>نام گدام</th>
                    <th>نام جنس</th>
                    <th>تعداد</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($con, "SELECT *,
                    (SELECT name FROM items_vu WHERE id = o.item_id) AS name,
                    (SELECT stock_name FROM items_vu WHERE id = o.item_id) AS stock_name
                    FROM order_details AS o 
                    WHERE o_id='$id' AND gudam_check=1 
                    ORDER BY name, item_id ASC");

                $group_total = 0;
                $current_name = '';
                $num = 1;
                $last_item_id = 0; // track last item_id in the group

                while ($row = mysqli_fetch_assoc($result)):
                    // If we switched to a new item name, print previous total
                    if ($current_name != '' && $current_name != $row['name']) {
                        echo "<tr class='item_id{$last_item_id}'><th colspan='3'>مجموع</th><th>$group_total</th></tr>";
                        $group_total = 0; // reset total for new group
                    }

                    $current_name = $row['name'];
                    $group_total += $row['pesh_amount'];
                    $last_item_id = $row['item_id'];
                ?>
                    <tr class="item_id<?= $row['item_id'] ?>">
                        <td><?= $num++ ?></td>
                        <td><?= $row['stock_name'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['pesh_amount'] ?></td>
                    </tr>
                <?php endwhile; ?>

                <?php
                if ($current_name != '') {
                    echo "<tr class='item_id{$last_item_id}'><th colspan='3'>مجموع</th><th>$group_total</th></tr>";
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

    <input type="hidden" id="item_id" value="<?= $_GET['item_id']; ?>">

    <script src="../../assets/js/jquery.js"></script>
    <script src="../../assets/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="../../assets/bs-select/js/bootstrap-select.js"></script>
    <script src="../../assets/icon/all.min.js"></script>

    <script>
        let print_item = 0;

        function several_print() {
            const item_arr = $('#item_id').val().split(',');
            const total = item_arr.length;
            if (print_item >= total) return;
            item_arr.forEach(id => $('.item_id' + id).hide());
            $('.item_id' + item_arr[print_item]).show();
            setTimeout(() => print(), 300);
            print_item++;
        }
        window.onafterprint = () => setTimeout(several_print, 300);
        several_print();
    </script>

</body>

</html>