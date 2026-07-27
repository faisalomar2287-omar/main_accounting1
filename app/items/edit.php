<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش جنس';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if ($s_metraj_items != 1) {
    $s_metraj_items = "hidden";
} else {
    $s_metraj_items = "";
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from items where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$id = $row['id'];
$name = $row['name'];
$company = $row['company'];
$date = $row['date'];

$type = $row['type'];
$amount = $row['amount'];

$type2 = $row['type2'];
$amount2 = $row['amount2'];

$type3 = $row['type3'];
$amount3 = $row['amount3'];

$amount1 = $row['amount1'];
$price = $row['price'];
$buy_price = $row['buy_price'];
$limition = $row['limition'];
$stock = $row['stock'];
$currency = $row['currency'];
$height = $row['height'];
$width = $row['width'];
$per_cartan = $row['per_cartan'];
$per_palllet = $row['per_palllet'];


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $company = $_POST['company'];

    $date = $_POST['date'];

    $type = $_POST['type'];
    $amount = $_POST['amount'];

    $type2 = $_POST['type2'];
    $amount2 = $_POST['amount2'];

    $type3 = $_POST['type3'];
    $amount3 = $_POST['amount3'];

    $amount1 = $_POST['amount1'];
    $price = $_POST['price'];
    $buy_price = $_POST['buy_price'];
    $limition = $_POST['limition'];
    $stock = $_POST['stock'];
    $currency = $_POST['currency'];
    $height = $_POST['height'];
    $width = $_POST['width'];
    $per_cartan = $_POST['per_cartan'];
    $per_palllet = $_POST['per_palllet'];

    $query = "select * from items where name = '$name' and stock = '$stock' and id!='$updateid'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        echo "<script> alert('این جنس قبلا اضافه شده است'); </script>";
        echo "
            <script>
                function redirect(){
                window.location='list.php';
                }
                setTimeout('redirect()',0);
            </script>
            ";
    } else {

        if (isset($_FILES['img']['name'])) {
            move_uploaded_file($_FILES['img']['tmp_name'], '../../assets/file/' . $_FILES['img']['name']);
            $img = $_FILES['img']['name'];
            $con->query("update items set img='$img' where id='$updateid'");
        }

        $query = "update items set limition = '$limition', name='$name',
        currency = '$currency' , company='$company',type='$type',
        date='$date',amount='$amount',amount1='$amount1', price='$price',
        buy_price='$buy_price', stock = '$stock' , height = '$height',
        width = '$width', per_cartan = '$per_cartan', per_palllet = '$per_palllet',
        type2='$type2', amount2='$amount2', type3='$type3', amount3='$amount3'
        where id='$updateid'";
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
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش جنس</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" enctype="multipart/form-data" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نام جنس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تفصیل/بارکد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" id="company" type='text' placeholder="تفصیل/بارکد" name='company' value='<?php echo $company; ?>'>
                </div>
            </div>

            <div class="row my-1 <?php echo $s_tarikh_inqiza == 1 ? '' : 'd-none'; ?>">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ انقضاء</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='date' value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1" hidden>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد در واحد</label>
                </div>
                <div class="col-md-8 col-12">

                    <input class="form-control" type='number' value='<?php echo $amount1; ?>' name='amount1' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> قیمت تمام شد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $buy_price; ?>' name='buy_price' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> قیمت فروش</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $price; ?>' name='price' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> انتخاب ارز فروش</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="currency" placeholder=" یک ارز را انتخاب کنید ..." class="form-select">
                        <option value=""> انتخاب ارز فروش </option>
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
                    <label class="brand_color"> تعیین محدودیت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $limition; ?>' name='limition' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> انتخاب گدام</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="stock" placeholder=" یک ارز را انتخاب کنید ..." class="form-select">
                        <option value=""> انتخاب گدام </option>
                        <?php
                        $query = "select * from stock";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $stock) {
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

            <div class="row my-1" <?php echo $s_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">طول</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $height; ?>' name='height' step="any">
                </div>
            </div>

            <div class="row my-1" <?php echo $s_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">عرض</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $width; ?>' name='width' step="any">
                </div>
            </div>

            <div class="row my-1" <?php echo $s_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد تخته به کارتن</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $per_cartan; ?>' name='per_cartan' step="any">
                </div>
            </div>

            <div class="row my-1" <?php echo $s_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد کارتن به پالیت</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $per_palllet; ?>' name='per_palllet' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد 1</label>
                </div>
                <div class="col-md-8 col-12">
                    <input readonly class="form-control" type='number' value='<?php echo $amount; ?>' id="amount" name='amount' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">واحد جنس 1</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $type; ?>' name='type'>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_several_unit; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد 2</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $amount2; ?>' name='amount2' step="any">
                </div>
            </div>

            <div class="row my-1" <?php echo $c_several_unit; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">واحد جنس 2</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $type2; ?>' name='type2'>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_several_unit; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد 3</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='<?php echo $amount3; ?>' name='amount3' step="any">
                </div>
            </div>

            <div class="row my-1" <?php echo $c_several_unit; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color">واحد جنس 3</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $type3; ?>' name='type3'>
                </div>
            </div>

            <div <?php echo $c_item_img; ?> class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">عکس جنس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input type='file' name="img" class="form-control">
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

<script>
    $('#amount').focus().select();
</script>

</body>

</html>