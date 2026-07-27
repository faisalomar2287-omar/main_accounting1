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
$query = "select * from orders where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$date_shamsi = $row['date_shamsi'];
$customer = $row['customers_id'];
$description = $row['description'];
$rate = $row['rate'];
$bill_id = $row['bill_id'];
$last_status = $row['status'];
$visitor = $row['visitor'];
$total_general_discount = $row['total_general_discount'];
$timedaqiq = $row['taim_daqiq'];
$extra_price = $row['extra_price'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش</div>
        </h5>
    </div>

    <form method="POST" enctype="multipart/form-data">

        <div class="row">
            <div class="col-lg col-md col-12"><input class="form-control" id="search_text2" type='text' placeholder="جستجو "></div>
            <div class="col-lg col-md col-12">
                <select required id="ctrl-cid" name="cid" placeholder=" یک مقدار را انتخاب کنید " class="form-select cust">
                    <option value=""> یک مقدار را انتخاب کنید </option>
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
            </div>
            <?php
            $selected0 = "";
            $selected1 = "";
            $selected2 = "";
            $selected3 = "";
            if ($last_status == 0) {
                $selected0 = 'selected';
            } else if ($last_status == 1) {
                $selected1 = 'selected';
            } else if ($last_status == 2) {
                $selected2 = 'selected';
            } else if ($last_status == 3) {
                $selected3 = 'selected';
            }
            ?>

            <div class="col-lg col-md col-12">
                <select name="status" id="status" class="form-select">
                    <option <?php echo $selected0; ?> value="0">فروش‌ عادی</option>
                    <option <?php echo $selected1; ?> value="1">پیش‌ فروش</option>
                    <option <?php echo $selected2; ?> value="2">مستردی</option>
                    <option <?php echo $selected3; ?> value="3">خرید</option>
                </select>
            </div>
            <div class="col-lg col-md col-12"><input class="form-control " type="text" name="bdate" value="<?php echo $date_shamsi; ?>"></div>
            <div class="col-lg col-md col-12"><input class="form-control" type="text" name="description" placeholder="تفصیل را وارد کنید " value="<?php echo $description; ?>"></div>
            <div class="col-lg col-md col-12"><input class="form-control" type="text" name="bill_id" placeholder="بل نمبر را وارد کنید " value="<?php echo $bill_id; ?>"></div>
            <div class="col-lg col-md col-12" <?php echo $c_file; ?>>
                <input type="file" id="file" name="file" class="d-none">
                <label for="file" class="btn btn-secondary">انتخاب فایل</label>
            </div>
        </div>

        <div class="row position-relative">
            <div class="form-floating col-lg-4 col-md-6 col-9">
                <input type="text" name="search_text" id="search_text" placeholder="" class="form-control" autocomplete="off">
                <label for="search_text brand_color">جستجو نام جنس</label>
            </div>
            <div class="form-floating col-lg-1 col-md-2 col-3">
                <input type="number" name="rate" readonly value="<?php echo $rate; ?>" step="any" id="rate" class="form-control" autocomplete="off" placeholder="">
                <label for="rate">نرخ</label>
            </div>
            <div class="display_box">
                <div id="display" class="border bg-white rounded-3 overflow-hidden shadow-sm"></div>
            </div>

            <!-- Kashi -->
            <div class="form-floating col-lg-4 col-md-6 col-12" <?php echo $c_metraj_items; ?>>
                <input type="search" name="search_kasi" id="search_kashi" placeholder="" class="form-control" autocomplete="off" />
                <label for="search_text brand_color">جستجو نام کاشی</label>
            </div>
            <div class="display_box">
                <div id="display_kashi" class="border bg-white rounded-3 overflow-hidden shadow-sm" <?php echo $c_metraj_items; ?>></div>
            </div>
        </div>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
            <table class="table table-bordered" id="table_tr">
                <thead>
                    <tr>
                        <th <?php echo $c_checkbox; ?>></th>
                        <th></th>
                        <th>گدام</th>
                        <th class="item_name_width">نام جنس</th>
                        <th hidden>تعداد کارتن</th>
                        <th>تعداد</th>
                        <th>واحد فروش</th>
                        <th <?php echo $c_several_unit; ?>>قیمت پایه</th>
                        <th>قیمت فروش</th>
                        <th>قیمت مجموعی</th>
                        <th <?php echo $c_tarikh_inqiza; ?>>تاریخ انقضاء </th>
                        <th <?php echo $c_takhfif_frosh; ?>> فیصدی‌ تخفیف</th>
                        <th <?php echo $c_takhfif_frosh; ?>> مجموع‌ نهایی</th>
                        <th <?php echo $c_sahm_karmand; ?>> فیصدی کارمند</th>
                        <th <?php echo $c_sahm_karmand; ?>> پول کارمند</th>
                        <th hidden=""> قیمت ‌تمام‌ شد</th>
                        <th <?php echo $c_kameshan; ?>>کمیشن</th>
                        <th <?php echo $c_kameshan; ?>>مجموع‌ کمیشن</th>
                        <th>قیمت‌ تمام شد</th>
                        <th <?php echo $c_omda_parchon; ?>> تعداد</th>
                        <th <?php echo $c_omda_parchon; ?>>واحد جنس</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $query = "select *,

                    (select stock_name from items_vu where id =od.item_id)as stock_name,
                    (select name from items_vu where id =od.item_id)as name ,
                    (select type from items_vu where id =od.item_id)as item_type,
                    (select currency from items_vu where id =od.item_id)as currency,

                    (select case when type_frosh=type2 then amount2
                    when type_frosh=type3 then amount3 else 1 end
                    from items where items.id=od.item_id) as sub_amount,

                    (select amount2 from items where items.id=od.item_id) as amount2,
                    
                    (select date from items_vu where id =od.item_id)as expire_date
                    from order_details as od where o_id='$updateid'";
                    $result = mysqli_query($con, $query);

                    $c = 1;
                    $tot_kameshan = 0;
                    $first_input_focus = true;
                    $items_name = '';
                    while ($row = mysqli_fetch_assoc($result)) {
                        $barcode = $row['item_id'];
                        $stock_name = $row['stock_name'];
                        $amount = $row['amount'];
                        $amount2 = $row['amount2'];
                        $sub_amount = $row['sub_amount'] == 0 ? 1 : $row['sub_amount'];
                        $currency = $row['currency'];
                        $date = $row['expire_date'];
                        $price = $row['price'];
                        $total_price = $amount * $price;
                        $name = $row['name'];
                        $buy_price = $row['buy_price'];
                        $item_type = $row['item_type'];
                        $discount = $row['discount'];
                        $c_discount = $row['c_discount'];
                        $pesh_amount = $row['pesh_amount'];
                        $type_frosh = $row['type_frosh'];
                        $cust_kameshan = $row['cust_kameshan'];
                        $tot_discount = ($total_price / 100) * $c_discount;
                        $total_cust_kameshan = $amount * $cust_kameshan;
                        $tot_kameshan += $total_cust_kameshan;

                        $items_name .= $name . ',';

                    ?>

                        <tr id="row<?php echo $c; ?>" class="old_tr">
                            <input type="hidden" class="row_counter" value="<?php echo $c; ?>">
                            <input type="hidden" class="currency_id" value="<?php echo $currency; ?>">
                            <input type="hidden" id="sub_amount<?php echo $c; ?>" value="<?php echo $sub_amount; ?>">
                            <td <?php echo $c_checkbox; ?>>
                                <input <?php $row['checkbox'] == 1 ? print 'checked'  : ''; ?> type="checkbox" name="checkbox<?php echo $c; ?>" class="form-check-input" value="1">
                            </td>
                            <td>
                                <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(<?php echo $c; ?>)" id="remove_row<?php echo $c; ?>"><i class="fas fa-trash" style="font-size:15px;"></i></a>
                            </td>
                            <td>
                                <input type="text" class="form-control" readonly name="barcode<?php echo $c; ?>" value="<?php echo $barcode; ?>" hidden="">
                                <input type="text" class="form-control" readonly value="<?php echo $stock_name; ?>">
                            </td>
                            <td class="item_name_width">
                                <input class="form-control" type="text" value="<?php echo $name; ?>" readonly>
                            </td>
                            <td hidden>
                                <input type="number" value="<?php echo $amount2 == 0 ? 0 : $amount / $amount2; ?>" step="any" id="kartan_qty<?= $c ?>" class="form-control kartan_qty" counter="<?= $c ?>">
                                <input type="hidden" value="<?php echo $amount2; ?>">
                            </td>
                            <td>
                                <input type="number" <?php echo $first_input_focus ? 'autofocus' : ''; ?> step="any" name="amount<?php echo $c; ?>" id="amount<?php echo $c; ?>" oninput="aaa(<?php echo $c; ?>)" tabindex="<?= $c ?>" value="<?php echo $amount; ?>" class="form-control ctrl-amount" required>
                            </td>
                            <td>
                                <input type="text" readonly tabindex="<?= $c ?>" name="type_frosh<?php echo $c; ?>" value="<?php echo $type_frosh; ?>" class="form-control">
                            </td>
                            <td <?php echo $c_several_unit; ?>>
                                <input type="number" step="any" tabindex="<?= $c ?>" name="main_price<?php echo $c; ?>" id="main_price<?php echo $c; ?>" class="form-control main_price" value="<?php echo $price * $sub_amount; ?>" required>
                            </td>
                            <td>
                                <input type="number" step="any" oninput="aaa(<?php echo $c; ?>)" tabindex="<?= $c ?>" name="price<?php echo $c; ?>" id="ctrl-price<?php echo $c; ?>" class="form-control ctrl-price" value="<?php echo $price; ?>" required>
                                <input type="hidden" value="<?php echo $price / $rate; ?>">
                            </td>
                            <td>
                                <input type="text" id="totprice<?php echo $c; ?>" value="<?php echo $total_price; ?>" class="form-control totprice" oninput="bbb(<?php echo $c; ?>)">
                            </td>
                            <td <?php echo $c_tarikh_inqiza; ?>>
                                <input type="text" class="form-control" value="<?php echo $date; ?>" readonly>
                            </td>
                            <td <?php echo $c_takhfif_frosh; ?>>
                                <input type="number" step="any" oninput="aaa(<?php echo $c; ?>)" name="c_discount<?php echo $c; ?>" id="ctrl-c_discount<?php echo $c; ?>" class="form-control ctrl-c_discount" value="<?php echo $c_discount; ?>">
                                <input type="number" hidden="" step="any" required id="ctrl-tot_c_discount<?php echo $c; ?>" class="form-control ctrl-tot_c_discount" value="<?php echo $tot_discount; ?>">
                            </td>
                            <td <?php echo $c_takhfif_frosh; ?>>
                                <input type="text" id="totfinal<?php echo $c; ?>" value="<?php echo $total_price - $tot_discount; ?>" class="form-control totfinal" readonly>
                            </td>

                            <td <?php echo $c_sahm_karmand; ?>>
                                <input type="number" step="any" name="visitor_discount<?php echo $c; ?>" id="visitor_discount<?php echo $c; ?>" oninput="aaa(<?php echo $c; ?>)" value="<?php echo $discount; ?>" class="form-control visitor_discount">
                            </td>
                            <td <?php echo $c_sahm_karmand; ?>>
                                <input type="number" step="any" name="total_visitor_discount<?php echo $c; ?>" id="total_visitor_discount<?php echo $c; ?>" value="<?php echo $discount * ($total_price - $tot_discount) / 100; ?>" class="form-control total_visitor_discount" readonly>
                            </td>
                            <td <?php echo $c_kameshan; ?>>
                                <input type="number" step="any" oninput="aaa(<?php echo $c; ?>)" name="cust_kameshan<?php echo $c; ?>" id="cust_kameshan<?php echo $c; ?>" class="form-control cust_kameshan" value="<?php echo $cust_kameshan; ?>" required>
                            </td>
                            <td <?php echo $c_kameshan; ?>>
                                <input type="text" id="totcust_kameshan<?php echo $c; ?>" value="<?php echo $total_cust_kameshan; ?>" class="form-control totcust_kameshan" readonly>
                            </td>
                            <td>
                                <input type="text" value="<?php echo $buy_price; ?>" name="buy_price<?php echo $c; ?>" class="form-control">
                                <input type="hidden" value="<?php echo $buy_price / $rate; ?>">
                            </td>
                            <td <?php echo $c_omda_parchon; ?>>
                                <input type="number" step="any" name="pesh_amount<?php echo $c; ?>" id="pesh_amount<?php echo $c; ?>" class="form-control pesh_amount" value="<?php echo $pesh_amount; ?>">
                            </td>
                            <td <?php echo $c_omda_parchon; ?>>
                                <input readonly type="text" value="<?php echo $item_type; ?>" class="form-control">
                            </td>
                        </tr>
                    <?php $c++;
                        $first_input_focus = false;
                    } ?>
                </tbody>
            </table>
        </div>

        <input type="hidden" id="items_name" value="<?= $items_name ?>">

        <div class="row">

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <?php $query = "select
                sum(amount*price) as total,
                sum(amount*price/100*c_discount) as tot_c_discount
                from order_details where o_id='$updateid'";
                $result = mysqli_query($con, $query);
                $row = mysqli_fetch_assoc($result);
                $total = number_format($row['total'], 2, '.', '');
                $tot_c_discount = $row['tot_c_discount'];

                $query = "select amount from receipts where oid='$updateid' and type=0";
                $result = mysqli_query($con, $query);
                $row = mysqli_fetch_assoc($result);

                if ($row) {
                    $payment = $row['amount'];
                } else {
                    $payment = 0;
                }

                $query = "select amount  from receipts where oid='$updateid' and type=2";
                $result = mysqli_query($con, $query);
                $row = mysqli_fetch_assoc($result);

                if ($row) {
                    $expan = $row['amount'];
                } else {
                    $expan = 0;
                }
                ?>
                <input type="text" id="calc_total" value="<?php echo $total + $extra_price; ?>" readonly class="form-control back" placeholder="">
                <input type="hidden" id="main_calc_total" value="<?php echo $total; ?>">
                <label for="calc_total">مجموعه</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_takhfif_frosh; ?>>
                <input <?php echo $c_takhfif_frosh ?> type="text" id="calc_tot_discount" value="<?php echo $tot_c_discount; ?>" readonly class="form-control" placeholder="">
                <label for="calc_tot_discount">مجموعه تخفیف</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" name="expan" step="any" id="expan" value="<?php echo $expan; ?>" class="form-control" placeholder="">
                <label for="expan">مصارف بل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="text" id="total_mamela" value="<?php echo $total + $expan - $tot_c_discount; ?>" readonly class="form-control" placeholder="">
                <label for="total_mamela">مجموع‌ نهایی</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" name="payment" step="any" oninput="calc_payment()" id="payment" value="<?php echo $payment; ?>" class="form-control" placeholder="">
                <label for="payment">مقدار رسید</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" name="loan" step="any" id="loan" readonly value="<?php echo $total + $expan - $tot_c_discount - $payment; ?>" class="form-control back" placeholder="">
                <label for="loan">مقدار باقی</label>
            </div>

            <input id="total_element" value="<?php echo ($c - 1); ?>" id="total_element" name="total_element" hidden="" />

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <select required id="ctrl-visitor_id" name="dakhl" class="form-select">
                    <option> یک خزانه را انتخاب کنید </option>
                    <?php
                    $query = "select * from customers where id=$customer";
                    $result = mysqli_query($con, $query);
                    $row = mysqli_fetch_assoc($result);
                    $dakhl = $row['visitor'];
                    $query = "select * from employees where status = 1 or status = 3";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $visitor) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
                <label for="ctrl-visitor_id" class="form-label">انتخاب دخل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_sahm_karmand; ?>>
                <input type="number" name="total_cust_camashn" step="any" id="total_cust_camashn" value="<?php echo $tot_kameshan; ?>" class="form-control" readonly placeholder="">
                <label for="total_cust_camashn">‌کمیشن‌ کارمند</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_sahm_karmand; ?>><input type="number" name="total_general_discount" step="any" id="calc_discount" value="<?php echo $total_general_discount; ?>" class="form-control"></div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" name="extra_price" value="<?= $extra_price; ?>" step="any" id="extra_price" class="form-control" required placeholder="">
                <label for="extra_price">افزایش یا کاهش مبلغ بل</label>
            </div>

            <div class="form-floating col-lg-1 col-md-3 col-12"><input type="submit" name="submit" value="ذخیره" class="btn btn-success h-100"></div>
            <div class="form-floating col-lg-1 col-md-3 col-12"><input type="button" value="برگشت" class="btn btn-secondary h-100" onclick="history.back();"></div>

        </div>

    </form>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).on('input', '#extra_price', function() {
        extra_price();
    });

    function extra_price() {
        var main_calc_total = $('#main_calc_total').val() || 0;
        var extra_price = $('#extra_price').val() || 0;
        $('#calc_total').val(parseFloat(main_calc_total) + parseFloat(extra_price));
    }

    $(document).on('change', '#file', function() {
        $(this).next().text('فایل انتخاب شد');
        $(this).next().removeClass('btn-secondary');
        $(this).next().addClass('btn-success');
    })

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

    $(document).ready(function() {

        var data = null;
        $("#search_text").keyup(function() {
            $ss = $(this).val();
            $customer_id = $('#ctrl-cid').val();

            if ($ss == "") {
                $("#display div").remove();
            } else if ($ss != "") {
                $.ajax({
                    url: 'test2.php?link=' + $ss + '&cust_id=' + $customer_id,
                    type: 'GET',
                    data: data,
                    success: function(data) {
                        $("#display div").remove();
                        $("#display_kashi option").remove();
                        for (var i = 0; i < data.length; i++) {
                            $text = 'color:black;';
                            if (JSON.parse(data)[i].stock == 2) {
                                $text = 'color:red;'
                            } else if (JSON.parse(data)[i].stock == 1) {
                                $text = 'color:black;'
                            } else if (JSON.parse(data)[i].stock == 3) {
                                $text = 'color:blue;'
                            } else if (JSON.parse(data)[i].stock == 4) {
                                $text = 'color:green;'
                            }
                            var amount = JSON.parse(data)[i].amount;
                            if (JSON.parse(data)[i].n == '1') {
                                amount = Number(JSON.parse(data)[i].amount).toFixed(2);
                            }
                            var last_buy_price = '';
                            <?php if ($_SESSION['role'] == 4) { ?>
                                last_buy_price = " - خرید (" + Number(JSON.parse(data)[i].last_price).toFixed(2) + ")";
                            <?php } ?>
                            $('#display').append('<div class="option px-3 py-2" onclick="new_row(`' + JSON.parse(data)[i].id + '`)"  style =' + $text + ' value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - ' + JSON.parse(data)[i].amount_label + ' (' + amount + ' ' + JSON.parse(data)[i].type + ') ' + last_buy_price + '</div>');
                        }
                    }
                })
            }
        });

        var data = null;
        $("#search_kashi").keyup(function() {
            $ss = $(this).val();
            $customer_id = $('#ctrl-cid').val();
            $.ajax({
                url: 'test2_kashi.php?link=' + $ss + '&cust_id=' + $customer_id,
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#display option").remove();
                    $("#display_kashi option").remove();
                    for (var i = 0; i < data.length; i++) {
                        $text = 'color:black;';
                        if (JSON.parse(data)[i].stock == 2) {
                            $text = 'color:red;'
                        } else if (JSON.parse(data)[i].stock == 1) {
                            $text = 'color:black;'
                        } else if (JSON.parse(data)[i].stock == 3) {
                            $text = 'color:blue;'
                        } else if (JSON.parse(data)[i].stock == 4) {
                            $text = 'color:green;'
                        }
                        $('#display_kashi').append('<option class="px-3 py-2" onclick= "new_row(' + JSON.parse(data)[i].id + ')"  style =' + $text + ' value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - تعداد (' + JSON.parse(data)[i].amount + ')- ابعاد (' + JSON.parse(data)[i].height + ' * ' + JSON.parse(data)[i].width + ' )</option>');
                    }
                }
            })
        });
    });

    $(document).on('input', '.new_tr .main_price', function() {
        var num = $(this).attr('tabindex');
        var main_price = $(this).val();
        var amount = $('#type_frosh' + num).val().split(',')[0];
        var price = main_price / amount;
        $('#ctrl-price' + num).val(price.toFixed(5));
        aaa(num);
    })

    $(document).on('input', '.old_tr .main_price', function() {
        var num = $(this).attr('tabindex');
        var main_price = $(this).val();
        var amount = $('#sub_amount' + num).val();
        var price = main_price / amount;
        $('#ctrl-price' + num).val(price.toFixed(5));
        aaa(num);
    })

    var items_added = [];
    var items = $('#items_name').val();
    items = items.split(',');
    items = items.filter(item => item.trim() !== '');
    items_added.push(...items); // insert into array

    function new_row(num) {
        $('#search_text').val('');
        var data1 = null;
        var c = parseInt($('#total_element').val());
        $("#display div").remove();
        $("#display_kashi option").remove();
        c = c + 1;
        document.getElementById("total_element").value = c;
        $ss = num;
        $.ajax({
            url: 'test3.php?link=' + $ss,
            type: 'GET',
            data: data1,
            success: function(data1) {

                var main_amount = 1;
                var main_buy_price = JSON.parse(data1)[0].buy_price;
                var main_price = JSON.parse(data1)[0].price;

                var general_discount_visitor = parseFloat($("#total_discount").val());
                var total_visitor_discount = (main_price * general_discount_visitor) / 100;

                var type_frosh = '<option value="' + JSON.parse(data1)[0].sub_amount1 + ',' + JSON.parse(data1)[0].sub_type1 + ',' + main_amount + ',' + main_buy_price + ',' + main_price + '">' + JSON.parse(data1)[0].sub_type1 + '</option>';

                if (JSON.parse(data1)[0].sub_amount2 != 0) {
                    var main_amount = 1 / JSON.parse(data1)[0].sub_amount2;
                    main_amount = main_amount.toFixed(2);

                    var main_buy_price = JSON.parse(data1)[0].buy_price / JSON.parse(data1)[0].sub_amount2;
                    main_buy_price = main_buy_price.toFixed(2);

                    var main_price = JSON.parse(data1)[0].price / JSON.parse(data1)[0].sub_amount2;
                    main_price = main_price.toFixed(2);
                    type_frosh += '<option value="' + JSON.parse(data1)[0].sub_amount2 + ',' + JSON.parse(data1)[0].sub_type2 + ',' + main_amount + ',' + main_buy_price + ',' + main_price + '">' + JSON.parse(data1)[0].sub_type2 + '</option>';
                }

                if (JSON.parse(data1)[0].sub_amount3 != 0) {
                    var main_amount = 1 / JSON.parse(data1)[0].sub_amount3;
                    main_amount = main_amount.toFixed(2);

                    var main_buy_price = JSON.parse(data1)[0].buy_price / JSON.parse(data1)[0].sub_amount3;
                    main_buy_price = main_buy_price.toFixed(2);

                    var main_price = JSON.parse(data1)[0].price / JSON.parse(data1)[0].sub_amount3;
                    main_price = main_price.toFixed(2);
                    type_frosh += '<option value="' + JSON.parse(data1)[0].sub_amount3 + ',' + JSON.parse(data1)[0].sub_type3 + ',' + main_amount + ',' + main_buy_price + ',' + main_price + '">' + JSON.parse(data1)[0].sub_type3 + '</option>';
                }

                var main_amount = 1;
                var main_buy_price = JSON.parse(data1)[0].buy_price;
                var main_price = JSON.parse(data1)[0].price;

                if (items_added.includes(JSON.parse(data1)[0].name)) {
                    alert('این جنس قبلا اضافه شده است!');
                }
                items_added.push(JSON.parse(data1)[0].name);

                $("#table_tr tbody").prepend(
                    `<tr id="row` + c + `" class="new_tr">
                    <input type="hidden" class="row_counter" value="` + c + `">
                    <input type="hidden" class="currency_id" value="` + JSON.parse(data1)[0].currency + `">
                    <input type="hidden" id="sub_amount` + c + `" value="` + JSON.parse(data1)[0].sub_amount + `">
                    <td <?php echo $c_checkbox; ?>>
                        <input type="checkbox" name="checkbox` + c + `" class="form-check-input" value="1">
                    </td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(` + c + `)" id="remove_row` + c + `"><i class="fas fa-trash" style="font-size:15px;"></i></a>
                    </td>
                    <td>
                        <input type="text" class="form-control" readonly value="` + JSON.parse(data1)[0].stock_name + `">
                        <input hidden type="text" class="form-control" name="barcode` + c + `" value="` + JSON.parse(data1)[0].id + `">
                    </td>
                    <td class="item_name_width">
                        <input class="form-control" type="text" value="` + JSON.parse(data1)[0].name + `" readonly >
                    </td>
                    <td hidden>
                        <input type="number" step="any" id="kartan_qty` + c + `" class="form-control kartan_qty" counter="` + c + `">
                        <input type="hidden" value="` + JSON.parse(data1)[0].sub_amount2 + `">
                    </td>
                    <td>
                        <input type="number" step="any" name="amount` + c + `" id="amount` + c + `" oninput ="aaa(` + c + `)" value="1" required class="form-control ctrl-amount" tabindex="` + c + `">
                    </td>
                    <td>
                        <select name="type_frosh` + c + `" id="type_frosh` + c + `" class="form-control ctrl-type_frosh" tabindex="` + c + `">
                            ` + type_frosh + `
                        </select>
                    </td>
                    <td <?php echo $c_several_unit; ?>>
                        <input type="number" step="any" name="main_price` + c + `" required id="main_price` + c + `" class="form-control main_price" value="` + main_price + `" tabindex="` + c + `">
                    </td>
                    <td>
                        <input type="number" step="any" oninput ="aaa(` + c + `)" name="price` + c + `" required id="ctrl-price` + c + `" class="form-control ctrl-price" value="` + main_price + `" tabindex="` + c + `">
                        <input type="hidden" value="` + main_price + `">
                    </td>
                    <td>
                        <input type="number" step="any" oninput ="bbb(` + c + `)" id="totprice` + c + `" tabindex="` + c + `" class="form-control totprice" value="` + main_price + `">
                    </td> 
                     <td <?php echo $c_tarikh_inqiza; ?>>
                                <input type="text" class="form-control" value="` + JSON.parse(data1)[0].date + `" readonly>
                            </td>
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="number" step="any" name="c_discount` + c + `" required id="ctrl-c_discount` + c + `" class="form-control ctrl-c_discount" value="0" oninput ="aaa(` + c + `)">
                        <input hidden type="number" step="any" required id="ctrl-tot_c_discount` + c + `" class="form-control ctrl-tot_c_discount" value="0">
                    </td>
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="text"  id="totfinal` + c + `" class="form-control totfinal" readonly value="` + JSON.parse(data1)[0].price + `">
                    </td>
                    <td <?php echo $c_sahm_karmand; ?>>
                        <input type="number" value = "0" step="any" oninput ="aaa(` + c + `)" name="visitor_discount` + c + `" required id="visitor_discount` + c + `" class="form-control visitor_discount" >
                    </td>
                    <td <?php echo $c_sahm_karmand; ?>>
                        <input type="number" step="any" value="0" id="total_visitor_discount` + c + `" class="form-control total_visitor_discount" readonly >
                    </td>

                    <td <?php echo $c_kameshan; ?>>
                        <input type="number" step="any" oninput ="aaa(` + c + `)" name="cust_kameshan` + c + `" required id="cust_kameshan` + c + `" class="form-control cust_kameshan" value="0">
                    </td>
                    
                    <td <?php echo $c_kameshan; ?>>
                        <input type="number" step="any" id="totcust_kameshan` + c + `" class="form-control totcust_kameshan" value="0" readonly>
                    </td> 

                    <td hidden>
                        <input type="text" step="any" name="price_tamam` + c + `" class="form-control" readonly value="` + JSON.parse(data1)[0].last_price + `">
                    </td>
                    <td >
                        <input  type="number" step="any" oninput ="aaa(` + c + `)" name="buy_price` + c + `" required id="ctrl-buy_price` + c + `"  class="form-control ctrl-buy_price" value="` + main_buy_price + `" tabindex="` + c + `">
                        <input  type="hidden" value="` + main_buy_price + `">
                    </td>

                    <td <?php echo $c_omda_parchon; ?>>
                        <input type="number" step="any" class="form-control pesh_amount" name="pesh_amount` + c + `"  value="` + main_amount + `" id="pesh_amount` + c + `" tabindex="` + c + `" required>
                    </td>
                    <td <?php echo $c_omda_parchon; ?>>
                        <input class="form-control"type="text" value="` + JSON.parse(data1)[0].type + `" readonly >
                    </td>
                </tr>`);

                $("#amount" + c).focus().select();
                rate_one_row(c);
                calc_total();
                calc_payment();
            }
        })
        document.getElementById("search_text").value = "";
        document.getElementById("search_kashi").value = "";
    }

    $(document).on('input', '.kartan_qty', function() {
        var counter = $(this).attr('counter');
        var kartan_qty = $(this).val();
        var amount2 = $(this).next().val();
        $('#amount' + counter).val(kartan_qty * amount2);
        aaa(counter);
    });

    function calc_total() {
        var tot = 0;
        $(".totprice").each(function() {
            tot += parseFloat($(this).val());
        });
        $("#calc_total").val(tot.toFixed(2));
        $("#main_calc_total").val(tot.toFixed(2));

        var tot_kameshan = 0;
        $(".totcust_kameshan").each(function() {
            tot_kameshan += parseFloat($(this).val());
        });
        $("#total_cust_camashn").val(tot_kameshan.toFixed(2));

        var tot2 = 0;
        $(".ctrl-tot_c_discount").each(function() {
            tot2 += parseFloat($(this).val());
        });
        $("#calc_tot_discount").val(tot2.toFixed(2));

        var total = tot - tot2;
        $("#total_mamela").val(total.toFixed(2));

        var tot1 = 0;
        $(".total_visitor_discount").each(function() {
            tot1 += parseFloat($(this).val());
        });
        $("#calc_discount").val(tot1.toFixed(2));
        extra_price();
    }

    function bbb(num) {
        var a = parseFloat(document.getElementById("amount" + num).value);
        var b = parseFloat(document.getElementById("totprice" + num).value);
        var c = b / a;
        document.getElementById("ctrl-price" + num).value = c.toFixed(5);
        calc_total();
        calc_payment();
    }

    function aaa(num) {

        //calculate total price
        var a = parseFloat(document.getElementById("amount" + num).value);
        var b = parseFloat(document.getElementById("ctrl-price" + num).value);
        var c = a * b;
        document.getElementById("totprice" + num).value = c.toFixed(2);

        var kamishan = parseFloat(document.getElementById("cust_kameshan" + num).value);
        var tot_kamishan = a * kamishan;
        document.getElementById("totcust_kameshan" + num).value = tot_kamishan.toFixed(2);

        //calculate total c_discount 
        var c_discount = parseFloat(document.getElementById("ctrl-c_discount" + num).value);
        var tot_final = (c_discount * c) / 100;
        document.getElementById("ctrl-tot_c_discount" + num).value = tot_final.toFixed(2);
        var tot_final = c - tot_final;
        document.getElementById("totfinal" + num).value = tot_final.toFixed(2);

        //calculate visitor discount  
        var d = parseFloat(document.getElementById("visitor_discount" + num).value);
        var tot_v_discount = (d * tot_final) / 100;
        document.getElementById("total_visitor_discount" + num).value = tot_v_discount.toFixed(2);

        //old pesh amount
        var sub_amount = $(".old_tr #sub_amount" + num).val() || 1;
        var pesh_amount = a / sub_amount;
        pesh_amount = pesh_amount.toFixed(2);
        $(".old_tr #pesh_amount" + num).val(pesh_amount);

        //new pesh amount
        var sub_amount = $(".new_tr #type_frosh" + num).val();
        if (sub_amount != undefined) {
            sub_amount = sub_amount.split(',')[0];
            var pesh_amount = a / sub_amount;
            pesh_amount = pesh_amount.toFixed(2);
            $(".new_tr #pesh_amount" + num).val(pesh_amount);
        }

        calc_total();
        calc_payment();
    }

    $('#status').change(function() {

        if ($('#status').val() == 2 || $('#status').val() == 3) {

            $('#last_loan').parent().hide();
            $('#ex_bill').parent().hide();
            $('#total_mamela').parent().hide();
            $('#loan').parent().hide();
            $('#loan_q').parent().hide();
            $('#mas_q').parent().hide();
            $('#tot_q').parent().hide();
            $('#baqi_q').parent().hide();
            $('#expan').parent().hide();
        }
        if ($('#status').val() == 0 || $('#status').val() == 1) {

            $('#last_loan').parent().show();
            $('#ex_bill').parent().show();
            $('#total_mamela').parent().show();
            $('#loan').parent().show();
            $('#loan_q').parent().show();
            $('#mas_q').parent().show();
            $('#tot_q').parent().show();
            $('#baqi_q').parent().show();
            $('#expan').parent().show();
        }
    });

    $(document).on('change keyup', '#rate', function() {
        rate_all_row();
    })

    function rate_all_row() {

        $('.ctrl-price').each(function(index) {
            if ($('.currency_id').eq(index).val() == 3) {
                $(this).val($(this).next().val() * $('#rate').val());
            }
        })
        $('.ctrl-buy_price').each(function(index) {
            if ($('.currency_id').eq(index).val() == 3) {
                $(this).val($(this).next().val() * $('#rate').val());
            }
        })
        $('.row_counter').each(function() {
            aaa($(this).val());
        })
    }

    function rate_one_row(c) {

        if ($('#row' + c + ' .currency_id').val() == 3) {
            var price = $('#ctrl-price' + c).val() * $('#rate').val();
            $('#ctrl-price' + c).val(price.toFixed(5));
        }

        if ($('#row' + c + ' .currency_id').val() == 3) {
            var price = $('#ctrl-buy_price' + c).val() * $('#rate').val();
            $('#ctrl-buy_price' + c).val(price.toFixed(2));
        }

        aaa(c);
    }

    function calc_payment() {
        var a = parseInt(document.getElementById("calc_total").value);
        var b = parseInt(document.getElementById("calc_tot_discount").value);
        var g = a - b;
        document.getElementById("total_mamela").value = g.toFixed(2);

        var f = parseInt(document.getElementById("total_mamela").value);
        var e = parseInt(document.getElementById("payment").value);

        var h = f - e;
        document.getElementById("loan").value = h.toFixed(2);
    }

    function remove(num) {
        $("#row" + num).remove();
        calc_total();
        calc_payment();
    }

    $(document).ready(function() {

        var data = null;

        $("#search_text2").keyup(function() {

            $s = $(this).val();

            $.ajax({
                url: 'server.php?link=' + $s,
                type: 'GET',
                data: data,
                success: function(data) {
                    $(".cust option").remove();
                    for (var i = 0; i < data.length; i++) {
                        $('.cust').append('<option class="px-3 py-2" value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' دخل -' + JSON.parse(data)[i].visitor_name + '</option>');
                    }
                }
            })
        });
    });

    $(document).on('keydown', '.ctrl-price', function(e) {
        if (e.key === "Tab" && !e.shiftKey) { // forward tab
            e.preventDefault(); // prevent default tab behavior
            var tabindex = Number($(this).attr('tabindex')) + 1;
            var total_elements = Number($('#total_element').val());
            if (total_elements == tabindex - 1) {
                $('#expan').focus();
            } else {
                $('#amount' + tabindex).focus();
            }
        }
    });

    $(document).on('change', '.ctrl-type_frosh', function() {
        var num = $(this).attr('tabindex');

        var main_amount = $(this).val().split(',')[2];
        var main_buy_price = $(this).val().split(',')[3];
        var main_price = $(this).val().split(',')[4];

        $('#pesh_amount' + num).val(main_amount);

        $('#ctrl-buy_price' + num).val(main_buy_price);
        $('#ctrl-buy_price' + num).next().val(main_buy_price);

        $('#ctrl-price' + num).val(main_price);
        rate_one_row(num);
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


    $(document).keydown(function(e) {

        // alert(e.keyCode);

        if (e.shiftKey && e.keyCode == 83) { // S
            $('#search_cust').focus();
            setTimeout(function() {
                $('#search_cust').val('');
            }, 100);
        }

    });

    $('#search_text').focus(function() {
        $('input[type=submit]').prop('disabled', true);
    });

    $('#search_text').blur(function() {
        $('input[type=submit]').prop('disabled', false);
    });
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {

    $customer = $_POST['cid'];
    $date = $_POST['bdate'];
    $date_shamsi = $_POST['bdate'];
    $description = $_POST['description'];
    $bill_id = $_POST['bill_id'];
    $status = $_POST['status'];
    $payment = $_POST['payment'];
    $expan = $_POST['expan'];
    $total_element = $_POST['total_element'];
    $dakhl = $_POST['dakhl'];
    $total_general_discount = $_POST['total_general_discount'];
    $extra_price = $_POST['extra_price'];
    $u_id = $_SESSION['u_id'];

    // if ($row['bdate'] != $_POST['bdate']) {
    //     $time = date('H:m:s');
    //     $query = " update orders set taim_daqiq='" . toMiladi($_POST['bdate']) . ' ' . $time . "' where id = '$updateid'  ";
    //     $result = mysqli_query($con, $query);
    // }

    is_dir('../../assets/file') || mkdir('../../assets/file', 0755, true);
    move_uploaded_file($_FILES['file']['tmp_name'], '../../assets/file/' . $_FILES['file']['name']);
    $file = $_FILES['file']['name'];
    if ($file != '') {
        $con->query("update orders set file='$file' where id=$updateid");
    }

    $query = " update orders set customers_id='$customer',date='$date', date_shamsi = '$date_shamsi', visitor = '$dakhl',total_general_discount = '$total_general_discount', description = '$description', status='$status', bill_id = '$bill_id', e_bill = '$u_id', extra_price='$extra_price' where id = '$updateid'  ";
    $result = mysqli_query($con, $query);

    $query = " delete from receipts where oid = '$updateid'";
    $result = mysqli_query($con, $query);


    $query = " delete from emp_salary where emp_id = '$dakhl' and  currency = '$updateid'";
    $result = mysqli_query($con, $query);


    if ($total_general_discount != 0) {

        $query = "insert into emp_salary  values(
            NULL ,
            '$total_general_discount',
            '$date',
            'فیصد از بل نمبر.$updateid',
            '$dakhl',
            '0','$updateid', '', '', 1, 0
            )";
        $result7 = mysqli_query($con, $query);
    }


    if ($payment != 0) {
        $query = "insert into receipts  values(
            NULL ,
            'رسید مربوط فروش.$updateid',
            '$date',
            '$date_shamsi',
            '$customer',
            '$payment',
            '$updateid',
            0,
            '$dakhl',
            '$timedaqiq')";
        $result = mysqli_query($con, $query);
    }


    if ($expan != 0) {
        $query = "insert into receipts  values(
            NULL ,
            'مصرف مربوط فروش.$updateid',
            '$date',
            '$date_shamsi',
            '$customer',
            '$expan',
            '$updateid',
            2,
            '$dakhl',
            '$timedaqiq')";
        $result = mysqli_query($con, $query);
    }


    $query = "select * from order_details where o_id = '$updateid'";
    $result = mysqli_query($con, $query);

    foreach ($result as $row) {

        $item_id = $row['item_id'];
        $pesh_amount = $row['pesh_amount'];
        $oid = $row['o_id'];

        if ($last_status == 1 || $last_status == 0) {
            $query = " update items set amount=amount+'$pesh_amount' where id = '$item_id'";
            $result = mysqli_query($con, $query);
        } else if ($last_status == 2 || $last_status == 3) {
            $query = " update items set amount=amount-'$pesh_amount' where id = '$item_id'";
            $result = mysqli_query($con, $query);
        }
    }


    $query = " delete from order_details where o_id = '$updateid'";
    $result = mysqli_query($con, $query);


    for ($i = 1; $i <= $total_element; $i++) {

        if (isset($_POST['barcode' . $i])) {

            $barcode = $_POST['barcode' . $i];
            $amounta = $_POST['amount' . $i];
            $type_frosh = strpos($_POST['type_frosh' . $i], ',') ? explode(',', $_POST['type_frosh' . $i])[1] : $_POST['type_frosh' . $i];
            $price = $_POST['price' . $i];
            $discount = $_POST['visitor_discount' . $i];
            $buy_price = $_POST['buy_price' . $i];
            $c_discount = $_POST['c_discount' . $i];
            $pesh_amount = $_POST['pesh_amount' . $i];
            $cust_kameshan = $_POST['cust_kameshan' . $i];

            isset($_POST['checkbox' . $i]) ? $checkbox = 1 : $checkbox = 0;
            $query3 = "insert into order_details values(NULL,'$updateid','$amounta','$barcode', '$amounta','$buy_price','$price','$discount','$c_discount','$pesh_amount','1','$type_frosh','$cust_kameshan','$checkbox')";
            $result3[] = mysqli_query($con, $query3);

            if ($status == 1 || $status == 0) {
                $query = " update items set amount=amount-'$pesh_amount' where id = '$barcode'  ";
                $result = mysqli_query($con, $query);
            } else if ($status == 2 || $status == 3) {
                $query = " update items set amount=amount+'$pesh_amount' where id = '$barcode'  ";
                $result = mysqli_query($con, $query);
            }
        }
    }

    // $pay_type;
    // if ($status == 0 || $status == 1) {
    //     $pay_type = 0;
    // } else if ($status == 2 || $status == 3) {
    //     $pay_type = 2;
    // }
    // $query = "update receipts set type='$pay_type' where oid = '$updateid'";
    // $result6 = mysqli_query($con, $query);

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