<?php

/* --------------------------------------------------------

----- also update send_link.php code ----------------------

-------------------------------------------------------- */

session_start();
$_SESSION['title'] = 'صورت حساب';
include('../home/menu.php');

$cust = $_GET['id'];
$query = mysqli_query($con, "select * from customer_bal_vu where id = '$cust'") or die(mysqli_error($con));
$row = mysqli_fetch_assoc($query);
$name = $row['name'];
$cur_name = $row['cur_name'];
$date_send = toShamsi(date('Y-m-d'));

if (isset($_POST['add_lock_balance'])) {
    $time = date('H:i:s');
    $con->query("insert into lock_balance values(null,'" . $cust . "',
    '" . toMiladi($_POST['time_daqiq']) . ' ' . $time . "','" . $_POST['tafsel'] . "',
    '" . $_POST['last_balance'] . "')");
}

$show_last_balance_row = false;
$show_initial_balance_row = true;
$lock_balance_list = [];
$lock_balance_tafsel = [];
$select = $con->query("select * from lock_balance where customer_id=$cust order by lock_balance_id asc");
while ($row = $select->fetch_assoc()) {
    array_push($lock_balance_list, $row['time_daqiq']);
    array_push($lock_balance_tafsel, $row['tafsel']);
}
$count = count($lock_balance_list);

$date1 = "";
$time_daqiq1 = "";
$taim_daqiq1 = "";

$date2 = "";
$time_daqiq2 = "";
$taim_daqiq2 = "";

$last_date = "";
$last_time_daqiq = "";
$last_taim_daqiq = "";
$last_tafsel = "";

if (isset($_POST['show_lock_balance'])) {
    if ($_POST['index'] == 'all') {
        $show_last_balance_row = false;
        $show_initial_balance_row = true;
    } else {
        if ($_POST['index'] > 0) {
            $show_last_balance_row = true;
            $show_initial_balance_row = false;

            $date1 = "and date > '" . explode(' ', $lock_balance_list[$_POST['index'] - 1])[0] . "'";
            $time_daqiq1 = "and time_daqiq > '" . $lock_balance_list[$_POST['index'] - 1] . "'";
            $taim_daqiq1 = "and taim_daqiq > '" . $lock_balance_list[$_POST['index'] - 1] . "'";
            $last_balance_index = $_POST['index'] - 1;

            $date2 = "and date < '" . explode(' ', $lock_balance_list[$_POST['index']])[0] . "'";
            $time_daqiq2 = "and time_daqiq < '" . $lock_balance_list[$_POST['index']] . "'";
            $taim_daqiq2 = "and taim_daqiq < '" . $lock_balance_list[$_POST['index']] . "'";
            $last_balance_index = $_POST['index'] - 1;

            // for reading last balance -----------------------------------------------------
            $last_date = "and date < '" . explode(' ', $lock_balance_list[$last_balance_index])[0] . "'";
            $last_time_daqiq = "and time_daqiq < '" . $lock_balance_list[$last_balance_index] . "'";
            $last_taim_daqiq = "and taim_daqiq < '" . $lock_balance_list[$last_balance_index] . "'";
            $last_tafsel = $lock_balance_tafsel[$last_balance_index];
        } else {
            $show_last_balance_row = false;
            $show_initial_balance_row = true;

            $date1 = "and date < '" . explode(' ', $lock_balance_list[$_POST['index']])[0] . "'";
            $time_daqiq1 = "and time_daqiq < '" . $lock_balance_list[$_POST['index']] . "'";
            $taim_daqiq1 = "and taim_daqiq < '" . $lock_balance_list[$_POST['index']] . "'";
        }
    }
} else if ($count > 0) {
    $show_last_balance_row = true;
    $show_initial_balance_row = false;

    $date1 = "and date > '" . explode(' ', $lock_balance_list[$count - 1])[0] . "'";
    $time_daqiq1 = "and time_daqiq > '" . $lock_balance_list[$count - 1] . "'";
    $taim_daqiq1 = "and taim_daqiq > '" . $lock_balance_list[$count - 1] . "'";
    $last_balance_index = $count - 1;

    // for reading last balance -----------------------------------------------------
    $last_date = "and date < '" . explode(' ', $lock_balance_list[$last_balance_index])[0] . "'";
    $last_time_daqiq = "and time_daqiq < '" . $lock_balance_list[$last_balance_index] . "'";
    $last_taim_daqiq = "and taim_daqiq < '" . $lock_balance_list[$last_balance_index] . "'";
    $last_tafsel = $lock_balance_tafsel[$last_balance_index];
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-user"></i></div>
            <div class="Pinar brand_color">صورت حساب <?php echo $name; ?></div>
        </h5>
        <div class="d-flex flex-wrap gap-1 mb-2 no_print">
            <div <?= $c_one_row; ?>><button class="btn btn-sm btn-info order_details_btn">نمایش اقلام</button></div>
            <div><button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModal">قیدی بیلانس</button></div>
            <div>
                <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1" id="copy_btn">
                    <span>کپی لینک</span>
                    <div class="dnone"><b class="spinner-border spinner-border-sm"></b></div>
                    <input type="hidden" id="copy_text" value="<?php echo $cust; ?>">
                </button>
            </div>
            <form method="post" class="d-flex flex-wrap gap-2">
                <div style="width: 150px;"><input type="search" class="form-control input-sm w-100" name="date1" value="<?php echo toShamsi(date('Y-m-d')); ?>"></div>
                <div style="width: 150px;"><input type="search" class="form-control input-sm w-100" name="date2" value="<?php echo toShamsi(date('Y-m-d')); ?>"></div>
                <div><input type="submit" class="btn btn-sm btn-teal" value="فلتر"></div>
            </form>
            <div><button class="btn btn-sm btn-primary" onclick="exportTablesToCSV({
                    filename: 'صورت حساب مشتری',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#customer_info', skipLastColumns: 0},
                        { selector: '#customer_info_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><button class="btn btn-sm btn-warning" onclick="print();">چاپ</button></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_info" class="table table-bordered" id="table">
            <tr>
                <th>ID</th>
                <th> تاریخ </th>
                <th>تفصیلات</th>
                <th>بل نمبر</th>
                <th>نوع معامله</th>
                <th class="order_details_column dnone">نام جنس</th>
                <th class="order_details_column dnone">تعداد جنس</th>
                <th class="order_details_column dnone">قیمت جنس</th>
                <th>مقدار رفت (<?php echo $cur_name; ?>)</th>
                <th>مقدار آمد (<?php echo $cur_name; ?>)</th>
                <th hidden="">تاریخ شمسی</th>
                <th>بیلانس (<?php echo $cur_name; ?>)</th>
            </tr>
            <?php


            // start reading last balance -------------------------------------------------------------
            $last_balance = 0;
            if ($show_last_balance_row) {
                $cust_id = $_GET['id'];
                $query1 = "select initial_belance from customers where id='$cust_id' $last_date";
                $result1 = mysqli_query($con, $query1);
                $row1 = mysqli_fetch_assoc($result1);
                $initial_belance = $row1['initial_belance'];

                $query2 = "select sum(total-total_c_discount+extra_price) as tot3 from order_vu where customers_id='$cust_id' and (status = 1 or status = 0) $last_taim_daqiq";
                $result2 = mysqli_query($con, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $tot3 = $row2['tot3'];

                $query3 = "select sum(total-total_c_discount+extra_price) as tot4 from order_vu where customers_id='$cust_id' and status = 2 $last_taim_daqiq";
                $result3 = mysqli_query($con, $query3);
                $row3 = mysqli_fetch_assoc($result3);
                $tot4 = $row3['tot4'];

                $query5 = "select sum(total-total_c_discount+extra_price) as tot5 from order_vu where customers_id='$cust_id' and status = 3 $last_taim_daqiq";
                $result5 = mysqli_query($con, $query5);
                $row5 = mysqli_fetch_assoc($result5);
                $tot5 = $row5['tot5'];

                $query6 = "select sum(amount) as amad from receipts where customer='$cust_id' and type = 0  $last_time_daqiq";
                $result6 = mysqli_query($con, $query6);
                $row6 = mysqli_fetch_assoc($result6);
                $amad = $row6['amad'];

                $query6 = "select sum(amount) as raft from receipts where customer='$cust_id' and type = 2 $last_time_daqiq";
                $result6 = mysqli_query($con, $query6);
                $row6 = mysqli_fetch_assoc($result6);
                $raft = $row6['raft'];

                $last_balance = ($initial_belance + $tot3 + $raft) - ($tot4 + $amad + $tot5);

                if ($count > 0) {
                    echo '<tr>
                    <td></td>
                    <td></td>
                    <td>' . $last_tafsel . '</td>
                    <td></td>
                    <td>بیلانس گذشته</td>
                    <td></td>
                    <td class="order_details_column dnone"></td>
                    <td class="order_details_column dnone"></td>
                    <td class="order_details_column dnone"></td>
                    <td></td>
                    <td class="ltr">' . number_format($last_balance, 2) . '</td>
                    <td ' . $c_kameshan . '></td>
                </tr>';
                }
            }
            // end reading last balance ---------------------------------------------------------------


            $id1 = $_GET['id'];
            $query1 = "select initial_belance  from customers where id='$id1'";
            $result1 = mysqli_query($con, $query1);
            $row1 = mysqli_fetch_assoc($result1);

            $initial_belance = 0;
            if ($show_initial_balance_row && !isset($_POST['date1'])) {
                $initial_belance = $row1['initial_belance'];
                echo '<tr>
                    <td>0</td>
                    <td></td>
                    <td>بیلانس اولیه</td>
                    <td></td>
                    <td>از درک بیلانس اولیه </td>
                    <td></td>
                    <td class="order_details_column dnone"></td>
                    <td class="order_details_column dnone"></td>
                    <td class="order_details_column dnone"></td>
                    <td></td>
                    <td class="ltr">' . number_format($initial_belance, 2) . '</td>
                </tr>';
            }

            if (isset($_POST['date1'])) {
                $company = $_GET['id'];
                $belance = $initial_belance;
                $tot_kameshan = 0;
                $query = "select * from report_last_vu where name ='$company' and date_shamsi between '" . $_POST['date1'] . "' and '" . $_POST['date2'] . "' order by date_shamsi, time_daqiq asc";
            } else if (isset($_GET['id'])) {
                $company = $_GET['id'];
                $belance = $initial_belance;
                $tot_kameshan = 0;
                $query = "select * from report_last_vu where name ='$company' $time_daqiq1 $time_daqiq2 order by date_shamsi, time_daqiq asc";
            }

            $location = $con->query('select location from customers where id=' . $_GET['id'])->fetch_assoc()['location'];

            $cust_id = $_GET['id'];
            $query1 = "select initial_belance from customers where id='$cust_id' $date1 $date2";
            $result1 = mysqli_query($con, $query1);
            $row1 = mysqli_fetch_assoc($result1);
            $initial_belance = $row1['initial_belance'];

            $query2 = "select sum(total-total_c_discount+extra_price) as tot3 from order_vu where customers_id='$cust_id' and (status = 1 or status = 0) $taim_daqiq1 $taim_daqiq2";
            $result2 = mysqli_query($con, $query2);
            $row2 = mysqli_fetch_assoc($result2);
            $tot3 = $row2['tot3'];

            $query3 = "select sum(total-total_c_discount+extra_price) as tot4 from order_vu where customers_id='$cust_id' and status = 2 $taim_daqiq1 $taim_daqiq2";
            $result3 = mysqli_query($con, $query3);
            $row3 = mysqli_fetch_assoc($result3);
            $tot4 = $row3['tot4'];

            $query5 = "select sum(total-total_c_discount+extra_price) as tot5 from order_vu where customers_id='$cust_id' and status = 3 $taim_daqiq1 $taim_daqiq2";
            $result5 = mysqli_query($con, $query5);
            $row5 = mysqli_fetch_assoc($result5);
            $tot5 = $row5['tot5'];

            $query6 = "select sum(amount) as amad from receipts where customer='$cust_id' and type = 0  $time_daqiq1 $time_daqiq2";
            $result6 = mysqli_query($con, $query6);
            $row6 = mysqli_fetch_assoc($result6);
            $amad = $row6['amad'];

            $query6 = "select sum(amount) as raft from receipts where customer='$cust_id' and type = 2 $time_daqiq1 $time_daqiq2";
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
            $sum_item_amount = 0;
            $belance += $last_balance;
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

                $style_color = '';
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

                if ($s_one_row == 1 && in_array($type, ['0','1','2','3'])) {
                    $select = $con->query("select *,
                    order_details.amount as sell_amount,
                    order_details.price as sell_price
                    from order_details
                    join items on items.id=item_id where o_id=$id");
                    while ($read = $select->fetch_assoc()) {
                        $item_name .= $read['name'] . '<br>';
                        $item_amount .= my_number_format($read['sell_amount']) . '<br>';
                        $item_price .= my_number_format($read['sell_price']) . '<br>';

                        $sum_item_amount += $read['sell_amount'];
                    }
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
                    <td <?php echo $style_color; ?>><?php echo $text; ?></td>
                    <td <?php echo $style_color; ?> class="order_details_column dnone"><?php echo $item_name; ?></td>
                    <td <?php echo $style_color; ?> class="order_details_column dnone"><?php echo $item_amount; ?></td>
                    <td <?php echo $style_color; ?> class="order_details_column dnone"><?php echo $item_price; ?></td>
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

    <hr class="no_print">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard"></i></div>
            <div class="Pinar brand_color">گزارش عمومی</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_info_total" class="table table-bordered" id="table">
            <tr>
                <th class="order_details_column dnone">مجموع تعداد جنس</th>
                <th>معاملات اولیه (<?php echo $cur_name; ?>)</th>
                <th>مجموع فروشات اجناس (<?php echo $cur_name; ?>)</th>
                <th>مجموع مستردی (<?php echo $cur_name; ?>)</th>
                <th>مجموع خرید (<?php echo $cur_name; ?>)</th>
                <th>مجموع گرفت پول (<?php echo $cur_name; ?>)</th>
                <th>مجموع رسید پول (<?php echo $cur_name; ?>)</th>
                <th>بیلانس (<?php echo $cur_name; ?>)</th>
            </tr>

            <tr>
                <td class="order_details_column dnone"><?php echo $sum_item_amount; ?></td>
                <td><?php echo $initial_belance; ?></td>
                <td><?php echo $c_tot3; ?></td>
                <td><?php echo $c_tot4; ?></td>
                <td><?php echo $c_tot5; ?></td>
                <td><?php echo $c_raft; ?></td>
                <td><?php echo $c_amad; ?></td>

                <?php

                $total = ($initial_belance + $tot3 + $raft) - ($tot4 + $amad + $tot5);

                $back_style = "direction:ltr;";
                if ($total < 0) {
                    $back_style = "direction:ltr; color:red;";
                }

                $correct_total = number_format($last_balance + $total, 2);
                ?>
                <td style="<?php echo $back_style; ?>"><?php echo $correct_total; ?></td>
            </tr>
        </table>
    </div>

    <!-- The Modal of Lock balance -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="pt-2 p-3 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title brand_color Pinar">قیدی بیلانس</h5>
                    <div class="col-lg-2 col-3 my-1"><a href="lock_balance.php?id=<?php echo $cust_id; ?>"><button type="button" class="btn btn-primary">لیست قیدی</button></a></div>
                    <div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <form method="post" class="row bg-light shadow-sm py-2 mb-2">
                        <div class="col-lg-6 col-12 my-1"><input type="text" required name="tafsel" class="form-control" placeholder="تفصیل"></div>
                        <div class="col-lg-2 col-4 my-1"><input type="text ltr" value="<?php echo toShamsi(date('Y-m-d')); ?>" required name="time_daqiq" class="form-control" placeholder="تاریخ"></div>
                        <div class="col-lg-2 col-4 my-1"><input type="number" step="any" required name="last_balance" value="<?php echo number_format($last_balance + $total, 2, '.', ''); ?>" class="form-control ltr" placeholder="بیلانس"></div>
                        <div class="col-lg-2 col-4 my-1"><button type="submit" name="add_lock_balance" class="btn btn-success">افزودن</button></div>
                    </form>
                    <form class="row" method="post">
                        <div class="col-lg-10 col-9 my-1">
                            <select class="form-select" name="index">
                                <option value="all">صورت حساب عمومی</option>
                                <?php $index = 0;
                                $select = $con->query("select * from lock_balance where customer_id=$cust order by lock_balance_id asc");
                                while ($row = $select->fetch_assoc()) {
                                    echo '<option value="' . $index . '">
                                    ' . toShamsi(explode(' ', $row['time_daqiq'])[0]) . '
                                    (بیلانس: ' . my_number_format($row['last_balance']) . ')
                                    ' . $row['tafsel'] . '
                                    </option>';
                                    $index++;
                                } ?>
                            </select>
                        </div>
                        <div class="col-lg-2 col-3 my-1"><button type="submit" name="show_lock_balance" class="btn btn-primary">نمایش</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<?php

include('../home/footer.php'); ?>
<script>
    $('.order_details_btn').click(function() {
        $('.order_details_column').toggle();
    })

    function sendData(data) {
        $.ajax({
            url: "server.php", // URL to your backend script
            type: "POST", // Request type
            data: {
                id: data
            }, // Data to be sent
            success: function(response) {
                $(".setData").html(response);
                new bootstrap.Modal($('#showData')).show();
            },
            error: function() {}
        });
    }
</script>

</body>

</html>