<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش خرید';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

$s_takhfif_frosh_hidden = "";
$s_tarikh_inqiza_hidden = "";

if ($s_takhfif_frosh != 1) {
    $s_takhfif_frosh_hidden = "hidden";
}
if ($s_tarikh_inqiza != 1) {
    $s_tarikh_inqiza_hidden = "hidden";
}

$cid = $_GET['id'];
$query = "select *,(select status from purchase where id =p.id) as status from purchase_list_vu as p where id ='$cid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$bill_id = $row['bill_id'];
$companey_id = $row['companey_id'];
$date_meladi = $row['date_meladi'];
$date_shamsi = $row['date_shamsi'];
$last_status = $row['status'];
$cur_id = $row['currency'];
if ($cur_id == 1) {
    $currency = 'افغانی';
} elseif ($cur_id == 2) {
    $currency = 'کلدار';
} elseif ($cur_id == 3) {
    $currency = 'دالر';
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش خرید</div>
        </h5>
        <div><button class="btn btn-sm btn-secondary no_print" data-bs-toggle="modal" data-bs-target="#expenditures">لیست مصارف</button></div>
    </div>

    <form method="POST" enctype="multipart/form-data">

        <div class="modal fade overflow-auto" id="expenditures" method="post">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content bg-light">
                    <div class="modal-body pt-4">
                        <div class="d-flex justify-content-between">
                            <div><button type="button" class="btn btn-success add_expenditure">افزودن مصرف</button></div>
                            <div><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button></div>
                        </div>
                        <hr>
                        <div class="expenditure_list">
                            <?php $counter = 0;
                            $sum_amount = 0;
                            $select = $con->query("select * from expenditures where pid=$cid");
                            while ($row = $select->fetch_assoc()) {
                                $counter++;

                                $categories = '';
                                $select_categories = $con->query("select * from categories");
                                while ($read = $select_categories->fetch_assoc()) {
                                    $selected = $row['name'] == $read['id'] ? 'selected' : '';
                                    $categories .= "<option " . $selected . " value=" . $read['id'] . ">" . $read['name'] . "</option>";
                                }

                                $dakhl = '';
                                $select_dakhl = $con->query("select * from employees where status=1 or status=3");
                                while ($read = $select_dakhl->fetch_assoc()) {
                                    $selected = $row['dakhl'] == $read['id'] ? 'selected' : '';
                                    $dakhl .= '<option  ' . $selected . ' value="' . $read['id'] . '">' . $read['name'] . '</option>';
                                }

                                $sum_amount += $row['amount'];

                                echo '<div class="row"> 
                                    <input type="hidden" name="expenditures_id' . $counter . '" value="' . $row['id'] . '">                                  
                                    <div class="form-floating col-lg my-1">
                                        <select id="categories' . $counter . '" name="categories' . $counter . '" class="form-select">
                                            ' . $categories . '
                                        </select>
                                        <label for="categories' . $counter . '">کتگوری ' . $counter . '</label>
                                    </div>
                                    <div class="form-floating col-lg my-1">
                                        <input class="form-control expenditure_amount" type="number" step="any" value="' . $row['amount'] . '" placeholder="" id="expenditure_amount' . $counter . '" name="expenditure_amount' . $counter . '">
                                        <label for="expenditure_amount' . $counter . '">مقدار ' . $counter . '</label>
                                    </div>
                                    <div class="form-floating col-lg my-1">
                                        <input class="form-control" type="text" value="' . $row['description'] . '" placeholder="" id="expenditure_description' . $counter . '" name="expenditure_description' . $counter . '">
                                        <label for="expenditure_description' . $counter . '">تفصیلات ' . $counter . '</label>
                                    </div>
                                    <div class="form-floating col-lg my-1">
                                        <select id="dakhl' . $counter . '" name="dakhl' . $counter . '" class="form-select">
                                            ' . $dakhl . '
                                        </select>
                                        <label for="dakhl' . $counter . '">دخل ' . $counter . '</label>
                                    </div>
                                    <div class="form-floating col-lg my-1">
                                        <input class="form-control" type="text" value="' . $row['date_shamsi'] . '" placeholder="" id="expenditure_date' . $counter . '" name="expenditure_date' . $counter . '">
                                        <label for="expenditure_date' . $counter . '">تاریخ ' . $counter . '</label>
                                    </div>
                                    <div class="col-lg-1 my-1"><input type="button" class="btn btn-danger h-100 delete_btn" value="حذف ' . $counter . '"></div>
                                </div>';
                            } ?>
                        </div>
                        <div class="total_expenditures bg-white fw-bold p-2 rounded-2 border d-flex justify-content-center gap-2">
                            <div>مجموع مصارف:</div>
                            <div><?= $sum_amount ?></div>
                        </div>
                        <input type="hidden" id="counter" name="counter" value="<?= $counter ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg col-md col-12"><input id="ctrl-bill_id" value="<?php echo $bill_id; ?>" type="text" placeholder="شماره بل را وارد کنید" name="bill_id" class="form-control"></div>
            <div class="col-lg col-md col-12">
                <select required="" id="ctrl-cid" name="cid" class="form-select">
                    <option value="">یک مقدار را انتخاب کنید</option>
                    <?php
                    $query = "select * from companies";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $companey_id) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md col-12"><input value="<?php echo $date_meladi; ?>" class="form-control " required="" type="text" name="date_meladi" /></div>
            <div class="col-lg col-md col-12">
                <select name="currency" id="currency" class="form-select">
                    <option value="<?php echo $cur_id; ?>"><?php echo $currency; ?></option>
                </select>
            </div>
            <div class="col-lg col-md col-12">
                <?php $selected0 = "";
                $selected1 = "";
                $selected2 = "";
                if ($last_status == 0) {
                    $selected0 = 'selected';
                } else if ($last_status == 1) {
                    $selected1 = 'selected';
                } else if ($last_status == 2) {
                    $selected2 = 'selected';
                } ?>
                <select name="status" id="status" class="form-select">
                    <option <?php echo $selected0; ?> value="0">خرید‌عادی</option>
                    <option <?php echo $selected1; ?> value="1">پیش‌ خرید</option>
                    <option <?php echo $selected2; ?> value="2">مستردی خرید</option>
                </select>
            </div>
            <div class="col-lg col-md col-12" <?php echo $c_file; ?>>
                <input type="file" id="file" name="file" class="d-none">
                <label for="file" class="btn btn-secondary">انتخاب فایل</label>
            </div>
        </div>

        <div class="row position-relative">
            <div class="form-floating col-lg-4 col-md-6 col-12">
                <input type="search" autofocus class="form-control" id="search_text" name="search_text" autocomplete="off" placeholder="">
                <label for="search_text brand_color">جستجو نام جنس</label>
            </div>
            <div class="display_box">
                <div id="display" class="border bg-white rounded-3 overflow-hidden shadow-sm"></div>
            </div>
        </div>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table class="table table-bordered" id="table_tr">
                <thead>
                    <tr>
                        <th <?php echo $c_checkbox; ?>></th>
                        <th></th>
                        <th>ID</th>
                        <th>نام جنس</th>
                        <th><label>تعداد عمده</th>
                        <th><label>واحد جنس</th>
                        <th><label>قیمت خرید</th>
                        <th <?php echo $s_takhfif_frosh_hidden; ?>>تخفیف %</th>
                        <th <?php echo $s_takhfif_frosh_hidden; ?>>قیمت نهایی</th>
                        <th><label>قیمت مجموعی</label></th>
                        <?php if ($s_tarikh_inqiza == 1) { ?>
                            <th><label>تاریخ انقضاء</th>
                        <?php } ?>
                        <th>تعین‌ قیمت‌ تمام‌ شد </th>
                        <th <?php echo $c_omda_parchon; ?>>ضایعات</th>
                        <th <?php echo $c_omda_parchon; ?>>تعداد موجودی </th>
                        <th <?php echo $c_omda_parchon; ?>>واحد موجود</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "select *,
                    (select pesh_amount from purchase_details where id = p.id) as pesh_amount,
                    (select typek from purchase_details where id = p.id) as typek,
                    (select checkbox from purchase_details where id = p.id) as checkbox,
                    (select type from items where id = p.item_id) as itype
                    from purchase_details_list_vu as p  where pid='$cid'";
                    $result = mysqli_query($con, $query);

                    $c = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $barcode = $row['item_id'];
                        $amount = $row['amount'];
                        $price = $row['price'];
                        $discount = $row['discount'];
                        $final_price = $row['final_price'];
                        $total_price = $amount * $final_price;
                        $expire_date = $row['expire_date'];
                        $price_tamam = $row['price_tamam'];
                        $name = $row['name'];
                        $pesh_amount = $row['pesh_amount'];
                        $typek = $row['typek'];
                        $itype = $row['itype'];

                    ?>
                        <tr id="row<?php echo $c; ?>">
                            <td <?php echo $c_checkbox; ?>>
                                <input <?php $row['checkbox'] == 1 ? print 'checked'  : ''; ?> type="checkbox" name="checkbox<?php echo $c; ?>" class="form-check-input" value="1">
                            </td>
                            <td>
                                <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(this)" id="remove_row<?php echo $c; ?>"><i class="fas fa-trash"></i></a>
                            </td>
                            <td>
                                <input type="text" class="form-control" readonly name="barcode<?php echo $c; ?>" value="<?php echo $barcode; ?>">
                            </td>
                            <td class="item_name_width">
                                <input class="form-control" type="text" value="<?php echo $name; ?>" readonly>
                            </td>
                            <td>
                                <input type="text" step="any" required name="amount<?php echo $c; ?>" id="ctrl-amount<?php echo $c; ?>" oninput="aaa(<?php echo $c; ?>)" value="<?php echo $amount; ?>" class="form-control ctrl-amount">
                            </td>
                            <td>
                                <input type="text" required name="typek<?php echo $c; ?>" id="ctrl-typek<?php echo $c; ?>" value="<?php echo $typek; ?>" class="form-control ctrl-typek">
                            </td>
                            <td>
                                <input type="number" required step="any" oninput="aaa(<?php echo $c; ?>)" name="price<?php echo $c; ?>" id="ctrl-price<?php echo $c; ?>" class="form-control ctrl-price" value="<?php echo $price; ?>">
                            </td>
                            <td <?php echo $s_takhfif_frosh_hidden; ?>>
                                <input type="number" required oninput="aaa(<?php echo $c; ?>)" name="discount<?php echo $c; ?>" id="ctrl-discount<?php echo $c; ?>" class="form-control ctrl-discount" value="<?php echo $discount; ?>">
                            </td>
                            <td <?php echo $s_takhfif_frosh_hidden; ?>>
                                <input type="text" readonly required name="final_price<?php echo $c; ?>" id="final_price<?php echo $c; ?>" value="<?php echo $final_price; ?>" class="form-control final_price">
                            </td>
                            <td>
                                <input oninput="bbb(<?php echo $c; ?>)" type="text" name="totalprice<?php echo $c; ?>" id="totprice<?php echo $c; ?>" value="<?php echo $total_price; ?>" class="form-control totprice">
                            </td>
                            <td <?php echo $c_tarikh_inqiza; ?>>
                                <input type="text" name="expire_date<?php echo $c; ?>" value="<?php echo $expire_date; ?>" class="form-control">
                            </td>
                            <td>
                                <input type="number" step="any" required name="price_tamam<?php echo $c; ?>" id="price_tamam<?php echo $c; ?>" class="form-control" value="<?php echo $price_tamam; ?>">
                            </td>
                            <td <?php echo $c_omda_parchon; ?>>
                                <input type="number" step="any" id="waste<?php echo $c; ?>" oninput="aaa(<?php echo $c; ?>)" class="form-control" value="<?php echo $amount - $pesh_amount; ?>">
                            </td>
                            <td <?php echo $c_omda_parchon; ?>>
                                <input type="text" step="any" required name="pesh_amount<?php echo $c; ?>" id="pesh_amount<?php echo $c; ?>" class="form-control" value="<?php echo $pesh_amount; ?>">
                            </td>
                            <td <?php echo $c_omda_parchon; ?>>
                                <input class="form-control" type="text" value="<?php echo $itype; ?>" readonly>
                            </td>
                        </tr>
                    <?php $c++;
                    } ?>
                </tbody>
            </table>
        </div>

        <div class="row">
            <?php
            $query = "select amount as c_amad from company_expans where purchase_id='$cid' and type = 'c_amad'";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $c_amad = $row ? $row['c_amad'] : 0;

            $query = "select amount as amount_raft from purchase_reciepts where pid='$cid' and type = 'raft'";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $amount_raft = $row ? $row['amount_raft'] : 0;

            $query = "select amount as my_masraf from expenditures where pid='$cid'";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $my_masraf = $row ? $row['my_masraf'] : 0;

            $query = "select sum(amount*final_price) as total from purchase_details where pid='$cid'";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $total = $row ? $row['total'] : 0;

            $query = "select dakhl from purchase_reciepts where pid='$cid'";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $dakhl = $row ? $row['dakhl'] : 0;
            ?>

            <div class="form-floating col-lg col-md-3 col-12 c_masraf">
                <input type="number" step="any" id="c_masraf" value="<?php echo $c_amad; ?>" class="form-control" name="c_masraf" placeholder="">
                <label for="c_masraf">مصارف متفرقه کمپنی</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12" hidden>
                <input type="number" oninput="calc_masraf()" step="any" id="my_masraf" value="<?php echo $my_masraf; ?>" class="form-control" name="my_masraf" placeholder="">
                <label for="my_masraf">مصارف متفرقه ما</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12" hidden>
                <input type="number" step="any" name="total_masraf" id="total_masraf" value="<?php echo $c_amad + $my_masraf; ?>" class="form-control" readonly placeholder="">
                <label for="total_masraf">مجموع مصارف</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" id="calc_total" value="<?php echo $total + $c_amad; ?>" readonly class="form-control back" placeholder="">
                <label for="calc_total">مجموع بل</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12 d-none">
                <input type="number" step="any" id="total_discount" name="total_discount" readonly class="form-control" placeholder="">
                <label for="total_discount">مجموع تخفیف</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" name="payment" oninput="calc_payment()" id="payment" value="<?php echo $amount_raft; ?>" class="form-control" placeholder="">
                <label for="payment">مقدار رسید</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" name="loan" id="loan" readonly value="<?php echo $total + $c_amad - $amount_raft; ?>" class="form-control back" placeholder="">
                <label for="loan">مقدار باقی</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <select name="dakhl" id="dakhl" class="form-select">
                    <option>دخل را انتخاب کنید</option>
                    <?php
                    $query = "select * from employees where (status = 1 or status = 3) and fname = '$cur_id'";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $dakhl) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
                <label for="dakhl" class="form-label">انتخاب دخل</label>
            </div>

            <input type="number" id="total_element" value="<?php echo $c; ?>" name="total_element" hidden="">

            <div class="col-lg-2 col-md-2 col-12 p-1">
                <div class="border rounded-1 bg-white h-100 d-flex align-items-center justify-content-evenly flex-wrap">
                    <span>اعمال قیمت تمام شد</span>
                    <input type="checkbox" name="edit_final_price" class="form-check-input">
                </div>
            </div>
            <div class="col-lg-1 col-md-2 col-12"><input type="submit" name="submit" value="ذخیره" class="btn btn-success h-100"></div>
            <div class="col-lg-1 col-md-3 col-12"><input type="button" value="برگشت" class="btn btn-secondary h-100" onclick="history.back();"></div>
        </div>

    </form>

</div>

<?php include('../home/footer.php'); ?>

<script>
    $('.add_expenditure').click(function() {
        var counter = $('#counter').val();
        counter++;
        $('.expenditure_list').append(`<div class="row">
            <div class="form-floating col-lg my-1">
                <select id="categories` + counter + `" name="categories` + counter + `" class="form-select">
                    <?php $query = "select * from categories";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value=" . $row['id'] . ">" . $row['name'] . "</option>";
                    } ?>
                </select>
                <label for="categories` + counter + `">کتگوری ` + counter + `</label>
            </div>
            <div class="form-floating col-lg my-1">
                <input class="form-control expenditure_amount" type='number' step="any" placeholder="" id="expenditure_amount` + counter + `" name='expenditure_amount` + counter + `'>
                <label for="expenditure_amount` + counter + `">مقدار ` + counter + `</label>
            </div>
            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' placeholder="" id="expenditure_description` + counter + `" name='expenditure_description` + counter + `'>
                <label for="expenditure_description` + counter + `">تفصیلات ` + counter + `</label>
            </div>
            <div class="form-floating col-lg my-1">
                <select id="dakhl` + counter + `" name="dakhl` + counter + `" class="form-select">
                    <?php $query = "select * from employees where status = 1 or status = 3";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                    } ?>
                </select>
                <label for="dakhl` + counter + `">دخل ` + counter + `</label>
            </div>
            <div class="form-floating col-lg my-1">
                <input class="form-control" type='text' value="<?= toShamsi(date('Y-m-d')) ?>" placeholder="" id="expenditure_date` + counter + `" name='expenditure_date` + counter + `'>
                <label for="expenditure_date` + counter + `">تاریخ ` + counter + `</label>
            </div>
            <div class="col-lg-1 my-1"><input type="button" class="btn btn-danger h-100 delete_btn" value="حذف ` + counter + `"></div>
        </div>`);
        $('#counter').val(counter);
    })

    $(document).on('click', '.delete_btn', function() {
        $(this).parent().parent().remove();
        total_expenditures();
    })

    $(document).on('input', '.expenditure_amount', function() {
        total_expenditures();
    })

    function total_expenditures() {
        var total = 0;
        $('.expenditure_amount').each(function() {
            total += Number($(this).val()) || 0;
        })
        $('.total_expenditures div:nth-child(2)').text(total);
    }

    $(document).on('change', '#file', function() {
        $(this).next().text('فایل انتخاب شد');
        $(this).next().removeClass('btn-secondary');
        $(this).next().addClass('btn-success');
    })

    $('#status').change(function() {
        if ($(this).val() == 2) {
            $('.c_masraf').hide();
            $('.c_masraf input').val(0);
        } else {
            $('.c_masraf').show();
        }
    })

    $(document).ready(function() {

        //$('#total_element').val(0);
        var data = null;
        // var txt=$('#search_text').val();

        $("#search_text").keyup(function() {
            $ss = $(this).val();
            $.ajax({
                url: 'test2.php?link=' + $ss,
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#display div").remove();
                    var cur_id = parseFloat($("#currency").val());
                    for (var i = 0; i < data.length; i++) {
                        $('#display').append('<div class="option py-2 px-3" data-id="' + JSON.parse(data)[i].id + '">' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - تعداد (' + JSON.parse(data)[i].amount + ')</div>');
                    }
                }
            })
        });

        var data1 = null;
        var c = parseInt($('#total_element').val());
        $(document).on('click', '.option', function() {
            $('#search_text').val('');
            $ss = $(this).data('id');
            $.ajax({
                url: 'test3.php?link=' + $ss,
                type: 'GET',
                data: data1,
                success: function(data1) {
                    console.log(JSON.parse(data1));
                    $("#table_tr tbody").prepend(
                        '<tr id="row' + c + '" class="new_rows"><td <?php echo $c_checkbox; ?>><input type="checkbox" name="checkbox` + c + `" class="form-check-input" value="1"></td><td><a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(this)" id="remove_row' + c + '"><i class="fas fa-trash"></i></a></td><td><input type="text" class="form-control" readonly name="barcode' + c + '" value="' + JSON.parse(data1)[0].id + '"></td><td class="item_name_width"><input class="form-control" type="text" value="' + JSON.parse(data1)[0].name + '" readonly ></td><td><input type="number" step="any" name="amount' + c + '" id="ctrl-amount' + c + '" oninput ="aaa(' + c + ')" value="1" required class="form-control ctrl-amount" tabindex="' + c + '"></td><td><input type="text"  name="typek' + c + '" id="ctrl-typek' + c + '" required class="form-control ctrl-typek" tabindex="' + c + '"></td><td><input type="number" step="any" oninput ="aaa(' + c + ')" name="price' + c + '" required id="ctrl-price' + c + '" class="form-control ctrl-price" tabindex="' + c + '"></td><td <?php echo $s_takhfif_frosh_hidden; ?> ><input type="number" step="any" oninput ="aaa(' + c + ')" name="discount' + c + '" required  id="ctrl-discount' + c + '" class="form-control ctrl-discount"   value="0"></td><td <?php echo $s_takhfif_frosh_hidden; ?>><input type="number" step="any" oninput ="" name="final_price' + c + '" required readonly  id="final_price' + c + '" class="form-control ctrl-final_price" value="0"></td><td><input type="text" step="any" required name="totalprice' + c + '" id="totprice' + c + '" class="form-control totprice" oninput ="bbb(' + c + ')"></td><?php if ($s_tarikh_inqiza == 1) { ?><td><input type="text" name="expire_date' + c + '" value="' + JSON.parse(data1)[0].date + '" class="form-control"></td><?php        } ?><td><input type="number" step="any" required name="price_tamam' + c + '" id="price_tamam' + c + '"  class="form-control" value=""></td><td <?php echo $c_omda_parchon; ?>><input type="number" step="any" id="waste' + c + '" oninput="aaa(' + c + ')" class="form-control"></td><td <?php echo $c_omda_parchon; ?>><input type="text"  required id="pesh_amount' + c + '" name="pesh_amount' + c + '" value="1" class="form-control"></td><td <?php echo $c_omda_parchon; ?>><input class="form-control"type="text" value="' + JSON.parse(data1)[0].type + '" readonly ></td></tr>')
                    $("#ctrl-amount" + c).focus().select();
                    c++;
                    calc_total();
                    calc_payment();
                    document.getElementById("total_element").value = c;
                    $("#display div").remove();
                }
            })
        });
    });

    $(document).on('keydown', '.ctrl-price', function(e) {
        if (e.key === "Tab" && !e.shiftKey) { // forward tab
            e.preventDefault(); // prevent default tab behavior
            $('#search_text').focus(); // jump to search_text
        }
    });

    $(document).ready(function() {
        let currentIndex = -1;

        // CSS for highlight
        if ($('style.highlight-style').length === 0) {
            $('<style class="highlight-style">')
                .prop('type', 'text/css')
                .html('.highlight { background-color: #b3d4fc !important; }')
                .appendTo('head');
        }

        function updateHighlight() {
            const options = $('#display .option');
            options.removeClass('highlight');
            if (currentIndex >= 0 && currentIndex < options.length) {
                options.eq(currentIndex).addClass('highlight');
            }
        }

        $(document).on('keydown', function(e) {
            const options = $('#display .option');
            if (options.length === 0) return;

            if (e.key === "ArrowDown") {
                e.preventDefault();
                currentIndex = (currentIndex + 1) % options.length;
                updateHighlight();
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                currentIndex = (currentIndex - 1 + options.length) % options.length;
                updateHighlight();
            } else if (e.key === "Enter") {
                e.preventDefault();
                if (currentIndex >= 0 && currentIndex < options.length) {
                    options.eq(currentIndex).click();
                }
            }
        });

        $(document).on('mouseenter', '#display .option', function() {
            const options = $('#display .option');
            currentIndex = options.index(this);
            updateHighlight();
        });

        // Optional: reset currentIndex when options change
        const observer = new MutationObserver(() => {
            const options = $('#display .option');
            if (options.length === 0) currentIndex = -1;
            updateHighlight();
        });
        observer.observe(document.getElementById('display'), {
            childList: true,
            subtree: true
        });
    });

    function calc_masraf() {
        var c_maraf = parseFloat($("#c_masraf").val());
        var my_masraf = parseFloat($("#my_masraf").val());
        var total_masraf = c_maraf + my_masraf;
        document.getElementById("total_masraf").value = total_masraf;
        var tot = 0;
        $(".totprice").each(function() {
            tot += parseFloat($(this).val());
        });
        var total = parseFloat(c_maraf + tot);
        document.getElementById("calc_total").value = total;
        var tot_amount = 0;
        $(".ctrl-amount").each(function() {
            tot_amount += parseFloat($(this).val());
        });
        var final_masraf = total_masraf / tot_amount;
        var total_element = parseFloat($("#total_element").val());
        for (i = 1; i < total_element; i++) {
            var final_price = parseFloat(document.getElementById("final_price" + i).value);
            var price_tamam = final_price + final_masraf;
            document.getElementById("price_tamam" + i).value = price_tamam;
        }
    }

    function calc_total() {
        var tot = 0;
        $(".totprice").each(function() {
            tot += parseFloat($(this).val());
        });
        var discount = $("#discount").val();
        $("#calc_total").val(tot);

    }

    function insert_discount() {
        var total_discount = $("#total_discount").val();
        $(".ctrl-discount").each(function() {
            $(".ctrl-discount").val(total_discount);
        });
    }

    function aaa(num) {
        var a = parseFloat(document.getElementById("ctrl-amount" + num).value);
        var b = parseFloat(document.getElementById("ctrl-price" + num).value);
        var d = parseFloat(document.getElementById("ctrl-discount" + num).value);

        document.getElementById("price_tamam" + num).value = b;

        var discount = (b * d) / 100;
        var final_price = b - discount;
        document.getElementById("final_price" + num).value = final_price;

        var c = a * final_price;
        document.getElementById("totprice" + num).value = c;
        var waste = document.getElementById("waste" + num).value || 0;
        document.getElementById("pesh_amount" + num).value = a - waste;
        calc_total();
        calc_payment();

    }

    function bbb(num) {
        var a = parseFloat(document.getElementById("ctrl-amount" + num).value);
        var b = parseFloat(document.getElementById("totprice" + num).value);
        var c = b / a;
        var p = document.getElementById("ctrl-price" + num).value = c;

        var d = parseFloat(document.getElementById("ctrl-discount" + num).value);
        var discount = (p * d) / 100;
        var final_price = p - discount;
        document.getElementById("final_price" + num).value = final_price;

        calc_total();
        calc_payment();


    }

    function calc_payment() {
        var a = parseInt(document.getElementById("calc_total").value);
        var b = parseInt(document.getElementById("payment").value);
        var c = a - b;
        document.getElementById("loan").value = c;
    }

    function remove(r) {
        var i = r.parentNode.parentNode.rowIndex;
        document.getElementById("table_tr").deleteRow(i);
        calc_total();
        calc_payment();
    }

    $('#search_text').focus(function() {
        $('input[type=submit]').prop('disabled', true);
    });

    $('#search_text').blur(function() {
        $('input[type=submit]').prop('disabled', false);
    });

    $('#search_text').blur(function() {
        setTimeout(function() {
            $('#search_text').val('');
            $('#display').html('');
        }, 500)
    })

    $('#search_kashi').blur(function() {
        setTimeout(function() {
            $('#search_kashi').val('');
            $('#display_kashi').html('');
        }, 500)
    })
</script>

</body>

</html>


<?php
if (isset($_POST['submit'])) {

    //  $con->begin_transaction();

    $bill_id = $_POST['bill_id'];
    $company = $_POST['cid'];
    $date_meladi = $_POST['date_meladi'];
    $date_shamsi = $_POST['date_meladi'];
    $total_discount = $_POST['total_discount'];
    $total_element = $_POST['total_element'];
    $c_masraf = $_POST['c_masraf'];
    $my_masraf = $_POST['my_masraf'];
    $payment = $_POST['payment'];
    $dakhl = $_POST['dakhl'];
    $currency = $_POST['currency'];
    $status = $_POST['status'];

    is_dir('../../assets/file') || mkdir('../../assets/file', 0755, true);
    move_uploaded_file($_FILES['file']['tmp_name'], '../../assets/file/' . $_FILES['file']['name']);
    $file = $_FILES['file']['name'];
    if ($file != '') {
        $con->query("update purchase set file='$file' where id=$cid");
    }

    $query1 = " update purchase set bill_id='$bill_id',companey_id='$company',date_meladi='$date_meladi', date_shamsi = '$date_shamsi', status = '$status', total_discount = '$c_masraf' where id = '$cid'";
    $result1 = mysqli_query($con, $query1);

    $query2 = " delete from purchase_reciepts where pid = '$cid'";
    $result2 = mysqli_query($con, $query2);

    $query3 = " delete from expenditures where pid = '$cid'";
    $result3 = mysqli_query($con, $query3);


    $querya = " delete from company_expans where purchase_id = '$cid'";
    $resulta = mysqli_query($con, $querya);

    if ($payment != 0 || $payment != '') {
        $query4 = "insert into purchase_reciepts values(NULL,'مربوط بل نمبر.$bill_id', '$payment','$date_meladi','$date_shamsi','$company','$cid','raft','$dakhl')";
        $result4 = mysqli_query($con, $query4);
    }

    if ($c_masraf != 0 || $c_masraf != '') {
        $query5 = "insert into company_expans  values( NULL,'مصرف متفرقه مربوط بل نمبر.$bill_id', '$c_masraf','$date_shamsi','$company','$cid','c_amad')";
        $result5 = mysqli_query($con, $query5);
    }

    // if ($my_masraf != 0) {
    //     $query6 = "insert into expenditures  values(NULL,1,'$my_masraf',1,'$date_meladi','$date_meladi','$currency',
    //         'مصرف متفرقه مربوط بل نمبر.$bill_id','$cid','$dakhl')";
    //     $result6 = mysqli_query($con, $query6);
    // }

    $item_id = "";
    $amount = "";
    $query7 = "select * from purchase_details where pid = '$cid'";
    $result7 = mysqli_query($con, $query7);

    foreach ($result7 as $row) {
        $item_id = $row['item_id'];
        $amount = $row['amount'];
        $pesh_amount = $row['pesh_amount'];
        $buy_price = $row['price_tamam'];
        $last_items_price_tamam = $row['last_items_price_tamam'];

        $edit_price = isset($_POST['edit_final_price']) ? ",buy_price='$buy_price'" : '';

        if ($last_status == 1 || $last_status == 0) {
            $query8 = " update items set amount=amount-'$pesh_amount' $edit_price where id = '$item_id'";
        } else if ($last_status == 2) {
            $query8 = " update items set amount=amount+'$pesh_amount' $edit_price where id = '$item_id'";
        }

        $result8[] = mysqli_query($con, $query8);
    }

    $query9 = " delete from purchase_details where pid = '$cid'";
    $result9[] = mysqli_query($con, $query9);

    for ($i = 1; $i <= $total_element; $i++) {
        if (isset($_POST['barcode' . $i])) {
            $barcode = $_POST['barcode' . $i];
            $amount = $_POST['amount' . $i];
            $typek = $_POST['typek' . $i];
            $price = $_POST['price' . $i];
            $discount = $_POST['discount' . $i];
            $final_price = $_POST['final_price' . $i];
            $expire_date = $_POST['expire_date' . $i];
            $price_tamam = $_POST['price_tamam' . $i];
            $pesh_amount = $_POST['pesh_amount' . $i];

            $query10 = "select * from items where id='$barcode'";
            $result10 = mysqli_query($con, $query10);
            $row = mysqli_fetch_assoc($result10);

            $last_amount = $row['amount'];
            $last_buy_price = $row['buy_price'];
            $new_amount = $amount;
            $new_buy_price = $price_tamam;

            $last_tot = $last_amount * $last_buy_price;
            $new_tot = $new_amount * $new_buy_price;
            $tot_money = $last_tot + $new_tot;
            $tot_amount = $last_amount + $new_amount;
            $final_rate = $tot_amount == 0 ? $last_buy_price : $tot_money / $tot_amount;

            $edit_price = isset($_POST['edit_final_price']) ? ",buy_price='$price_tamam'" : '';

            if ($status == 1 || $status == 0) {
                $query11 = " update items set amount=amount+'$pesh_amount' $edit_price where id = '$barcode'";
            } else if ($status == 2) {
                $query11 = " update items set amount=amount-'$pesh_amount' $edit_price where id = '$barcode'";
            }

            $result11[] = mysqli_query($con, $query11);

            isset($_POST['checkbox' . $i]) ? $checkbox = 1 : $checkbox = 0;
            $query12 = "insert into purchase_details values(NULL,'$barcode','$amount', '$price', '$discount','$cid','$final_price','$expire_date','$price_tamam','$last_buy_price','$pesh_amount','$status','$typek','$checkbox')";
            $result12[] = mysqli_query($con, $query12);
        }
    }

    $counter = $_POST['counter'];
    for ($i = 1; $i <= $counter; $i++) {
        if (isset($_POST["categories$i"])) {
            $currency = $con->query("select fname from employees where id = '" . $_POST["dakhl$i"] . "'")->fetch_assoc()['fname'];
            $con->query("insert into expenditures values (NULL,
                '" . $_POST["categories$i"] . "',
                '" . $_POST["expenditure_amount$i"] . "',
                1,
                '" . $_POST["expenditure_date$i"] . "',
                '" . $_POST["expenditure_date$i"] . "',
                $currency,
                '" . $_POST["expenditure_description$i"] . "',
                $cid,
                '" . $_POST["dakhl$i"] . "')");
        }
    }


    if (!empty($result1) and !empty($result8) and !empty($result9) and !empty($result11) and !empty($result12)) {

        $con->commit();
        echo "
                    <script>
                        function redirect(){
                            window.location='list.php';
                        }
                        setTimeout('redirect()',0);
                    </script>
                ";
    } else {
        $con->rollback();
        echo "<script> alert('خطا در اضافه کردن خرید');</script>";
        return;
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