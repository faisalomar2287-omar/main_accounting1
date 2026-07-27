<?php

/* --------------------------------------------------------

----- also update general.php code ------------------------

-------------------------------------------------------- */

session_start();
$_SESSION['title'] = 'صورت حساب';
require_once('../../connection.php');
require_once('../home/php.php');

$dakhl_id = explode('=', base64_decode($_GET['id']))[1];
$query = mysqli_query($con, "select * from employees where id = '$dakhl_id'") or die(mysqli_error($con));
$row = mysqli_fetch_assoc($query);
$name = $row['name'];
$initial_belance = $row['initial_belance'];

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

        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-sack-dollar"></i></div>
                <div class="Pinar brand_color">گزارشات <?php echo $name; ?></div>
            </h5>
            <div class="d-flex gap-1 mb-2 no_print">
                <form method="post"><input type="submit" class="btn btn-sm btn-info" name="show_all" value="نمایش همه"></form>
                <div><input type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
            </div>
        </div>

        <form class="modal fade overflow-auto" id="filter" method="post">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-light px-2">
                    <h5 class="d-flex gap-2 pt-4 ps-2">
                        <div><i class="fa-solid fa-filter"></i></div>
                        <div class="brand_color">فلتر</div>
                    </h5>
                    <div class="modal-body d-flex gap-2 align-items-center justify-content-center">
                        <div class="form-floating my-1 col-6">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating my-1 col-6">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                    <hr>
                    <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                        <div><button type="submit" class="fit-content btn btn-sm btn-success" name="filter">نمایش</button></div>
                        <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                    </div>
                </div>
            </div>
        </form>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table id="dakhl_info" class="table table-bordered">
                <tr>
                    <th>شماره</th>
                    <th>تفصیل</th>
                    <th> تاریخ </th>
                    <th>نوع معامله</th>
                    <th>نام مرجع </th>
                    <th> مقدار رفت</th>
                    <th> مقدار آمد</th>
                    <th>بیلانس </th>
                </tr>
                <?php
                $belance = 0;
                $mawjodi_rozqabl = 0;
                if (isset($_POST['filter']) || isset($_POST['show_all'])) {

                    $dakhl_id = $_GET['id'];

                    if (isset($_POST['filter'])) {
                        $before_date = "and date_shamsi < '" . $_POST['from_date'] . "'";
                        $between_date = "and date_shamsi >= '" . $_POST['from_date'] . "' and date_shamsi <= '" . $_POST['to_date'] . "'";

                        $query = "select sum(amount) as tot_amount_amad from dakhl_general_vu where dakhl='$dakhl_id' $before_date and (type = 'r_amad' OR type = 'amad' OR type = 'tran_amad' OR type = 'ex_amad')";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $tot_amount_amad = $row['tot_amount_amad'];
                        $belance += $tot_amount_amad;

                        $query1 = "select sum(amount) as tot_amount_raft from dakhl_general_vu where dakhl='$dakhl_id' $before_date and (type = 'raft' OR type = 'ex_raft' OR type = 'emp_raft' OR type = 'tran_raft' OR  type = 'r_raft' OR type = 'poli' OR type = 'mashinary')";
                        $result1 = mysqli_query($con, $query1);
                        $row1 = mysqli_fetch_assoc($result1);
                        $tot_amount_raft = $row1['tot_amount_raft'];
                        $belance -= $tot_amount_raft;
                    } else if (isset($_POST['show_all'])) {
                        $before_date = '';
                        $between_date = '';
                    }

                    $belance += $initial_belance;
                    $mawjodi_rozqabl = $belance;

                    $query3 = "select * from dakhl_general_vu where dakhl ='$dakhl_id' $between_date order by date_shamsi,type ASC";

                ?>

                    <tr>
                        <td>0</td>
                        <td>روز قبل </td>
                        <td> </td>
                        <td> از درک موجودی روز قبل </td>
                        <td hidden=""> <?php echo number_format($belance, 2); ?> </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td> <?php echo number_format($belance, 2); ?> </td>
                    </tr>

                    <?php
                    $result3 = mysqli_query($con, $query3);
                    $id = 0;
                    $tot_raft = 0;
                    $tot_amad = 0;
                    while ($row3 = mysqli_fetch_assoc($result3)) {
                        $id++;
                        $date = $row3['date'];
                        $date_shamsi = $row3['date_shamsi'];
                        $description = $row3['description'];
                        $type = $row3['type'];
                        $marja_id = $row3['marja_id'];
                        $marja_name = $row3['marja_name'];
                        $amount = $row3['amount'];

                        $raft_new = "";
                        $amad_new = "";

                        $style_color;
                        $text;
                        if ($type == "r_amad") {
                            $text = 'رسید مشتری';
                            $belance += $amount;
                            $style_color = "style='color:black;'";
                            $amad_new = $amount;
                            $tot_amad += $amount;
                        } elseif ($type == "r_raft") {
                            $text = 'گرفت مشتری';
                            $belance -= $amount;
                            $style_color = "style='color:red;'";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'raft') {
                            $text = 'رفت پول به کمپنی ها';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'low') {
                            $text = 'خسارات';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'amad') {
                            $text = 'آمد پول از کمپنی ها';
                            $belance += $amount;
                            $style_color = "style='color:black; '";
                            $amad_new = $amount;
                            $tot_amad += $amount;
                        } elseif ($type == 'ex_raft') {
                            $text = 'رفت پول برای مصارف';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'ex_amad') {
                            $text = 'عواید متفرقه';
                            $belance += $amount;
                            $style_color = "style='color:black; '";
                            $amad_new = $amount;
                            $tot_amad += $amount;
                        } elseif ($type == 'emp_raft') {
                            $text = 'رفت پول برای کارمندان';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'tran_raft') {
                            $text = 'رفت پول برای تبادلات';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        } elseif ($type == 'tran_amad') {
                            $text = 'آمد پول از تبادلات';
                            $belance += $amount;
                            $style_color = "style='color:black; '";
                            $amad_new = $amount;
                            $tot_amad += $amount;
                        } elseif ($type == 'mashinary') {
                            $text = 'تجهیزآلات';
                            $belance -= $amount;
                            $style_color = "style='color:red; '";
                            $raft_new = $amount;
                            $tot_raft += $amount;
                        }

                        $correct_total = number_format($amount, 2);
                        $correct_belance = number_format($belance, 2);

                        $other_name = '';
                        $other_amount = '';
                        if ($row3['type'] == 'tran_amad' || $row3['type'] == 'tran_raft') {
                            $row3['type'] == 'tran_amad' ? $type = 'from' : $type = 'for';
                            $other_name = ' - ' . $con->query("select employees.name as names from transactions join employees on transactions.$type=employees.id where transactions.id=$marja_id")->fetch_assoc()['names'];
                            $other_amount = ' معادل ' . number_format($con->query("select amount_$type as amounts from transactions where transactions.id=$marja_id")->fetch_assoc()['amounts'], 2);
                        }

                    ?>

                        <tr>
                            <td><?php echo $id; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $description; ?></td>
                            <td style="white-space: nowrap;" <?php echo $style_color; ?>><?php echo $date_shamsi; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $text . $other_name; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $marja_name . $other_amount; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $raft_new; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $amad_new; ?></td>
                            <td <?php echo $style_color; ?>><?php echo $correct_belance; ?></td>
                        </tr>

                    <?php } ?>
            </table>
        </div>

        <hr>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table id="dakhl_info_total" class="table table-bordered">
                <tr>
                    <th>موجودی روز قبل</th>
                    <th> <?php echo number_format($mawjodi_rozqabl, 2);  ?></th>
                </tr>
                <tr>
                    <th>مجموع رفت</th>
                    <th> <?php echo number_format($tot_raft, 2); ?> </th>
                </tr>
                <tr>
                    <th>مجموع آمد</th>
                    <th> <?php echo number_format($tot_amad, 2); ?> </th>
                </tr>
                <tr>
                    <th>موجودی فعلی</th>
                    <th> <?php echo number_format(($tot_amad + $mawjodi_rozqabl - $tot_raft), 2); ?></th>
                </tr>
            </table>
        </div>


    <?php } ?>

    <div class="d-flex justify-content-center align-items-center pt-3 gap-2">
        <div>دیتابیس حسابداری ریان</div>
        <div><img style="width: 15px;" src="../../assets/image/icon.png"></div>
        <div style="direction: ltr !important;">+93 785 240 730</div>
    </div>

    <?php include('../home/footer.php'); ?>
</body>

</html>