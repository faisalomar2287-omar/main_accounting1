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
$query = "select * from mashinary where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['description'];
$amount = $row['amount'];
$date = $row['date'];
$price = $row['price'];
$currency = $row['currency'];
$main_currency = $row['main_currency'];
$name = $row['name'];
$destruction_rate = $row['destruction_rate'];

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
                    <label class="brand_color"> نام جنس </label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تفصیل </label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $description; ?>' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تعداد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $amount; ?>' name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">قیمت خرید</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' step="any" value='<?php echo $price; ?>' name='price'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">خزانه</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" id="ctrl-cid" name="currency" class="form-select">
                        <?php
                        $query = "select * from employees where status=1";
                        $result = mysqli_query($con, $query);
                        $isSelected = "0";
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $currency) {
                                $selected = "selected";
                                $isSelected = "no";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . ',' . $row['fname'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        }
                        ?>
                        <option <?php $isSelected == "0" ? print 'selected' : ''; ?> value="0">هیچ خزانه</option>
                    </select>
                </div>
            </div>

            <div class="row my-1 main_currency <?php $currency == 0 ? '' : print 'dnone'; ?>">
                <div class="col-md-4 col-12">
                    <label class="brand_color">ارز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required name="main_currency" class="form-select">
                        <?php
                        $query = "select * from currency";
                        $result = mysqli_query($con, $query);
                        $isSelected = "0";
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $main_currency) {
                                $selected = "selected";
                                $isSelected = "no";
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
                    <label class="brand_color"> تاریخ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='text' value='<?php echo $date; ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> فیصدی تخریب</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" required type='number' value='<?php echo $destruction_rate; ?>' name='destruction_rate' step="any">
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $('select[name=currency]').change(function() {
        if ($(this).val() == 0) {
            $('.main_currency').show();
        } else {
            var val = $(this).val();
            $('select[name=main_currency]').val(val.split(',')[1]);
            $('.main_currency').hide();
        }
    })
</script>

</body>

</html>


<?php
if (isset($_POST['submit'])) {
    $description = $_POST['description'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $price = $_POST['price'];
    $date = $_POST['date'];
    $currency = explode(',', $_POST['currency'])[0];
    $main_currency = $_POST['main_currency'];
    $destruction_rate = $_POST['destruction_rate'];


    $query = "update mashinary set name='$name', description='$description', amount='$amount', date='$date', currency='$currency',main_currency='$main_currency', destruction_rate='$destruction_rate', price = '$price' where id='$updateid'";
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