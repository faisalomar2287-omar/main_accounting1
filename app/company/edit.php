<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش کمپنی';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from companies where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$phone = $row['phone'];
$description = $row['description'];
$initial_belance = $row['initial_belance'];
$currency = $row['currency'];


$old_update = [
    'نام کمپنی' => $name,
    'تلفن' => $phone,
    'مشخصات' => $description,
    'معاملات اولیه' => $initial_belance
];


?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش کمپنی</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نام کمپنی</label>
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
                    <label class="brand_color"> مشخصات</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1 d-none">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> ارز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="currency" placeholder=" یک ارز را انتخاب کنید ..." class="form-select ">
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
                <div class="col-md-4 col-12">
                    <label class="brand_color"> معاملات اولیه</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' step="any" value='<?php echo $initial_belance; ?>' id='initial_belance' name='initial_belance'>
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
    $description = $_POST['description'];
    $initial_belance = $_POST['initial_belance'];
    $currency = $_POST['currency'];

    $query = "update companies set name='$newname' ,phone='$phone' , description='$description', currency = '$currency' , initial_belance='$initial_belance'where id='$updateid'";
    $result = mysqli_query($con, $query);

    $new_id = $updateid + 1;


    $new_update = [
        'نام کمپنی' => $newname,
        'تلفن' => $phone,
        'مشخصات' => $description,
        'معاملات اولیه' => $initial_belance
    ];

    insert_audit("کمپنی", $updateid, $new_update, $old_update, $_SESSION["u_id"], select_last_id() + 1, 0);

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