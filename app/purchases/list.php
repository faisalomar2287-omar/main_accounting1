<?php

session_start();
$_SESSION['title'] = 'لیست خریداری ها';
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

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="Pinar brand_color">لیست خریداری ها</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div <?= $c_one_row; ?>><button class="btn btn-info btn-sm purchase_details_btn">نمایش اقلام</button></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست خریداری ها',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#purchase_table', skipLastColumns: 3},
                        { selector: '#purchase_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="purchase_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>شماره بل</th>
                <th>تاریخ </th>
                <th hidden="">تاریخ شمسی</th>
                <th> کمپنی</th>
                <th class="purchase_details_column dnone">نام جنس</th>
                <th class="purchase_details_column dnone">تعداد جنس</th>
                <th class="purchase_details_column dnone">قیمت جنس</th>
                <th> مجموع بل</th>
                <th> مصرف کمپنی</th>
                <th>تخفیف</th>
                <th> مجموع نهایی</th>
                <th> مقدار رسید</th>
                <th> مقدار باقی مانده</th>
                <th> ارز</th>
                <th> تعداد قلم</th>
                <th> نوع خرید </th>
                <th></th>
                <th class="td-btn" <?php echo $c_file; ?>></th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $sum_afg_total = 0;
            $sum_afg_masraf = 0;
            $sum_afg_discount = 0;
            $sum_afg_final = 0;
            $sum_afg_receipt = 0;
            $sum_afg_remain = 0;

            $sum_kal_total = 0;
            $sum_kal_masraf = 0;
            $sum_kal_discount = 0;
            $sum_kal_final = 0;
            $sum_kal_receipt = 0;
            $sum_kal_remain = 0;

            $sum_dol_total = 0;
            $sum_dol_masraf = 0;
            $sum_dol_discount = 0;
            $sum_dol_final = 0;
            $sum_dol_receipt = 0;
            $sum_dol_remain = 0;

            $company_id = isset($_GET['id']) ? 'and companey_id=' . $_GET['id'] : '';

            if (isset($_POST['filter'])) {
                $date = "and date_shamsi between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $currency = $_POST['currency'] == 'all' ? '' : "and currency='" . $_POST['currency'] . "'";
                $search = $_POST['search'] == '' ? '' : "and (bill_id like '%" . $_POST['search'] . "%' or name like '%" . $_POST['search'] . "%')";
            } else {
                $date = '';
                $currency = '';
                $search = '';
            }

            $query = "select *,
            (select status from purchase where id = p.id) as status,
            (select file from purchase where id = p.id) as file,
            (select total_discount from purchase where id = p.id) as comp_expan,
            (select sum(amount*price) from purchase_details where pid=p.id) as total_bill,
            (select sum((discount*price)/100) from purchase_details where pid=p.id) as discounts
            from purchase_list_vu as p where id!=0
            $company_id $date $currency $search
            order by id desc limit $row_number offset $show_row";

            $result = mysqli_query($con, $query);
            $style = '';
            $sum_afg_amount = 0;
            $sum_kal_amount = 0;
            $sum_dol_amount = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $bill_id = $row['bill_id'];
                $date = $row['date_meladi'];
                $date_shamsi = $row['date_shamsi'];
                $name = $row['name'];
                $total_bill = $row['total_bill'];
                $discount = $row['total_bill'] - $row['total'];
                $total = $row['total'];
                $payment = $row['raft'];
                $currency = $row['currency'];
                $status = $row['status'];
                $comp_expan = $row['comp_expan'];

                $remain = $total + $comp_expan - $payment;
                $total += $comp_expan;

                if ($currency == 1) {
                    $currency = 'افغانی';

                    $sum_afg_total += $total_bill;
                    $sum_afg_masraf += $comp_expan;
                    $sum_afg_discount += $discount;
                    $sum_afg_final += $total;
                    $sum_afg_receipt += $payment;
                    $sum_afg_remain += $remain;
                }
                if ($currency == 2) {
                    $currency = 'کلداری';

                    $sum_kal_total += $total_bill;
                    $sum_kal_masraf += $comp_expan;
                    $sum_kal_discount += $discount;
                    $sum_kal_final += $total;
                    $sum_kal_receipt += $payment;
                    $sum_kal_remain += $remain;
                }
                if ($currency == 3) {
                    $currency = 'دالری';

                    $sum_dol_total += $total_bill;
                    $sum_dol_masraf += $comp_expan;
                    $sum_dol_discount += $discount;
                    $sum_dol_final += $total;
                    $sum_dol_receipt += $payment;
                    $sum_dol_remain += $remain;
                }

                $quantity = $row['quantity'];
                if ($status == 0) {
                    $status = ' خرید عادی';
                    $style = 'style="color:black;"';
                } else if ($status == 1) {
                    $status = 'پیش خرید';
                    $style = 'style="color:orange;"';
                } else if ($status == 2) {
                    $status = 'خرید مستردی';
                    $style = 'style="color:#ff304f;;"';
                }

                $item_name = '';
                $item_amount = '';
                $item_price = '';

                if ($s_one_row == 1) {
                    $select = $con->query("select *,
                    purchase_details.amount as buy_amount,
                    purchase_details.price as buy_price
                    from purchase_details
                    join items on items.id=item_id where pid=$id");
                    while ($read = $select->fetch_assoc()) {
                        $item_name .= $read['name'] . '<br>';
                        $item_amount .= my_number_format($read['buy_amount']) . '<br>';
                        $item_price .= my_number_format($read['buy_price']) . '<br>';

                        if ($row['currency'] == 1) {
                            $sum_afg_amount += $read['buy_amount'];
                        } else if ($row['currency'] == 2) {
                            $sum_kal_amount += $read['buy_amount'];
                        } else if ($row['currency'] == 3) {
                            $sum_dol_amount += $read['buy_amount'];
                        }
                    }
                }

                $file = $row['file'] == '' ? '' : '<a class="btn btn-sm btn-light border" href="../../assets/file/' . $row['file'] . '">فایل</a>';

            ?>
                <tr <?php echo $style; ?>>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $bill_id; ?></td>
                    <td><?php echo $date; ?></td>
                    <td hidden=""><?php echo $date_shamsi; ?></td>
                    <td><?php echo $name; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_name; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_amount; ?></td>
                    <td class="purchase_details_column dnone"><?php echo $item_price; ?></td>
                    <td><?php echo number_format($total_bill, 2); ?></td>
                    <td><?php echo number_format($comp_expan, 2); ?></td>
                    <td><?php echo number_format($discount, 2); ?></td>
                    <td><?php echo number_format($total, 2); ?></td>
                    <td><?php echo number_format($payment, 2); ?></td>
                    <td><?php echo number_format($remain, 2); ?></td>
                    <td><?php echo $currency; ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td><?php echo $status; ?></td>
                    <td class="td-btn" <?php echo $c_file; ?>><?php echo $file; ?></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="genpdf.php?id=<?php echo $id; ?> ">چاپ</a></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id; ?>" data-propmt-msg="">حذف<input type="hidden" value="<?php echo $quantity; ?>"></a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="purchase_table_total" class="table table-bordered">
            <tr>
                <th></th>
                <th class="purchase_details_column dnone">مجموع تعداد جنس</th>
                <th>مجموع بل</th>
                <th>مجموع مصارف</th>
                <th>مجموع تخفیف</th>
                <th>مجموع نهایی</th>
                <th>مجموع رسید</th>
                <th>مجموع باقی مانده</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th class="purchase_details_column dnone"><?php echo number_format($sum_afg_amount, 2); ?></th>
                <th><?php echo number_format($sum_afg_total, 2); ?></th>
                <th><?php echo number_format($sum_afg_masraf, 2); ?></th>
                <th><?php echo number_format($sum_afg_discount, 2); ?></th>
                <th><?php echo number_format($sum_afg_final, 2); ?></th>
                <th><?php echo number_format($sum_afg_receipt, 2); ?></th>
                <th><?php echo number_format($sum_afg_remain, 2); ?></th>
            </tr>
            <tr>
                <th>کلدار</th>
                <th class="purchase_details_column dnone"><?php echo number_format($sum_kal_amount, 2); ?></th>
                <th><?php echo number_format($sum_kal_total, 2); ?></th>
                <th><?php echo number_format($sum_kal_masraf, 2); ?></th>
                <th><?php echo number_format($sum_kal_discount, 2); ?></th>
                <th><?php echo number_format($sum_kal_final, 2); ?></th>
                <th><?php echo number_format($sum_kal_receipt, 2); ?></th>
                <th><?php echo number_format($sum_kal_remain, 2); ?></th>
            </tr>
            <tr>
                <th>دالر</th>
                <th class="purchase_details_column dnone"><?php echo number_format($sum_dol_amount, 2); ?></th>
                <th><?php echo number_format($sum_dol_total, 2); ?></th>
                <th><?php echo number_format($sum_dol_masraf, 2); ?></th>
                <th><?php echo number_format($sum_dol_discount, 2); ?></th>
                <th><?php echo number_format($sum_dol_final, 2); ?></th>
                <th><?php echo number_format($sum_dol_receipt, 2); ?></th>
                <th><?php echo number_format($sum_dol_remain, 2); ?></th>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.purchase_details_btn').click(function() {
        $('.purchase_details_column').toggle();
    })
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');

        var quantity = $(this).find('input').val();

        if (quantity == 0) {
            var mytext = 'این ریکارد  خواهد شد';
            var show_ok_btn = true;
        } else {
            var mytext = 'در ابتدا اقلام را حذف نمایید';
            var show_ok_btn = false;
        }

        swal.fire({
            title: 'هشدار',
            text: mytext,
            type: 'warning',
            showCancelButton: true,
            showConfirmButton: show_ok_btn,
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