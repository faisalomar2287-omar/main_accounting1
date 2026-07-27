<?php

session_start();
$_SESSION['title'] = 'برداشت های کارمند';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-user"></i></div>
            <div class="Pinar brand_color">لیست برداشت های کارمندان</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'معاشات پرداخت شده',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#payment_table', skipLastColumns: 2},
                        { selector: '#payment_table_total', skipLastColumns: 0}
                    ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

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
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="payment_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کارمند</th>
                <th>تفصیل</th>
                <th>تاریخ</th>
                <th>مقدار پول</th>
                <th hidden>نرخ دالر</th>
                <th>معادل دالر</th>
                <th>پرداخت از دخل</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];


                if (isset($_GET['id'])) {
                    $pay_id = $_GET['id'];
                    $query = "select *,
                	(select name from employees where id = e.emp_id)as name,
                	(select name from employees where id = e.currency)as dakhl 
			        from emp_payments as e where date between '$date1' and '$date2' and emp_id='$pay_id' order by id desc";
                } else {
                    $query = "select *,
                	(select name from employees where id = e.emp_id)as name,
                	(select name from employees where id = e.currency)as dakhl 
			        from emp_payments as e where date between '$date1' and '$date2' order by id desc";
                }
            } else if (isset($_GET['id'])) {
                $pay_id = $_GET['id'];
                $query = "select *,
                (select name from employees where id = e.emp_id)as name,
                (select name from employees where id = e.currency)as dakhl
                from emp_payments as e where emp_id='$pay_id' order by id desc";
            } else {
                $query = "select *,
                (select name from employees where id = e.emp_id) as name,
                (select name from employees where id = e.currency) as dakhl
                from emp_payments as e order by id desc limit $row_number offset $show_row";
            }

            $tot_afg = 0;
            $dol_afg = 0;

            $tot_kal = 0;
            $dol_kal = 0;

            $tot_dol = 0;
            $sum_dol = 0;

            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $description = $row['description'];
                $date = $row['date'];
                $amount = $row['amount'];
                $dakhl = $row['dakhl'];
                $currency = $row['currency'];
                $rate = $row['rate'] == 0 ? 1 : $row['rate'];

                $cur_id = $con->query("select fname from employees where id = '$currency'")->fetch_assoc()['fname'];

                if ($cur_id == '1') {
                    $tot_afg += $amount;
                    $dol_afg += $amount / $rate;
                } else if ($cur_id == '2') {
                    $tot_kal += $amount;
                    $dol_kal += $amount / $rate;
                } else if ($cur_id == '3') {
                    $tot_dol += $amount;
                }

                $sum_dol += $amount / $rate;
            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo my_number_format($amount); ?></td>
                    <td hidden><?php echo $rate; ?></td>
                    <td><?php echo my_number_format($amount / $rate); ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" style="border:none;" href="edit_payment.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete_payment.php?id=<?php echo $id ?>" data-propmt-msg="">حذف</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="payment_table_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموعه</th>
                <t hidden>معادل دالر</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th> <?php echo my_number_format($tot_afg); ?></th>
                <th hidden> <?php echo my_number_format($dol_afg); ?></th>
            </tr>
            <tr>
                <th>کلدار</th>
                <th> <?php echo my_number_format($tot_kal); ?></th>
                <th hidden> <?php echo my_number_format($dol_kal); ?></th>
            </tr>
            <tr>
                <th>دالر</th>
                <th><?php echo my_number_format($tot_dol); ?></th>
                <th hidden><?php echo my_number_format($tot_dol); ?></th>
            </tr>
            <tr hidden  >
                <th colspan="3"></th>
            </tr>
            <tr hidden>
                <th colspan="2">همه به دالر</th>
                <th><?php echo my_number_format($sum_dol); ?></th>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal.fire({
            title: 'آیا مطمین هستید؟',
            text: 'این ریکارد حذف خواهد شد',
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