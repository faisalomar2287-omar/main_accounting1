<?php

ob_start();
session_start();
$_SESSION['title'] = 'اجرای معاش';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$query = "select salary from employees where id='$id'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$salary = $row['salary'];
?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">اجرای معاش برای <?php echo $con->query('select name from employees where id=' . $id)->fetch_assoc()['name']; ?></div>
        </h5>
    </div>

    <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> مقدار معاش</label>
            </div>
            <div class="col-md-8 col-12">
                <input type="number" class="form-control" required id="amount" name="amount" step="any" value="<?php echo $salary; ?>">
                <input type="text" hidden="" id="org_sal" required class="form-control" value="<?php echo $salary; ?>" name="org_sal">
            </div>
        </div>

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> تعداد روز های غیر حاضری</label>
            </div>
            <div class="col-md-8 col-12">
                <input type="number" required class="form-control" name="absence" id="absence" value="0" />
            </div>
        </div>

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> تفصیل</label>
            </div>
            <div class="col-md-8 col-12">
                <input class="form-control" required type='text' value='معاش ماه:' name='description'>
            </div>
        </div>

        <div class="row my-1" hidden>
            <div class="col-md-4 col-12">
                <label class="brand_color"> کارمند</label>
            </div>
            <div class="col-md-8 col-12">
                <select name="employee" class="form-select">
                    <?php
                    $query1 = "select name , id from employees";
                    $result1 = mysqli_query($con, $query1);
                    while ($row = mysqli_fetch_assoc($result1)) {
                        if ($row['id'] == $id) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        $output = '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                        echo $output;
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row my-1">
            <div class="col-md-4 col-12">
                <label class="brand_color"> تاریخ اجرای معاش </label>
            </div>
            <div class="col-md-8 col-12">
                <input required class="form-control" type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='date'>
            </div>
        </div>

        <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>
    </form>
</div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {
        $('#absence').on('change', function(e) {
            $('#amount').val(Math.round(parseInt($('#org_sal').val()) - (parseInt($('#org_sal').val()) / 31 * parseInt($('#absence').val()))));
        });
    });
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $amount = $_POST['amount'];
    $absence = $_POST['absence'];
    $org_sal = $_POST['org_sal'];
    $description = $_POST['description'];
    $employee = $_POST['employee'];
    $date = $_POST['date'];

    $currency_id = $con->query("select fname from employees where id=" . $employee)->fetch_assoc()['fname'];

    $query = "insert into emp_salary values (NULL , '$amount' , '$date' ,
    '$description','$employee','$absence',$currency_id,'','',1,0)";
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