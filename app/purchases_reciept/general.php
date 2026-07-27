<?php

/* --------------------------------------------------------

----- also update send_link.php code ----------------------

-------------------------------------------------------- */

session_start();
$_SESSION['title'] = 'صورت حساب کمپنی';
include('../home/menu.php');

$cust = $_GET['id'];
$query = mysqli_query($con, "select * from companies where 
id = '$cust'") or die(mysqli_error($con));
$row = mysqli_fetch_assoc($query);
$name = $row['name'];

?>

<div class="box">

    <div class="modal fade overflow-auto" id="showData">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-light">
                <div class="modal-body text-center setData"><img style="width: 100px;" src="../assets/img/loading.gif"></div>
                <div class="text-center pb-4">
                    <button type="button" class="btn btn-primary w-auto" data-bs-dismiss="modal">بستن</button>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard"></i></div>
            <div class="Pinar brand_color">صورت حساب <?php echo $name; ?></div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div <?= $c_one_row; ?>><button class="btn btn-info btn-sm purchase_details_btn">نمایش اقلام</button></div>
            <div>
                <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1" id="copy_btn">
                    <span>کپی لینک</span>
                    <div class="dnone"><b class="spinner-border spinner-border-sm"></b></div>
                    <input type="hidden" id="copy_text" value="<?php echo $cust; ?>">
                </button>
            </div>
            <form method="post" class="d-flex flex-wrap gap-2">
                <div><input type="search" class="form-control ltr input-sm" name="from_date" value="<?php echo toShamsi(date('Y-m-d')); ?>"></div>
                <div><input type="search" class="form-control ltr input-sm" name="to_date" value="<?php echo toShamsi(date('Y-m-d')); ?>"></div>
                <div><input type="submit" class="btn btn-teal btn-sm" name="filter" value="فلتر"></div>
            </form>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'صورت حساب کمپنی',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#company_info', skipLastColumns: 0},
                        { selector: '#company_info_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="company_info" class="table table-bordered" id="table">
            <tr>
                <th>ID</th>
                <th>نوع معامله</th>
                <th>نمبر بل</th>
                <th>آیدی خرید</th>
                <th class="purchase_details_column dnone">نام جنس</th>
                <th class="purchase_details_column dnone">تعداد جنس</th>
                <th class="purchase_details_column dnone">قیمت جنس</th>
                <th> مقدار آمد</th>
                <th> مقدار رسید</th>
                <th>تاریخ </th>
                <th>معاملات </th>
            </tr>
            <?php
            $id1 = $_GET['id'];
            $query1 = "select initial_belance from companies where id='$id1'";
            $result1 = mysqli_query($con, $query1);
            $row1 = mysqli_fetch_assoc($result1);
            $initial_belance = $row1['initial_belance'];

            if (isset($_POST['filter'])) {

                $dateid = $_GET['id'];
                $cust_id = $_GET['id'];
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];
                $belance = 0;
                $query = "select * from report_last_from_company_vu where companey_id ='$dateid' and date_shamsi BETWEEN '$date1' and '$date2' order by date_meladi ASC";

                $query1 = "select cur_name from compnies_bal_vu where id='$cust_id'";
                $result1 = mysqli_query($con, $query1);
                $row1 = mysqli_fetch_assoc($result1);
                $cur_name = $row1['cur_name'];

                $initial_belance = 0;
                $query2 = "select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id'  and date_shamsi BETWEEN '$date1' and '$date2'";
                $result2 = mysqli_query($con, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $tot3 = $row2['tot3'];

                $query3 = "select sum(total) as tot4 from purchase_list_vu where companey_id='$cust_id' and status = 2 and date_shamsi BETWEEN '$date1' and '$date2'";
                $result3 = mysqli_query($con, $query3);
                $row3 = mysqli_fetch_assoc($result3);
                $tot4 = $row3['tot4'];

                $query5 = "select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft'  and date_shamsi BETWEEN '$date1' and '$date2'";
                $result5 = mysqli_query($con, $query5);
                $row5 = mysqli_fetch_assoc($result5);
                $raft = $row5['raft'];

                $query7 = "select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type = 'amad'  and date_shamsi BETWEEN '$date1' and '$date2'";
                $result7 = mysqli_query($con, $query7);
                $row7 = mysqli_fetch_assoc($result7);
                $amad = $row7['amad'];

                $query8 = "select sum(amount) as c_masraf from company_expans where company='$cust_id'";
                $result8 = mysqli_query($con, $query8);
                $row8 = mysqli_fetch_assoc($result8);
                $c_masraf = $row8['c_masraf'];

                $c_tot3 = number_format($tot3, 2);
                $c_raft = number_format($raft, 2);
                $c_amad = number_format($amad, 2);
                $c_tot4 = number_format($tot4, 2);
                $c_c_masraf = number_format($c_masraf, 2);
            } else {

            ?>
                <tr>
                    <td>0</td>
                    <td>معاملات اولیه</td>
                    <td> از درک معاملات اولیه </td>
                    <td></td>
                    <td class="purchase_details_column dnone"></td>
                    <td class="purchase_details_column dnone"></td>
                    <td class="purchase_details_column dnone"></td>
                    <td> <?php echo $initial_belance; ?> </td>
                    <td></td>
                    <td></td>
                    <td> <?php echo $initial_belance; ?> </td>
                </tr>

                <?php
                if (isset($_GET['id'])) {
                    $company = $_GET['id'];
                    $belance = $initial_belance;
                    $query = "select * from report_last_from_company_vu where companey_id ='$company' order by date_shamsi ASC ";
                }

                $cust_id = $_GET['id'];
                $query1 = "select initial_belance, cur_name  from compnies_bal_vu where id='$cust_id'";
                $result1 = mysqli_query($con, $query1);
                $row1 = mysqli_fetch_assoc($result1);
                $initial_belance = $row1['initial_belance'];
                $cur_name = $row1['cur_name'];

                $query2 = "select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id' and (status = 0 or status = 1)";
                $result2 = mysqli_query($con, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $tot3 = $row2['tot3'];

                $query3 = "select sum(total) as tot4 from purchase_list_vu where companey_id='$cust_id' and status = 2";
                $result3 = mysqli_query($con, $query3);
                $row3 = mysqli_fetch_assoc($result3);
                $tot4 = $row3['tot4'];

                $query5 = "select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft' ";
                $result5 = mysqli_query($con, $query5);
                $row5 = mysqli_fetch_assoc($result5);
                $raft = $row5['raft'];

                $query7 = "select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type = 'amad' ";
                $result7 = mysqli_query($con, $query7);
                $row7 = mysqli_fetch_assoc($result7);
                $amad = $row7['amad'];

                $query8 = "select sum(amount) as c_masraf from company_expans where company='$cust_id'";
                $result8 = mysqli_query($con, $query8);
                $row8 = mysqli_fetch_assoc($result8);
                $c_masraf = $row8['c_masraf'];

                $c_tot3 = number_format($tot3, 2);
                $c_tot4 = number_format($tot4, 2);
                $c_raft = number_format($raft, 2);
                $c_amad = number_format($amad, 2);
                $c_c_masraf = number_format($c_masraf, 2);
            }
            $id = 0;
            $sum_item_amount = 0;
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id++;
                $id1 = $row['id'];
                $date = $row['date_meladi'];
                $date_shamsi = $row['date_shamsi'];
                $name = $row['companey_id'];
                $total = $row['total'];
                $description = $row['description'];
                $type = $row['type'];

                $amount_amad = "";
                $amount_masraf = "";
                $amount_rasid = "";

                $style_color;
                $text;


                if ($type == '0') {
                    $text = 'خریداری';
                    $belance += $total;
                    $style_color = "style='color:black;cursor: pointer !important; '";
                    $amount_amad = $total;
                    $amount_amad = number_format($amount_amad, 2);
                }


                if ($type == '1') {
                    $text = 'پیش خرید';
                    $belance += $total;
                    $style_color = "style='color:black;cursor: pointer !important; '";
                    $amount_amad = $total;
                    $amount_amad = number_format($amount_amad, 2);
                }


                if ($type == '2') {
                    $text = 'مستردی خرید';
                    $belance -= $total;
                    $style_color = "style='color:red;cursor: pointer !important; '";
                    $amount_rasid = $total;
                    $amount_rasid = number_format($amount_rasid, 2);
                }

                if ($type == 'amad') {
                    $text = 'آمد پول';
                    $belance += $total;
                    $style_color = "style='color:black; cursor: pointer !important;'";
                    $amount_amad = $total;
                    $amount_amad = number_format($amount_amad, 2);
                }

                if ($type == 'c_amad') {
                    $text = 'مصرف کمپنی';
                    $belance += $total;
                    $style_color = "style='color:black; cursor: pointer !important;'";
                    $amount_amad = $total;
                    $amount_amad = number_format($amount_amad, 2);
                }


                if ($type == 'raft') {
                    $text = 'رفت پول';
                    $belance -= $total;
                    $style_color = "style='color:red; cursor: pointer !important; '";
                    $amount_rasid = $total;
                    $amount_rasid = number_format($amount_rasid, 2);
                }

                $correct_total = number_format($total, 2);
                $correct_belance = number_format($belance, 2);

                $item_name = '';
                $item_amount = '';
                $item_price = '';

                if ($s_one_row == 1) {
                    $select = $con->query("select *,
                    purchase_details.amount as buy_amount,
                    purchase_details.price as buy_price
                    from purchase_details
                    join items on items.id=item_id where pid=$id1");
                    while ($read = $select->fetch_assoc()) {
                        $item_name .= $read['name'] . '<br>';
                        $item_amount .= my_number_format($read['buy_amount']) . '<br>';
                        $item_price .= my_number_format($read['buy_price']) . '<br>';

                        $sum_item_amount += $read['buy_amount'];
                    }
                }

                ?>

                <tr <?php echo $style_color; ?>>
                    <td <?php if ($type == "amad" || $type == "raft") {
                        } else {
                            echo 'onclick="sendData2(' . $id1 . ')"';
                        } ?>><?php echo $id; ?></td>
                    <td><?php echo $text; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $id1; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_name; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_amount; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_price; ?></td>
                    <td><?php echo $amount_amad; ?></td>
                    <td><?php echo $amount_rasid; ?></td>
                    <td><?php echo $date_shamsi; ?></td>
                    <td hidden=""><?php echo $name; ?></td>
                    <td hidden=""><?php echo $type; ?></td>
                    <td><?php echo $correct_belance; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>



    <div class="d-flex flex-wrap justify-content-between align-items-start mt-4">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="Pinar brand_color">گزارشات مجموعی</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="company_info_total" class="table table-bordered" table="table1">
            <tr>
                <th>ارز</th>
                <th class="purchase_details_column dnone">مجموع تعداد جنس</th>
                <th>معاملات اولیه</th>
                <th>مجموع خریداری</th>
                <th>مجموع مصرف کمپنی</th>
                <th>مجموع مستردی</th>
                <th>مجموع آمد پول</th>
                <th>مجموع رسید پول</th>
                <th>معاملات</th>
            </tr>
            <tr>
                <td><?php echo $cur_name; ?></td>
                <td class="purchase_details_column dnone"><?php echo $sum_item_amount; ?></td>
                <td><?php echo $initial_belance; ?></td>
                <td><?php echo $c_tot3; ?></td>
                <td><?php echo $c_c_masraf; ?></td>
                <td><?php echo $c_tot4; ?></td>
                <td><?php echo $c_amad; ?></td>
                <td><?php echo $c_raft; ?></td>
                <?php $total = ($initial_belance + $tot3 + $amad + $c_masraf) - ($raft + $tot4);
                $correct_total = number_format($total, 2);  ?>
                <td><?php echo $correct_total; ?></td>
            </tr>
        </table>
    </div>

    <?php if (isset($_POST['filter'])) {

        $cust_id = $_GET['id'];
        $query1 = "select initial_belance  from companies where id='$cust_id'";
        $result1 = mysqli_query($con, $query1);
        $row1 = mysqli_fetch_assoc($result1);
        $initial_belance = $row1['initial_belance'];

        $query2 = "select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id' and  date_meladi not BETWEEN '$date1' and '$date2'";
        $result2 = mysqli_query($con, $query2);
        $row2 = mysqli_fetch_assoc($result2);
        $tot3 = $row2['tot3'];

        $query5 = "select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft' and date_meladi not BETWEEN '$date1' and '$date2'";
        $result5 = mysqli_query($con, $query5);
        $row5 = mysqli_fetch_assoc($result5);
        $raft = $row5['raft'];

        $query7 = "select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type='amad' and date_meladi not BETWEEN '$date1' and '$date2'";
        $result7 = mysqli_query($con, $query7);
        $row7 = mysqli_fetch_assoc($result7);
        $amad = $row7['amad'];

        $total = ($initial_belance + $tot3 + $amad) - ($raft);

        $correct_total = number_format($total, 2);
    ?>
        <hr>
        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table class="table table-bordered">
                <tr>
                    <td> حسابات قبلی </td>
                    <td> <?php echo $correct_total; ?> </td>
                    <td> معاملات مجموعی </td>
                    <td> <?php echo $total + $belance; ?> </td>
                </tr>
            </table>
        </div>
    <?php } ?>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $('.purchase_details_btn').click(function() {
        $('.purchase_details_column').toggle();
    })

    function sendData(data) {
        $.ajax({
            url: "server.php", // URL to your backend script
            type: "POST", // Request type
            data: {
                id: data
            }, // Data to be sent
            success: function(response) {
                $(".body").html(response);
                $(".frame").show();
            },
            error: function() {}
        });
    }

    function close_frame() {
        $(".frame").hide();
    }


    function sendData2(data) {
        $.ajax({
            url: "server1.php", // URL to your backend script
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