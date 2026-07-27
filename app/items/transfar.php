<?php

session_start();
$_SESSION['title'] = 'انتقال جنس';
include('../home/menu.php');


if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from items_vu where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$id = $row['id'];
$name = $row['name'];
$company = $row['company'];
$type = $row['type'];
$date = $row['date'];
$amount = $row['amount'];
$amount1 = $row['amount1'];
$stock = $row['stock'];
$price = $row['price'];
$buy_price = $row['buy_price'];
$limition = $row['limition'];
$currency = $row['currency'];
$height = $row['height'];
$width = $row['width'];
$per_cartan = $row['per_cartan'];
$per_palllet = $row['per_palllet'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">انتقال جنس</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام جنس</label>
                </div>
                <div class="col-md-8 col-12 my-1 filter_sm position-relative">
                    <select autofocus="on" class="selectpicker" required id="items" name="items" data-live-search="true">
                        <?php $select = $con->query("select * from `items`");
                        while ($read = $select->fetch_assoc()) {
                            $selected = $_GET['id'] == $read['id'] ? 'selected' : '';
                            echo '<option ' . $selected . ' value="' . $read['id'] . ',' . $read['name'] . '">' . $read['name'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>

            <div class="row my-1" hidden>
                <div class="col-md-4 col-12">
                    <label class="brand_color">کمپنی</label>
                </div>
                <div class="col-md-8 col-12">
                    <input readonly class="form-control" type='text' value='<?php echo $company; ?>' name='company'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> واحد جنس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input readonly class="form-control" type='text' value='<?php echo $type; ?>' name='type'>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_tarikh_inqiza; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ انقضاء جنس</label>
                </div>
                <div class="col-md-8 col-12">
                    <input readonly class="form-control" required type='date' value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد موجود</label>
                </div>
                <div class="col-md-8 col-12">
                    <input readonly class="form-control" type='number' value='<?php echo $amount; ?>' name='amount' step="any">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> انتفال از گدام</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="transfar_from" class="form-select">
                        <?php
                        $query = "select * from stock where id = '$stock'";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);

                        echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';

                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد کاشی</label>
                </div>
                <div class="col-md-4 col-12">
                    <input class="form-control" type='number' value='0' name='kashi_amount' id="kashi_amount" step="any" oninput="aaa_kashi()">
                </div>
            </div>

            <div class="row my-1" <?php echo $c_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد کارتن</label>
                </div>
                <div class="col-md-4 col-12">
                    <input class="form-control" type='number' value='0' name='kartan_amount' id="kartan_amount" step="any" oninput="aaa_kashi()">
                </div>
            </div>

            <div class="row my-1" <?php echo $c_metraj_items; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد پالیت</label>
                </div>
                <div class="col-md-4 col-12">
                    <input class="form-control" type='number' value='0' name='pallet_amount' id="pallet_amount" step="any" oninput="aaa_kashi()">
                    <input hidden="" type="number" id="height" value="<?php echo $height ?>">
                    <input hidden type="number" id="width" value="<?php echo $width ?>">
                    <input hidden type="number" id="per_cartan" value="<?php echo $per_cartan ?>">
                    <input hidden type="number" id="per_palllet" value="<?php echo $per_palllet ?>">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد انتقال یافته</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' value='' name='transfar_amount' id="transfar_amount" step="any" oninput="calc_kashi()">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> انتفال به گدام</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required id="ctrl-cid" name="transfar_for" class="form-select">
                        <option value=""> انتخاب گدام...</option>
                        <?php
                        $query = "select * from stock where id != '$stock'";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1" <?php echo $c_tarikh_shamsi; ?>>
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ انتقال</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='transfar_date_shamsi'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تفصیلات</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='' name='description' step="any">
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>
        </form>
    </div>
</div>

<?php include('../home/footer.php'); ?>
<script>
    function aaa_kashi() {

        var height = parseFloat($('#height').val());
        var width = parseFloat($('#width').val());
        var per_cartan = parseFloat($('#per_cartan').val());
        var per_palllet = parseFloat($('#per_palllet').val());
        var pallet_amount = parseFloat($('#pallet_amount').val());
        var kartan_amount = parseFloat($('#kartan_amount').val());
        var kashi_amount = parseFloat($('#kashi_amount').val());

        var p_m2 = ((height * width) * per_cartan) * per_palllet;
        var c_m2 = (height * width) * per_cartan;
        var k_m2 = height * width;

        var tot_amounta = (pallet_amount * p_m2) + (kartan_amount * c_m2) + (kashi_amount * k_m2);

        $('#transfar_amount').val(tot_amounta.toFixed(2));
    }

    function calc_kashi() {

        var amounta = parseFloat($('#transfar_amount').val());
        var height = parseFloat($('#height').val());
        var width = parseFloat($('#width').val());
        var per_cartan = parseFloat($('#per_cartan').val());
        var per_palllet = parseFloat($('#per_palllet').val());
        if (height != 0 && width != 0) {
            var kashi_amount = amounta / (height * width);
            var cartan_amount = kashi_amount / per_cartan;
            var palllet_amount = cartan_amount / per_palllet;
            var f_pallet_amount = Math.floor(palllet_amount);
            var d_kartan_amount = (palllet_amount - f_pallet_amount) * per_palllet;
            var f_kartan_amount = Math.floor(d_kartan_amount);
            var f_kashi_amount = parseFloat((d_kartan_amount - f_kartan_amount) * per_cartan);

            $('#pallet_amount').val(f_pallet_amount.toFixed(1));
            $('#kartan_amount').val(f_kartan_amount.toFixed(1));
            $('#kashi_amount').val(f_kashi_amount.toFixed(1));
        }
    }
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {

    $items_id = explode(',', $_POST['items'])[0];
    $items_name = explode(',', $_POST['items'])[1];

    $transfar_from = $_POST['transfar_from'];
    $transfar_amount = $_POST['transfar_amount'];
    $transfar_for = $_POST['transfar_for'];
    $transfar_date_shamsi = $_POST['transfar_date_shamsi'];
    $description = $_POST['description'];

    $con->begin_transaction();

    $query1 = "insert into transfar_items values(NULL,'$transfar_date_shamsi', '$description','$transfar_from','$transfar_amount','$transfar_for','$items_id','$items_name')";
    $result1 = mysqli_query($con, $query1);

    $query2 = "update items set amount = amount-'$transfar_amount' where id='$items_id'";
    $result2 = mysqli_query($con, $query2);

    $query = "select * from items where name='$items_name' and stock = '$transfar_for'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $query3 = "update items set amount = amount+'$transfar_amount' where name='$items_name' and stock = '$transfar_for'";
        $result3 = mysqli_query($con, $query3);
    } else {
        $query3 = "insert into items  values(NULL ,'$items_name','$company','$type','$date','$transfar_amount','$amount1','$price','$buy_price','$limition','$transfar_for','$currency',0,'$height','$width','$per_cartan','$per_palllet', '', '', '', '', '')";
        $result3 = mysqli_query($con, $query3);
    }

    if ($result3 && $result2 && $result1) {
        $con->commit();
    } else {
        $con->rollback();
    }

    echo "<script>
        function redirect(){
            window.location='list.php';
        }
        setTimeout('redirect()',0);
    </script>";
}
?>