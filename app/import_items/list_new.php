<?php

session_start();
$_SESSION['title'] = 'پروسس فرمولی';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $con->query("insert into process_new values(null,'" . explode(',', $_POST['items'])[0] . "','" . $_POST['amount'] . "','" . $_POST['masraf'] . "','" . $_POST['date'] . "','" . $_POST['detail'] . "','" . $_POST['total'] . "')");
    $process_new_id = $con->query('select process_new_id from process_new order by process_new_id desc limit 1')->fetch_assoc()['process_new_id'];
    $con->query("update items set buy_price='" . $_POST['price_tamam'] . "', amount=amount+'" . $_POST['amount'] . "' where id=" . explode(',', $_POST['items'])[0]);
    $select = $con->query('select * from process_formula where item_pokhta=' . explode(',', $_POST['items'])[0]);
    while ($row = $select->fetch_assoc()) {
        $con->query("update items set amount=amount-" . $row['equality'] * $_POST['amount'] . " where id=" . $row['item_kham']);
        $con->query("insert into process_detail values(null,'" . $process_new_id . "','" . explode(',', $_POST['items'])[0] . "','" . $row['item_kham'] . "','" . $row['equality'] . "')");
    }
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
            <h5 class="d-flex gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">پروسس اموال</div>
            </h5>
        </div>

        <form method="post" class="row">
            <div class="col-lg-3 col-sm-4 my-1 position-relative">
                <label for="items" class="position-absolute lablepicker">اموال</label>
                <select class="selectpicker" required name="items" id="items" data-live-search="true">
                    <?php $select = $con->query("select * from `items` where stock=1");
                    while ($read = $select->fetch_assoc()) {
                        echo '<option value="' . $read['id'] . ',' . $read['name'] . '">' . $read['name'] . '</option>';
                    } ?>
                </select>
            </div>
            <div class="my-1 col-lg-1 col-sm-4 my-1 form-floating">
                <input type="number" min="0" step="any" class="form-control" name="amount" id="amount" required placeholder="">
                <label for="amount">مقدار</label>
            </div>
            <div class="my-1 col-lg-2 col-sm-4 my-1 form-floating">
                <input type="text" class="form-control ltr" name="date" id="date" value="<?php echo toShamsi(date('Y-m-d')); ?>" required placeholder="">
                <label for="date">تاریخ</label>
            </div>
            <div class="my-1 col-lg col-sm my-1 form-floating">
                <input type="text" class="form-control" name="detail" id="detail" placeholder="">
                <label for="detail">تفصیل</label>
            </div>
            <div class="my-1 col-lg-2 col-sm my-1 form-floating">
                <input type="number" step="any" class="form-control" name="masraf" id="masraf" required placeholder="">
                <label for="masraf">مصرف فی واحد</label>
            </div>
            <div class="my-1 col-lg-1 col-sm my-1 form-floating">
                <input type="number" min="0" step="any" class="form-control" name="total" id="total" readonly required placeholder="">
                <label for="total">مجموعه</label>
            </div>
            <div class="my-1 col-lg-1 col-sm my-1 form-floating">
                <input type="number" min="0" step="any" class="form-control" name="price_tamam" id="price_tamam" readonly required placeholder="">
                <label for="price_tamam">تمام شد</label>
            </div>
            <div class="my-1 col-lg-1 col-sm-2 col-12"><input type="submit" name="submit" value="ذخیره" class="btn btn-primary h-100"></div>
        </form>

        <div class="set_item_kham mb-4"></div>

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start my-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">لیست اموال پروسس شده</div>
        </h5>
        <div><a href="process_report.php" class="btn btn-sm btn-teal">گزارش پروسس</a></div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نام جنس</th>
                    <th>مقدار</th>
                    <th>تاریخ</th>
                    <th>تفصیلات</th>
                    <th>فی مصرف</th>
                    <th>مواد خام</th>
                    <th>مجموعه</th>
                    <th>تمام شد</th>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <th></th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php $counter = $show_row;
                $query = "select *,
                process_new.amount as process_new_amount,
                process_new.date as process_new_date
                from process_new join items on items.id=item_pokhta
                order by process_new_id desc limit $row_number offset $show_row";
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $counter++;
                    $_SESSION['role'] == 4 || $_SESSION['role'] == 3 ? $edit = '<td><a href="edit_new.php?id=' . $row['process_new_id'] . '" class="btn btn-sm border btn-light">ویرایش</a></td>' : $edit = '';
                    echo '<tr>
                        <td>' . $counter . '</td>
                        <td>' . $row['name'] . '</td>
                        <td>' . my_number_format($row['process_new_amount']) . '</td>
                        <td>' . $row['process_new_date'] . '</td>
                        <td>' . $row['detail'] . '</td>
                        <td>' . my_number_format($row['masraf']) . '</td>
                        <td>' . my_number_format($row['total'] - $row['masraf'] * $row['process_new_amount']) . '</td>
                        <td>' . my_number_format($row['total']) . '</td>
                        <td>' . my_number_format($row['total'] / $row['process_new_amount']) . '</td>
                        ' .  $edit . '                       
                    </tr>';
                } ?>
            </tbody>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>
<script>
    item_kham();
    $('#items').change(function() {
        item_kham();
    })

    function item_kham() {
        $('.set_item_kham').slideUp(100);
        $.ajax({
            url: 'server.php',
            type: 'POST',
            data: {
                items: $('#items').val()
            },
            success: function(response) {
                $('.set_item_kham').html(response);
                calculate();
                $('.set_item_kham').slideDown();
            }
        })
    }

    $(document).on('keyup change', '#amount,#masraf', function() {
        calculate();
    })

    function calculate() {

        var amount = $('#amount').val() || 1;
        var masraf = $('#masraf').val() || 0;
        var total = 0;

        $('.equality').each(function(index) {
            var qty = amount * $('.equality').eq(index).find('input').val();
            $('.equality').eq(index).find('span').text(qty);
            $('.total_kham').eq(index).text(qty * $('.buy_price').eq(index).text());
            total += qty * $('.buy_price').eq(index).text();
        })

        $('#total').val(Number(masraf) * Number(amount) + Number(total));
        $('.sum_total_kham').text(Number(total));
        var price_tamam = (Number(masraf) * Number(amount) + Number(total)) / Number(amount);
        $('#price_tamam').val(removeDotZero(price_tamam));
    }
</script>
</body>

</html>