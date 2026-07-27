<?php

session_start();
$_SESSION['title'] = 'تجهیزآلات';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن لوازم جدید</div>
        </h5>
        <div class="d-flex gap-1 mb-2">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <form method="post" class="row no_print">

            <div class="col-lg col-md-3 col-12"><input class="form-control" type='text' placeholder="نام جنس" name='name'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" type='text' placeholder="تفصیلات" name='description'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control " required type='text' value="<?php echo toShamsi(date('Y-m-d')); ?>" name='date'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' step="any" placeholder="تعداد " name='amount'></div>
            <div class="col-lg col-md col-12"><input class="form-control" required type='number' step="any" placeholder="قیمت خرید " name='price'></div>
            <div class="col-lg col-md col-12">
                <select required name="currency" class="form-select">
                    <option value="0">هیچ خرانه</option>
                    <?php
                    $query = "select * from employees where status=1";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . ',' . $row['fname'] . '" >' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md col-12 main_currency">
                <select required name="main_currency" class="form-select">
                    <?php
                    $query = "select * from currency";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" >' . $row['currency'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md col-6"><input class="form-control" required type='number' step="any" placeholder="فیصدی تخریب " name='destruction_rate'></div>

            <div class="col-lg-1 col-md-2 col-6"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

        <?php if (isset($_POST['submit'])) {
            $description = $_POST['description'];
            $amount = $_POST['amount'];
            $date = $_POST['date'];
            $destruction_rate = $_POST['destruction_rate'];
            $price = $_POST['price'];
            $currency = explode(',', $_POST['currency'])[0];
            $main_currency = $_POST['main_currency'];
            $name = $_POST['name'];

            $query = "insert into mashinary  values(NULL ,'$name','$description','$date','$amount','$price','$destruction_rate','$currency','$main_currency')";
            $result = mysqli_query($con, $query);
        } ?>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">لیست تجهیزآلات</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>شماره</th>
                <th>نام جنس</th>
                <th>تفصیل</th>
                <th>تاریخ</th>
                <th> تعداد</th>
                <th> قیمت خرید</th>
                <th>خزانه-ارز</th>
                <th>فیصدی تخریب</th>
                <th> قیمت مجموعی</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php
            $query = "select *,
            (select name from employees where id = mashinary.currency) as dakhl,
            (select currency from `currency` where id = mashinary.main_currency) as main_currency_name
            from mashinary order by id desc  limit $row_number offset $show_row";

            $result = mysqli_query($con, $query);

            $sum_afg_amount = 0;
            $sum_kal_amount = 0;
            $sum_dol_amount = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $description = $row['description'];
                $amount = $row['amount'];
                $date = $row['date'];
                $dakhl = $row['dakhl'];
                $currency = $row['currency'];
                $main_currency = $row['main_currency'];
                $main_currency_name = $row['main_currency_name'];
                $price = $row['price'];
                $destruction_rate = $row['destruction_rate'];

                $total = ($amount * $price) - (($amount * $price) / 100 * $destruction_rate);

                if ($currency == 0) {
                    $dakhl = $main_currency_name;
                }

                if ($main_currency == 1) {
                    $sum_afg_amount += $total;
                } else if ($main_currency == 2) {
                    $sum_kal_amount += $total;
                } if ($main_currency == 3) {
                    $sum_dol_amount += $total;
                } 

            ?>

                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo number_format($amount, 2);; ?></td>
                    <td><?php echo number_format($price, 2);; ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <td><?php echo $destruction_rate; ?></td>
                    <td><?php echo number_format($total, 2); ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?>">ویرایش</a></td>
                    <?php } ?>
                </tr>

            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="order_table_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>ارزش مجموعی</th>
            </tr>
            <tr>
                <td><?php echo 'افغانی'; ?></td>
                <td><?php echo number_format($sum_afg_amount, 2); ?></td>
            </tr>
            <tr>
                <td><?php echo 'کلداری'; ?></td>
                <td><?php echo number_format($sum_kal_amount, 2); ?></td>
            </tr>
            <tr>
                <td><?php echo 'دالری'; ?></td>
                <td><?php echo number_format($sum_dol_amount, 2); ?></td>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {

        $('select[name=currency]').change(function() {
            if ($(this).val() == 0) {
                $('.main_currency').show();
            } else {
                var val = $(this).val();
                $('select[name=main_currency]').val(val.split(',')[1]);
                $('.main_currency').hide();
            }
        })

        var data = null;

        $("#search_text").keyup(function() {
            $ss = $(this).val();
            $.ajax({
                url: 'test2.php?link=' + $ss,
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#anything option").remove();
                    for (var i = 0; i < data.length; i++) {
                        $('#anything').append('<option  value=' + JSON.parse(data)[i].id + ' >' + JSON.parse(data)[i].name + '- دخل (' + JSON.parse(data)[i].visitor_name + ')</option>');
                    }
                }
            })
        });

        var data1 = null;

        $("#anything").change(function() {
            $ss = $(this).val();

            $.ajax({
                url: 'test3.php?link=' + $ss,
                type: 'GET',
                data: data1,
                success: function(data1) {
                    document.getElementById("last_loan").value = Math.round(parseInt(JSON.parse(data1)[0].initial_belance) + parseInt(JSON.parse(data1)[0].total) - parseInt(JSON.parse(data1)[0].raft));

                    $('#dakhl').append('<option selected value=' + JSON.parse(data1)[0].visitor + '>' + JSON.parse(data1)[0].visitor_name + '</option>');


                }
            })
        });


        $("#search_text").keyup(function() {
            $ss = $('#anything').val();

            $.ajax({
                url: 'test3.php?link=' + $ss,
                type: 'GET',
                data: data1,
                success: function(data1) {

                    document.getElementById("last_loan").value = Math.round(parseInt(JSON.parse(data1)[0].initial_belance) + parseInt(JSON.parse(data1)[0].total) - parseInt(JSON.parse(data1)[0].raft));

                }
            })
        });


    });
</script>

</body>

</html>