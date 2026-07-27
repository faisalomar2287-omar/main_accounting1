<?php

ob_start();
session_start();
$_SESSION['title'] = 'فروش';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color">افزودن فروش جدید</div>
        </h5>
    </div>

    <form method="post" enctype="multipart/form-data">

        <div class="row">
            <div class="col-lg col-md-6 col-12"><input class="form-control" id="search_cust" type='text' placeholder="جستجوی مشتری"></div>
            <div class="col-lg-3 col-md-6 col-12">
                <select required id="ctrl-cid" name="cid" class="form-select">
                    <option value="">یک مقدار را انتخاب کنید</option>
                    <?php
                    $query = "select * from customer_bal_vu";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $_GET['id']) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . ' دخل -' . $row['visitor_name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <?php

            // icecream db
            // if (date('H:i') >= '17:00') {
            //     echo date('Y-m-d', strtotime('+1 day'));
            // } else {
            //     echo date('Y-m-d');
            // }

            ?>
            <div class="col-lg col-md-6 col-12"><input class="form-control " required="" type="text" name="date_shamsi" value="<?php echo toShamsi(date('Y-m-d')); ?>"></div>
            <div class="col-lg col-md-6 col-12">
                <select name="status" class="form-select" id="status">
                    <option value="0">فروش‌ عادی</option>
                    <option value="1">پیش‌ فروش</option>
                    <option value="2">مستردی</option>
                    <option value="3">خرید</option>
                </select>
            </div>
            <div class="col-lg col-md-6 col-12"><input type="text" required class="form-control" name="description" placeholder="تفصیلات بل"></div>
            <div class="col-lg col-md-6 col-12"><input type="text" required class="form-control" name="bill_id" placeholder="نمبر بل" value="<?php echo $con->query('select (max(id)+1) as max_id from orders')->fetch_assoc()['max_id']; ?>"></div>
            <div class="col-lg col-md col-12" <?php echo $c_file; ?>>
                <input type="file" id="file" name="file" class="d-none">
                <label for="file" class="btn btn-secondary">انتخاب فایل</label>
            </div>
        </div>

        <div class="row position-relative">

            <div class="col-lg-4 col-md-6 col-9">
                <div class="form-floating">
                    <input type="search" autofocus name="search_text" id="search_text" class="form-control" autocomplete="off" placeholder="">
                    <label for="search_text">جستجو نام جنس</label>
                </div>
                <div class="display_box">
                    <div id="display" class="border bg-white rounded-3 overflow-hidden shadow-sm"></div>
                </div>
            </div>

            <div class="form-floating col-lg-1 col-md-2 col-3">
                <input type="number" name="rate" value="1" step="any" id="rate" class="form-control" autocomplete="off" placeholder="">
                <label for="rate">نرخ</label>
            </div>

            <!-- Kashi -->
            <div class="col-lg-4 col-md-6 col-12" <?php echo $c_metraj_items; ?>>
                <div class="form-floating">
                    <input type="search" name="search_kasi" id="search_kashi" placeholder="" class="form-control" autocomplete="off" />
                    <label for="search_text brand_color">جستجو نام کاشی</label>
                </div>
                <div class="display_box">
                    <div id="display_kashi" class="border bg-white rounded-3 overflow-hidden shadow-sm" <?php echo $c_metraj_items; ?>></div>
                </div>
            </div>
        </div>

        <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">

            <table class="table table-bordered" id="table_tr">
                <thead>
                    <tr>
                        <th <?php echo $c_checkbox; ?>></th>
                        <th></th>
                        <th>گدام</th>
                        <th>نام جنس</th>
                        <th hidden>تعداد کارتن</th>
                        <th>تعداد</th>
                        <th>واحد</th>
                        <th <?php echo $c_several_unit; ?>>قیمت پایه</th>
                        <th>قیمت فروش</th>
                        <th>مجموع</th>
                        <th <?php echo $c_tarikh_inqiza; ?>>تاریخ انقضاء </th>
                        <th <?php echo $c_takhfif_frosh; ?>> فیصدی‌ تخفیف</th>
                        <th <?php echo $c_takhfif_frosh; ?>> مجموع‌ نهایی</th>
                        <th <?php echo $c_sahm_karmand; ?>> فیصدی کارمند</th>
                        <th <?php echo $c_sahm_karmand; ?>> پول کارمند</th>
                        <th <?php echo $c_kameshan; ?>>کمیشن‌ مشتری</th>
                        <th <?php echo $c_kameshan; ?>>مجموع‌ کمیشن‌</th>
                        <th hidden=""> قیمت‌ تمام‌ شد</th>
                        <th <?php echo $c_price_tamam; ?>>قیمت تمام شد</th>
                        <th <?php echo $c_omda_parchon; ?>> تعداد</th>
                        <th <?php echo $c_omda_parchon; ?>>واحد جنس</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <table class="table table-bordered" id="table_kashi" <?php echo $c_metraj_items; ?>>
                <thead>
                    <tr>
                        <th></th>
                        <th> گدام</th>
                        <th class="item_name_width"> نام جنس</th>
                        <th> مقدار </th>
                        <th> واحد جنس </th>
                        <th> قیمت </th>
                        <th> قیمت‌ مجموعی</th>
                        <th> تعداد کاشی</th>
                        <th> تعداد کارتن</th>
                        <th> تعداد پالیت</th>
                        <th> تعداد موجودی</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>

        <div class="row">

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" step="any" id="calc_total" value="0" readonly class="form-control" placeholder="">
                <input type="hidden" id="main_calc_total">
                <label for="calc_total">مجموعه بل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_takhfif_frosh; ?>>
                <input type="number" step="any" id="discount_amount" value="0" class="form-control" placeholder="">
                <label for="discount_amount">تخفیف به مبلغ</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_takhfif_frosh; ?>>
                <input type="number" step="any" id="calc_tot_discount" readonly value="0" class="form-control" placeholder="">
                <label for="calc_tot_discount">مجموعه‌ تخفیف</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" step="any" id="last_loan" readonly class="form-control" placeholder="">
                <label for="last_loan">باقیات‌ گذشته</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" step="any" name="ex_bill" oninput="calc_payment()" id="ex_bill" value="0" class="form-control" required placeholder="">
                <label for="ex_bill">مصارف بل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input id="total_mamela" type="number" step="any" readonly class="form-control" value="<?php echo $last_loan; ?>" placeholder="">
                <label for="total_mamela">مجموع‌ معاملات</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" step="any" name="payment" oninput="calc_payment()" id="payment" value="0" class="form-control" style="background: rgba(0, 255, 0, 0.1);" required placeholder="">
                <label for="payment">مقدار رسید</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" value="<?php echo $last_loan; ?>" step="any" name="loan" id="loan" readonly value="0" class="form-control back" placeholder="">
                <label for="loan">مجموع باقیمانده</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input value="0" id="total_count" class="form-control" type="number" readonly placeholder="">
                <label for="total_count">تعداد قلم در بل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_kameshan; ?>>
                <input value="0" id="total_kameshan" class="form-control" type="number" step="any" readonly placeholder="">
                <label for="total_kameshan">مجموع کمیشن</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <select required id="ctrl-visitor_id" name="dakhl" class="form-select">
                    <option> یک خزانه را انتخاب کنید </option>
                    <?php
                    $query = "select * from customers where id =" . $_GET['id'];
                    $result = mysqli_query($con, $query);
                    $row = mysqli_fetch_assoc($result);
                    $dakhl = $row['visitor'];
                    $currency = $con->query('select fname from employees where id=' . $dakhl)->fetch_assoc()['fname'];
                    $query = "select * from employees where (status = 1 or status = 3) and fname=$currency";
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
                <label for="ctrl-visitor_id" class="form-label">انتخاب دخل</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" hidden <?php echo $c_sahm_karmand; ?>>
                <input value="0" id="total_discount" class="form-control" required type="number" name="total_discount" placeholder="">
                <label for="total_discount">فیصدی کارمند</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12" <?php echo $c_sahm_karmand; ?>>
                <input <?php echo $c_sahm_karmand; ?> type="number" name="total_general_discount" step="any" id="calc_discount" value="0" class="form-control" required placeholder="">
                <label for="calc_discount">مجموع سهم کارمند</label>
            </div>

            <div class="form-floating col-lg-2 col-md-3 col-12">
                <input type="number" name="extra_price" step="any" id="extra_price" value="0" class="form-control" required placeholder="">
                <label for="extra_price">افزایش یا کاهش مبلغ بل</label>
            </div>

            <input hidden id="total_element" value="0" name="total_element" type="number">
            <div class="col-lg-1 col-md-2 col-12"><input type="submit" disabled name="submit" value="ذخیره" class="btn btn-primary h-100"></div>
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
        var total = parseFloat(main_calc_total) + parseFloat(extra_price);
        $('#calc_total').val(total.toFixed(2));

        // auto fill rasid --------------------------
        // $('#payment').val(total.toFixed(2));
    }

    $(document).on('change', '#file', function() {
        $(this).next().text('فایل انتخاب شد');
        $(this).next().removeClass('btn-secondary');
        $(this).next().addClass('btn-success');
    })

    $('#ok_btn').click(function() {
        $('.alert_box').fadeOut('slow');
    })

    $('#back_btn').click(function() {
        window.history.back();
    })

    $(document).on('input', '.main_price', function() {
        var num = $(this).attr('tabindex');
        var main_price = $(this).val();
        var amount = $('#type_frosh' + num).val().split(',')[0];
        var price = main_price / amount;
        $('#ctrl-price' + num).val(price.toFixed(2));
        aaa(num);
    })

    var items_added = [];

    function new_row(num) {
        $('#search_text').val('');
        var data1 = null;
        var c = parseInt($('#total_element').val());
        c = c + 1;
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
                    `<tr id="row` + c + `">
                    <input type="hidden" class="row_counter" value="` + c + `">
                    <input type="hidden" class="currency_id" value="` + JSON.parse(data1)[0].currency + `">
                    <td <?php echo $c_checkbox; ?>>
                        <input type="checkbox" name="checkbox` + c + `" class="form-check-input" value="1">
                    </td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(` + c + `)" id="remove_row` + c + `"><i class="fas fa-trash" style="font-size:15px;"></i></a>
                    </td>
                    <td>
                        <input type="text" class="form-control" readonly value="` + JSON.parse(data1)[0].stock_name + `" title="` + JSON.parse(data1)[0].stock_name + `">
                        <input hidden type="text" class="form-control" name="barcode` + c + `" value="` + JSON.parse(data1)[0].id + `">
                    </td>
                    <td class="item_name_width">
                        <input class="form-control" type="text" value="` + JSON.parse(data1)[0].name + `" readonly title="` + JSON.parse(data1)[0].name + `">
                    </td>
                    <td hidden>
                        <input type="number" step="any" id="kartan_qty` + c + `" class="form-control kartan_qty" counter="` + c + `">
                        <input type="hidden" value="` + JSON.parse(data1)[0].sub_amount2 + `">
                    </td>
                    <td>
                        <input type="number" step="any" name="amounta` + c + `" id="amounta` + c + `" oninput ="aaa(` + c + `)" value="1" required class="form-control ctrl-amounta" tabindex="` + c + `">
                    </td>
                    <td>
                        <select style="width: fit-content;" name="type_frosh` + c + `" id="type_frosh` + c + `" class="form-control ctrl-type_frosh" tabindex="` + c + `">
                            ` + type_frosh + `
                        </select>
                    </td>
                    <td <?php echo $c_several_unit; ?>>
                        <input type="number" step="any" name="main_price` + c + `" required id="main_price` + c + `" class="form-control main_price" value="` + main_price + `" tabindex="` + c + `">
                    </td>
                    <td>
                        <input type="number" step="any" oninput="aaa(` + c + `)" name="price` + c + `" required id="ctrl-price` + c + `" class="form-control ctrl-price" value="` + main_price + `" tabindex="` + c + `">
                        <input type="hidden" value="` + main_price + `">
                    </td>
                    <td>
                        <input type="number" step="any" oninput ="bbb(` + c + `)" id="totprice` + c + `" class="form-control totprice" value="` + main_price + `">
                    </td> 
                    <td <?php echo $c_tarikh_inqiza; ?>>
                        <input type="text" class="form-control" value="` + JSON.parse(data1)[0].date + `">
                    </td> 
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="number" step="any" name="c_discount` + c + `" required id="ctrl-c_discount` + c + `" class="form-control ctrl-c_discount" counter="` + c + `" value="0" oninput ="aaa(` + c + `)">
                        <input hidden type="number" step="any" required id="ctrl-tot_c_discount` + c + `" class="form-control ctrl-tot_c_discount" value="0">
                    </td>
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="text"  id="totfinal` + c + `" class="form-control totfinal" readonly value="` + JSON.parse(data1)[0].price + `">
                    </td>
                    <td <?php echo $c_sahm_karmand; ?>>
                        <input type="number" value = "` + general_discount_visitor + `" step="any" oninput ="aaa(` + c + `)" name="visitor_discount` + c + `" required id="visitor_discount` + c + `" class="form-control visitor_discount" >
                    </td>
                    <td <?php echo $c_sahm_karmand; ?>>
                        <input type="number" step="any" value="` + total_visitor_discount + `" id="total_visitor_discount` + c + `" class="form-control total_visitor_discount" readonly >
                    </td>
                    <td hidden>
                        <input type="text" step="any" name="price_tamam` + c + `" class="form-control" readonly value="` + JSON.parse(data1)[0].last_price + `">
                    </td>

                    <td <?php echo $c_kameshan; ?>>
                        <input type="number" value="0" step="any" oninput ="aaa(` + c + `)" name="cust_kameshan` + c + `" required id="cust_kameshan` + c + `" class="form-control cust_kameshan">
                    </td>
                    <td <?php echo $c_kameshan; ?>>
                        <input type="number" step="any" value="0" id="total_cust_kameshan` + c + `" class="form-control total_cust_kameshan" readonly >
                    </td>

                    <td <?php echo $c_price_tamam; ?>>
                        <input  type="number" step="any" oninput ="aaa(` + c + `)" name="buy_price` + c + `" required id="ctrl-buy_price` + c + `" class="form-control ctrl-buy_price" value="` + main_buy_price + `">
                        <input  type="hidden" value="` + main_buy_price + `">
                    </td>

                    <td <?php echo $c_omda_parchon; ?>>
                        <input type="number" step="any" class="form-control pesh_amount" name="pesh_amount` + c + `" readonly  value="` + main_amount + `" id="pesh_amount` + c + `" required>
                    </td>
                    <td <?php echo $c_omda_parchon; ?>>
                        <input class="form-control"type="text" value="` + JSON.parse(data1)[0].type + `" readonly >
                    </td>
                </tr>`);

                $("#amounta" + c).focus().select();

                rate_one_row(c);
                calc_total();
                calc_payment();
                document.getElementById("total_element").value = c;
                $("#display div").remove();
            }
        })
        document.getElementById("search_text").value = "";

        var total_count = parseInt($('#total_count').val());
        total_count += 1;
        document.getElementById("total_count").value = total_count;
    }

    function new_row_kashi(num) {
        var data1 = null;
        var c = parseInt($('#total_element').val());
        c = c + 1;
        $ss = num;
        $.ajax({
            url: 'test3.php?link=' + $ss,
            type: 'GET',
            data: data1,
            success: function(data1) {
                var general_discount_visitor = parseFloat($("#total_discount").val());
                var price = JSON.parse(data1)[0].price;
                var total_visitor_discount = (price * general_discount_visitor) / 100;
                $("#table_kashi tbody").prepend(
                    `<tr id="row` + c + `">
                    <td>
                        <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(` + c + `)" id="remove_row` + c + `">
                            <i class="fas fa-trash" style="font-size:15px;"></i>
                        </a>
                    </td>
                    <td>
                        <input type="text" class="form-control" readonly value="` + JSON.parse(data1)[0].stock_name + `">
                        <input hidden type="text" class="form-control" readonly name="barcode` + c + `" value="` + JSON.parse(data1)[0].id + `">
                    </td>
                    <td>
                        <input class="form-control" type="text" value="` + JSON.parse(data1)[0].name + `" readonly >
                    </td>
                    <td>
                        <input type="number" step="any" name="amounta` + c + `" id="amounta` + c + `" oninput="aaa(` + c + `)" counter="` + c + `" value="0" required class="form-control ctrl-amounta">
                    </td>
                    <td>
                        <input type="text" name="type_frosh` + c + `" id="type_frosh` + c + `" value="` + JSON.parse(data1)[0].type + `" required class="form-control ctrl-type_frosh">
                    </td>
                    <td>
                        <input type="number" step="any" oninput ="aaa(` + c + `)" name="price` + c + `" required id="ctrl-price` + c + `" class="form-control ctrl-price" value="` + JSON.parse(data1)[0].price + `">
                    </td>
                    <td hidden>
                        <input  type="number" step="any" oninput ="aaa(` + c + `)" name="buy_price` + c + `" required id="ctrl-buy_price` + c + `" class="form-control ctrl-buy_price" value="` + JSON.parse(data1)[0].buy_price + `">
                    </td>
                    <td>
                        <input type="text" oninput ="bbb(` + c + `)" id="totprice` + c + `" class="form-control totprice" value="` + JSON.parse(data1)[0].price + `" readonly>
                    </td> 
                    <td hidden>
                        <input type="number" step="any" name="c_discount` + c + `" required id="ctrl-c_discount` + c + `" class="form-control ctrl-c_discount" value="0" oninput ="aaa(` + c + `)">
                        <input hidden type="number" step="any" required id="ctrl-tot_c_discount` + c + `" class="form-control ctrl-tot_c_discount" value="0">
                    </td>
                    <td hidden>
                        <input type="text" id="totfinal` + c + `" class="form-control totfinal" readonly value="` + JSON.parse(data1)[0].price + `">
                    </td>  
                    <td hidden>
                        <input type="number" value = "` + general_discount_visitor + `" step="any" oninput ="aaa(` + c + `)" name="visitor_discount` + c + `" required id="visitor_discount` + c + `" class="form-control visitor_discount" >
                    </td>
                    <td hidden>
                        <input type="number" step="any" value="` + total_visitor_discount + `" id="total_visitor_discount` + c + `" class="form-control total_visitor_discount" readonly >
                    </td>  
                    <td hidden>
                        <input class="form-control"type="text" value="` + JSON.parse(data1)[0].type + `" readonly >
                    </td>
                    <td  hidden>
                        <input type="text" step="any" name="price_tamam` + c + `" class="form-control" readonly value="` + JSON.parse(data1)[0].last_price + `">
                    </td>
                    
                    <td>
                        <input type="number" step="any" class="form-control kashi_amount" oninput ="aaa_kashi(` + c + `)" id="kashi_amount` + c + `"  required>
                    </td>
                    <td>
                        <input type="number" step="any" class="form-control kartan_amount" oninput ="aaa_kashi(` + c + `)" id="kartan_amount` + c + `" vlaue="0" required>
                    </td>
                    <td>
                        <input type="number" step="any" class="form-control pallet_amount" id="pallet_amount` + c + `" oninput ="aaa_kashi(` + c + `)" required vlaue="0">
                        <input hidden type="number" class="form-control height" id="height` + c + `" value="` + JSON.parse(data1)[0].height + `">
                        <input hidden type="number" class="form-control width" id="width` + c + `" value="` + JSON.parse(data1)[0].width + `">
                        <input hidden type="number" class="form-control per_cartan" id="per_cartan` + c + `" value="` + JSON.parse(data1)[0].per_cartan + `">
                        <input hidden type="number" class="form-control per_palllet" id="per_palllet` + c + `" value="` + JSON.parse(data1)[0].per_palllet + `">
                    </td>
                    <td>
                        <input type="number" step="any" class="form-control pesh_amount" name="pesh_amount` + c + `" counter="` + c + `" id="pesh_amount` + c + `" required>
                    </td>
                </tr>`);
                calc_total();
                calc_payment();
                document.getElementById("total_element").value = c;
                $("#display_kashi option").remove();
            }
        })
        document.getElementById("search_kashi").value = "";
        var total_count = parseInt($('#total_count').val());
        total_count += 1;
        document.getElementById("total_count").value = total_count;
    }

    $(document).on('change keyup', '#rate', function() {
        rate_all_row();
    })

    $(document).on('input', '.kartan_qty', function() {
        var counter = $(this).attr('counter');
        var kartan_qty = $(this).val();
        var amount2 = $(this).next().val();
        $('#amounta' + counter).val(kartan_qty * amount2);
        aaa(counter);
    })

    $(document).on('input', '#table_kashi .ctrl-amounta', function() {
        var counter = $(this).attr('counter');
        $('#table_kashi #pesh_amount' + counter).val($(this).val());
    });

    function rate_all_row() {

        $('.ctrl-price').each(function(index) {
            if ($('.currency_id').eq(index).val() == 3) {
                var price = $(this).next().val() * $('#rate').val();
                $(this).val(price.toFixed(5));
            }
        })
        $('.ctrl-buy_price').each(function(index) {
            if ($('.currency_id').eq(index).val() == 3) {
                var price = $(this).next().val() * $('#rate').val();
                $(this).val(price.toFixed(2));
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

    $(document).ready(function() {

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
            }
        });

        $('#total_element').val(0);
        var data0 = null;

        $("#search_cust").keyup(function() {
            $ss = $(this).val();

            $.ajax({
                url: 'test4.php?link=' + $ss,
                type: 'GET',
                data: data0,
                success: function(data0) {
                    $("#ctrl-cid option").remove();
                    for (var i = 0; i < data0.length; i++) {
                        $('#ctrl-cid').append('<option  value=' + JSON.parse(data0)[i].id + ' >' + JSON.parse(data0)[i].name + '- دخل (' + JSON.parse(data0)[i].visitor_name + ')</option>');
                    }
                }
            })
        });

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
                            $('#display').append('<div class="option px-3 py-2" onclick="new_row(`' + JSON.parse(data)[i].id + '`)"  style =' + $text + ' data-value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - ' + JSON.parse(data)[i].amount_label + ' (' + amount + ' ' + JSON.parse(data)[i].type + ') ' + last_buy_price + ' تفصیل (' + JSON.parse(data)[i].detail + ')</div>');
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
                        $('#display_kashi').append('<option class="px-3 py-2" onclick="new_row_kashi(' + JSON.parse(data)[i].id + ')"  style =' + $text + ' value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - تعداد (' + JSON.parse(data)[i].amount + ')- ابعاد (' + JSON.parse(data)[i].height + ' * ' + JSON.parse(data)[i].width + ' )</option>');
                    }
                }
            })
        });

    });

    customer_balance();
    $(document).on('change input', '#ctrl-cid, #search_cust', function() {
        customer_balance();
    });

    function customer_balance() {
        var id = $('#ctrl-cid').val();
        $.ajax({
            url: 'customer_balance.php?id=' + id,
            type: 'GET',
            success: function(data) {
                var balance = Number(data).toFixed(2);
                $('#last_loan').val(balance);
            },
            error: function(xhr, status, error) {
                console.log("Error:", error);
                console.log("Status:", status);
                console.log("Response:", xhr.responseText);
            }
        })
    }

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

    $(document).on('keydown', '.ctrl-price', function(e) {
        if (e.key === "Tab" && !e.shiftKey) { // forward tab
            e.preventDefault(); // prevent default tab behavior
            $('#search_text').focus(); // jump to search_text
        }
    });

    function calc_total() {
        var tot = 0;
        $(".totprice").each(function() {
            tot += parseFloat($(this).val());
        });
        $("#calc_total").val(tot.toFixed(2));
        $("#main_calc_total").val(tot.toFixed(2));

        // auto fill rasid --------------------------
        // $("#payment").val(tot.toFixed(2));

        var tot_kameshan = 0;
        $(".total_cust_kameshan").each(function() {
            tot_kameshan += parseFloat($(this).val());
        });
        $("#total_kameshan").val(tot_kameshan.toFixed(2));

        var tot2 = 0;
        $(".ctrl-tot_c_discount").each(function() {
            tot2 += parseFloat($(this).val());
        });
        $("#calc_tot_discount").val(tot2.toFixed(2));

        var last_loan = parseFloat($("#last_loan").val());
        var total = last_loan + tot - tot2;
        $("#total_mamela").val(total.toFixed(2));

        var tot1 = 0;
        $(".total_visitor_discount").each(function() {
            tot1 += parseFloat($(this).val());
        });
        $("#calc_discount").val(tot1.toFixed(2));
        extra_price();
    }

    function bbb(num) {
        var a = parseFloat(document.getElementById("amounta" + num).value);
        var b = parseFloat(document.getElementById("totprice" + num).value);
        var c = b / a;
        document.getElementById("ctrl-price" + num).value = c.toFixed(5);
        calc_total();
        calc_payment();
    }

    function aaa(num) {

        //calculate total price
        var a = parseFloat(document.getElementById("amounta" + num).value);
        var b = parseFloat(document.getElementById("ctrl-price" + num).value);
        var c = a * b;
        document.getElementById("totprice" + num).value = c.toFixed(2);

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

        //calculate customer kameshan  cust_kameshan
        var kamaeshan = parseFloat((document.getElementById("cust_kameshan" + num)?.value) || 0);
        var c = a * kamaeshan;
        var el = document.getElementById("total_cust_kameshan" + num);
        if (el) {
            el.value = c.toFixed(2);
        }

        //add pesh amount
        var pesh_amount = a;
        var sub_amount = document.getElementById("type_frosh" + num).value || 1;
        if (sub_amount.includes(',')) {
            sub_amount = sub_amount.split(',')[0];
            pesh_amount = a / sub_amount;
            pesh_amount = pesh_amount.toFixed(2);
        }
        document.getElementById("pesh_amount" + num).value = pesh_amount;

        calc_total();
        calc_payment();
        calc_kashi(num);
    }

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

    function calc_kashi(num) {
        var amounta = parseFloat($('#amounta' + num).val());
        var height = parseFloat($('#height' + num).val());
        var width = parseFloat($('#width' + num).val());
        var per_cartan = parseFloat($('#per_cartan' + num).val());
        var per_palllet = parseFloat($('#per_palllet' + num).val());
        if (height != 0 && width != 0) {
            var kashi_amount = amounta / (height * width);
            var cartan_amount = kashi_amount / per_cartan;
            var palllet_amount = cartan_amount / per_palllet;
            var f_pallet_amount = Math.floor(palllet_amount);
            var d_kartan_amount = (palllet_amount - f_pallet_amount) * per_palllet;
            var f_kartan_amount = Math.floor(d_kartan_amount);
            var f_kashi_amount = parseFloat((d_kartan_amount - f_kartan_amount) * per_cartan);

            $('#pallet_amount' + num).val(f_pallet_amount.toFixed(1));
            $('#kartan_amount' + num).val(f_kartan_amount.toFixed(1));
            $('#kashi_amount' + num).val(f_kashi_amount.toFixed(1));
        }
    }

    function aaa_kashi(num) {

        var height = parseFloat($('#height' + num).val());
        var width = parseFloat($('#width' + num).val());
        var per_cartan = parseFloat($('#per_cartan' + num).val());
        var per_palllet = parseFloat($('#per_palllet' + num).val());
        var pallet_amount = parseFloat($('#pallet_amount' + num).val());
        var kartan_amount = parseFloat($('#kartan_amount' + num).val());
        var kashi_amount = parseFloat($('#kashi_amount' + num).val());

        var p_m2 = ((height * width) * per_cartan) * per_palllet;
        var c_m2 = (height * width) * per_cartan;
        var k_m2 = height * width;

        var tot_amounta = (pallet_amount * p_m2) + (kartan_amount * c_m2) + (kashi_amount * k_m2);

        $('#amounta' + num).val(tot_amounta.toFixed(2));

        $('#totprice' + num).val((parseFloat($('#ctrl-price' + num).val()) * tot_amounta).toFixed(2));

        calc_total();
    }

    function calc_payment() {
        var a = parseFloat(document.getElementById("calc_total").value);
        var b = parseFloat(document.getElementById("calc_tot_discount").value);
        var c = parseFloat(document.getElementById("last_loan").value);
        var d = parseFloat(document.getElementById("ex_bill").value);
        var g = a - b + c + d;
        document.getElementById("total_mamela").value = g.toFixed(2);

        var f = parseFloat(document.getElementById("total_mamela").value);
        var e = parseFloat(document.getElementById("payment").value);

        var h = f - e;
        document.getElementById("loan").value = h.toFixed(2);
    }

    function remove(num) {

        $("#row" + num).remove();
        calc_total();
        calc_payment();

        var total_count = parseInt($('#total_count').val());
        total_count -= 1;
        document.getElementById("total_count").value = total_count;
    }

    $('#discount_amount').keyup(function() {
        var discount = $('#discount_amount').val() * 100 / $('#calc_total').val();
        $('.ctrl-c_discount').each(function() {
            $(this).val(discount);
            aaa($(this).attr('counter'));
        })
    })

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

    $bill_id = $_POST['bill_id'];
    $is_exist = $con->query("select * from orders where bill_id=$bill_id");
    if ($is_exist->num_rows > 0) {
        echo "<script>alert('بل نمبر تکراری است!');</script>";
    }

    $con->begin_transaction();

    $customer = $_POST['cid'];
    $rate = $_POST['rate'];
    $date_meladi = $_POST['date_shamsi'];
    $date_shamsi = $_POST['date_shamsi'];
    $description = $_POST['description'];
    $total_element = $_POST['total_element'];
    $payment = $_POST['payment'];
    $dakhl = $_POST['dakhl'];
    $total_general_discount = $_POST['total_general_discount'];
    $status = $_POST['status'];
    $ex_bill = $_POST['ex_bill'];
    $extra_price = $_POST['extra_price'];
    $u_id = $_SESSION['u_id'];

    $timedaqiq = new DateTime();
    $timedaqiq->setTimezone(new DateTimeZone('Asia/Kabul'));
    $timedaqiq = $timedaqiq->format('Y-m-d H:i:s');

    is_dir('../../assets/file') || mkdir('../../assets/file', 0755, true);
    move_uploaded_file($_FILES['file']['tmp_name'], '../../assets/file/' . $_FILES['file']['name']);
    $file = $_FILES['file']['name'];

    $query1 = "insert into orders  values(
                    NULL,
                    '$customer',
                    '$rate',
                    '$date_meladi',
                    '$date_shamsi',
                    '$dakhl',
                    0,
                    '$total_general_discount',
                    '$description',
                    '$status',
                    '$timedaqiq',
                    '$bill_id',
                    '0',
                    '$u_id',
                    0,
                    0,
                    '$file',
                    '$extra_price',0)";
    $result1 = mysqli_query($con, $query1);

    $query2 = "SELECT id from orders order by id DESC limit 1";
    $result2 = mysqli_query($con, $query2);
    $row = mysqli_fetch_assoc($result2);
    $oid = $row['id'];

    if ($oid) {
        for ($i = 1; $i <= $total_element; $i++) {

            if (isset($_POST['barcode' . $i])) {
                $barcode = $_POST['barcode' . $i];
                $amounta = $_POST['amounta' . $i];
                $type_frosh = strpos($_POST['type_frosh' . $i], ',') ? explode(',', $_POST['type_frosh' . $i])[1] : $_POST['type_frosh' . $i];
                $price = $_POST['price' . $i];
                $discount = $_POST['visitor_discount' . $i];
                $buy_price = $_POST['buy_price' . $i];
                $c_discount = $_POST['c_discount' . $i];
                $pesh_amount = $_POST['pesh_amount' . $i];
                $cust_kameshan = isset($_POST['cust_kameshan' . $i]) ? $_POST['cust_kameshan' . $i] : 0;
                isset($_POST['checkbox' . $i]) ? $checkbox = 1 : $checkbox = 0;
                $query3 = "insert into order_details values(NULL,'$oid','$amounta','$barcode', '$amounta','$buy_price','$price','$discount','$c_discount','$pesh_amount','1','$type_frosh','$cust_kameshan','$checkbox')";
                $result3[] = mysqli_query($con, $query3);

                if ($status == 2 || $status == 3) {
                    $query5 = "update items set amount=amount+'$pesh_amount' where id ='$barcode'";
                    $result5[] = mysqli_query($con, $query5);
                } else if ($status == 1 || $status == 0) {
                    $query5 = "update items set amount=amount-'$pesh_amount' where id ='$barcode'";
                    $result5[] = mysqli_query($con, $query5);
                }

                if ($status == 3) {

                    $query4 = "select * from items where id='$barcode'";
                    $result4 = mysqli_query($con, $query4);
                    $row4 = mysqli_fetch_assoc($result4);
                    $last_amount = $row4['amount'];
                    $last_buy_price = $row4['buy_price'];

                    if (($last_amount + $pesh_amount) == 0) {
                        $final_rate = $buy_price;
                    } else {
                        $final_rate = (($last_amount * $last_buy_price) + ($pesh_amount * $buy_price)) / ($last_amount + $pesh_amount);
                    }
                    $query5 = "update items set buy_price = '$final_rate' where id ='$barcode'";
                }
            }
        }
    }

    if ($payment != 0) {
        $pay_type;
        if ($status == 0 || $status == 1) {
            $pay_type = 0;
        } else if ($status == 2 || $status == 3) {
            $pay_type = 2;
        }
        $query = "insert into receipts  values(
            NULL ,
            'رسید مربوط بل نمبر.$oid',
            '$date_meladi', 
            '$date_shamsi',
            '$customer',
            '$payment',$oid,'$pay_type','$dakhl','$timedaqiq'
            )";
        $result6 = mysqli_query($con, $query);

        if (!empty($result1) and !empty($result3) and !empty($result5) and !empty($result6)) {
            $con->commit();
        } else {
            $con->rollback();
        }
    }

    if ($total_general_discount != 0) {

        $query = "insert into emp_salary  values(
            NULL ,
            '$total_general_discount',
            '$date_shamsi',
            'فیصدی از بل نمبر.$oid',
            '$dakhl',
            '0','$oid', '', '', 1, 0
            )";
        $result7 = mysqli_query($con, $query);

        if (!empty($result1) and !empty($result3) and !empty($result5) and !empty($result7)) {
            $con->commit();
        } else {
            $con->rollback();
        }
    }

    if ($ex_bill != 0) {
        $query = "insert into receipts  values(
            NULL ,
            'مصرف مربوط بل نمبر.$oid',
            '$date_meladi',
            '$date_shamsi',
            '$customer',
            '$ex_bill','$oid',2,'$dakhl','$timedaqiq'
            )";
        $result6 = mysqli_query($con, $query);

        if (!empty($result1) and !empty($result3) and !empty($result5) and !empty($result6)) {
            $con->commit();
        } else {
            $con->rollback();
        }
    }

    if (!empty($result1) and !empty($result3) and !empty($result5)) {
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
}
?>