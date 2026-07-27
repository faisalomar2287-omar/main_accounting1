<?php

session_start();
$_SESSION['title'] = 'فعالیت مشتریان';
include('../home/menu.php');

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-2">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color">فعالیت مشتریان</div>
        </h5>
        <div class="my-1"><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        <form method="post" class="d-flex flex-wrap gap-2">
            <div class="my-1">
                <select name="status" class="rounded-2 px-2">
                    <option value="all">همه</option>
                    <option value="talab">طلبداران</option>
                    <option value="qarz">قرضداران</option>
                    <option value="zero">صفر</option>
                </select>
            </div>
            <div class="my-1"><input type="search" name="search" class="form-control input-sm" placeholder="جستجو..."></div>
            <div class="my-1"><button class="btn btn-sm btn-secondary h-100"><i class="fa-solid fa-search"></i></button></div>
        </form>
    </div>

    <style>
        tr:nth-child(odd) {
            background-color: transparent;
        }
    </style>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>مشتری</th>
                <th>مجموعه</th>
                <th class="text-right ps-3">لیست</th>
            </tr>
            <?php $search = '';
            if (isset($_POST['search'])) {
                $_POST['search'] == '' ? $search = '' : $search = "where `name` like '%" . $_POST['search'] . "%' ";
            }
            $bg = '#fff';
            $query = "select *,
            (select currency from currency where currency.id=type) as currency_name
            from customers $search order by id asc";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {

                $balance = 0;

                $order_total = 0;
                $order_list = '';
                $select_order = mysqli_query($con, "select description,
                (total - total_c_discount) as amount
                from order_vu where status=0 and customers_id=" . $row['id']);
                while ($row_order = mysqli_fetch_assoc($select_order)) {
                    $order_total += $row_order['amount'];
                    $order_list .= '<div class="receipt_box">
                        <div class="bg-light mt-2 px-2 rounded-2">' . my_number_format($row_order['amount']) . '</div>
                        <div class="brand_color px-2" style=font-size:13px >' . $row_order['description'] . '</div>
                    </div>';
                }

                $receipt2_total = 0;
                $receipt2_list = '';
                $select_receipt = mysqli_query($con, "select amount,description from receipts where type=2 and customer=" . $row['id']);
                while ($row_receipt = mysqli_fetch_assoc($select_receipt)) {
                    $receipt2_total += $row_receipt['amount'];
                    $receipt2_list .= '<div class="receipt_box">
                        <div class="bg-light mt-2 px-2 rounded-2">' . my_number_format($row_receipt['amount']) . '</div>
                        <div class="brand_color px-2" style=font-size:13px >' . $row_receipt['description'] . '</div>
                    </div>';
                }

                $receipt0_total = 0;
                $receipt0_list = '';
                $select_receipt = mysqli_query($con, "select amount,description from receipts where type=0 and customer=" . $row['id']);
                while ($row_receipt = mysqli_fetch_assoc($select_receipt)) {
                    $receipt0_total += $row_receipt['amount'];
                    $receipt0_list .= '<div class="receipt_box">
                        <div class="bg-light mt-2 px-2 rounded-2">' . my_number_format($row_receipt['amount']) . '</div>
                        <div class="brand_color px-2" style=font-size:13px >' . $row_receipt['description'] . '</div>
                    </div>';
                }

                $reminder_list = '';
                $select_reminder = mysqli_query($con, "select date,tafsel from reminder where customer_id=" . $row['id']);
                while ($row_reminder = mysqli_fetch_assoc($select_reminder)) {
                    $reminder_list .= '<div class="receipt_box">
                        <div class="bg-light mt-2 px-2 rounded-2">' . $row_reminder['date'] . '</div>
                        <div class="brand_color px-2" style=font-size:13px >' . $row_reminder['tafsel'] . '</div>
                    </div>';
                }

                $balance = $order_total + $receipt2_total - $receipt0_total  + $row['initial_belance'];

                if ($balance > 0) {
                    $status = 'قرضدار';
                    if (isset($_POST['status'])) {
                        if ($_POST['status'] == 'talab' || $_POST['status'] == 'zero') {
                            continue;
                        }
                    }
                } else if ($balance < 0) {
                    $status = 'طلبدار';
                    $balance = $balance * -1;
                    if (isset($_POST['status'])) {
                        if ($_POST['status'] == 'qarz' || $_POST['status'] == 'zero') {
                            continue;
                        }
                    }
                } else {
                    $status = '';
                    $row_status = 'zero';
                    if (isset($_POST['status'])) {
                        if ($_POST['status'] == 'qarz' || $_POST['status'] == 'talab') {
                            continue;
                        }
                    }
                }

                echo '<tr style="background-color:' . $bg . ';">
                    <td rowspan="4">' . $row['id'] . '</td>
                    <td rowspan="4">
                        ' . my_number_format($row['initial_belance']) . ' <b class="text-info">' . $row['description'] . '</b><hr class="m-1">
                        ' . $row['name'] . '<hr class="m-1">
                        ' . my_number_format($balance) . ' ' . $row['currency_name'] . ' <b class="brand_color">' . $status . '</b></td>
                    <td>' . my_number_format($order_total) . ' <b class="text-primary">فروش</b></td>
                    <td><div class="d-flex flex-wrap justify-content-start">' . $order_list . '</div></td>
                </tr>
                <tr style="background-color:' . $bg . ';">
                    <td>' . my_number_format($receipt2_total) . ' <b class="text-danger">رفت</b></td>
                    <td><div class="d-flex flex-wrap justify-content-start">' . $receipt2_list . '</div></td>
                </tr>
                <tr style="background-color:' . $bg . ';">
                    <td>' . my_number_format($receipt0_total) . ' <b class="text-success">آمد</b></td>
                    <td><div class="d-flex flex-wrap justify-content-start">' . $receipt0_list . '</div></td>
                </tr>
                <tr style="background-color:' . $bg . ';">
                    <td><b class="text-secondary">یادآور</b></td>
                    <td><div class="d-flex flex-wrap justify-content-start">' . $reminder_list . '</div></td>
                </tr>';

                $bg == '#fff' ? $bg = '#eee' : $bg = '#fff';
            } ?>
        </table>
    </div>
</div>

<?php include('../home/footer.php'); ?>
</body>

</html>