<?php

session_start();
$_SESSION['title'] = 'رسیدات ترانسپورت';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $con->query("insert into emp_payments values (null,
    '" . $_POST['amount'] . "',
    '" . $_POST['date'] . "',
    '" . $_POST['description'] . "',
    '" . $_POST['emp_id'] . "',
    '" . $_POST['dakhl'] . "',1)");
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن رسید جدید</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>
        <?php if (!($_SESSION['role'] == 1)) { ?>
            <form method="post" class="row no_print">
                <div class="col-lg">
                    <select name="emp_id" class="form-select">
                        <?php $select = $con->query("select * from employees where status=4");
                        while ($row = $select->fetch_assoc()) {
                            $selected = '';
                            if (isset($_GET['id'])) {
                                $selected = $_GET['id'] == $row['id'] ? 'selected' : '';
                            }
                            echo '<option ' . $selected . ' value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
                <div class="col-lg"><input type='number' step="any" class="form-control" placeholder="مقدار پرداخت" name='amount' required></div>
                <div class="col-lg">
                    <select name="dakhl" class="form-select" required>
                        <option value="">انتخاب دخل</option>
                        <?php $select = $con->query("select * from employees where (status=1 or status=3)");
                        while ($row = $select->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
                <div class="col-lg"><input type='text' class="form-control" value="<?php echo toShamsi(date("Y-m-d")); ?>" placeholder="تاریخ" name='date'></div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="تفصیلات" name='description'></div>
                <div class="col-lg-1 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
            </form>
        <?php } ?>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-receipt"></i></div>
            <div class="Pinar brand_color">رسیدات ترانسپورت</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام ترانسپورت</th>
                <th>مقدار پرداخت</th>
                <th>خزانه</th>
                <th>تاریخ</th>
                <th>تفصیلات</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php $id = isset($_GET['id']) ? 'and staff.id=' . $_GET['id'] : '';
            $select = $con->query("select *,
            staff.name as staff_name,
            dakhl.name as dakhl_name,
            emp_payments.id as emp_payments_id
            from emp_payments
            join employees as staff on staff.id=emp_id
            join employees as dakhl on dakhl.id=currency
            where staff.status=4 $id");
            while ($row = $select->fetch_assoc()) { ?><tr>
                <td><?php echo $row['emp_payments_id']; ?></td>
                <td><?php echo $row['staff_name']; ?></td>
                <td><?php echo my_number_format($row['amount']); ?></td>
                <td><?php echo $row['dakhl_name']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit_receipt.php?id=<?php echo $row['emp_payments_id']; ?>">ویرایش</a></td>
                <?php } ?>
            </tr><?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>