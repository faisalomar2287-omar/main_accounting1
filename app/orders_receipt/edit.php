<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش رسید';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from reciepts_vu where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['description'];
$amount = $row['amount'];
$date = $row['date'];
$type = $row['type'];
$dateshamsi = $row['shamsi_date'];
$customer = $row['customer_id'];
$dakhl = $row['dakhl'];
$dakhl_mahadil = $row['dakhl_mahadil'];
$amount_mahadil = $row['amount_mahadil'];

$query1 = "select * from employees where id='$dakhl'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$currency = $row1['fname'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش رسید</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تفصیل رسید</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <?php $selected0 = "";
            $selected2 = "";
            if ($type == 0) {
                $selected0 = "selected";
            }
            if ($type == 2) {
                $selected2 = "selected";
            } ?>
            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color" style="margin-top:7px;"> نوع رسید </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="type">
                        <option <?php echo $selected0; ?> value="0">آمد پول</option>
                        <option <?php echo $selected2; ?> value="2">رفت پول</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مقدار</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتخاب دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select id="ctrl-cid" name="dakhl" placeholder="  دخل را انتخاب کنید " class="form-select">
                        <?php
                        $query = "select * from employees where (status=1 or status=3) and fname='$currency'";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $dakhl) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        }
                        $dakhl == 0 ? $selected = "selected" : $selected = '';
                        echo '<option value="0" ' . $selected . '>رسید کمیشن</option>';
                        $dakhl == -1 ? $selected = "selected" : $selected = '';
                        echo '<option value="-1" ' . $selected . '>بی مدرک</option>';
                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شمسی</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $dateshamsi; ?>' name='dateshamsi'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام مشتری</label>
                </div>
                <div class="col-md-8 col-12 d-flex gap-2">
                    <div><input class="form-control" id="search_text" type='text' placeholder="جستجو "></div>
                    <div>
                        <select class="form-select cust" required id="ctrl-cid" name="customer" placeholder="یک مقدار را انتخاب کنید ">
                            <option value=""> یک مقدار را انتخاب کنید </option>
                            <?php
                            $query = "select * from customers";
                            $result = mysqli_query($con, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                if ($row['id'] == $customer) {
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
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> پول معادل</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='number' step="any" value='<?php echo $amount_mahadil; ?>' name='amount_mahadil'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتخاب‌ دخل ‌پول‌ معادل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="cur_for" class="form-select">
                        <option value="0"> دخل معادل </option>
                        <?php
                        $query = "select * from employees where (status=1 or status= 3) and fname !='$currency'";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $dakhl_mahadil) {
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
<script>
    $(document).ready(function() {

        var data = null;

        $("#search_text").keyup(function() {

            $s = $(this).val();

            $.ajax({
                url: 'server.php?link=' + $s,
                type: 'GET',
                data: data,
                success: function(data) {
                    $(".cust option").remove();
                    for (var i = 0; i < data.length; i++) {
                        $('.cust').append('<option  value=' + JSON.parse(data)[i].id + ' >' + JSON.parse(data)[i].name + '</option>');
                    }
                }
            })
        });


    });
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $dateshamsi = $_POST['dateshamsi'];
    $dakhl = $_POST['dakhl'];
    $customer = $_POST['customer'];
    $amount_mahadil = $_POST['amount_mahadil'];
    $cur_for = $_POST['cur_for'];
    $type = $_POST['type'];

    // if ($row['shamsi_date'] != $_POST['dateshamsi']) {
    //     $time = date('H:m:s');
    //     $query = " update receipts set time_daqiq='" . toMiladi($_POST['dateshamsi']) . ' ' . $time . "' where id = '$updateid'  ";
    //     $result = mysqli_query($con, $query);
    // }

    $query = "update receipts set description='$description' ,amount='$amount' , date='$dateshamsi', shamsi_date='$dateshamsi', dakhl='$dakhl', customer='$customer', type = '$type' where id='$updateid'";
    $result = mysqli_query($con, $query);

    $query = "delete from transactions where r_id = '$updateid' and type = 're'";
    $result = mysqli_query($con, $query);


    if ($amount_mahadil != '' && $dakhl_mahadil != 0) {

        if ($type == 0) {
            $query1 = "insert into transactions values(NULL,'$dakhl', '$amount','0','$cur_for','$amount_mahadil','$date','$updateid',0,'re','$dateshamsi')";
            $result = mysqli_query($con, $query1);
        } elseif ($type == 2) {
            $query1 = "insert into transactions values(NULL,'$cur_for', '$amount_mahadil','0','$dakhl','$amount','$date','$updateid',0,'re','$dateshamsi')";
            $result = mysqli_query($con, $query1);
        }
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