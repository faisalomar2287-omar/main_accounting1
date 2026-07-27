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
$query = "select * from proccess  where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$pesh_id = $row['id'];
$pesh_item_id = $row['item_id'];
$pesh_description = $row['description'];
$pesh_amount = $row['amount'];
$pesh_date = $row['date'];
$pesh_type = $row['type'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش</div>
        </h5>
    </div>


    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تفصیل رسید</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $pesh_description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مقدار</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $pesh_amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $pesh_date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام جنس</label>
                </div>
                <div class="col-md-8 col-12 filter_sm position-relative">
                    <select class="selectpicker" required id="item_id" name="item_id" data-live-search="true">
                        <?php
                        $query = "select * from items";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $pesh_item_id) {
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
                    <label class="brand_color">نوع معامله </label>
                </div>
                <div class="col-md-8 col-12">
                    <?php
                    $selected1 = "";
                    $selected2 = "";

                    if ($pesh_type == 1) {
                        $selected1 = "selected";
                    }
                    if ($pesh_type == 2) {
                        $selected2 = "selected";
                    }

                    ?>

                    <select required id="type" name="type" class="form-select">
                        <option <?php echo $selected1; ?> value="1">وارد به پروسس</option>
                        <option <?php echo $selected2; ?> value="2">خارج از پروسس</option>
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

    if ($pesh_type == 1) {

        $query = "update items set amount = amount + '$pesh_amount' where id ='$pesh_item_id'";
        $result = mysqli_query($con, $query);
    }
    if ($pesh_type == 2) {

        $query = "update items set amount = amount - '$pesh_amount' where id ='$pesh_item_id'";
        $result = mysqli_query($con, $query);
    }


    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $item_id = $_POST['item_id'];
    $type = $_POST['type'];

    $query = "update proccess set description='$description' ,amount='$amount' , date='$date', item_id='$item_id', type='$type' where id='$updateid'";
    $result = mysqli_query($con, $query);


    if ($type == 1) {

        $query = "update items set amount = amount - '$amount' where id ='$item_id'";
        $result = mysqli_query($con, $query);
    }
    if ($type == 2) {

        $query = "update items set amount = amount + '$amount' where id ='$item_id'";
        $result = mysqli_query($con, $query);
    }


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