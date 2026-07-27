<?php

session_start();
$_SESSION['title'] = 'راپور عمومی رسیدات';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-clipboard"></i></div>
            <div class="Pinar brand_color">راپور عمومی رسیدات</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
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
                    <div class="my-2 d-flex gap-2">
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
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام مشتری</th>
                <th>ارز معاملات </th>
                <th> مجموع باقیداری قبلی</th>
                <th>مجموع خریداری</th>
                <th>مجموع باقیداری</th>
                <th> پول رسید شده</th>
                <th> فیصدی رسید شده</th>
                <th>فیصدی قابل پرداخت</th>
                <th>پول قابل پرداخت </th>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];

                $query = "select *,
            (select sum(total) from order_vu where date < '$date1' and customers_id = c.id) as tot_kharid_q,
            (select sum(amount) from receipts where date < '$date1' and customer = c.id) as tot_receipt_q,
            (select sum(total) from order_vu where date >= '$date1' and date <= '$date2' and customers_id = c.id) as tot_kharid_f,
            (select sum(amount) from receipts where date >= '$date1' and date <= '$date2' and customer = c.id) as tot_receipt_f
            from customers as c order by id ASC";
            }
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $type = $row['type'];
                $fesadi_pardakht = $row['fesadi_pardakht'];
                $initial_belance = $row['initial_belance'];
                $tot_kharid_q = $row['tot_kharid_q'];
                $tot_receipt_q = $row['tot_receipt_q'];
                $tot_kharid_f = $row['tot_kharid_f'];
                $tot_receipt_f = $row['tot_receipt_f'];

                $tot_q = $initial_belance + $tot_kharid_q - $tot_receipt_q;
                $tot = $tot_q + $tot_kharid_f;
                $poolpardakht = ($tot * $fesadi_pardakht) / 100;
                $freciept = ($tot_receipt_f * 100) / $tot;

                $farq = abs(strtotime($date1) - strtotime($date2));
                $roz = floor($farq / (60 * 60 * 24));
                $tadad_hafta = $roz / 7;

                if ($type == 1) {
                    $type = "افغانی";
                } elseif ($type == 2) {
                    $type = "کلداری";
                } elseif ($type == 3) {
                    $type = "دالری";
                }

                $flag = 'true';
                if ($fesadi_pardakht > $freciept) {
                    $flag = 'false';
                }

                if ($flag == 'false') {

            ?>
                    <tr>

                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $type; ?></td>
                        <td><?php echo $tot_q; ?></td>
                        <td><?php echo $tot_kharid_f; ?></td>
                        <td><?php echo $tot_q + $tot_kharid_f; ?></td>
                        <td><?php echo $tot_receipt_f; ?></td>
                        <td><?php echo number_format($freciept, 1); ?></td>
                        <td><?php echo $fesadi_pardakht; ?></td>
                        <td><?php echo $poolpardakht; ?></td>
                    </tr>
            <?php }
            } ?>
        </table>
    </div>
    
</div>

<?php include('../home/footer.php'); ?>

</body>

</html>