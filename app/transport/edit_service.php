<?php

session_start();
$_SESSION['title'] = 'ویرایش خدمات';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:service.php');
}

if (isset($_POST['submit'])) {
    $con->query("update emp_salary set
    pid='" . $_POST['pid'] . "',
    amount='" . $_POST['amount'] . "',
    date='" . $_POST['date'] . "',
    description='" . $_POST['description'] . "',
    emp_id='" . $_POST['emp_id'] . "',
    bar_number='" . $_POST['bar_number'] . "',
    unit='" . $_POST['unit'] . "',
    price='" . $_POST['price'] . "'
    where id=" . $_GET['id']);

    echo "<script>
        function redirect(){
            window.location='service.php';
        }
        setTimeout('redirect()',0);
    </script>";
}

$emp_salary = $con->query("select * from emp_salary where id=" . $_GET['id'])->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش خدمات</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">نام ترانسپورت</label></div>
                <div class="col-md-8 col-12 filter_sm">
                    <select class="selectpicker" required name="emp_id" id="emp_id" data-live-search="true">
                        <?php $select = $con->query("select * from employees where status=4");
                        while ($row = $select->fetch_assoc()) {
                            $selected = $row['id'] == $emp_salary['emp_id'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">بل نمبر خرید</label></div>
                <div class="col-md-8 col-12 filter_sm">
                    <select class="selectpicker" required name="pid" id="pid" data-live-search="true">
                        <?php $selected = $emp_salary['pid'] == 0 ? 'selected' : '';
                        echo '<option ' . $selected . ' value="0">هیچکدام</option>';
                        $select = $con->query("select * from purchase order by id desc");
                        while ($row = $select->fetch_assoc()) {
                            $selected = $emp_salary['pid'] == $row['id'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $row['id'] . '">' . $row['id'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">نمبر بارنامه</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $emp_salary['bar_number']; ?>' name='bar_number'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">واحد</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $emp_salary['unit']; ?>' name='unit'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تعداد</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $emp_salary['amount']; ?>' name='amount'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">فیات</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $emp_salary['price']; ?>' name='price'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">مجموع</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $emp_salary['amount'] * $emp_salary['price']; ?>' name='total'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تاریخ </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $emp_salary['date']; ?>' name='date'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تفصیلات</label></div>
                <div class="col-md-8 col-12"><input class="form-control" type='text' value='<?php echo $emp_salary['description']; ?>' name='description'></div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>

        </form>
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