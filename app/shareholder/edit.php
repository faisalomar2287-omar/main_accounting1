<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}

$row = $con->query("select * from shareholder where shareholder_id='$updateid'")->fetch_assoc();
$shareholder_id = $row['shareholder_id'];
$shareholder_name = $row['shareholder_name'];
$shareholder_percent = $row['shareholder_percent'];
$shareholder_date = $row['shareholder_date'];
$shareholder_note = $row['shareholder_note'];


?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش سهمدار</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام سهمدار</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $shareholder_name; ?>' name='shareholder_name' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">فیصدی سهمدار</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' min="0" max="100" value='<?php echo $shareholder_percent; ?>' name='shareholder_percent' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ شراکت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $shareholder_date; ?>' name='shareholder_date' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">یادداشت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $shareholder_note; ?>' name='shareholder_note'>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>

<?php if (isset($_POST['submit'])) {

    $shareholder_name = $row['shareholder_name'];
    $shareholder_percent = $row['shareholder_percent'];
    $shareholder_date = $row['shareholder_date'];
    $shareholder_note = $row['shareholder_note'];

    $query = "update shareholder set
    shareholder_name='" . $_POST['shareholder_name'] . "',
    shareholder_name='" . $_POST['shareholder_name'] . "',
    shareholder_percent='" . $_POST['shareholder_percent'] . "',
    shareholder_date='" . $_POST['shareholder_date'] . "',
    shareholder_note='" . $_POST['shareholder_note'] . "'
    where shareholder_id='$updateid'";
    $con->query($query);

    echo "<script>
        function redirect(){
            window.location='list.php';
        }
        setTimeout('redirect()',0);
    </script>";
} ?>