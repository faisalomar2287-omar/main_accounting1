<?php

session_start();
$_SESSION['title'] = 'ویرایش تراسپورت';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_POST['submit'])) {
    $con->query("update employees set
    name='" . $_POST['name'] . "',
    phone='" . $_POST['phone'] . "',
    address='" . $_POST['address'] . "',
    start_date='" . $_POST['start_date'] . "',
    initial_belance='" . $_POST['initial_belance'] . "'
    where id=" . $_GET['id']);
    
    echo "<script>
        function redirect(){
            window.location='list.php';
        }
        setTimeout('redirect()',0);
    </script>";
}

$employees = $con->query("select * from employees where id=" . $_GET['id'])->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش تراسپورت</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">
            
            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">نام تراسپورت</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $employees['name']; ?>' name='name'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color"> بیلانس اولیه </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $employees['initial_belance']; ?>' name='initial_belance'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">ارز</label></div>
                <div class="col-md-8 col-12">
                    <select name="currency" disabled class="form-select">
                        <?php $select = $con->query("select * from currency");
                        while ($row = $select->fetch_assoc()) {
                            $selected = $row['id'] == $employees['fname'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $row['id'] . '">' . $row['currency'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">شمارۀ تماس</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $employees['phone']; ?>' name='phone'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">آدرس</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $employees['address']; ?>' name='address'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">تاریخ ایجاد </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $employees['start_date']; ?>' name='start_date'></div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>

        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>