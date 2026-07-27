<?php

ob_start();
session_start();
$_SESSION['title'] = 'پشتیبان گیری';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-download"></i></div>
            <div class="Pinar brand_color">پشتیبان گیری</div>
        </h5>
    </div>

    <div class="row">
        <div class="col-lg-6 col-sm-12 p-2">
            <a href="offline_backup.php" class="d-block rounded-3 p-3 shadow-sm bg-secondary text-white">
                <i class="fa-solid fa-ban"></i>
                <b>پشتیبان گیری - آفلاین</b>
            </a>
        </div>
        <div class="col-lg-6 col-sm-12 p-2">
            <a href="online_backup.php" class="d-block rounded-3 p-3 shadow-sm bg-primary text-white">
                <i class="fa-solid fa-wifi"></i>
                <b>پشتیبان گیری - آنلاین</b>
            </a>
        </div>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>