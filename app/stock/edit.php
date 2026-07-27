<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش گدام';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from stock where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$description = $row['description'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش گدام</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">موقعیت گدام </label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تفصیلات </label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control form-control-color w-100" value='<?php echo $description; ?>' type='color' name='description'>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $newname = $_POST['name'];
    $description = $_POST['description'];
    $query = "update stock set name='$newname' , description = '$description' where id='$updateid'";
    $result = mysqli_query($con, $query);

    echo "
            <script>
                function redirect(){
                    window.location='list.php';
                }
                setTimeout('redirect()',0);
            </script>
        ";
}
?>