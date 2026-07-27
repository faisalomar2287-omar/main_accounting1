<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش کاربر';
include('../home/menu.php');

if ($_SESSION['role'] != 4 && $_GET['id'] != $_SESSION['u_id']) {
    header('location:list.php');
}

$user = $_GET['id'];
$query = "select * from user where u_id='$user'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$hashed_password = $row['u_pass'];
$user_id = $row['u_id'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش کاربر</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پسورد قبلی</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور قبلی را وارد نمایید..." name='l_pass' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور جدید را وارد نمایید..." name='pass1' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تایید پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور جدید را تایید نمایید..." name='pass2' required>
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
    $l_pass = $_POST['l_pass'];
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];;

    if ($l_pass == $hashed_password) {

        if ($pass1 != $pass2) {
            echo "<script> alert('پسورد تایید شما درست نیست!!!')</script>";
        } else {

            $pass = $pass2;

            $query = "update user set u_pass = '$pass' where u_id = '$user'";
            $result = mysqli_query($con, $query);
            header('location: ../../index.php');
        }
    } else {
        echo "<script> alert('پسورد قبلی را درست وارد نمایید!!!')</script>";
    }
}
?>