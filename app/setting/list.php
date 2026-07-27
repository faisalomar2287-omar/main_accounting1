<?php

ob_start();
session_start();
$_SESSION['title'] = 'مدیریت سیستم';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:../dashboard/dashboard.php');
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-center align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-gear"></i></div>
            <div class="Pinar brand_color">مدیریت سیستم</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th> کتگوری تنظیمات</th>
                <th></th>
            </tr>
            <tr>
                <td>1</td>
                <td>تنظیمات حساب کاربری</td>
                <td><a class="btn btn-sm btn-light border fit-content" href="user_list.php">تنظیمات مجدد</td>
            </tr>
            <tr>
                <td>2</td>
                <td>تنظیمات سیستم</td>
                <td><a class="btn btn-sm btn-light border fit-content" href="system_setting.php">تنظیمات مجدد</td>
            </tr>
            <tr class="d-none">
                <td>3</td>
                <td>تنظیمات اطلاعات شرکتی</td>
                <td><a class="btn btn-sm btn-light border fit-content" href="information.php">تنظیمات مجدد</td>
            </tr>            
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>