<?php

session_start();
$_SESSION['title'] = 'ویرایش رسیدات';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:receipt.php');
}

if (isset($_POST['submit'])) {
    $con->query("update emp_payments set
    amount='" . $_POST['amount'] . "',
    date='" . $_POST['date'] . "',
    description='" . $_POST['description'] . "',
    emp_id='" . $_POST['emp_id'] . "',
    currency='" . $_POST['dakhl'] . "'
    where id=" . $_GET['id']);
    
    echo "<script>
        function redirect(){
            window.location='receipt.php';
        }
        setTimeout('redirect()',0);
    </script>";
}

$emp_payments = $con->query("select * from emp_payments where id=" . $_GET['id'])->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش رسیدات</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">
            
            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">نام ترانسپورت</label></div>
                <div class="col-md-8 col-12">
                    <select name="emp_id" class="form-select">
                        <?php $select = $con->query("select * from employees where status=4");
                        while ($row = $select->fetch_assoc()) {
                            $selected = $row['id'] == $emp_payments['emp_id'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">مقدار پرداخت</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $emp_payments['amount']; ?>' name='amount'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">نام دخل</label></div>
                <div class="col-md-8 col-12">
                    <select name="dakhl" class="form-select">
                        <?php $select = $con->query("select * from employees where (status=1 or status=3)");
                        while ($row = $select->fetch_assoc()) {
                            $selected = $row['id'] == $emp_payments['dakhl'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تاریخ </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $emp_payments['date']; ?>' name='date'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تفصیلات</label></div>
                <div class="col-md-8 col-12"><input class="form-control" type='text' value='<?php echo $emp_payments['description']; ?>' name='description'></div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>

        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>