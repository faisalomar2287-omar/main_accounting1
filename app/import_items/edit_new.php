<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list_new.php');
}

$process_new = $con->query('select * from process_new where process_new_id=' . $_GET['id'])->fetch_assoc();

if (isset($_POST['submit'])) {
    $con->query("update process_new set
    item_pokhta = '" . explode(',', $_POST['items'])[0] . "',
    amount = '" . $_POST['amount'] . "',
    masraf = '" . $_POST['masraf'] . "',
    date = '" . $_POST['date'] . "',
    detail = '" . $_POST['detail'] . "',
    total = '" . $_POST['total'] . "'
    where process_new_id=" . $_GET['id']);

    $amount_pokhta = $_POST['amount'] - $process_new['amount'];
    $con->query("update items set buy_price='" . $_POST['price_tamam'] . "', amount=amount+" . $amount_pokhta . " where id=" . explode(',', $_POST['items'])[0]);
    $select = $con->query('select * from process_formula where item_pokhta=' . explode(',', $_POST['items'])[0]);
    while ($row = $select->fetch_assoc()) {
        $amount_kham = $row['equality'] * $_POST['amount'] - $row['equality'] * $process_new['amount'];
        $con->query("update items set amount=amount-" . $amount_kham . " where id=" . $row['item_kham']);
    }

    header('location:list_new.php');
}
?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش پروسس اموال</div>
        </h5>
    </div>

    <form method="post" class="row">
        <div class="col-lg-3 col-sm-4 my-1 position-relative">
            <label for="items" class="position-absolute lablepicker">اموال</label>
            <select class="selectpicker" required name="items" id="items" data-live-search="true">
                <?php $select = $con->query("select * from `items` where stock=1");
                while ($read = $select->fetch_assoc()) {
                    $process_new['item_pokhta'] == $read['id'] ? $selected = 'selected' : $selected = '';
                    echo '<option ' . $selected . ' value="' . $read['id'] . ',' . $read['name'] . '">' . $read['name'] . '</option>';
                } ?>
            </select>
        </div>
        <div class="my-1 col-lg-1 col-sm-4 my-1 form-floating">
            <input type="number" value="<?php echo $process_new['amount']; ?>" min="0" step="any" class="form-control" name="amount" id="amount" required placeholder="">
            <label for="amount">مقدار</label>
        </div>
        <div class="my-1 col-lg-2 col-sm-4 my-1 form-floating">
            <input type="text" class="form-control ltr" name="date" id="date" value="<?php echo $process_new['date']; ?>" required placeholder="">
            <label for="date">تاریخ</label>
        </div>
        <div class="my-1 col-lg col-sm my-1 form-floating">
            <input type="text" value="<?php echo $process_new['detail']; ?>" class="form-control" name="detail" id="detail" placeholder="">
            <label for="detail">تفصیل</label>
        </div>
        <div class="my-1 col-lg-2 col-sm my-1 form-floating">
            <input type="number" value="<?php echo $process_new['masraf']; ?>" step="any" class="form-control" name="masraf" id="masraf" required placeholder="">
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