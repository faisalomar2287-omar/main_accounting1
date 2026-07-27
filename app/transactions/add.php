<?php

ob_start();
session_start();
$_SESSION['title'] = 'انتقال پول';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_POST['amount_from'])) {
    if (!empty($_POST['amount_from'])) {
        $from = $_POST['from'];
        $amount_from = $_POST['amount_from'];
        $rate = $_POST['rate'];
        $for = $_POST['for'];
        $amount_for = $_POST['amount_for'];
        $date = $_POST['date'];
        $query = "insert into transactions values(NULL,'$from','$amount_from','$rate','$for','$amount_for','$date',0,0,0,'$date')";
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
}

$id = '';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن انتقال جدید پول</div>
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
                            if ($row['id'] == $id) {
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
                <div class="col-sm-8 col-12" name="from"><input class="form-control text-danger" type="number" step="any" name="amount_from"></div>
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
                            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="text-success"> مقدار</label></div>
                <div class="col-sm-8 col-12"><input class="form-control text-success" type="number" step="any" name="amount_for"></div>
            </div>

            <div class="row my-1">
                <div class="col-sm-4 col-12"><label class="brand_color"> تاریخ شمسی</label></div>
                <div class="col-sm-8 col-12" name="from"><input class="form-control" type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" name="date"></div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نرخ</label>
                </div>
                <div class="col-md-8 col-12 d-flex gap-1">
                    <div class="w-100"><input type="number" step="any" value="1" class="form-control rate"></div>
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
                <div class="col-sm-8 col-12" name="from"><textarea name="rate" class="form-control"></textarea></div>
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