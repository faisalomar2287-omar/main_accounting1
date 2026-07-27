<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش یادآوری';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from reminder where reminder_id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['reminder_id'];
$date = $row['date'];
$customer_id = $row['customer_id'];
$tafsel = $row['tafsel'];
$status = $row['status'];

$status1 = '';
$status0 = '';
$status == 1 ? $status1 = 'selected' : $status0 = 'selected';


?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش یادآور</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ یادآوری</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control ltr" type='text' required value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام مشتری</label>
                </div>
                <div class="col-md-8 col-12">
                    <select name="customer" class="form-select">
                        <?php
                        $query = "select * from customers";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $customer_id) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تفصیل</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $tafsel; ?>' name='tafsel'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">حالت</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="status">
                        <option <?php echo $status1; ?> value="1">فعال</option>
                        <option <?php echo $status0; ?> value="0">غیرفعال</option>
                    </select>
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
    $date = $_POST['date'];
    $customer = $_POST['customer'];
    $tafsel = $_POST['tafsel'];
    $status = $_POST['status'];

    $query = "update reminder set date='" . $date . "', customer_id = '$customer',
    tafsel='$tafsel', status='$status' where reminder_id='$updateid'";
    $result = mysqli_query($con, $query);

    $_GET['page'] == 'orders_receipt' ? $page = '../orders_receipt/' : $page = '';
    echo "
        <script>
            function redirect(){
                window.location='" . $page . "list.php?id=$customer';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}
?>