<?php

session_start();
$_SESSION['title'] = 'لیست خدمات';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $con->query("insert into emp_salary values (null,
    '" . $_POST['amount'] . "',
    '" . $_POST['date'] . "',
    '" . $_POST['description'] . "',
    '" . $_POST['emp_id'] . "',
    0,
    0,
    '" . $_POST['bar_number'] . "',
    '" . $_POST['unit'] . "',
    '" . $_POST['price'] . "',
    '" . $_POST['pid'] . "')");
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن هزینۀ خدمات</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>
        <?php if (!($_SESSION['role'] == 1)) { ?>
            <form method="post" class="row no_print">
                <div class="col-lg filter_sm">
                    <select class="selectpicker" required name="emp_id" id="emp_id" data-live-search="true">
                        <option value="">ترانسپورت</option>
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
                <div class="col-lg filter_sm">
                    <select class="selectpicker" required name="pid" id="pid" data-live-search="true">
                        <option value="">بل نمبر خرید</option>
                        <option value="0">هیچکدام</option>
                        <?php $select = $con->query("select * from purchase order by id desc");
                        while ($row = $select->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '" >' . $row['id'] . '</option>';
                        } ?>
                    </select>
                </div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="نمبر بارنامه" name='bar_number' required></div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="واحد" name='unit' required></div>
                <div class="col-lg"><input type='text' class="form-control" value="<?php echo toShamsi(date("Y-m-d")); ?>" placeholder="تاریخ" name='date'></div>
                <hr class="m-0 border-0">
                <div class="col-lg"><input type='number' step="any" class="form-control" placeholder="تعداد" name='amount' required></div>
                <div class="col-lg"><input type='number' step="any" class="form-control" placeholder="فیات" name='price' required></div>
                <div class="col-lg"><input type='number' step="any" class="form-control" placeholder="مجموع" name='total' readonly></div>
                <div class="col-lg"><input type='text' class="form-control" placeholder="تفصیلات" name='description'></div>
                <div class="col-lg-1 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
            </form>
        <?php } ?>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="Pinar brand_color">هزینه های اجرا شده</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام ترانسپورت</th>
                <th>بل نمبر خرید</th>
                <th>نمبر بارنامه</th>
                <th>واحد</th>
                <th>تعداد</th>
                <th>فیات</th>
                <th>مجموع</th>
                <th>تاریخ</th>
                <th>تفصیلات</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php $id = isset($_GET['id']) ? 'and employees.id=' . $_GET['id'] : '';
            $select = $con->query("select *,
            emp_salary.id as emp_salary_id
            from emp_salary
            join employees on employees.id=emp_id where status=4 $id");
            while ($row = $select->fetch_assoc()) {
                $total = $row['amount'] * $row['price']; 
                $pid = $row['pid'] == 0 ? 'هیچکدام' : $row['pid'];
                ?><tr>
                    <td><?php echo $row['emp_salary_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $pid; ?></td>
                    <td><?php echo $row['bar_number']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo my_number_format($row['amount']); ?></td>
                    <td><?php echo my_number_format($row['price']); ?></td>
                    <td><?php echo my_number_format($total); ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit_service.php?id=<?php echo $row['emp_salary_id']; ?>">ویرایش</a></td>
                    <?php } ?>
                </tr><?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).on('input', 'input[name=amount],input[name=price]', function() {
        var amount = $('input[name=amount]').val() || 0;
        var price = $('input[name=price]').val() || 0;
        $('input[name=total]').val(amount * price);
    });
</script>

</body>

</html>