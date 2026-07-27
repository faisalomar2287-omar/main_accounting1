<?php

session_start();
$_SESSION['title'] = 'تنظیم چک گدام';
include('../home/menu.php');

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}

if (isset($_POST['submit'])) {

    $total_element = $_POST['total_element'];
    $note_chek = $_POST['note_chek'];

    $query = " update orders set note_chek = '$note_chek'  where id = '$updateid'  ";
    $result = mysqli_query($con, $query);


    for ($i = 1; $i <= $total_element; $i++) {

        if (isset($_POST['barcode' . $i])) {

            $barcode = $_POST['barcode' . $i];
            $gudam_check = $_POST['gudam_check' . $i];

            $query = "update order_details set gudam_check = '$gudam_check' where id = '$barcode' and o_id = '$updateid'";
            $result = mysqli_query($con, $query);
        }
    }
}

$query = "select * from orders where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$date = $row['date'];
$date_shamsi = $row['date_shamsi'];
$customer = $row['customers_id'];
$description = $row['description'];
$bill_id = $row['bill_id'];
$note_chek = $row['note_chek'];


?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">تنظیم چک گدام</div>
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <div><a href="gudam.php?id=<?php echo $updateid; ?>" class="btn btn-warning">چاپ یک ورقه</a></div>
            <div><button class="several_print btn btn-info">چند ورقه</button></div>
        </div>
    </div>

    <form method="POST">

        <?php if (!($_SESSION['role'] == 1)) { ?>
            <div class="row mb-2">

                <div class="form-floating col-lg col-md col-12">
                    <select class="form-select" id="ctrl-cid" name="cid">
                        <?php
                        $query = "select * from  customer_bal_vu";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['id'] == $customer) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            echo '<option value="' . $row['id'] . '"' . $selected . '>' . $row['name'] . ' دخل -' . $row['visitor_name'] . '</option>';
                        }
                        ?>
                    </select>
                    <label for="ctrl-cid" class="form-label">یک مقدار را انتخاب کنید</label>
                </div>

                <div class="form-floating col-lg col-md col-12">
                    <input type="text" class="form-control" id="bdate" placeholder="" name="bdate" value="<?php echo $date_shamsi; ?>" readonly>
                    <label for="bdate">تاریخ</label>
                </div>

                <div class="form-floating col-lg col-md col-12">
                    <input type="text" class="form-control" id="description" placeholder="" name="description" value="<?php echo $description; ?>" readonly>
                    <label for="description">تفصیل</label>
                </div>

                <div class="form-floating col-lg col-md col-12">
                    <input type="text" class="form-control" id="bill_id" placeholder="" name="description" value="<?php echo $bill_id; ?>" readonly>
                    <label for="bill_id">بل نمبر</label>
                </div>

                <div class="form-floating col-lg col-md col-12">
                    <input type="text" class="form-control" id="note_chek" placeholder="" name="note_chek" required value="<?php echo $note_chek; ?>" readonly>
                    <label for="note_chek">نوت چک</label>
                </div>

                <div class="col-lg-1 col-md-1 col-12"><button type="submit" class="btn btn-success h-100" name="submit">ذخیره</button></div>
            </div>
        <?php } ?>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table class="table table-bordered" id="table_tr">
                <tr>
                    <th>انتخاب</th>
                    <th>گدام</th>
                    <th>نام جنس</th>
                    <th>تعداد</th>
                </tr>
                <?php

                $query = "select *,
                (select gudam_check from order_details where id =od.id)as gudam_check,
                (select pesh_amount from order_details where id =od.id)as pesh_amount,
                (select stock_name from items_vu where id =od.item_id)as stock_name
                from order_details_list_vu as od where o_id='$updateid'";
                $result = mysqli_query($con, $query);

                $c = 1;
                $item_id = [];
                while ($row = mysqli_fetch_assoc($result)) {

                    isset($item_id[$row['item_id']]) ? '' : $item_id[$row['item_id']] = 0;

                    $barcode = $row['id'];
                    $stock_name = $row['stock_name'];
                    $name = $row['name'];
                    $pesh_amount = $row['pesh_amount'];
                    $gudam_check = $row['gudam_check'];

                    $gudam_check1 = "";
                    $gudam_check0 = "";

                    if ($gudam_check == 1) {
                        $gudam_check1 = "selected";
                    } elseif ($gudam_check == 0) {
                        $gudam_check0 = "selected";
                    }

                ?>

                    <tr id="row<?php echo $c; ?>">
                        <td>
                            <select class="form-select" name="gudam_check<?php echo $c; ?>">
                                <option <?php echo $gudam_check1; ?> value="1"> درج در چک </option>
                                <option <?php echo $gudam_check0; ?> value="0"> خیر </option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control" readonly name="barcode<?php echo $c; ?>" value="<?php echo $barcode; ?>" hidden>
                            <input type="text" class="form-control" readonly value="<?php echo $stock_name; ?>">
                        </td>
                        <td>
                            <input class="form-control" type="text" value="<?php echo $name; ?>" readonly>
                        </td>
                        <td>
                            <input type="number" step="any" name="amount<?php echo $c; ?>" id="ctrl-amount<?php echo $c; ?>" oninput="aaa(<?php echo $c; ?>)" value="<?php echo $pesh_amount; ?>" class="form-control ctrl-amount" readonly>
                        </td>
                    </tr>
                <?php
                    $c++;
                } ?>
                <input id="total_element" value="<?php echo ($c - 1); ?>" name="total_element" hidden="" />
            </table>
        </div>

    </form>

    <input type="hidden" id="order_id" value="<?= $_GET['id']; ?>">
    <?php $id = '';
    foreach ($item_id as $index => $value) {
        $id .=  $index . ',';
    }
    $id = rtrim($id, ','); ?>
    <input type="hidden" id="item_id" value="<?= $id; ?>">

</div>

<?php include('../home/footer.php'); ?>

<script>
    $('.several_print').click(function() {
        var order_id = $('#order_id').val();
        var item_id = $('#item_id').val();
        window.open('gudam_several.php?order_id=' + order_id + '&item_id=' + item_id);
    });
</script>

</body>

</html>