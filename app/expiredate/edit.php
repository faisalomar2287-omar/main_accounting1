<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

$query = "select * from expire_date";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$expire = $row['expire'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد ماه به تاریخ انقضا</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $expire; ?>' name='expire'>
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
    $expire = $_POST['expire'];

    $query = "update expire_date set expire='$expire'";
    $result = mysqli_query($con, $query);

    echo "  
        <script>
            function redirect(){
                window.location='../items/list.php';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}
?>