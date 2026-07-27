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
$query = "select * from expenditures where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$amount = $row['amount'];
$rate = $row['rate'];
$description = $row['description'];
$currency = $row['currency'];
$dakhl = $row['dakhl'];
$date_shamsi = $row['date_shamsi'];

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
                    <label class="brand_color"> نوع مصرف</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="name" placeholder=" یک مقدار را انتخاب کنید " class="form-select">
                        <option value=""> یک مقدار را انتخاب کنید </option>
                        <?php
                        $query = "select * from categories";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $name) {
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
                    <label class="brand_color"> مقدار</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" step="any" type='text' value='<?php echo $amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شمسی</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $date_shamsi; ?>' name='date_shamsi'>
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

            <div class="row my-1" hidden>
                <div class="col-md-4 col-12">
                    <label class="brand_color">نرخ دالر</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" step="any" type='number' value='<?php echo $rate; ?>' name='rate'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required id="ctrl-cid" name="dakhl" placeholder=" یک دخل را انتخاب کنید " class="form-select ">
                        <option value=""> انتخاب دخل </option>
                        <?php
                        $query = "select * from employees where status = 1 or status = 3";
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
    $amount = $_POST['amount'];
    $rate = $_POST['rate'];
    $date_shamsi = $_POST['date_shamsi'];
    $description = $_POST['description'];
    $dakhl = $_POST['dakhl'];

    $query1 = "select fname from employees where id = '$dakhl'";
    $result1 = mysqli_query($con, $query1);
    $row = mysqli_fetch_assoc($result1);
    $currency = $row['fname'];

    $query = "update expenditures set name='$newname',
    amount='$amount',
    rate='$rate',
    date='$date_shamsi',
    date_shamsi='$date_shamsi',
    description='$description',
    currency='$currency',
    dakhl = '$dakhl' where id='$updateid'";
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