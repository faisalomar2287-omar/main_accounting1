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
$query = "select * from employees where id='$id'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$fname = $row['fname'];
$phone = $row['phone'];
$address = $row['address'];
$start_date = $row['start_date'];
$job = $row['job'];
$salary = $row['salary'];
$initial_belance = $row['initial_belance'];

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
                    <label class="brand_color"> نام کارمند</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> ارز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="fname" placeholder=" یک ارز را انتخاب کنید " class="form-select ">
                        <option value=""> انتخاب ارز </option>
                        <?php
                        $query = "select * from currency";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $fname) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['currency'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تلفن</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $phone; ?>' name='phone'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> آدرس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $address; ?>' name='address'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شروع</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $start_date; ?>' name='start_date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> وظیفه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $job; ?>' name='job'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> معاش</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $salary; ?>' name='salary'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> بیلانس اولیه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' required value='<?php echo $initial_belance; ?>' name='initial_belance'>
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
    $name = $_POST['name'];
    $fname = $_POST['fname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $start_date = $_POST['start_date'];
    $job = $_POST['job'];
    $salary = $_POST['salary'];
    $initial_belance = $_POST['initial_belance'];

    $query = "update employees set name='$name' ,fname='$fname' , phone='$phone',address='$address' ,start_date='$start_date' , job='$job',salary='$salary' , initial_belance = '$initial_belance' where id='$id'";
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