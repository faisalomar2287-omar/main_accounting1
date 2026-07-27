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
$query = "select * from lowmoney where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['description'];
$amount = $row['amount'];
$date = $row['date'];
$type = $row['type'];
$dakhl = $row['currency'];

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
                    <label class="brand_color"> تفصیل خساره</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مقدار پول</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتخاب دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select id="ctrl-cid" name="dakhl" class="form-select">
                        <option value=""> دخل را انتخاب کنید </option>
                        <?php
                        $query = "select * from employees where (status=1 or status=3)";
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
                    <label class="brand_color"> تاریخ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='date' value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نوع</label>
                </div>
                <div class="col-md-8 col-12">
                    <?php
                    $selected1 = "";
                    $selected2 = "";
                    if ($type == 'mali') {
                        $selected1 = 'selected';
                    } else {
                        $selected2 = 'selected';
                    }
                    ?>
                    <select class="form-select" name="type">
                        <option <?php echo $selected1; ?> value="mali">خسارات مالی</option>
                        <option <?php echo $selected2; ?> value="poli">خسارات پولی</option>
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
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $dakhl = $_POST['dakhl'];
    $type = $_POST['type'];

    $query = "update lowmoney set description='$description' ,amount='$amount' , date='$date',  currency='$dakhl', type='$type' where id='$updateid'";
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