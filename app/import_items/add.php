<?php

ob_start();
session_start();
$_SESSION['title'] = 'رسید جدید';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $pay_id = $_GET['id'];
    $cur_id = 0;
    $query = "select * from customers where id='$pay_id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $cur_id = $row['location'];
    if ($cur_id == 1) {
        $currency = 'افغانی';
    } elseif ($cur_id == 2) {
        $currency = 'کلدار';
    } elseif ($cur_id == 3) {
        $currency = 'دالر';
    }
}
?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن رسید جدید</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color" aria-activedescendant=""> نوع معامله</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="type">
                        <option value="0">آمد پول</option>
                        <option value="2">رفت پول</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color" aria-activedescendant=""> تفصیل</label>
                </div>
                <div class="col-md-8 col-12">
                    <input required class="form-control" placeholder="تفصیل را وارد نمایدد" type='text' name='description'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مقدار پول</label>
                </div>
                <div class="col-md-8 col-12">
                    <input required placeholder="مقدار پول را وارد نمایید" class="form-control" type='number' step="any" name='amount'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">مشتری</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="customer" placeholder=" یک مقدار را انتخاب کنید " class="form-select">
                        <option value=""> یک مقدار را انتخاب کنید </option>
                        <?php
                        $query = "select * from customers";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $pay_id) {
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
                    <label class="brand_color"> تاریخ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input required class="form-control" type='date' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='date'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> ارز</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="currency" placeholder=" یک ارز را انتخاب کنید " class="form-select">
                        <option value="<?php echo $cur_id; ?>"><?php echo $currency; ?></option>
                    </select>
                </div>
            </div>

            <div class="row my-1" id="tran3" style="display: none;">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تبادله به</label>
                </div>
                <div class="col-md-8 col-12">
                    <select name="transaction_currency" class="form-select">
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

            <div class="row my-1" id="tran1" style="display: none;">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مقدار پول</label>
                </div>
                <div class="col-md-8 col-12">
                    <input type="number" step="any" value="0" class="form-control" name="transaction_amount">
                </div>
            </div>

            <div class="row my-1" id="tran2" style="display: none;">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نرخ تبادله </label>
                </div>
                <div class="col-md-8 col-12">
                    <input type="number" step="any" value="0" class="form-control" name="transaction_rate">
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-between">
                <div><input class="btn btn-chocolate fit-content" type="button" id="transaction" value="تبادله"></div>
                <div><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
            </div>

        </form>
</div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {
        $("#transaction").click(function() {
            $('#tran1').slideToggle();
            $('#tran2').slideToggle();
            $('#tran3').slideToggle();
        });
    });
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $customer = $_POST['customer'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $currency = $_POST['currency'];
    $transaction_amount = $_POST['transaction_amount'];
    $transaction_rate = $_POST['transaction_rate'];
    $transaction_currency = $_POST['transaction_currency'];

    $query = "insert into receipts  values(NULL ,'$description','$date','$customer','$amount',0,'$type','$currency')";
    $result = mysqli_query($con, $query);

    if ($transaction_rate != 0 && $transaction_amount != 0) {
        $query = "insert into transactions  values(
            NULL ,
            '$currency',
            '$amount',
            'مربوط رسید به نرخ.$transaction_rate',
            '$transaction_currency',
            '$transaction_amount',
            '$date',
            0,
            0
            )";
        $result3 = mysqli_query($con, $query);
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