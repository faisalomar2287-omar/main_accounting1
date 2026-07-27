<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش مشتری';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from customers where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$phone = $row['phone'];
$location = $row['location'];
$description = $row['description'];
$initial_belance = $row['initial_belance'];
$limited = $row['initial_balance_talab'];
$dakhl = $row['visitor'];
$type = $row['type'];
$point = $row['point'];
$date = $row['date'];
$fesadi_pardakht = $row['fesadi_pardakht'];
$hide_customer = $row['hide_customer'];

$selected_cu = '';
$selected_co = '';
if ($location == 'cu') {
    $selected_cu = 'selected';
} else if ($location == 'co') {
    $selected_co = 'selected';
}

$hide_customer_0 = '';
$hide_customer_1 = '';
if ($hide_customer == 0) {
    $hide_customer_0 = 'selected';
} else if ($hide_customer == 1) {
    $hide_customer_1 = 'selected';
}

$none = '';
$star3 = '';
$star2 = '';
$star1 = '';
$minus1 = '';
$minus2 = '';
$minus3 = '';
if ($point == '') {
    $none = 'selected';
} else if ($point == '***') {
    $star3 = 'selected';
} else if ($point == '**') {
    $star2 = 'selected';
} else if ($point == '*') {
    $star1 = 'selected';
} else if ($point == '-') {
    $minus1 = 'selected';
} else if ($point == '- -') {
    $minus2 = 'selected';
} else if ($point == '- - -') {
    $minus3 = 'selected';
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش مشتری</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نام مشتری</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تلفن</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $phone; ?>' name='phone'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> موقعیت</label>
                </div>
                <!-- <div class="col-md-8 col-12">
                    <select class="form-control" name="location">
                        <option value="cu" <?php echo $selected_cu; ?>>مشتری</option>
                        <option value="co" <?php echo $selected_co; ?>>شرکت</option>
                    </select>
                </div> -->

                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $location; ?>' name="location">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">امتیاز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="point" style="font-size: 1.5em;">
                        <option value="" <?php echo $none; ?>></option>
                        <option value="***" <?php echo $star3; ?>>***</option>
                        <option value="**" <?php echo $star2; ?>>**</option>
                        <option value="*" <?php echo $star1; ?>>*</option>
                        <option value="-" <?php echo $minus1; ?>>-</option>
                        <option value="- -" <?php echo $minus2; ?>>- -</option>
                        <option value="- - -" <?php echo $minus3; ?>>- - -</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تفصیلات</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> بیلانس اولیه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' step="any" value='<?php echo $initial_belance; ?>' id="initial_belance" name='initial_belance'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="dakhl" placeholder=" یک دخل را انتخاب کنید " class="form-select ">
                        <option value=""> انتخاب دخل </option>
                        <?php
                        $currency = $con->query("select fname from employees where id=$dakhl")->fetch_assoc()['fname'];
                        $query = "select * from employees where (status=1 or status=3) and fname=$currency";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $dakhl) {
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
                    <label class="brand_color">محدویت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' step="any" value='<?php echo $limited; ?>' name='limited'>
                </div>
            </div>


            <div class="row my-1" <?php echo $c_fisadi_pardakht; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> فیصدی پرداخت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' step="any" value='<?php echo $fesadi_pardakht; ?>' name='fesadi_pardakht'>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_fisadi_pardakht; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شروع معامله</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='date' value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">اطلاعات مشتری</label>
                </div>
                <div class="col-md-8 col-12">
                    <select name="hide_customer" class="form-select">
                        <option <?php echo $hide_customer_0; ?> value="0">نمایش</option>
                        <option <?php echo $hide_customer_1; ?> value="1">پنهان</option>
                    </select>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

<script>
    $('#initial_belance').focus().select();
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $newname = $_POST['name'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $initial_belance = $_POST['initial_belance'];
    $limited = $_POST['limited'];
    $visitor = $_POST['dakhl'];
    $description = $_POST['description'];
    $fesadi_pardakht = $_POST['fesadi_pardakht'];
    $date = $_POST['date'];
    $point = $_POST['point'];
    $hide_customer = $_POST['hide_customer'];


    $query = "select fname from employees where id = '$visitor'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $currency = $row['fname'];


    $query = "update customers set name='$newname', description = '$description' ,phone='$phone',location='$location' ,visitor='$visitor', fesadi_pardakht = '$fesadi_pardakht', date = '$date', initial_belance='$initial_belance', initial_balance_talab = '$limited', type = '$currency', point = '$point', hide_customer = '$hide_customer' where id='$updateid'";
    $result = mysqli_query($con, $query);

    $new_id = $updateid + 1;

    echo "
        <script>
            function redirect(){
               // window.location='edit.php?id=$new_id';
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}
?>