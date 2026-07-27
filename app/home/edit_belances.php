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
$query = "select * from belances where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$date = $row['date'];
$afg_amount = $row['afg_amount'];
$kal_amount = $row['kal_amount'];
$dol_amount = $row['dol_amount'];
$base_currency = $row['base_currency'];
$afg_exchange = $row['afg_exchange'];
$kal_exchange = $row['kal_exchange'];
$dol_exchange = $row['dol_exchange'];
$description = $row['description'];

$selected_1 = '';
$selected_2 = '';
$selected_3 = '';
if ($base_currency == 1) {
    $selected_1 = 'selected';
} else if ($base_currency == 2) {
    $selected_2 = 'selected';
} else if ($base_currency == 3) {
    $selected_3 = 'selected';
}

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش</div>
        </h5>
    </div>

    <form method="POST" class="row">           

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="afg_amount" required name='afg_amount' value="<?php echo $afg_amount; ?>" placeholder="">
                <label for="afg_amount">سرمایه افغانی</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="kal_amount" required name='kal_amount' value="<?php echo $kal_amount; ?>" placeholder="">
                <label for="kal_amount">سرمایه کلداری</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' required id="dol_amount" name='dol_amount' value="<?php echo $dol_amount; ?>" placeholder="">
                <label for="dol_amount">سرمایه دالری</label>
            </div>

            <hr class="m-0 border-0">

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' value="<?php echo $date; ?>" required id="date" name='date' placeholder="">
                <label for="date">تاریخ قید سرمایه</label>
            </div>
            
            <div class="form-floating col-lg my-1">
                <select name="base_currency" id="base_currency" class="form-select">
                    <option <?= $selected_1 ?> value="1">افغانی</option>
                    <option <?= $selected_2 ?> value="2">کلدار</option>
                    <option <?= $selected_3 ?> value="3">دالر</option>
                </select>
                <label for="base_currency">ارز پایه</label>
            </div>

            <div class="afg_box form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="afg_exchange" name='afg_exchange' value="<?php echo $afg_exchange; ?>" placeholder="" required>
                <label for="afg_exchange">یک <span class="currency_name">دالر</span> به افغانی</label>
            </div>

            <div class="kal_box form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="kal_exchange" name='kal_exchange' value="<?php echo $kal_exchange; ?>" placeholder="" required>
                <label for="kal_exchange">یک <span class="currency_name">دالر</span> به کلدار</label>
            </div>

            <div class="dol_box dnone form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="dol_exchange" name='dol_exchange' value="<?php echo $dol_exchange; ?>" placeholder="" required value="1">
                <label for="dol_exchange">یک <span class="currency_name">دالر</span> به دالر</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="description" required name='description' value="<?php echo $description; ?>" placeholder="">
                <label for="description">تفصیلات</label>
            </div>

            <div class="my-1 col-lg-1 col-md col-12"><input class="btn btn-success h-100" type='submit' name='submit' value='ذخیره'></div>
    </form>

</div>

<?php include('../home/footer.php'); ?>
<script>
    
    base_currency();
    $('#base_currency').change(function(){
        base_currency();
    });

    function base_currency(){
        if ($('#base_currency').val() == 1) {
            $('.afg_box').addClass('dnone');
            $('.kal_box').removeClass('dnone');
            $('.dol_box').removeClass('dnone');
            $('.currency_name').text('افغانی');
            $('#afg_exchange').val(1);
        } else if ($('#base_currency').val() == 2) {
            $('.afg_box').removeClass('dnone');
            $('.kal_box').addClass('dnone');
            $('.dol_box').removeClass('dnone');
            $('.currency_name').text('کلدار');
            $('#kal_exchange').val(1);
        } else if ($('#base_currency').val() == 3) {
            $('.afg_box').removeClass('dnone');
            $('.kal_box').removeClass('dnone');
            $('.dol_box').addClass('dnone');
            $('.currency_name').text('دالر');
            $('#dol_exchange').val(1);
        }
    }

</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {

    $date = $_POST['date'];
    $afg_amount = $_POST['afg_amount'];
    $kal_amount = $_POST['kal_amount'];
    $dol_amount = $_POST['dol_amount'];
    $base_currency = $_POST['base_currency'];
    $afg_exchange = $_POST['afg_exchange'];
    $kal_exchange = $_POST['kal_exchange'];
    $dol_exchange = $_POST['dol_exchange'];
    $description = $_POST['description'];

    $query = "update belances set
    date ='$date',
    afg_amount='$afg_amount',
    kal_amount='$kal_amount',
    dol_amount='$dol_amount',
    base_currency='$base_currency',
    afg_exchange='$afg_exchange',
    kal_exchange='$kal_exchange',
    dol_exchange='$dol_exchange',
    description='$description'
    where id = '$updateid'";
    $result = mysqli_query($con, $query);

    echo " 
    <script>
        function redirect(){
            window.location='belances_list.php';
        }
        setTimeout('redirect()',0);
    </script>
        ";
}
?>