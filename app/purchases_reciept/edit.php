<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش جنس';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from purchase_reciepts_vu where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$description = $row['descripition'];
$amount = $row['amount'];
$date = $row['date_meladi'];
$date_shamsi = $row['date_shamsi'];
$currency = $row['currency'];
$cid = $row['companey_id'];
$amount_from = $row['amount_from'];
$dakhl2 = $row['cur_from'];
$type = $row['type'];
$cur_from = $row["cur_from"];


$query1 = "select * from purchase_reciepts where id='$updateid'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$dakhl = $row1['dakhl'];
$company = $row1['companey_id'];
// $cur_from = $row1['cur_for'];
$amount = $row1["amount"];
$pid = $row1["pid"];

$company_name = get_name('name', 'employees', 'id', $company);
if ($type == 'raft') {
    $type = 'رفت';
} else if ($type == 'amad') {
    $type = 'آمد';
}

if ($cur_from == null) {
    $cur_from = '';
}

$old_update = [
    'تفصیل' => $description,
    'مقدار' => $amount,
    'پرداخت از دخل' => $dakhl,
    'نوع رسید' => $type,
    'مربوط خرید گدام' => $pid,
    'کمپنی' => $company_name,
    'پول معادل' => $amount_from,
    'انتخاب دخل پول معادل' => $cur_from,
    'تاریخ' => $date_shamsi
];


if ($type == 'amad') {
    $read = $con->query("select amount_for,employees.id as employees_id from transactions join employees on employees.id=`for` where r_id=$id")->fetch_assoc();
    $amount_from = $read['amount_for'];
    $dakhl2 = $read['employees_id'];
}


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
                    <label class="brand_color"> پرداخت از دخل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select required="" required id="ctrl-cid" name="dakhl" class="form-select">
                        <option value=""> انتخاب دخل </option>
                        <?php
                        $query = "select * from employees where status in (1,3,4) and fname = '$currency'";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $dakhl) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        }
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
                    <input class="form-control" required type='text' value='<?php echo $date_shamsi; ?>' name='date_shamsi'>
                </div>
            </div>

            <?php
            $selected0 = "";
            $selected2 = "";
            if ($type == "raft") {
                $selected0 = "selected";
            }
            if ($type == "amad") {
                $selected2 = "selected";
            }
            ?>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> نوع رسید </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="type">
                        <option <?php echo $selected0; ?> value="raft">رفت پول</option>
                        <option <?php echo $selected2; ?> value="amad">آمد پول</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کمپنی</label>
                </div>
                <div class="col-md-8 col-12 d-flex gap-2">
                    <div><input class="form-control col-4" id="search_text" type='text' placeholder="جستجو "></div>
                    <div>
                        <select required="" name="company" class="form-select cust">
                            <option value=""> یک مقدار را انتخاب کنید </option>
                            <?php
                            $query = "select * from companies";
                            $result = mysqli_query($con, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                if ($row['id'] == $cid) {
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
                    <input class="form-control" type='number' step="any" value='<?php echo $amount_from; ?>' name='amount_for'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> انتخاب‌ دخل‌ پول‌ معادل</label>
                </div>
                <div class="col-md-8 col-12">
                    <select id="ctrl-cid" name="cur_for" class="form-select">
                        <option value="0"> دخل معادل </option>
                        <?php
                        $query = "select * from employees where (status=1 or status= 3) and fname !='$currency'";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $dakhl2) {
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
    $date_shamsi = $_POST['date_shamsi'];
    $company = $_POST['company'];
    $dakhl = $_POST['dakhl'];
    $type = $_POST['type'];
    $cur_from = $_POST['cur_for'];
    $amount_from = $_POST['amount_for'];

    $query = "update purchase_reciepts set descripition='$description' ,amount='$amount' , date_meladi='$date_shamsi',date_shamsi = '$date_shamsi', dakhl='$dakhl', companey_id='$company', type = '$type' where id='$updateid'";
    $result = mysqli_query($con, $query);

    $company_name = get_name('name', 'employees', 'id', $company);
    if ($type == 'raft') {
        $type = 'رفت';
    } else if ($type == 'amad') {
        $type = 'آمد';
    }

    if ($cur_from == 0) {
        $cur_from = '';
    }

    $new_update = [
        'تفصیل' => $description,
        'مقدار' => $amount,
        'پرداخت از دخل' => $dakhl,
        'نوع رسید' => $type,
        'مربوط خرید گدام' => $pid,
        'کمپنی' => $company_name,
        'پول معادل' => $amount_from,
        'انتخاب دخل پول معادل' => $cur_from,
        'تاریخ' => $date_shamsi
    ];

    insert_audit("رسیدات کمپنی", $updateid, $new_update, $old_update, $_SESSION["u_id"], select_last_id() + 1, 0);



    $query = "delete from transactions where r_id = '$updateid' and type = 'pr'";
    $result = mysqli_query($con, $query);

    if ($cur_from != 0 && !($amount_from == 0 || $amount_from == '')) {

        if ($type == 'amad') {
            $query1 = "insert into transactions values(NULL,'$dakhl', '$amount','0','$cur_from','$amount_from','$date','$updateid',0,'pr','$date_shamsi')";
            $result = mysqli_query($con, $query1);
        } else if ($type == 'raft') {
            $query1 = "insert into transactions values(NULL,'$cur_from', '$amount_from','0','$dakhl','$amount','$date','$updateid',0,'pr','$date_shamsi')";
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