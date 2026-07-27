<?php

session_start();
$_SESSION['title'] = 'رسیدات کمپنی ها';
include('../home/menu.php');

if (isset($_POST['from_date'])) {
    $date1 = $_POST['from_date'];
    $date2 = $_POST['to_date'];
} else {
    $date1 = toShamsi(date('Y-m-d'));
    $date2 = toShamsi(date('Y-m-d'));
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
                                    echo '<option value="' . $read['name'] . '">' . $read['name'] . '</option>';
                                } ?>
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
        </div>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='text' autofocus placeholder="تفصیل" name='discripition'></div>
            <div class="col-lg col-md-3 col-12"><input required class="form-control" placeholder="تاریخ شمسی" type='text' value="<?php echo toShamsi(date('Y-m-d')); ?>" name='date'></div>
            <div class="col-lg col-md-3 col-12">
                <div class="filter_sm position-relative">
                    <select class="selectpicker" required id="company" name="company" data-live-search="true">
                        <?php $id = isset($_GET['id']) ? $_GET['id'] : '';
                        $select = $con->query("select *,
                        currency.id as currency_id,
                        companies.id as company_id
                        from companies join currency on currency.id=companies.currency");
                        while ($read = $select->fetch_assoc()) {
                            $selected = $id == $read['company_id'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $read['company_id'] . '" cur_id="' . $read['currency_id'] . '">' . $read['name'] . ' - ' . $read['currency'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" step="any" required type='number' placeholder="مقدار پول" name='amount'></div>
            <div class="col-lg col-md-3 col-12">
                <select required name="dakhl1" id=dakhl1 class="form-select">
                    <option value="">دخل ها</option>
                    <?php $query = "select * from employees where status in (1,3,4)";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" cur_id="' . $row['fname'] . '">' . $row['name'] . '</option>';
                    } ?>
                    <option value="-1" cur_id="all">بی مدرک</option>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12">
                <select name="type" class="form-select">
                    <option value="raft"> رفت پول </option>
                    <option value="amad"> آمد پول </option>
                </select>
            </div>
            <div class="col-lg-1 col-md col-12"><button class="btn btn-chocolate" type="button" id="mahadil_button">تبادله</button></div>
            <div class="col-lg-1 col-md-2 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>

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
                    <select name="dakhl2" class="form-select">
                        <option value="0">انتخاب دخل معادل</option>
                        <?php $query = "select * from employees where (status=1 or status=3)";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
        </form>

        <hr class="no_print">
    <?php } ?>

    <?php if (isset($_POST['submit'])) {
        $discripition = $_POST['discripition'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];
        $date_shamsi = $_POST['date'];
        $company = $_POST['company'];
        $type = $_POST['type'];
        $dakhl1 = $_POST['dakhl1'];
        $dakhl2 = $_POST['dakhl2'];
        $amount_mahadil = $_POST['amount_mahadil'];

        $query = "insert into purchase_reciepts values(NULL,'$discripition','$amount', '$date','$date_shamsi','$company',0,'$type','$dakhl1')";
        $result = mysqli_query($con, $query);

        $query = "select * from purchase_reciepts order by id desc limit 1 ";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $rid = $row['id'];


        if (!($amount_mahadil == '' || $amount_mahadil == 0) && $dakhl2 != 0) {


            if ($type == 'raft') {

                $query1 = "insert into transactions values(NULL,'$dakhl2','$amount_mahadil','0','$dakhl1','$amount','$date','$rid',0,'pr','$date_shamsi')";
                $result = mysqli_query($con, $query1);
            }
            if ($type == 'amad') {

                $query1 = "insert into transactions values(NULL,'$dakhl1','$amount','0','$dakhl2','$amount_mahadil','$date','$rid',0,'pr','$date_shamsi')";
                $result = mysqli_query($con, $query1);
            }
        }

        echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
    ";
    } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="Pinar brand_color">لیست رسیدات کمپنی</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'رسیدات کمپنی ها',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#receipt_table', skipLastColumns: 2},
                        { selector: '#receipt_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="receipt_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تفصیل</th>
                <th>مقدار رفت پول</th>
                <th>مقدار آمد پول</th>
                <th>پرداخت از دخل </th>
                <th>تاریخ </th>
                <th>نام کمپنی</th>
                <th>پول معادل </th>
                <th>پرداخت از دخل معادل </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php }
                if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $company_id = isset($_GET['id']) ? 'and companey_id=' . $_GET['id'] : '';

            if (isset($_POST['filter'])) {
                $date = "and date_shamsi between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $dakhl = $_POST['dakhl'] == 'all' ? '' : "and dakhl='" . $_POST['dakhl'] . "'";
                $currency = $_POST['currency'] == 'all' ? '' : "and currency='" . $_POST['currency'] . "'";
                $search = $_POST['search'] == '' ? '' : "and (descripition like '%" . $_POST['search'] . "%' or name like '%" . $_POST['search'] . "%')";
            } else {
                $date = '';
                $dakhl = '';
                $currency = '';
                $search = '';
            }

            $query = "select *,
            (select name from employees where id = pv.cur_from) as dakhl2
            from purchase_reciepts_vu as pv where id!=0
            $company_id $date $dakhl $currency $search
            order by id desc limit $row_number offset $show_row";

            $sum_afg_in = 0;
            $sum_kal_in = 0;
            $sum_dol_in = 0;

            $sum_afg_out = 0;
            $sum_kal_out = 0;
            $sum_dol_out = 0;

            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $description = $row['descripition'];
                $amount = $row['amount'];
                $date = $row['date_meladi'];
                $date_shamsi = $row['date_shamsi'];
                $name = $row['name'];
                $currency = $row['currency'];
                $cur_name = $row['cur_name'];
                $dakhl = $row['dakhl'] == NULL ? 'بی مدرک' : $row['dakhl'];
                $amount_from = $row['amount_from'];
                $dakhl2 = $row['dakhl2'];
                $type = $row['type'];
                $amount_rasid = 0;
                $amount_amad = 0;
                $style = "";

                if ($type == 'raft') {
                    $type = 'رفت پول';
                    $amount_rasid = $amount;
                    $style = "style = 'color:red;'";

                    if ($cur_name == 'افغانی') {
                        $sum_afg_in += $amount;
                    } else if ($cur_name == 'کلدار') {
                        $sum_kal_in += $amount;
                    } else if ($cur_name == 'دالر') {
                        $sum_dol_in += $amount;
                    }
                } elseif ($type == 'amad') {
                    $type = 'آمد پول';
                    $amount_amad = $amount;
                    $read = $con->query("select * from transactions
                    join employees on employees.id=`for` where r_id=$id and type='pr'");
                    if ($read->num_rows > 0) {
                        $row = $read->fetch_assoc();
                        $amount_from = $row['amount_for'];
                        $dakhl2 = $row['name'];
                    } else {
                        $amount_from = 0;
                        $dakhl2 = 0;
                    }

                    if ($cur_name == 'افغانی') {
                        $sum_afg_out += $amount;
                    } else if ($cur_name == 'کلدار') {
                        $sum_kal_out += $amount;
                    } else if ($cur_name == 'دالر') {
                        $sum_dol_out += $amount;
                    }
                }

            ?>
                <tr <?php echo $style; ?>>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo number_format($amount_rasid, 2);  ?></td>
                    <td><?php echo number_format($amount_amad, 2);  ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <td><?php echo $date; ?></td>
                    <td hidden=""><?php echo $date_shamsi; ?></td>
                    <td><?php echo $name; ?></td>
                    <td hidden=""><?php echo $type; ?></td>
                    <td><?php echo $amount_from; ?></td>
                    <td><?php echo $dakhl2; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php }
                    if ($_SESSION['role'] == 4) { ?>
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
                <th>مجموع رفت پول</th>
                <th>مجموع آمد پول</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th><?php echo number_format($sum_afg_in, 2); ?></th>
                <th><?php echo number_format($sum_afg_out, 2); ?></th>
            </tr>
            <tr>
                <th>کلدار</th>
                <th><?php echo number_format($sum_kal_in, 2); ?></th>
                <th><?php echo number_format($sum_kal_out, 2); ?></th>
            </tr>
            <tr>
                <th>دالر</th>
                <th><?php echo number_format($sum_dol_in, 2); ?></th>
                <th><?php echo number_format($sum_dol_out, 2); ?></th>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('#company').change(function() {
        disable_dakhl();
    });

    disable_dakhl();

    function disable_dakhl() {
        $('#dakhl1').val('');
        $('#dakhl1 option').prop('disabled', true);
        var company_cur_id = $('#company').find('option:selected').attr('cur_id');
        $('#dakhl1 option').each(function() {
            var dakhl_cur_id = $(this).attr('cur_id');
            if (company_cur_id == dakhl_cur_id || dakhl_cur_id == 'all') {
                $(this).prop('disabled', false);
            }
        });
    }

    $('#mahadil_button').on('click', function(e) {
        $('#exchange').fadeToggle();
    });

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