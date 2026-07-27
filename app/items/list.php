<?php

session_start();
$_SESSION['title'] = 'لیست اموال';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];

    $type = $_POST['type'];
    $amount = $_POST['amount'];

    $type2 = $_POST['type2'];
    $amount2 = $_POST['amount2'];

    $type3 = $_POST['type3'];
    $amount3 = $_POST['amount3'];

    $amount1 = $_POST['amount1'];
    $price = $_POST['price'];
    $buy_price = $_POST['buy_price'];
    $limition = $_POST['limition'];
    $companey = $_POST['companey'];
    $stock = $_POST['stock'];
    $currency = $_POST['currency'];
    $height = $_POST['height'];
    $width = $_POST['width'];
    $per_cartan = $_POST['per_cartan'];
    $per_pallet = $_POST['per_pallet'];

    $query = "select * from items where name = '$name' and stock = '$stock'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        echo "<script> alert('این جنس قبلا اضافه شده است'); </script>";
        echo "
            <script>
                function redirect(){
                window.location='list.php';
                }
                setTimeout('redirect()',0);
            </script>
            ";
    } else {

        if (isset($_FILES['img']['name'])) {
            move_uploaded_file($_FILES['img']['tmp_name'], '../../assets/file/' . $_FILES['img']['name']);
            $img = $_FILES['img']['name'];
        } else {
            $img = '';
        }

        $query = "insert into items  values(NULL ,'$name','$companey','$type','$date','$amount','$amount1','$price','$buy_price','$limition','$stock','$currency','$amount','$height','$width','$per_cartan','$per_pallet','$type2','$amount2','$type3','$amount3','$img')";
        $result = mysqli_query($con, $query);
        if ($result) {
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
}


// this query aer related for select stock in prints matter.
$query = "select expire  from expire_date where id = 1 ";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$expire = $row['expire'];
$stock_id = 0;
if (isset($_GET['id'])) {
    $stock_id = $_GET['id'];
    $query1 = "select count(id) as low_count from items_vu where items_vu.limition > items_vu.amount and stock = '$stock_id' ";
    $query2 = "select count(id) from items_vu where amount > 0 and stock = '$stock_id' and date <= DATE_ADD(CURRENT_DATE(),INTERVAL " . $expire . " MONTH) ";
} else {
    $query1 = "select count(id) as low_count from items_vu where items_vu.limition > items_vu.amount ";
    $query2 = "select count(id) from items_vu where amount > 0 and date <= DATE_ADD(CURRENT_DATE(),INTERVAL " . $expire . " MONTH) ";
}
$result = mysqli_query($con, $query1);
$row = mysqli_fetch_assoc($result);
$low_count = $row['low_count'];

$result = mysqli_query($con, $query2);
$row = mysqli_fetch_assoc($result);
$expire_count = $row['count(id)'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن جنس جدید</div>
        </h5>
        <div class="d-flex gap-1 mb-2">
            <div><a class="btn btn-sm btn-dark" href="all_items.php?id=<?php echo $stock_id; ?>&date_send=<?php echo toShamsi(date('Y-m-d')); ?>">همه اموال</a></div>
            <div><a class="btn btn-sm btn-secondary" href="low_items.php?id=<?php echo $stock_id; ?>">اموال کم مانده (<?php echo $low_count; ?>)</a></div>
            <div><a class="btn btn-sm btn-secondary" href="expire_items.php?id=<?php echo $stock_id; ?>" <?php echo $c_tarikh_inqiza; ?>>اموال نزدیک به انقضاء(<?php echo $expire_count; ?>)</a></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست اجناس',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#item_table', skipLastColumns: 5},
                        { selector: '#item_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <form method="post" class="row no_print" enctype="multipart/form-data">
            <div class="col-lg col-md-3 col-12"><input class="form-control" id="name" required type='text' placeholder="نام جنس" name='name'></div>

            <div class="col-lg col-md-3 col-12 input-group">
                <span class="generate_barcode input-group-text bg-white p-1" style="cursor:pointer;"><span class="shadow-sm bg-dark text-white border rounded-1 px-1">تولید</span></span>
                <input class="form-control" id="companey" type='text' placeholder="تفصیل/بارکد" name='companey'>
            </div>

            <div class="col-lg col-md-3 col-12" <?php echo $c_tarikh_inqiza;  ?>><input class="form-control" type='date' name='date'></div>
            <div class="col-lg col-md-3 col-12" hidden><input class="form-control" required type='number' placeholder="تعداد در واحد" value='1' name='amount1' step="any"></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' step="any" placeholder="قیمت تمام شد " name='buy_price'></div>
            <div class="col-lg col-md-3 col-12">
                <select required="" name="currency" class="form-select">
                    <option value=""> ارز تمام شد </option>
                    <?php
                    $query = "select * from currency";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" >' . $row['currency'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' step="any" placeholder="قیمت فروش " name='price'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' placeholder="تعیین محدودیت " name='limition'></div>
            <hr class="m-0 border-0">
            <div class="col-lg col-md-3 col-12" <?php echo $c_metraj_items; ?>><input class="form-control" type='number' placeholder="طول" name='height' step="any"></div>
            <div class="col-lg col-md-3 col-12" <?php echo $c_metraj_items; ?>><input class="form-control" type='number' placeholder="عرض" name='width' step="any"></div>
            <div class="col-lg col-md-3 col-12" <?php echo $c_metraj_items; ?>><input class="form-control" type='number' placeholder="تعداد تخته به کارتن" name='per_cartan' step="any"></div>
            <div class="col-lg col-md-3 col-12" <?php echo $c_metraj_items; ?>><input class="form-control" type='number' placeholder="تعداد کارتن به پالیت" name='per_pallet' step="any"></div>
            <hr class="m-0 border-0">
            <div class="col-lg col-md-3 col-12">
                <select required="" name="stock" class="form-select">
                    <option value=""> انتخاب گدام </option>
                    <?php
                    $query = "select * from stock";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $stock_id) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' placeholder="مقدار 1" name='amount' step="any"></div>
            <div class="col-lg col-md-3 col-12">
                <input class="form-control" list="unit1" autocomplete="off" id="name" required type='search' placeholder="واحد جنس 1" name='type'>
                <datalist id="unit1">
                    <?php $select = $con->query('select * from unit');
                    while ($row = $select->fetch_assoc()) {
                        echo '<option value="' . $row['unit_name'] . '">';
                    } ?>
                </datalist>
            </div>
            <div <?php echo $c_several_unit; ?> class="col-lg col-md-3 col-12"><input class="form-control" type='number' placeholder="مقدار 2" name='amount2' step="any"></div>
            <div <?php echo $c_several_unit; ?> class="col-lg col-md-3 col-12">
                <input class="form-control" list="unit2" autocomplete="off" id="name2" type='search' placeholder="واحد جنس 2" name='type2'>
                <datalist id="unit2">
                    <?php $select = $con->query('select * from unit');
                    while ($row = $select->fetch_assoc()) {
                        echo '<option value="' . $row['unit_name'] . '">';
                    } ?>
                </datalist>
            </div>
            <div <?php echo $c_several_unit; ?> class="col-lg col-md-3 col-12"><input class="form-control" type='number' placeholder="مقدار 3" name='amount3' step="any"></div>
            <div <?php echo $c_several_unit; ?> class="col-lg col-md-3 col-12">
                <input class="form-control" list="unit3" autocomplete="off" id="name3" type='search' placeholder="واحد جنس 3" name='type3'>
                <datalist id="unit3">
                    <?php $select = $con->query('select * from unit');
                    while ($row = $select->fetch_assoc()) {
                        echo '<option value="' . $row['unit_name'] . '">';
                    } ?>
                </datalist>
            </div>
            <div <?php echo $c_item_img; ?> class="col-lg-3 col-md-2 col-12"><input type="file" name="img" class="form-control"></div>
            <div class="col-lg-1 col-md-2 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">لیست اموال ها</div>
        </h5>
        <form method="post" class="d-flex gap-1 mb-2 no_print">
            <div><input type="search" placeholder="جستجو" class="form-control input-sm" name="txtsearch"></div>
            <div><input class="btn btn-sm btn-secondary" type="submit" name="searchsubmit" value="نمایش"></div>
        </form>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="item_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th <?php echo $c_item_img; ?>>عکس جنس</th>
                <th>نام جنس</th>
                <th class="no_print">تفصیل/بارکد</th>
                <th class="no_print" <?php echo $c_tarikh_inqiza; ?>> تاریخ انقضاء </th>
                <th>مقدار </th>
                <th>واحد جنس</th>
                <th class="no_print" <?php echo $c_price_tamam; ?>> قیمت تمام شد</th>
                <th class="no_print">قیمت فروش</th>
                <th class="no_print"> ارزش مجموعی</th>
                <th class="no_print"> ارز فروش</th>
                <th> گدام</th>
                <th <?php echo $c_metraj_items; ?>> طول</th>
                <th <?php echo $c_metraj_items; ?>> عرض</th>
                <th <?php echo $c_metraj_items; ?>> تخته</th>
                <th <?php echo $c_metraj_items; ?>> کارتن</th>
                <th <?php echo $c_metraj_items; ?>> پالیت</th>
                <?php if ($s_process_new == 1 && !($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn no_print"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn no_print"></th>
                <?php } ?>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn no_print"></th>
                <?php } ?>
                <th class="td-btn no_print"></th>
                <th class="td-btn no_print"></th>
                <th class="td-btn no_print"></th>
            </tr>
            <?php

            if (isset($_POST['searchsubmit'])) {
                $search = $_POST['txtsearch'];
                $firstquery = "select *,
                (select description from stock where stock.id=items_vu.stock) as color,
                (select img from items where items.id=items_vu.id) as img
                from items_vu where name like '%$search%' or company='$search'";
            } else if (isset($_GET['id'])) {
                $firstquery = "select *,
                (select description from stock where stock.id=items_vu.stock) as color,
                (select img from items where items.id=items_vu.id) as img
                from items_vu where stock= '$stock_id'";
            } else {
                $firstquery = "select *,
                (select description from stock where stock.id=items_vu.stock) as color,
                (select img from items where items.id=items_vu.id) as img
                from items_vu order by id desc limit $row_number offset $show_row";
            }

            $total_afg = 0;
            $total_kal = 0;
            $total_dol = 0;
            $result = mysqli_query($con, $firstquery);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $company = $row['company'];
                $type = $row['type'];
                $date = $row['date'];
                $amount = $row['amount'];
                $amount1 = $row['amount1'];
                $price = $row['price'];
                $buy_price = $row['buy_price'];
                $stock = $row['stock'];
                $stock_name = $row['stock_name'];
                $i_currency = $row['i_currency'];
                $height = $row['height'];
                $width = $row['width'];
                $per_cartan = $row['per_cartan'];
                $per_pallet = $row['per_palllet'];
                $color = $row['color'];

                $kashi_amount = "";
                $kartan_amount = "";
                $pallet_amount = "";
                $f_pallet_amount = "";
                $d_kartan_amount = "";
                $f_kartan_amount = "";
                $f_kashi_amount = "";

                if ($height != 0 && $width != 0) {

                    $kashi_amount = $amount / ($height * $width);
                    $kartan_amount = $kashi_amount / $per_cartan;
                    $pallet_amount = $kartan_amount / $per_pallet;


                    $f_pallet_amount = floor($pallet_amount);
                    $d_kartan_amount = ($pallet_amount - $f_pallet_amount) * $per_pallet;


                    $f_kartan_amount = floor($d_kartan_amount);
                    $f_kashi_amount = ROUND(($d_kartan_amount - $f_kartan_amount) * $per_cartan);
                }


                $text = "";
                if ($stock == '1') {
                    $text = 'style = "color: ' . $color . '"';
                } elseif ($stock == '2') {
                    $text = 'style = "color: ' . $color . '"';
                } elseif ($stock == '3') {
                    $text = 'style = "color: ' . $color . '"';
                } elseif ($stock == '4') {
                    $text = 'style = "color: ' . $color . '"';
                } elseif ($stock == '5') {
                    $text = 'style = "color: ' . $color . '"';
                }

                if ($i_currency == 'افغانی') {
                    $total_afg += $amount * $buy_price;
                } else if ($i_currency == 'کلدار') {
                    $total_kal += $amount * $buy_price;
                } else if ($i_currency == 'دالر') {
                    $total_dol += $amount * $buy_price;
                }

                $img = $row['img'] == '' ? '' : '<img style="width: 50px; height: 50px;" src="../../assets/file/' . $row['img'] . '">';

            ?>
                <tr <?php echo $text; ?>>
                    <td><?php echo $id; ?></td>
                    <td <?php echo $c_item_img; ?> style="width: 50px;"><?php echo $img; ?></td>
                    <td><?php echo $name; ?></td>
                    <td class="no_print"><?php echo $company; ?></td>
                    <td class="no_print" <?php echo $c_tarikh_inqiza; ?>><?php echo $date; ?></td>
                    <td class="ltr"><?php echo number_format($amount, 2); ?></td>
                    <td><?php echo $type; ?></td>
                    <td hidden=""><?php echo $amount1; ?></td>
                    <td class="no_print" <?php echo $c_price_tamam; ?>><?php echo number_format($buy_price, 2); ?></td>
                    <td class="no_print"><?php echo number_format($price, 2); ?></td>
                    <td class="no_print ltr"><?php echo number_format($amount * $buy_price, 2); ?></td>
                    <td class="no_print"><?php echo $i_currency; ?></td>
                    <td hidden=""><?php echo $stock; ?></td>
                    <td><?php echo $stock_name; ?></td>
                    <td <?php echo $c_metraj_items; ?>><?php echo $height; ?></td>
                    <td <?php echo $c_metraj_items; ?>><?php echo $width; ?></td>
                    <td <?php echo $c_metraj_items; ?>><?php echo $f_kashi_amount; ?></td>
                    <td <?php echo $c_metraj_items; ?>><?php echo $f_kartan_amount; ?></td>
                    <td <?php echo $c_metraj_items; ?>><?php echo $f_pallet_amount; ?></td>
                    <?php if ($s_process_new == 1 && !($_SESSION['role'] == 1)) { ?>
                        <td class="no_print">
                            <?php if ($stock == 1) { ?>
                                <a class="btn btn-sm btn-light border" href="formula.php?id=<?php echo $id; ?> ">فرمول مقدار</a>
                            <?php } ?>
                        </td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="no_print"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?>">ویرایش</a></td>
                    <?php } ?>
                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <td class="no_print"><a class="btn btn-sm btn-light border" href="transfar.php?id=<?php echo $id; ?>">انتقال جنس</a></td>
                    <?php } ?>
                    <td class="no_print"><a class="btn btn-sm btn-light border" href="transfar_list.php?id=<?php echo $id; ?>">لیست انتقالات</a></td>
                    <td class="no_print"><a class="btn btn-sm btn-light border" href="general.php?id=<?php echo $id; ?> "> راپور جنس</a></td>
                    <td class="no_print"><a class="btn btn-sm btn-light border" href="print_barcode.php?id=<?php echo $id; ?>">چاپ بارکد</a></td>
                </tr>

            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="item_table_total" class="table table-bordered">
            <tr>
                <th colspan="3">ارزش مجموعی</th>
            </tr>
            <tr class="brand_color">
                <th>افغانی</th>
                <th>کلدار</th>
                <th>دالر</th>
            </tr>
            <tr>
                <td><?php echo my_number_format($total_afg); ?></td>
                <td><?php echo my_number_format($total_kal); ?></td>
                <td><?php echo my_number_format($total_dol); ?></td>
            </tr>
        </table>
    </div>

</div>

<input type="hidden" id="last_item_id" value="<?php echo $con->query('select ifnull(max(id),0) as max_id from items')->fetch_assoc()['max_id'] + 1; ?>">

<?php include('../home/footer.php'); ?>
<script>
    $('.generate_barcode').click(function() {
        var id = $('#last_item_id').val();
        $(this).next().val('rayancode' + id);
    });
</script>

</body>

</html>