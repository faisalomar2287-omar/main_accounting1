<?php

session_start();
$_SESSION['title'] = 'لیست مشتری';
include('../home/menu.php');

$txtsearch = 'all';
$visitor = 'all';
$date_send = toShamsi(date('Y-m-d'));

function kameshan($type)
{
    $operator1 = '+';
    $operator2 = '-';
    if ($type == 'co') {
        $operator1 = '-';
        $operator2 = '+';
    }
    return "
    (select ifnull(sum(kameshan),0) from report_last_vu where type in (1,0) and report_last_vu.name=customer_bal_vu.id) $operator1
    (select ifnull(sum(kameshan),0) from report_last_vu where type in (2,3) and report_last_vu.name=customer_bal_vu.id) $operator2";
}

if (isset($_POST['filter'])) {
    $txtsearch = $_POST['search'];
    $visitor = $_POST['visitor'];
}

$hide_customer_query = 'hide_customer=0';
$hide_customer_link = 'hide_customer=1';
if (isset($_GET['hide_customer'])) {
    if ($_GET['hide_customer'] == 1) {
        $hide_customer_query = 'hide_customer=1';
        $hide_customer_link = 'hide_customer=0';
    }
}


?>
<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن مشتری جدید</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست مشتریان',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#customer_table', skipLastColumns: 5},
                        { selector: '#customer_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
                <?php if ($s_bazar_jari == 1) { ?><div><button class="btn btn-sm btn-info bazar">چاپ بازار جاری</button></div><?php } ?>
            </div>
        </div>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="نام مشتری" name='name'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="تیلفون" name='phone'></div>
            <!-- <div class="col-lg col-md-4 col-12">
                <select name="location" class="form-select">
                    <option value="cu">مشتری</option>
                    <option value="co">شرکت</option>
                </select>
            </div> -->
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="موقعیت" name='location'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="تفصیلات" name='description'></div>
            <div class="col-lg col-md-4 col-12" hidden><input class="form-control" type='text' placeholder="محدودیت" name='limit'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='number' step="any" placeholder="معاملات اولیه" name='initial_belance'></div>
            <div class="col-lg col-md-4 col-12">
                <select required id="ctrl-cid" name="visitor" class="form-select">
                    <option value=""> انتخاب کته‌گوری </option>
                    <?php $query = "select * from employees where status = 1 or status = 3";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-4 col-12" <?php echo $c_fisadi_pardakht; ?>><input class="form-control" required type='number' step="any" placeholder="فیصدی پرداخت" value='0' name='fesadi_pardakht'></div>
            <div class="col-lg-1 col-md-2 col-12"><button onclick="sweetalertclick();" class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

        <hr class="no_print">
    <?php } ?>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $location = $_POST['location'];
        $initial_belance = $_POST['initial_belance'];
        $dakhl = $_POST['visitor'];
        $limit = $_POST['limit'];
        $description = $_POST['description'];
        $fesadi_pardakht = $_POST['fesadi_pardakht'];

        $query = "select fname from employees where id = '$dakhl'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $currency = $row['fname'];

        $query = "insert into customers  values(NULL ,'$name','$description','$phone','$location','$dakhl','$initial_belance','$currency','','$limit', CURDATE(), '$fesadi_pardakht',0)";
        $result = mysqli_query($con, $query);

        echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
    ";
    }
    ?>



    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><a href="list.php?<?php echo $hide_customer_link; ?>" class="text-black"><i class="fa-solid fa-users"></i></a></div>
            <div class="Pinar brand_color">لیست مشتری ها</div>
        </h5>
        <form method="post" class="d-flex align-items-center gap-1 mb-2 no_print">
            <div class="my-1">
                <select id="status" name="status" class="rounded-1 px-2">
                    <option value="all">همه مشتریان</option>
                    <option value="normal">صفر شده</option>
                    <option value="talab">طلبدار</option>
                    <option value="qarz">قرضدار</option>
                </select>
            </div>
            <div class="my-1">
                <select name="visitor" class="rounded-1 px-2">
                    <option value="all">انتخاب دخل</option>
                    <?php $query = "select * from employees where status = 1 or status = 3";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="my-1"><input autofocus type="search" placeholder="جستجو" class="form-control input-sm" name="search"></div>
            <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">جستجو</button></div>
        </form>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>اسم مشتری</th>
                <th>تلفن</th>
                <th>موقعیت</th>
                <th hidden="">تفصیلات</th>
                <th hidden=""> ارز</th>
                <th> دخل</th>
                <th hidden>محدودیت</th>
                <th hidden>معاملات اولیه</th>
                <th hidden>مجموعه فروشات</th>
                <th hidden> مجموع مستردی</th>
                <th hidden>مجموع رفت پول</th>
                <th hidden>مجموع آمد پول</th>
                <th>مجموعه معاملات</th>
                <th>وضعیت</th>
                <th style="color: orange;">امتیاز</th>
                <th <?php echo $c_kameshan; ?>>بیلانس کمیشن</th>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $visitor = $_POST['visitor'] == 'all' ? '' : "and visitor=" . $_POST['visitor'];
                $search = $_POST['search'] == '' ? '' : "and (name like '%" . $_POST['search'] . "%' or location like '%" . $_POST['search'] . "%')";
                $searchquery = mysqli_query($con, "select *,
                " . kameshan('select location from customers where customers.id=customer_bal_vu.id') . "
                (select ifnull(sum(amount),0) from receipts where receipts.dakhl=0 and receipts.customer=customer_bal_vu.id) as kameshan,
                (select point from customers where customers.id=customer_bal_vu.id) as point,
                (select initial_balance_talab from customers where customers.id=customer_bal_vu.id) as limited
                from customer_bal_vu where $hide_customer_query $visitor $search order by id desc") or die(mysqli_error($con));
            } else {
                isset($_GET['id']) ? $customer_id = ' and id=' . $_GET['id'] : $customer_id = '';
                $searchquery = mysqli_query($con, "select *,
                " . kameshan('select location from customers where customers.id=customer_bal_vu.id') . "
                (select ifnull(sum(amount),0) from receipts where receipts.dakhl=0 and receipts.customer=customer_bal_vu.id) as kameshan,
                (select point from customers where customers.id=customer_bal_vu.id) as point,
                (select initial_balance_talab from customers where customers.id=customer_bal_vu.id) as limited
                from customer_bal_vu where $hide_customer_query $customer_id order by id desc limit $row_number offset $show_row") or die(mysqli_error($con));
            }

            $qarz_afg = 0;
            $talab_afg = 0;
            $qarz_kal = 0;
            $talab_kal = 0;
            $qarz_dol = 0;
            $talab_dol = 0;

            while ($row = mysqli_fetch_assoc($searchquery)) {
                $id = $row['id'];
                $name = $row['name'];
                $phone = $row['phone'];
                $visitor_name = $row['visitor_name'];
                $description = $row['description'];
                $initial_belance = $row['initial_belance'];
                $limited = $row['limited'];
                $total = $row['total'];
                $total_mostaradi = $row['total_mostaradi'];
                $total_kharid = $row['total_kharid'];
                $raft = $row['raft'];
                $amad = $row['amad'];
                $currency = $row['cur_name'];
                $date = $row['date'];
                $point = $row['point'];
                $kameshan = $row['kameshan'];
                $fesadi_pardakht = $row['fesadi_pardakht'];
                $remain = ($initial_belance + $total + $amad) - ($raft + $total_mostaradi + $total_kharid);
                $color = "";
                $text1 = "";
                $today = "";

                if ($row['location'] == 'cu') {
                    $location = 'مشتری';
                } else if ($row['location'] == 'co') {
                    $location = 'شرکت';
                    $remain = ($initial_belance + $total + $amad) - (-$raft + $total_mostaradi + $total_kharid);
                } else {
                    $location = $row['location'];
                }

                $status = isset($_POST['status']) ? $_POST['status'] : '';

                if ($remain >= 1) {
                    if ($status == 'normal' || $status == 'talab') {
                        continue;
                    }
                    $text1 = 'قرضدار';
                    if ($currency == 'افغانی') {
                        $qarz_afg += $remain;
                    } else if ($currency == 'کلدار') {
                        $qarz_kal += $remain;
                    } else if ($currency == 'دالر') {
                        $qarz_dol += $remain;
                    }
                } else if ($remain <= -1) {
                    if ($status == 'normal' || $status == 'qarz') {
                        continue;
                    }
                    $text1 = 'طلبدار';
                    if ($currency == 'افغانی') {
                        $talab_afg += $remain;
                    } else if ($currency == 'کلدار') {
                        $talab_kal += $remain;
                    } else if ($currency == 'دالر') {
                        $talab_dol += $remain;
                    }
                } else {
                    if ($status == 'qarz' || $status == 'talab') {
                        continue;
                    }
                    $text1 = 'صفر شده';
                }

                if ($currency == 'افغانی') {
                    $color = 'row_color1';

                    // Parwiz Pharma ------------------
                    // if ($remain >= 100) {
                    //     $text1 = 'قرضدار';
                    //     $status = 'qarz';
                    // } else if ($remain <= -100) {
                    //     $text1 = 'طلبدار';
                    //     $status = 'talab';
                    // } else {
                    //     $text1 = 'عادی';
                    //     $status = 'normal';
                    // }
                } else if ($currency == 'کلدار') {
                    $color = 'row_color2';
                } else if ($currency == 'دالر') {
                    $color = 'row_color3';
                }

            ?>
                <tr class="<?php echo $color; ?>">
                    <td><?php echo $id; ?></td>
                    <td><a <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) {
                                echo 'href="edit.php?id=' . $id . '"';
                            } ?>> <?php echo $name; ?> </a></td>
                    <td><a href="https://wa.me/<?php echo $phone; ?>" target="_blank"><?php echo $phone; ?></a></td>
                    <td><?php echo $location; ?></td>
                    <td hidden=""><?php echo $description; ?></td>
                    <td hidden=""><?php echo $currency; ?></td>
                    <td><?php echo $visitor_name; ?></td>
                    <td hidden><?php echo number_format($limited, 2); ?></td>
                    <td hidden><?php echo number_format($initial_belance, 2); ?></td>
                    <td hidden><?php echo number_format($total, 2); ?></td>
                    <td hidden><?php echo number_format($total_mostaradi, 2); ?></td>
                    <td hidden><?php echo number_format($amad, 2); ?></td>
                    <td hidden><?php echo number_format($raft, 2); ?></td>
                    <td><?php echo number_format($remain, 2); ?></td>
                    <td><?php echo $text1; ?></td>
                    <td>
                        <div style="scale: 2; color: orange !important;"><?php echo $point; ?></div>
                    </td>
                    <td <?php echo $c_kameshan; ?>><?php echo number_format($kameshan, 2); ?></td>
                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="../orders/add.php?id=<?php echo $id; ?>"> معامله جدید</a></td>
                    <?php } ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="../orders/list.php?id=<?php echo $id; ?>">لیست معاملات</a></td>
                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="../orders_receipt/list.php?id=<?php echo $id; ?>"> رسیدات </a></td>
                    <?php } ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="general.php?id=<?php echo $id; ?>"> صورت حساب </a></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="general_items.php?id=<?php echo $id; ?>"> راپور اموال </a></td>
                </tr>
            <?php } ?>

        </table>
    </div>

    <?php include('../home/paging.php');  ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_table_total" class="table table-bordered">
            <tr>
                <th> ارز </th>
                <th>مجموع باقیات</th>
                <th>مجموع طلبات</th>
            </tr>
            <tr>
                <td> افغانی</td>
                <td><?php echo number_format($qarz_afg, 2); ?></td>
                <td><?php echo number_format($talab_afg, 2); ?></td>
            </tr>
            <tr>
                <td> کلدار</td>
                <td><?php echo number_format($qarz_kal, 2); ?></td>
                <td><?php echo number_format($talab_kal, 2); ?></td>
            </tr>
            <tr>
                <td> دالر</td>
                <td><?php echo number_format($qarz_dol, 2); ?></td>
                <td><?php echo number_format($talab_dol, 2); ?></td>
            </tr>
        </table>
    </div>

    <?php if (isset($_POST['filter'])) {
        $visitor = $_POST['visitor'];
    } ?>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $('.bazar').click(function() {
        location.assign('cust_print.php?status=' + $('#status').val() + '&visitor=<?php echo $visitor; ?>&txtsearch=<?php echo $txtsearch; ?>&date_send=<?php echo $date_send; ?>');
    })
</script>

</body>

</html>