<?php

ob_start();
session_start();
$_SESSION['title'] = 'کارمند جدید';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن کارمند جدید</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نام کارمند</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' required name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتخاب ارز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" name="fname" class="form-select">
                        <option value=""> ارز را انتخاب نمایید</option>
                        <?php
                        $query = "select * from currency";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '" >' . $row['currency'] . '</option>';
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
                    <input class="form-control" type='text' required name='phone'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> آدرس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' required name='address'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شروع کار</label>
                </div>
                <div class="col-md-8 col-12">
                        <input required class="form-control" type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='start_date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> وظیفه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' required name='job'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> معاش</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' required name='salary'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> معاملات اولیه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' required name='initial_belance' step="any">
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
    $name = $_POST['name'];
    $fname = $_POST['fname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $start_date = $_POST['start_date'];
    $job = $_POST['job'];
    $salary = $_POST['salary'];
    $initial_belance = $_POST['initial_belance'];

    $query = "insert into employees  values(NULL ,'$name','$fname','$phone','$address','$start_date','$job','$salary',2,'$initial_belance')";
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