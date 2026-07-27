<?php

session_start();
$_SESSION['title'] = 'لیست ترانسپورت';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $con->query("insert into employees values (null,
    '" . $_POST['name'] . "',
    '" . $_POST['currency'] . "',
    '" . $_POST['phone'] . "',
    '" . $_POST['address'] . "',
    '" . $_POST['start_date'] . "',
    '','',4,
    '" . $_POST['initial_belance'] . "')");
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن ترانسپورت جدید</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>
        <?php if (!($_SESSION['role'] == 1)) { ?>
            <form method="post" class="row no_print">
                <div class="col-lg"><input type='text' class="form-control" placeholder="نام ترانسپورت" name='name' required></div>
                <div class="col-lg"><input type='number' step="any" class="form-control" placeholder="بیلانس اولیه" name='initial_belance' required></div>
                <div class="col-lg">
                    <select name="currency" class="form-select" required>
                        <option value="">ارز</option>
                        <?php $select = $con->query("select * from currency");
                        while ($row = $select->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '" >' . $row['currency'] . '</option>';
                        } ?>
                    </select>
                </div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="شمارۀ تماس" name='phone'></div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="آدرس" name='address'></div>
                <div class="col-lg"><input type='text' class="form-control" value="<?php echo toShamsi(date("Y-m-d")); ?>" placeholder="تاریخ ایجاد" name='start_date'></div>
                <div class="col-lg-1 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
            </form>
        <?php } ?>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-truck-plane"></i></div>
            <div class="Pinar brand_color">لیست ترانسپورت ها</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام ترانسپورت</th>
                <th>بیلانس</th>
                <th>ارز</th>
                <th>وضعیت</th>
                <th>شمارۀ تماس</th>
                <th>آدرس</th>
                <th>تاریخ ایجاد</th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php $select = $con->query("select *,
            (initial_belance
            + ifnull((select sum(amount*price) from emp_salary where emp_id=employees.id),0)
            - ifnull((select sum(amount) from emp_payments where emp_id=employees.id),0)
            + ifnull((select sum(case when type='raft' then amount else 0 end) - sum(case when type='amad' then amount else 0 end) from purchase_reciepts where dakhl=employees.id),0)
            + ifnull((select sum(case when type=2 then amount else 0 end) - sum(case when type=0 then amount else 0 end) from receipts where dakhl=employees.id),0)
            ) as balance,
            employees.id as employees_id,
            employees.name as employees_name,
            currency.currency as currency_name
            from employees join currency on currency.id=fname where status=4");
            while ($row = $select->fetch_assoc()) { 
            
            if ($row['balance'] > 0) {
                $balance_status = 'طلبدار';
            } else if ($row['balance'] < 0) {
                $row['balance'] *= -1;
                $balance_status = 'قرضدار';
            } else {
                $balance_status = 'صفر';
            }
                
            ?><tr>
                <td><?php echo $row['employees_id']; ?></td>
                <td><?php echo $row['employees_name']; ?></td>
                <td><?php echo my_number_format($row['balance']); ?></td>
                <td><?php echo $row['currency_name']; ?></td>
                <td><?php echo $balance_status; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['start_date']; ?></td>
                <td class="td-btn"><a class="btn btn-sm btn-light border" href="info.php?id=<?php echo $row['employees_id']; ?>">گزارشات</a></td>
                <td class="td-btn"><a class="btn btn-sm btn-light border" href="service.php?id=<?php echo $row['employees_id']; ?>">خدمات</a></td>
                <td class="td-btn"><a class="btn btn-sm btn-light border" href="receipt.php?id=<?php echo $row['employees_id']; ?>">رسیدات</a></td>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit_list.php?id=<?php echo $row['employees_id']; ?>">ویرایش</a></td>
                <?php } ?>
            </tr><?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>