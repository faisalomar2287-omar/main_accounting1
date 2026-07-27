<?php

ob_start();
session_start();
$_SESSION['title'] = 'پرداخت معاش';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

$staff = $con->query('select * from employees where id=' . $id)->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">پرداخت معاش برای <?php echo $staff['name']; ?></div>
        </h5>
    </div>

    <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> مقدار پرداخت</label>
            </div>
            <div class="col-md-8 col-12">
                <input type="number" required class="form-control" id="amount" name="amount" step="any">
            </div>
        </div>

        <div class="row my-1 d-none">
            <div class="col-md-4 col-12">
                <label class="brand_color">نرخ دالر</label>
            </div>
            <div class="col-md-8 col-12">
                <input type="number" required value="1" class="form-control" id="rate" name="rate" step="any">
            </div>
        </div>

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color">تفصیل</label>
            </div>
            <div class="col-md-8 col-12">
                <input class="form-control" required type='text' name='description'>
            </div>
        </div>

        <div class="row my-1" hidden>
            <div class="col-md-4 col-12">
                <label class="brand_color"> کارمند</label>
            </div>
            <div class="col-md-8 col-12">
                <select name="employee" class="form-select">
                    <?php
                    $query1 = "select name , id from employees";
                    $result1 = mysqli_query($con, $query1);
                    while ($row = mysqli_fetch_assoc($result1)) {
                        if ($row['id'] == $id) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        $output = '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        echo $output;
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> تاریخ پرداخت </label>
            </div>
            <div class="col-md-8 col-12">
                <input required class="form-control" type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='date'>
            </div>
        </div>

        <div class="row my-1 dakhl_box">
            <div class="col-md-4 col-12">
                <label class="brand_color"> دخل</label>
            </div>
            <div class="col-md-8 col-12">
                <select required id="ctrl-cid" name="dakhl" class="form-select">
                    <option> انتخاب دخل </option>
                    <?php
                    $query = "select * from employees where (status=1 or status=3) and fname=" . $staff['fname'];
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>
    </form>
</div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $amount = $_POST['amount'];
    $rate = $_POST['rate'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $employee = $_POST['employee'];
    $dakhl = $_POST['dakhl'];

    $query = "insert into emp_payments values (NULL , '$amount' , '$date' , 
    '$description','$employee','$dakhl','$rate')";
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