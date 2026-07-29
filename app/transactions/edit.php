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


$query = "select * from transactions where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$from = $row['from'];
$amount_from = $row['amount_from'];
$rate = $row['rate'];
$for = $row['for'];
$amount_for = $row['amount_for'];
$date = $row['date'];


$old_budget_from = get_name("name", "employees", "id", $from);
$old_budget_for = get_name("name", "employees", "id", $for);

$old_update = [
    'از دخل' => $old_budget_from,
    'مقدار از' => $amount_from,
    'نرخ' => $rate,
    'به دخل' => $old_budget_for,
    'مقدار به' => $amount_for,
    'تاریخ' => $date
];


if (isset($_POST['submit'])) {
    $from = $_POST['from'];
    $amount_from = $_POST['amount_from'];
    $rate = $_POST['rate'];
    $for = $_POST['for'];
    $amount_for = $_POST['amount_for'];
    $date_shamsi = $_POST['date_shamsi'];

    $query = "update transactions set transactions.from ='$from', date_shamsi = '$date_shamsi', amount_from = '$amount_from', rate = '$rate', transactions.for='$for' , amount_for = '$amount_for', date = '$date_shamsi'  where id='$updateid'";
    $result = mysqli_query($con, $query);

    $budget_from = get_name("name", "employees", "id", $from);
    $budget_for = get_name("name", "employees", "id", $for);

    $new_update = [
        'از دخل' => $budget_from,
        'مقدار از' => $amount_from,
        'نرخ' => $rate,
        'به دخل' => $budget_for,
        'مقدار به' => $amount_for,
        'تاریخ' => $date
    ];

    insert_audit("انتقالات پولی", $updateid, $new_update, $old_update, $_SESSION["u_id"], select_last_id() + 1, 0);


    echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}


$query = "select * from transactions where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$from = $row['from'];
$amount_from = $row['amount_from'];
$rate = $row['rate'];
$for = $row['for'];
$amount_for = $row['amount_for'];
$date_shamsi = $row['date_shamsi'];

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش انتقال پول</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="text-danger"> انتقال از</label></div>
                <div class="col-sm-8 col-12" name="from">
                    <select required="" name="from" class="form-select text-danger">
                        <option> انتخاب دخل...</option>
                        <?php
                        $query = "select * from employees where (status=1 or status=3)";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $from) {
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
                <div class="col-sm-4 col-12"><label class="text-danger"> مقدار</label></div>
                <div class="col-sm-8 col-12" name="from"><input class="form-control text-danger" value="<?php echo $amount_from; ?>" type="number" step="any" name="amount_from"></div>
            </div>

            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="text-success"> انتقال به</label></div>
                <div class="col-sm-8 col-12">
                    <select required="" name="for" class="form-select text-success">
                        <option> انتخاب دخل...</option>
                        <?php
                        $query = "select * from employees where (status=1 or status=3)";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $for) {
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
                <div class="col-sm-4 col-12"><label class="text-success"> مقدار</label></div>
                <div class="col-sm-8 col-12"><input class="form-control text-success" value="<?php echo $amount_for; ?>" type="number" step="any" name="amount_for"></div>
            </div>


            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="brand_color"> تاریخ شمسی</label></div>
                <div class="col-sm-8 col-12" name="from"><input class="form-control" type="text" value="<?php echo $date_shamsi; ?>" name="date_shamsi"></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نرخ</label>
                </div>
                <div class="col-md-8 col-12 d-flex gap-1">
                    <div class="w-100"><input type="number" step="any" value="<?php echo number_format($amount_from / $amount_for, 2, '.', ''); ?>" class="form-control rate"></div>
                    <div class="w-100">
                        <select id="type" class="form-select">
                            <option value="div">تقسیم</option>
                            <option value="mul">ضرب</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="brand_color"> تفصیل تبادله</label></div>
                <div class="col-sm-8 col-12" name="from"><textarea name="rate" class="form-control"><?php echo $rate; ?></textarea></div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>

        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $('input[name=amount_from], .rate').keyup(function() {
        rating();
    })

    $('#type').change(function() {
        rating();
    })

    function rating() {
        if ($('#type').val() == 'div') {
            var result = $('input[name=amount_from]').val() / $('.rate').val() || 1;
            $('input[name=amount_for]').val(result.toFixed(2));
        } else {
            var result = $('input[name=amount_from]').val() * $('.rate').val() || 0;
            $('input[name=amount_for]').val(result);
        }
        $('textarea[name=rate]').val($('.rate').val());
    }
</script>

</body>

</html>