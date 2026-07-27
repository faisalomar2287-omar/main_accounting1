<?php

session_start();
$_SESSION['title'] = 'رسیدات مشتری ها';
include('../home/menu.php');

$dakhl = 0;
$cust_id = 0;
if (isset($_GET['id'])) {
    $cust_id = $_GET['id'];

    $query = "select * from customers where id='$cust_id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $dakhl = $row['visitor'];

    $query = "select fname from employees where id='$dakhl'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $currency = $row['fname'];
}

if (isset($_GET['v_id'])) {
    $dakhl = $_GET['v_id'];

    $query = "select fname from employees where id='$dakhl'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $currency = $row['fname'];
}

if (isset($_POST['from_date'])) {
    $date1 = $_POST['from_date'];
    $date2 = $_POST['to_date'];
} else {
    $date1 = toShamsi(date('Y-m-d'));
    $date2 = toShamsi(date('Y-m-d'));
}

if (isset($_POST['submit'])) {
    $description = $_POST['description'];
    $description2 = $_POST['description2'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $dateshamsi = $_POST['date'];
    $type = $_POST['type'];
    $dakhl = $_POST['dakhl'];
    $amount_mahadil = $_POST['amount_mahadil'];
    $dakhl_mahadil = $_POST['dakhl_mahadil'];

    $timedaqiq = new DateTime();
    $timedaqiq->setTimezone(new DateTimeZone('Asia/Kabul'));
    $timedaqiq = $timedaqiq->format('Y-m-d H:i:s');

    if ($_POST['money_trans_type'] == 1) {
        $query = "insert into receipts values(NULL ,'$description','$date','$dateshamsi','" . explode(',', $_POST['customer'])[0] . "','$amount',0,'0','-1','$timedaqiq')";
        $result = mysqli_query($con, $query);
        $query = "insert into receipts values(NULL ,'$description2','$date','$dateshamsi','" . explode(',', $_POST['customer2'])[0] . "','$amount',0,'2','-1','$timedaqiq')";
        $result = mysqli_query($con, $query);
    } else {
        $query = "insert into receipts values(NULL ,'$description','$date','$dateshamsi','" . explode(',', $_POST['customer'])[0] . "','$amount',0,'$type','$dakhl','$timedaqiq')";
        $result = mysqli_query($con, $query);
        $query = "select * from receipts order by id desc limit 1 ";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $rid = $row['id'];
        if ($amount_mahadil != '' && $dakhl_mahadil != 0) {
            if ($type == 0) {
                $query1 = "insert into transactions values(NULL,'$dakhl', '$amount','0','$dakhl_mahadil','$amount_mahadil','$date','$rid',0,'re','$dateshamsi')";
                $result = mysqli_query($con, $query1);
            } elseif ($type == 2) {
                $query1 = "insert into transactions values(NULL,'$dakhl_mahadil', '$amount_mahadil','0','$dakhl','$amount','$date','$rid',0,'re','$dateshamsi')";
                $result = mysqli_query($con, $query1);
            }
        }
    }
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

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="d-flex gap-2 my-2">
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo $date1; ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo $date2; ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2 my-2">
                        <div class="w-100">
                            <select name="dakhl" class="form-select">
                                <option value="all">همه دخل</option>
                                <?php $select = $con->query("select * from employees where status in (1,3,4)");
                                while ($read = $select->fetch_assoc()) {
                                    echo '<option value="' . $read['id'] . '">' . $read['name'] . '</option>';
                                } ?>
                                <option value="0">کمیشن</option>
                            </select>
                        </div>
                        <div class="w-100">
                            <select name="currency" class="form-select">
                                <option value="all">همه ارز</option>
                                <?php $select = $con->query("select * from currency");
                                while ($read = $select->fetch_assoc()) {
                                    echo '<option value="' . $read['id'] . '">' . $read['currency'] . '</option>';
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div><input type="search" name="search" class="form-control" placeholder="جستجو"></div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن رسید جدید</div>
            </h5>
            <div class="d-flex flex-wrap gap-1 mb-2">
                <div class="my-1"><button class="btn btn-sm btn-secondary" type="button" id="money_trans">انتقال پول</button></div>
                <div class="my-1"><button class="btn btn-sm btn-chocolate" type="button" id="mahadil_button">تبادله</button></div>
                <div class="my-1"><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'رسیدات مشتریان',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#company_table', skipLastColumns: 3},
                        { selector: '#company_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
                <div class="my-1"><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='text' placeholder=" تاریخ شمسی" value="<?php echo toShamsi(date('Y-m-d')); ?>" name='date'></div>
            <?php if (!isset($_GET['id'])) { ?><div class="col-lg col-md-3 col-12"><input class="form-control" id="search_text" type='search' placeholder="جستجو مشتری"></div><?php } ?>
            <div class="col-lg col-md-3 col-12">
                <select required="" id="anything" name="customer" class="form-select">
                    <?php
                    $query = "select * from customer_bal_vu order by id asc";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {

                        $selected = "";
                        if (isset($_GET['id'])) {

                            if ($row['id'] == $cust_id) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                        }

                        $remain = ($row['initial_belance'] + $row['total'] + $row['amad']) - ($row['raft'] + $row['total_mostaradi'] + $row['total_kharid']);
                        if ($remain >= 1) {
                            $status = 'قرضدار';
                        } else if ($remain <= -1) {
                            $status = 'طلبدار';
                        } else {
                            $status = '';
                        }
                        echo '<option value="' . $row['id'] . ',' . $row['name'] . '" ' . $selected . '>' . $row['name'] . ' - دخل  (' . $row['visitor_name'] . ') ' . my_number_format($remain) . ' ' . $status . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' step="any" autofocus placeholder="مقدار پول " name='amount'></div>
            <input type="hidden" name="money_trans_type" value="0">
            <div class="col-lg col-md-3 col-12 search_text2 dnone"><input class="form-control" id="search_text2" type='search' placeholder="جستجو مشتری"></div>
            <div class="col-lg col-md-3 col-12 customer2 dnone">
                <select name="customer2" id="anything2" class="form-select">
                    <?php
                    $query = "select * from customer_bal_vu order by id desc";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . ',' . $row['name'] . '">' . $row['name'] . '-دخل  (' . $row['visitor_name'] . ')</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12 type">
                <select class="form-select" name="type">
                    <option value="0" selected>آمد پول</option>
                    <option value="2">رفت پول</option>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12 dakhl">
                <select required id="dakhl" name="dakhl" class="form-select">
                    <?php

                    if (isset($_GET['id'])) {
                        $query = "select * from employees where status in (1,3,4) and fname = '$currency'";
                    } else {
                        $query = "select * from employees where status in (1,3,4)";
                    }
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {


                        if ($row['id'] == $dakhl) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                    <option value='0' <?php echo $c_kameshan; ?>> رسید کمیشن</option>
                    <option value='-1'>بی مدرک</option>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12 description"><input class="form-control" type='text' placeholder="تفصیلات" name='description'></div>
            <input class="form-control" type='hidden' name='description2'>
            <div class="col-lg-1 col-md col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>

            <div class="row col-12 px-2" style="display: none;" id="exchange">
                <div class="col-lg-1 col-md-2 col-6"><input type="number" step="any" class="form-control rate" placeholder="نرخ"></div>
                <div class="col-lg-1 col-md-2 col-6">
                    <select id="type" class="form-select">
                        <option value="div">تقسیم</option>
                        <option value="mul">ضرب</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-12"><input class="form-control" step="any" type='number' placeholder=" پول معادل" name='amount_mahadil'></div>
                <div class="col-lg-2 col-md-3 col-12">
                    <select name="dakhl_mahadil" class="form-select">
                        <option>دخل معادل</option>
                        <?php
                        if (isset($_GET['id'])) {
                            $query = "select * from employees where (status=1 or status=3) and fname != '$currency'";
                        } else {
                            $query = "select * from employees where (status=1 or status=3)";
                        }
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

        </form>

        <hr class="no_print">

    <?php } ?>

    <?php if (isset($_GET['id'])) { ?>
        <div class="reminder dnone">
            <div class="d-flex flex-wrap justify-content-between align-items-start mt-4">
                <h5 class="d-flex gap-2">
                    <div><i class="fa-solid fa-clock"></i></div>
                    <div class="Pinar brand_color">لیست یادآوری ها</div>
                </h5>
            </div>
            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <th>تاریخ یادآوری</th>
                        <th>نام مشتری</th>
                        <th>تفصیل</th>
                        <th>حالت</th>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <th class="td-btn"></th>
                        <?php } ?>
                        <?php if ($_SESSION['role'] == 4) { ?>
                            <th class="td-btn"></th>
                        <?php } ?>
                    </tr>
                    <?php $query = mysqli_query($con, "select *,
                    reminder.date as reminder_date, customers.id as customer_id
                    from reminder join customers on customers.id=reminder.customer_id
                    where customer_id=" . $_GET['id']);
                    while ($row = mysqli_fetch_assoc($query)) {

                        $deadline = '';
                        if ($row['status'] == 1) {
                            countDaysBetween(toMiladi($row['reminder_date']), date('Y-m-d')) >= 0 ? $deadline = 'background:tomato;' : $deadline = '';
                        }

                    ?>
                        <tr style="<?php echo $deadline; ?>">
                            <td><?php echo $row['reminder_id']; ?></td>
                            <td><?php echo toShamsi($row['reminder_date']); ?></td>
                            <td><a href="../customars/list.php?customer_id=<?php echo $row['customer_id']; ?>"><?php echo $row['name']; ?></a></td>
                            <td><?php echo $row['tafsel']; ?></td>
                            <td><?php $row['status'] == 1 ? print 'فعال' : print 'غیرفعال'; ?></td>
                            <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-warning" href="../reminder/edit.php?page=orders_receipt&id=<?php echo $row['reminder_id']; ?>&customer_id=<?php echo $row['customer_id']; ?>">ویرایش</a></td>
                            <?php } ?>
                            <?php if ($_SESSION['role'] == 4) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="../reminder/delete.php?page=orders_receipt&id=<?php echo $row['reminder_id']; ?>&customer_id=<?php echo $row['customer_id']; ?>" data-propmt-msg="">حذف</a></td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <hr>
        </div>
    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><a href="list.php?<?php echo $hide_customer_link; ?>" class="text-black"><i class="fa-solid fa-users"></i></a></div>
            <div class="Pinar brand_color">لیست رسیدات مشتری</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="reminder_toggle btn btn-sm btn-info" value="یادآوری ها"></div>
            <select id="type_trans" class="rounded-1 px-2">
                <option value="all">رفت و آمد</option>
                <option value="in">آمد پول</option>
                <option value="out">رفت پول</option>
            </select>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="receipt_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تفصیل</th>
                <th class="in"> آمد پول</th>
                <th class="out"> رفت پول</th>
                <th> دخل</th>
                <th>تاریخ</th>
                <th>نام مشتری</th>
                <th>مقدار معادل</th>
                <th>دخل معادل</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $cust_id = isset($_GET['id']) ? "and customer_id=" . $_GET['id'] : '';
            if (isset($_POST['filter'])) {
                $_POST['currency'] == 'all' ? $currency = '' : $currency = 'and cur_id=' . $_POST['currency'];
                $_POST['dakhl'] == 'all' ? $dakhl = '' : $dakhl = 'and dakhl=' . $_POST['dakhl'];
                $_POST['search'] = '' ? $search = '' : $search = "and (id like '%" . $_POST['search'] . "%' or name like '%" . $_POST['search'] . "%' or description like '%" . $_POST['search'] . "%') ";
                ($_POST['from_date'] == '' || $_POST['to_date'] == '') ? $date = '' : $date = "and shamsi_date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "' ";
                $query = "select * from reciepts_vu where $hide_customer_query $cust_id and id!=0 $currency $dakhl $search $date order by id desc";
            } else {
                $query = "select * from reciepts_vu where $hide_customer_query $cust_id order by id desc limit $row_number offset $show_row";
            }

            $sum_afg_in = 0;
            $sum_kal_in = 0;
            $sum_dol_in = 0;

            $sum_afg_out = 0;
            $sum_kal_out = 0;
            $sum_dol_out = 0;

            $sum_afg_mahadil = 0;
            $sum_kal_mahadil = 0;
            $sum_dol_mahadil = 0;

            $sum_kameshan = 0;

            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $description = $row['description'];
                $amount = $row['amount'];
                $date = $row['date'];
                $cur_id = $row['cur_id'];
                $dateshamsi = $row['shamsi_date'];
                $name = $row['name'];
                $type = $row['type'];
                $style = "";
                $style1 = "";


                if ($row['dakhl'] == 0) {
                    $dakhl = 'رسید از درک کمیشن';
                    $style = "style='background-color:#6c757d55;'";
                    $sum_kameshan += $amount;
                } else if ($row['dakhl'] == -1) {
                    $dakhl = 'بی مدرک';
                } else {
                    $dakhl = $row['dakhl_name'];
                }

                if ($type == 0) {
                    $query1 = $con->query("select * from transactions_vu where r_id = '$id' and type = 're'");
                    if ($query1->num_rows > 0) {
                        $row1 = $query1->fetch_assoc();
                        $dakhl_mahadil_name = $row1['dakhl_amad'];
                        $amount_mahadil = $row1['amount_for'];
                    } else {
                        $dakhl_mahadil_name = '';
                        $amount_mahadil = 0;
                    }
                }
                if ($type == 2) {
                    $query1 = $con->query("select * from transactions_vu where r_id = '$id' and type = 're'");
                    if ($query1->num_rows > 0) {
                        $row1 = $query1->fetch_assoc();
                        $dakhl_mahadil_name = $row1['dakhl_raft'];
                        $amount_mahadil = $row1['amount_from'];
                    } else {
                        $dakhl_mahadil_name = '';
                        $amount_mahadil = 0;
                    }
                }


                $r_amount = 0;
                $g_amount = 0;

                if ($type == 0) {
                    $r_amount = $amount;
                    if ($amount == 0) {
                        $style = "style='background-color:rgb(122,160,231);'";
                        $r_amount = 0;
                        $dakhl = '';
                    }
                }
                if ($type == 2) {
                    $g_amount = $amount;
                    $style = "style = 'color:red;'";
                }
                if ($amount_mahadil == 0) {
                    $amount_mahadil = 0;
                    $dakhl_mahadil_name = "";
                }

                if ($cur_id == 1) {
                    $sum_afg_in += $r_amount;
                    $sum_afg_out += $g_amount;
                    $sum_afg_mahadil += $amount_mahadil;
                } else if ($cur_id == 2) {
                    $sum_kal_in += $r_amount;
                    $sum_kal_out += $g_amount;
                    $sum_kal_mahadil += $amount_mahadil;
                } else if ($cur_id == 3) {
                    $sum_dol_in += $r_amount;
                    $sum_dol_out += $g_amount;
                    $sum_dol_mahadil += $amount_mahadil;
                }

                if ($r_amount == 0) {
                    $r_amount = 0;
                }

                if ($g_amount == 0) {
                    $g_amount = 0;
                }

            ?>

                <tr <?php echo $style; ?>>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $description; ?></td>
                    <td class="in"><?php echo my_number_format($r_amount); ?></td>
                    <td class="out"><?php echo my_number_format($g_amount); ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <td><?php echo $dateshamsi; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $amount_mahadil; ?></td>
                    <td><?php echo $dakhl_mahadil_name; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?>">ویرایش</a></td>
                    <?php } ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="print.php?id=<?php echo $id; ?>">چاپ رسید</a></td>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id ?>" data-propmt-msg="">حذف</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="receipt_table_total" class="table table-bordered">
            <tr>
                <th></th>
                <th>مجموع آمد پول</th>
                <th>مجموع رفت پول</th>
                <th>مجموع مقدار معادل</th>
                <th>مجموع رسید کمیشن</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th><?php echo number_format($sum_afg_in, 2); ?></th>
                <th><?php echo number_format($sum_afg_out, 2); ?></th>
                <th><?php echo number_format($sum_afg_mahadil, 2); ?></th>
                <th><?php echo number_format($sum_kameshan, 2); ?></th>
            </tr>
            <tr>
                <th>کلدار</th>
                <th><?php echo number_format($sum_kal_in, 2); ?></th>
                <th><?php echo number_format($sum_kal_out, 2); ?></th>
                <th><?php echo number_format($sum_kal_mahadil, 2); ?></th>
            </tr>
            <tr>
                <th>دالر</th>
                <th><?php echo number_format($sum_dol_in, 2); ?></th>
                <th><?php echo number_format($sum_dol_out, 2); ?></th>
                <th><?php echo number_format($sum_dol_mahadil, 2); ?></th>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {

        $('.reminder_toggle').click(function() {
            $('.reminder').slideToggle();
        })

        $('#mahadil_button').on('click', function(e) {
            $('.customer2').hide();
            $('#exchange,.type,.dakhl').show();
            $('input[name=money_trans_type]').val(0);
            $('input[name=description]').val('');
            $('.description').show();
            $('.search_text2').hide();
        });

        $('#money_trans').on('click', function(e) {
            $('#exchange,.type,.dakhl').hide();
            $('#money_trans,.customer2').show();
            $('input[name=money_trans_type]').val(1);
            var customer2 = $('select[name=customer2]').val().split(',')[1];
            $('input[name=description]').val('رفت به حساب ' + customer2);
            var customer = $('select[name=customer]').val().split(',')[1];
            $('input[name=description2]').val('انتقال از حساب ' + customer);
            $('.description').hide();
            $('.search_text2').show();
        });

        $('select[name=customer]').on('change', function() {
            var customer = $('select[name=customer]').val().split(',')[1];
            $('input[name=description2]').val('انتقال از حساب ' + customer);
        })

        $('select[name=customer2]').on('change', function() {
            var customer2 = $('select[name=customer2]').val().split(',')[1];
            $('input[name=description]').val('رفت به حساب ' + customer2);
        })

        $('input[name=amount], .rate').keyup(function() {
            rating();
        })

        $('#type').change(function() {
            rating();
        })

        function rating() {
            if ($('#type').val() == 'div') {
                var result = $('input[name=amount]').val() / $('.rate').val() || 1;
                $('input[name=amount_mahadil]').val(result.toFixed(2));
            } else {
                var result = $('input[name=amount]').val() * $('.rate').val() || 0;
                $('input[name=amount_mahadil]').val(result);
            }
        }

        $('#type_trans').change(function() {
            if ($(this).val() == 'all') {
                $('.in').show();
                $('.out').show();
            } else if ($(this).val() == 'in') {
                $('.in').show();
                $('.out').hide();
            } else if ($(this).val() == 'out') {
                $('.in').hide();
                $('.out').show();
            }
        })

        $('#dakhl').change(function() {
            if ($(this).val() == 0) {
                $('#mahadil_button').hide();
                $('select[name=type]').parent().hide();
            } else {
                $('#mahadil_button').show();
                $('select[name=type]').parent().show();
            }
        })

        var data = null;
        $("#search_text").keyup(function() {
            $ss = $(this).val();
            $.ajax({
                url: 'test2.php?link=' + $ss,
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#anything option").remove();
                    for (var i = 0; i < data.length; i++) {
                        var remain = (Number(JSON.parse(data)[i].initial_belance) + Number(JSON.parse(data)[i].total) + Number(JSON.parse(data)[i].amad)) - (Number(JSON.parse(data)[i].raft) + Number(JSON.parse(data)[i].total_mostaradi) + Number(JSON.parse(data)[i].total_kharid));
                        var status = '';
                        if (remain >= 1) {
                            status = 'قرضدار';
                        } else if (remain <= -1) {
                            status = 'طلبدار';
                        }
                        $('#anything').append('<option value=' + JSON.parse(data)[i].id + ' >' + JSON.parse(data)[i].name + ' - دخل (' + JSON.parse(data)[i].visitor_name + ') ' + remain.toFixed(2) + ' ' + status + '</option>');
                    }
                }
            })
        });

        var data2 = null;
        $("#search_text2").keyup(function() {

            $ss = $(this).val();
            $.ajax({
                url: 'test2.php?link=' + $ss,
                type: 'GET',
                data: data2,
                success: function(data2) {
                    $("#anything2 option").remove();
                    for (var i = 0; i < data2.length; i++) {
                        $('#anything2').append('<option  value=' + JSON.parse(data2)[i].id + ' >' + JSON.parse(data2)[i].name + '- دخل (' + JSON.parse(data2)[i].visitor_name + ')</option>');
                    }
                }
            })
        });

        var data1 = null;
        $("#anything").change(function() {
            $ss = $(this).val();

            $.ajax({
                url: 'test3.php?link=' + $ss,
                type: 'GET',
                data: data1,
                success: function(data1) {
                    document.getElementById("last_loan").value = Math.round(parseInt(JSON.parse(data1)[0].initial_belance) + parseInt(JSON.parse(data1)[0].total) - parseInt(JSON.parse(data1)[0].raft));

                    $('#dakhl').append('<option selected value=' + JSON.parse(data1)[0].visitor + '>' + JSON.parse(data1)[0].visitor_name + '</option>');


                }
            })
        });


        $("#search_text").keyup(function() {
            $ss = $('#anything').val();

            $.ajax({
                url: 'test3.php?link=' + $ss,
                type: 'GET',
                data: data1,
                success: function(data1) {

                    document.getElementById("last_loan").value = Math.round(parseInt(JSON.parse(data1)[0].initial_belance) + parseInt(JSON.parse(data1)[0].total) - parseInt(JSON.parse(data1)[0].raft));

                }
            })
        });


    });
</script>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal.fire({
            title: 'آیا مطمین هستید؟',
            text: 'این رسید حذف خواهد شد',
            type: 'warning',
            showCancelButton: true,
            cancelButtonText: 'لغو',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'حذف',
        }).then((result) => {
            if (result.value) {
                document.location.href = href;

            }
        })

    })
</script>

</body>

</html>