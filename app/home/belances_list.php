<?php

session_start();
$_SESSION['title'] = 'قید سرمایه';
include('../home/menu.php');

if (isset($_GET['af'])) {
    $afg = 'value="' . $_GET['af'] . '"';
    $kal = 'value="' . $_GET['kal'] . '"';
    $dol = 'value="' . $_GET['doll'] . '"';
} else {
    $afg = '';
    $kal = '';
    $dol = '';
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <form method="POST" class="row">

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="afg_amount" required name='afg_amount' <?php echo $afg; ?> placeholder="">
                <label for="afg_amount">سرمایه افغانی</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="kal_amount" required name='kal_amount' <?php echo $kal; ?> placeholder="">
                <label for="kal_amount">سرمایه کلداری</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' required id="dol_amount" name='dol_amount' <?php echo $dol; ?> placeholder="">
                <label for="dol_amount">سرمایه دالری</label>
            </div>

            <hr class="m-0 border-0">

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' value="<?php echo toShamsi(date('Y-m-d')); ?>" required id="date" name='date' placeholder="">
                <label for="date">تاریخ قید سرمایه</label>
            </div>

            <div class="form-floating col-lg my-1">
                <select name="base_currency" id="base_currency" class="form-select">
                    <option value="1">افغانی</option>
                    <option value="2">کلدار</option>
                    <option value="3" selected>دالر</option>
                </select>
                <label for="base_currency">ارز پایه</label>
            </div>

            <div class="afg_box form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="afg_exchange" name='afg_exchange' placeholder="" required>
                <label for="afg_exchange">یک <span class="currency_name">دالر</span> به افغانی</label>
            </div>

            <div class="kal_box form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="kal_exchange" name='kal_exchange' placeholder="" required>
                <label for="kal_exchange">یک <span class="currency_name">دالر</span> به کلدار</label>
            </div>

            <div class="dol_box dnone form-floating col-lg my-1">
                <input type="number" step="any" min="0" class="form-control ltr" id="dol_exchange" name='dol_exchange' placeholder="" required value="1">
                <label for="dol_exchange">یک <span class="currency_name">دالر</span> به دالر</label>
            </div>

            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' id="description" required name='description' placeholder="">
                <label for="description">تفصیلات</label>
            </div>

            <div class="my-1 col-lg-1 col-md col-12"><input class="btn btn-success h-100" type='submit' name='submit' value='ذخیره'></div>
        </form>
    <?php } ?>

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

        $query = "insert into belances  values(NULL,'$date',
        '$afg_amount','$kal_amount','$dol_amount',
        '$base_currency',
        '$afg_exchange','$kal_exchange','$dol_exchange',
        '$description')";
        $result = mysqli_query($con, $query);
    }
    ?>

    <div class="d-flex flex-wrap justify-content-between align-items-end mt-3 mb-2">
        <h5 class="d-flex align-items-start gap-2 my-1">
            <div><i class="fa-solid fa-lock"></i></div>
            <div class="Pinar brand_color">قید سرمایه</div>
        </h5>
        <div class="d-flex flex-wrap gap-2 my-1 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تاریخ قید سرمایه </th>
                <th>سرمایه افغانی</th>
                <th>سرمایه کلداری</th>
                <th>سرمایه دالری</th>
                <th>سرمایه به ارز پایه</th>
                <th>مفاد</th>
                <th>تفصیلات </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $shareholder = [];
            $select = $con->query("select * from shareholder order by shareholder_percent desc, shareholder_name asc");
            while ($read = $select->fetch_assoc()) {
                $shareholder[] = $read;
            }

            $query = "select * from belances order by id asc";
            $result = mysqli_query($con, $query);

            $last_total = 0;
            $now_total = 0;
            while ($row = mysqli_fetch_assoc($result)) {

                $id = $row['id'];
                $date = $row['date'];
                $afg_amount = $row['afg_amount'];
                $kal_amount = $row['kal_amount'];
                $dol_amount = $row['dol_amount'];
                $base_currency = $row['base_currency'];
                $afg_exchange = $row['afg_exchange'];
                $kal_exchange = $row['kal_exchange'];
                $dol_exchange = $row['dol_exchange'];
                $description = $row['description'];

                if ($base_currency == 1) {
                    $base_currency_name = 'افغانی';
                } else if ($base_currency == 2) {
                    $base_currency_name = 'کلدار';
                } else if ($base_currency == 3) {
                    $base_currency_name = 'دالر';
                }

                $afghani = '<b>' . 'مجموع = ' . my_number_format($afg_amount) . '</b><hr class="my-1">';
                foreach ($shareholder as $value) {
                    $afghani .= $value['shareholder_name'] . ' = ' . my_number_format(($afg_amount * $value['shareholder_percent']) / 100) . '<br>';
                }

                $kaldari = '<b>' . 'مجموع = ' . my_number_format($kal_amount) . '</b><hr class="my-1">';
                foreach ($shareholder as $value) {
                    $kaldari .= $value['shareholder_name'] . ' = ' . my_number_format(($kal_amount * $value['shareholder_percent']) / 100) . '<br>';
                }

                $dollari = '<b>' . 'مجموع = ' . my_number_format($dol_amount) . '</b><hr class="my-1">';
                foreach ($shareholder as $value) {
                    $dollari .= $value['shareholder_name'] . ' = ' . my_number_format(($dol_amount * $value['shareholder_percent']) / 100) . '<br>';
                }

                $total_amount = $afg_amount / $afg_exchange + $kal_amount / $kal_exchange + $dol_amount / $dol_exchange;
                $total = '<b>' . $base_currency_name . ' = ' . my_number_format($total_amount) . '</b><hr class="my-1">';
                foreach ($shareholder as $value) {
                    $total .= $value['shareholder_name'] . ' = ' . my_number_format(($total_amount * $value['shareholder_percent']) / 100) . '<br>';
                }

                $profit = $last_total == 0 ? 0 : $total_amount - $last_total;

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $afghani; ?></td>
                    <td><?php echo $kaldari; ?></td>
                    <td><?php echo $dollari; ?></td>
                    <td><?php echo $total; ?></td>
                    <td class="ltr"><?php echo my_number_format($profit); ?></td>
                    <td><?php echo $description; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit_belances.php?id=<?php echo $id ?>">ویرایش</a></td>
                    <?php } ?>
                </tr>
            <?php $last_total = $total_amount;
            } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $('#base_currency').change(function() {
        if ($(this).val() == 1) {
            $('.afg_box').addClass('dnone');
            $('.kal_box').removeClass('dnone');
            $('.dol_box').removeClass('dnone');
            $('.currency_name').text('افغانی');
            $('#afg_exchange').val(1);
            $('#kal_exchange').val('');
            $('#dol_exchange').val('');
        } else if ($(this).val() == 2) {
            $('.afg_box').removeClass('dnone');
            $('.kal_box').addClass('dnone');
            $('.dol_box').removeClass('dnone');
            $('.currency_name').text('کلدار');
            $('#afg_exchange').val('');
            $('#kal_exchange').val(1);
            $('#dol_exchange').val('');
        } else if ($(this).val() == 3) {
            $('.afg_box').removeClass('dnone');
            $('.kal_box').removeClass('dnone');
            $('.dol_box').addClass('dnone');
            $('.currency_name').text('دالر');
            $('#afg_exchange').val('');
            $('#kal_exchange').val('');
            $('#dol_exchange').val(1);
        }
    });
</script>

</body>

</html>