<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$query = "select * from emp_payments where id='$id'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$emp_id = $row['emp_id'];
$amount = $row['amount'];
$date = $row['date'];
$description = $row['description'];
$currency = $row['currency'];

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
                    <label class="brand_color">کارمند</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required name="emp_id" placeholder="" class="form-select">
                        <?php $fname = 1;
                        $query = "select * from employees where status=2";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $emp_id) {
                                $selected = "selected";
                                $fname = $row['fname'];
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
                    <label class="brand_color">مقدار پرداخت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تفصیل</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type="text" value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type="text" value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="currency" placeholder="" class="form-select">
                        <option value="">انتخاب دخل</option>
                        <?php
                        $query = "select * from employees where status=1 and fname=$fname";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $currency) {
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
    $emp_id = $_POST['emp_id'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $currency = $_POST['currency'];

    $query = "update emp_payments set emp_id='$emp_id' ,amount='$amount' , date='$date',description='$description' ,currency='$currency' where id=" . $_GET['id'];
    $result = mysqli_query($con, $query);

    echo "
        <script>
            function redirect(){
                window.location='list_payment.php?id=$emp_id';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}
?>