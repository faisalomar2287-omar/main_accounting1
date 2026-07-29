<?php

session_start();
$_SESSION['title'] = 'ویرایش دخل';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from employees where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['job'];
$currency = $row['fname'];
$name = $row['name'];
$initial_belance = $row['initial_belance'];
$date = $row['start_date'];
$status = $row['status'];

$selected1 = "";
$selected3 = "";
if ($status == 1) {
    $selected1 = "selected";
} else if ($status == 3) {
    $selected3 = "selected";
}

$old_update = [
    'دخل' => $name,
    'حالت' => $status,
    'fname' => $currency,
    'تفصیل' => $description,
    'بیلانس اولیه' => $initial_belance,
    'تاریخ' => $date
];



if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $currency = $_POST['currency'];
    $description = $_POST['description'];
    $initial_belance = $_POST['initial_belance'];
    $date = $_POST['date'];
    $type = $_POST['type'];

    $query = "update employees set name='$name', status = '$type',  fname = '$currency', job='$description', initial_belance = '$initial_belance' , start_date = '$date' where id='$updateid'";
    $result = mysqli_query($con, $query);

    $new_update = [
        'دخل' => $name,
        'حالت' => $type,
        'fname' => $currency,
        'تفصیل' => $description,
        'بیلانس اولیه' => $initial_belance,
        'تاریخ' => $date
    ];

    insert_audit("دخل", $updateid, $new_update, $old_update, $_SESSION["u_id"], select_last_id() + 1, 0);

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

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش دخل</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color">اسم</label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $name; ?>' name='name'></div>
            </div>

            <div class="row my-1 d-none">
                <div class="col-md-4 col-12"><label class="brand_color"> ارز</label></div>
                <div class="col-md-8 col-12">
                    <select required="" id="ctrl-cid" name="currency" placeholder=" یک ارز را انتخاب کنید" class="form-select">
                        <option value=""> انتخاب ارز </option>
                        <?php
                        $query = "select * from currency";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $currency) {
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
                <div class="col-md-4 col-12"><label class="brand_color"> تفصیل </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $description; ?>' name='description'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color"> بیلانس اولیه </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='number' step="any" value='<?php echo $initial_belance; ?>' name='initial_belance'></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12"><label class="brand_color"> تاریخ ایجاد </label></div>
                <div class="col-md-8 col-12"><input class="form-control" required type='text' value='<?php echo $date; ?>' name='date'></div>
            </div>

            <div class="row my-1 d-none">
                <div class="col-md-4 col-12"><label class="brand_color"> نوع دخل </label></div>
                <div class="col-md-8 col-12">
                    <select required="" name="type" class="form-select">
                        <option <?php echo $selected1 ?> value="1"> دخل </option>
                        <option <?php echo $c_sahm_karmand; ?> <?php echo $selected3 ?> value="3"> ویزیتور </option>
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