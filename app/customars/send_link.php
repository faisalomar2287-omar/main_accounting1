<?php

/* --------------------------------------------------------

----- also update general.php code ------------------------

-------------------------------------------------------- */

$_SESSION['title'] = 'صورت حساب';
require_once('../../connection.php');
require_once('../home/php.php');

$cust = explode('=', base64_decode($_GET['id']))[1];
$query = mysqli_query($con, "select * from customer_bal_vu where id = '$cust'");
$row = mysqli_fetch_assoc($query);
$name = $row['name'];
$cur_name = $row['cur_name'];
$date_send = toShamsi(date('Y-m-d'));

?>

<html>

<head>
    <meta charset="UTF-8">
    <title>صورت حساب</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/image/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/bootstrap/bootstrap.rtl.min.css">
    <style>
        * {
            direction: rtl !important;
        }

        .dnone {
            display: none;
        }
    </style>
</head>

<body>

    <div class="box bg-light p-3">

        <div class="d-flex justify-content-between align-items-center">
            <h5>صورت حساب <?php echo $name; ?></h5>
            <div class="d-flex gap-1">
                <div><button class="btn btn-info btn-sm order_details_btn">نمایش اقلام</button></div>
                <div class="btn btn-sm btn-warning" onclick="print();">چاپ</div>
            </div>
        </div>

        <div class="overflow-auto bg-white rounded-3 shadow-sm my-3 pt-3 border">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>ID</th>
                    <th> تاریخ </th>
                    <th>تفصیلات</th>
                    <th>بل نمبر</th>
                    <th class="order_details_column dnone">نام جنس</th>
                    <th class="order_details_column dnone">تعداد جنس</th>
                    <th class="order_details_column dnone">قیمت جنس</th>
                    <th>نوع معامله</th>
                    <th>مقدار رفت (<?php echo $cur_name; ?>)</th>
                    <th>مقدار آمد (<?php echo $cur_name; ?>)</th>
                    <th>بیلانس (<?php echo $cur_name; ?>)</th>
                </tr>
                <?php

                $id1 = $cust;
                $query1 = "select initial_belance from customers where id='$id1'";
                $result1 = mysqli_query($con, $query1);
                $row1 = mysqli_fetch_assoc($result1);
                $initial_belance = $row1['initial_belance'];

                ?>

                <tr>
                    <td>0</td>
                    <td></td>
                    <td>بیلانس اولیه</td>
                    <td></td>
                    <th class="order_details_column dnone"></th>
                    <th class="order_details_column dnone"></th>
                    <th class="order_details_column dnone"></th>
                    <td>از درک بیلانس اولیه</td>
                    <td></td>
                    <td></td>
                    <td><?php echo number_format($initial_belance, 2); ?></td>
                    <td <?php echo $c_kameshan; ?>></td>

                </tr>

                <?php

                $company = $cust;
                $belance = $initial_belance;
                $tot_kameshan = 0;
                $query = "select * from report_last_vu where name ='$company' order by time_daqiq";

                $location = $con->query('select location from customers where id=' . $cust)->fetch_assoc()['location'];

                $cust_id = $cust;
                $query1 = "select initial_belance  from customers where id='$cust_id'";
                $result1 = mysqli_query($con, $query1);
                $row1 = mysqli_fetch_assoc($result1);
                $initial_belance = $row1['initial_belance'];

                $query2 = "select sum(total-total_c_discount+extra_price) as tot3 from order_vu where customers_id='$cust_id' and (status = 1 or status = 0)";
                $result2 = mysqli_query($con, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $tot3 = $row2['tot3'];


                $query3 = "select sum(total-total_c_discount+extra_price) as tot4 from order_vu where customers_id='$cust_id' and status = 2";
                $result3 = mysqli_query($con, $query3);
                $row3 = mysqli_fetch_assoc($result3);
                $tot4 = $row3['tot4'];

                $query5 = "select sum(total-total_c_discount+extra_price) as tot5 from order_vu where customers_id='$cust_id' and status = 3";
                $result5 = mysqli_query($con, $query5);
                $row5 = mysqli_fetch_assoc($result5);
                $tot5 = $row5['tot5'];


                $query6 = "select sum(amount) as amad from receipts where customer='$cust_id' and type = 0";
                $result6 = mysqli_query($con, $query6);
                $row6 = mysqli_fetch_assoc($result6);
                $amad = $row6['amad'];

                $query6 = "select sum(amount) as raft from receipts where customer='$cust_id' and type = 2";
                $result6 = mysqli_query($con, $query6);
                $row6 = mysqli_fetch_assoc($result6);
                $raft = $row6['raft'];

                $c_tot3 = number_format($tot3, 2);
                $c_tot4 = number_format($tot4, 2);
                $c_tot5 = number_format($tot5, 2);
                $c_amad = number_format($amad, 2);
                $c_raft = number_format($raft, 2);

                $id = 0;
                $dakhl = '';
                $sum_kameshan = 0;
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $date = $row['date'];
                    $date_shamsi = $row['date_shamsi'];
                    $name = $row['name'];
                    $total = $row['total'];
                    $description = $row['description'];
                    $type = $row['type'];
                    $bill_id = $row['bill_id'];
                    $kameshan = $row['kameshan'];
                    $dakhl = $row['dakhl'];

                    $style_color;
                    $text;
                    $tot_amadn = "";
                    $tot_raftn = "";

                    if ($dakhl == '0') {
                        $text = 'رسید کمیشن';
                        $tot_amadn = $total;
                        if ($location == 'cu') {
                            $tot_kameshan -= $total;
                            $belance -= $total;
                        } else {
                            $tot_kameshan += $total;
                            $belance += $total;
                        }
                        $sum_kameshan += $total;
                    } else if ($type == 'r') {
                        $text = 'آمد پول';
                        $belance -= $total;
                        $style_color = " style='color:black; direction:ltr;'";
                        $tot_amadn = $total;
                        $tot_amadn = number_format($tot_amadn, 2);

                        if ($total == 0) {
                            $style_color = " style='color:black; background-color:rgb(122, 160, 231);'";
                        }
                    } elseif ($type == 'g') {
                        $text = 'رفت پول';
                        $belance += $total;
                        $style_color = " style='color:red; direction:ltr; '";
                        $tot_raftn = $total;
                        $tot_raftn = number_format($tot_raftn, 2);
                    } elseif ($type == 1) {
                        $text = 'پیش فروش';
                        $belance += $total;
                        $style_color = " style='color:red; direction:ltr;' cursor: pointer;";
                        $tot_raftn = $total;
                        $tot_raftn = number_format($tot_raftn, 2);

                        $tot_kameshan += $kameshan;
                    } elseif ($type == 2) {
                        $text = 'مستردی';
                        $belance -= $total;
                        $style_color = " style='color:black; direction:ltr;'";
                        $tot_amadn = $total;
                        $tot_amadn = number_format($tot_amadn, 2);
                        $tot_kameshan -= $kameshan;
                    } elseif ($type == 0) {
                        $text = 'فروش';
                        $belance += $total;
                        $style_color = " style='color:red; direction:ltr; cursor: pointer;'";
                        $tot_raftn = $total;
                        $tot_raftn = number_format($tot_raftn, 2);
                        $tot_kameshan += $kameshan;
                    } elseif ($type == 3) {
                        $text = 'خرید';
                        $belance -= $total;
                        $style_color = " style='color:black; direction:ltr; cursor: pointer;'";
                        $tot_amadn = $total;
                        $tot_amadn = number_format($tot_amadn, 2);
                        $tot_kameshan -= $kameshan;
                    }

                    $correct_total = number_format($total, 2);
                    $correct_belance = number_format($belance, 2);

                    $item_name = '';
                    $item_amount = '';
                    $item_price = '';

                    $select = $con->query("select *,
                    order_details.amount as sell_amount,
                    order_details.price as sell_price
                    from order_details
                    join items on items.id=item_id where o_id=$id");
                    while ($read = $select->fetch_assoc()) {
                        $item_name .= $read['name'] . '<br>';
                        $item_amount .= my_number_format($read['sell_amount']) . '<br>';
                        $item_price .= my_number_format($read['sell_price']) . '<br>';
                    }
                ?>

                    <tr>
                        <td <?php echo $style_color;
                            if (!($type == "g" || $type == "r")) {
                                echo 'onclick="sendData(' . $id . ')"';
                            } ?>><?php echo $id; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $date_shamsi; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $description; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $bill_id; ?></td>
                        <td class="order_details_column dnone"><?php echo $item_name; ?></td>
                        <td class="order_details_column dnone"><?php echo $item_amount; ?></td>
                        <td class="order_details_column dnone"><?php echo $item_price; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $text; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $tot_raftn; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $tot_amadn; ?></td>
                        <td hidden <?php echo $style_color; ?>><?php echo $date; ?></td>
                        <td hidden=""><?php echo $name; ?></td>
                        <td hidden=""><?php echo $type; ?></td>
                        <td <?php echo $style_color; ?>><?php echo $correct_belance; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <h5>گزارش عمومی</h5>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>معاملات اولیه (<?php echo $cur_name; ?>)</th>
                    <th>مجموع فروشات اجناس (<?php echo $cur_name; ?>)</th>
                    <th>مجموع مستردی (<?php echo $cur_name; ?>)</th>
                    <th>مجموع خرید (<?php echo $cur_name; ?>)</th>
                    <th>مجموع گرفت پول (<?php echo $cur_name; ?>)</th>
                    <th>مجموع رسید پول (<?php echo $cur_name; ?>)</th>
                    <th>بیلانس (<?php echo $cur_name; ?>)</th>
                    <th <?php echo $c_kameshan; ?>>مجموع‌ کمیشن</th>
                </tr>

                <tr>
                    <td><?php echo $initial_belance; ?></td>
                    <td><?php echo $c_tot3; ?></td>
                    <td><?php echo $c_tot4; ?></td>
                    <td><?php echo $c_tot5; ?></td>
                    <td><?php echo $c_raft; ?></td>
                    <td><?php echo $c_amad; ?></td>

                    <?php
                    if ($dakhl == '0') {
                        $total = ($initial_belance + $tot3 + $raft + $amad) - ($tot4 + $tot5);
                    } else {
                        $total = ($initial_belance + $tot3 + $raft) - ($tot4 + $amad + $tot5);
                    }

                    $back_style = "direction:ltr; float:right;";
                    if ($total < 0) {
                        $back_style = "direction:ltr; float:right; color:red;";
                    }

                    $correct_total = number_format($total, 2);
                    ?>
                    <td style="<?php echo $back_style; ?>"><?php echo $correct_total; ?></td>
                    <td <?php echo $c_kameshan; ?>><?php echo $sum_kameshan; ?></td>
                </tr>
            </table>
        </div>

        <div class="d-flex justify-content-center align-items-center pt-3 gap-2">
            <div>دیتابیس حسابداری ریان</div>
            <div><img style="width: 15px;" src="../../assets/image/icon.png"></div>
            <div style="direction: ltr !important;">+93 785 240 730</div>
        </div>

        <?php include('../home/footer.php'); ?>
        <script>
            $('.order_details_btn').click(function() {
                $('.order_details_column').toggle();
            })
        </script>
</body>

</html>