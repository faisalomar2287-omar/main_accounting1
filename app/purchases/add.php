<?php

ob_start();
session_start();
$_SESSION['title'] = 'خرید';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

$cid = $_GET['id'];
$query = "select * from companies where id ='$cid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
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
            <div><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="Pinar brand_color">افزودن خرید جدید</div>
        </h5>
        <div><button class="btn btn-sm btn-secondary no_print" data-bs-toggle="modal" data-bs-target="#expenditures">لیست مصارف</button></div>
    </div>

    <form method="post" enctype="multipart/form-data">

        <div class="modal fade overflow-auto" id="expenditures" method="post">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content bg-light">
                    <div class="modal-body pt-4">
                        <div class="d-flex justify-content-between">
                            <div><button type="button" class="btn btn-success add_expenditure">افزودن مصرف</button></div>
                            <div><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button></div>
                        </div>
                        <hr>
                        <div class="expenditure_list"></div>
                        <div class="total_expenditures bg-white fw-bold p-2 rounded-2 border d-flex justify-content-center gap-2">
                            <div>مجموع مصارف:</div>
                            <div>0</div>
                        </div>
                        <input type="hidden" id="counter" name="counter" value="0">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg col-md col-12"><input type="text" placeholder="شماره بل را وارد کنید" name="bill_id" class="form-control"></div>
            <div class="col-lg col-md col-12">
                <select required name="cid" class="form-select">
                    <option value="">یک مقدار را انتخاب کنید</option>
                    <?php $query = "select * from companies";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $_GET['id']) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                    } ?>
                </select>
            </div>
            <div class="col-lg col-md col-12"><input value="<?php echo toShamsi(date("Y-m-d")); ?>" class="form-control" required type="text" name="date_meladi"></div>
            <div class="col-lg col-md col-12">
                <select class="form-select" name="currency" id="currency">
                    <option value="<?php echo $cur_id; ?>"><?php echo $currency; ?></option>
                </select>
            </div>
            <div class="col-lg col-md col-12">
                <select name="status" id="status" class="form-select">
                    <option value="0">خرید‌عادی</option>
                    <option value="1">پیش خرید</option>
                    <option value="2">مستردی</option>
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
                        <th class="item_name_width">نام جنس</th>
                        <th>مقدار</th>
                        <th>واحد جنس</th>
                        <th>قیمت خرید</th>
                        <th <?php echo $c_takhfif_frosh; ?>> تخفیف % </th>
                        <th <?php echo $c_takhfif_frosh; ?>> قیمت نهایی </th>
                        <th>قیمت مجموعی</th>
                        <th <?php echo $c_tarikh_inqiza; ?>>تاریخ انقضاء </th>
                        <th>تعیین قیمت تمام شد </th>
                        <th <?php echo $c_omda_parchon; ?>>ضایعات</th>
                        <th <?php echo $c_omda_parchon; ?>>تعداد در موجودی </th>
                        <th <?php echo $c_omda_parchon; ?>>واحد در موجودی </th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="row">

            <div class="form-floating col-lg col-md-3 col-12 c_masraf">
                <input type="number" oninput="calc_masraf()" step="any" id="c_masraf" value="0" class="form-control" name="c_masraf" placeholder="">
                <label for="c_masraf">مصارف متفرقه کمپنی</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" oninput="bi_masraf()" step="any" id="b_masraf" value="0" class="form-control" name="b_masraf" placeholder="">
                <label for="b_masraf">مصارف بیرونی</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" id="calc_total" value="0" readonly class="form-control back" placeholder="">
                <label for="calc_total">مجموعه</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" name="payment" oninput="calc_payment()" id="payment" value="0" class="form-control" placeholder="">
                <label for="payment">مقدار رسید</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <input type="number" step="any" name="loan" id="loan" readonly value="0" class="form-control back" placeholder="">
                <label for="loan">مقدار باقی</label>
            </div>

            <div class="form-floating col-lg col-md-3 col-12">
                <select required name="dakhl" class="form-select" id="dakhl">
                    <?php
                    $query = "select * from employees where (status = 1 or status = 3) and fname = '$cur_id'";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
                <label for="dakhl" class="form-label">انتخاب دخل</label>
            </div>

            <input id="total_element" value="0" name="total_element" hidden placeholder="">

            <div class="col-lg-2 col-md-2 col-12 p-1">
                <div class="border rounded-1 bg-white h-100 d-flex align-items-center justify-content-evenly flex-wrap">
                    <span>اعمال قیمت تمام شد</span>
                    <input type="checkbox" checked name="edit_final_price" class="form-check-input">
                </div>
            </div>
            <div class="col-lg-1 col-md-2 col-12"><input type="submit" name="submit" value="ذخیره" class="btn btn-primary h-100"></div>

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

    $('#status').change(function() {
        if ($(this).val() == 2) {
            $('.c_masraf').hide();
            $('.c_masraf input').val(0);
        } else {
            $('.c_masraf').show();
        }
    })

    $(document).on('change', '#file', function() {
        $(this).next().text('فایل انتخاب شد');
        $(this).next().removeClass('btn-secondary');
        $(this).next().addClass('btn-success');
    })

    $('#total_element').val(0);
    var data = null;

    $("#search_text").keyup(function() {
        $ss = $(this).val();
        if ($ss == "") {
            $("#display div").remove();
        } else if ($ss != "") {
            $.ajax({
                url: 'test2.php?link=' + $ss,
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#display div").remove();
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

                        $('#display').append('<div class="option py-2 px-3" onclick= "new_row(' + JSON.parse(data)[i].id + ')"  style =' + $text + ' value=' + JSON.parse(data)[i].id + '>' + JSON.parse(data)[i].name + ' گدام (' + JSON.parse(data)[i].stock_name + ') تعداد (' + JSON.parse(data)[i].amount + ')</div>');
                    }
                }
            })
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

    $(document).on('keydown', '.ctrl-price', function(e) {
        if (e.key === "Tab" && !e.shiftKey) { // forward tab
            e.preventDefault(); // prevent default tab behavior
            $('#search_text').focus(); // jump to search_text
        }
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
                $("#table_tr tbody").prepend(
                    `<tr id="row` + c + `">
                    <td <?php echo $c_checkbox; ?>>
                        <input type="checkbox" name="checkbox` + c + `" class="form-check-input" value="1">
                    </td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-danger remove_row" onclick="remove(this)" id="remove_row` + c + `"><i class="fas fa-trash"></i></a>
                     </td>
                    <td>
                        <input type="text" class="form-control" readonly name="barcode` + c + `" value="` + JSON.parse(data1)[0].id + `">
                     </td>
                    <td class="item_name_width">
                        <input class="form-control"type="text" value="` + JSON.parse(data1)[0].name + `" readonly >
                    </td>
                     <td>
                        <input type="number" step="any" name="amount` + c + `" id="ctrl-amount` + c + `" oninput ="aaa(` + c + `)" value="1" required class="form-control ctrl-amount" tabindex="` + c + `">
                     </td>
                    <td>
                        <input type="text" step="any" name="typek` + c + `" id="ctrl-typek` + c + `" value="` + JSON.parse(data1)[0].type + `"  required class="form-control ctrl-typek" tabindex="` + c + `">
                    </td>
                    <td>
                        <input type="number" step="any" oninput ="aaa(` + c + `)" name="price` + c + `" required id="ctrl-price` + c + `" class="form-control ctrl-price" tabindex="` + c + `">
                    </td>
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="number" step="any" oninput ="aaa(` + c + `)" name="discount` + c + `" required  id="ctrl-discount` + c + `" class="form-control ctrl-discount"   value="0">
                    </td>   
                    <td <?php echo $c_takhfif_frosh; ?>>
                        <input type="number" step="any" oninput ="" name="final_price` + c + `" required readonly  id="final_price` + c + `" class="form-control ctrl-final_price" value="0">
                    </td>
                    <td>
                        <input type="text" required name="totalprice` + c + `" id="totprice` + c + `" class="form-control totprice" oninput ="bbb(` + c + `)">
                    </td>
                    <td <?php echo $c_tarikh_inqiza; ?>>
                        <input type="text"  name="expire_date` + c + `" value="` + JSON.parse(data1)[0].date + `" class="form-control">
                    </td>
                    <td>
                        <input type="number" step="any" required name="price_tamam` + c + `" id="price_tamam` + c + `"  class="price_tamam form-control" value="">
                    </td>
                    <td <?php echo $c_omda_parchon; ?>>
                        <input class="form-control waste" oninput ="aaa(` + c + `)" type="number" step="any" id="waste` + c + `">
                    </td>
                    <td <?php echo $c_omda_parchon; ?>>
                        <input class="form-control pesh_amount"  type="number" step="any" value="1" id="pesh_amount` + c + `" name="pesh_amount` + c + `" >
                    </td>
                    <td <?php echo $c_omda_parchon; ?>>
                        <input class="form-control"type="text" value="` + JSON.parse(data1)[0].type + `" readonly >
                    </td>
                </tr>`
                )
                $("#display option").remove();
                $("#ctrl-amount" + c).focus().select();
                c++;
                calc_total();
                calc_payment();
                document.getElementById("total_element").value = c;
                $("#display div").remove();
            }
        })
    }

    function calc_total() {
        var tot = 0;
        $(".totprice").each(function() {
            tot += parseFloat($(this).val());
        });
        var discount = $("#discount").val();
        $("#calc_total").val(tot);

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

    function bi_masraf() {

        var calc_total = document.getElementById("calc_total").value;
        var b_masraf = document.getElementById("b_masraf").value;
        var percent = (b_masraf * 100) / calc_total;

        $('.price_tamam').each(function(index) {

            var ctrl_price = $(".ctrl-price").eq(index).val();
            var price_tamam = Number(ctrl_price) + ((ctrl_price * percent) / 100);

            $(this).val(price_tamam.toFixed(2));
        })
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
</script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {

    $con->begin_transaction();

    $bill_id = $_POST['bill_id'];
    $company = $_POST['cid'];
    $date_meladi = $_POST['date_meladi'];
    $date_shamsi = $_POST['date_meladi'];
    $total_element = $_POST['total_element'];
    $status = $_POST['status'];
    $c_masraf = $_POST['c_masraf'];
    $payment = $_POST['payment'];
    $dakhl = $_POST['dakhl'];
    $currency = $_POST['currency'];

    is_dir('../../assets/file') || mkdir('../../assets/file', 0755, true);
    move_uploaded_file($_FILES['file']['tmp_name'], '../../assets/file/' . $_FILES['file']['name']);
    $file = $_FILES['file']['name'];

    $query1 = "insert into purchase  values(NULL ,'$bill_id','$date_meladi','$date_shamsi','$company','$c_masraf','$status','$file')";
    $result1 = mysqli_query($con, $query1);


    $query2 = "SELECT  id from purchase order by id DESC limit 1";
    $result2 = mysqli_query($con, $query2);
    $row = mysqli_fetch_assoc($result2);
    $purchase_id = $row['id'];


    if ($purchase_id) {

        for ($i = 1; $i < $total_element; $i++) {

            if (isset($_POST['barcode' . $i])) {
                $barcode = $_POST['barcode' . $i];
                $amount = $_POST['amount' . $i];
                $price = $_POST['price' . $i];
                $discount = $_POST['discount' . $i];
                $final_price = $_POST['final_price' . $i];
                $expire_date = $_POST['expire_date' . $i];
                $price_tamam = $_POST['price_tamam' . $i];
                $pesh_amount = $_POST['pesh_amount' . $i];
                $typek = $_POST['typek' . $i];
                isset($_POST['checkbox' . $i]) ? $checkbox = 1 : $checkbox = 0;

                if ($status == 0) {


                    $query4 = "select * from items where id='$barcode'";
                    $result4 = mysqli_query($con, $query4);
                    $row4 = mysqli_fetch_assoc($result4);

                    $last_amount = $row4['amount'];
                    $last_buy_price = $row4['buy_price'];

                    if (($last_amount + $pesh_amount) == 0) {
                        $final_rate = $price_tamam;
                    } else {
                        $final_rate = (($last_amount * $last_buy_price) + ($pesh_amount * $price_tamam)) / ($last_amount + $pesh_amount);
                    }

                    $edit_price = isset($_POST['edit_final_price']) ? ",buy_price = '$final_rate'" : '';
                    $query5 = "update items set amount = amount + '$pesh_amount', date = '$expire_date' $edit_price where id ='$barcode'";
                    $result5[] = mysqli_query($con, $query5);
                } else if ($status == 1) {
                    $edit_price = isset($_POST['edit_final_price']) ? ",buy_price = '$price_tamam'" : '';
                    $query5 = "update items set amount = amount + '$pesh_amount' $edit_price where id ='$barcode'";
                    $result5[] = mysqli_query($con, $query5);
                } else if ($status == 2) {
                    $query5 = "update items set amount = amount - '$pesh_amount' where id ='$barcode'";
                    $result5[] = mysqli_query($con, $query5);
                }


                $query3 = "insert into purchase_details values(NULL,'$barcode','$amount', '$price','$discount','$purchase_id','$final_price','$expire_date','$price_tamam',0,'$pesh_amount','$status','$typek','$checkbox')";
                $result3[] = mysqli_query($con, $query3);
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
                $purchase_id,
                '" . $_POST["dakhl$i"] . "')");
            }
        }
    }



    if ($payment != 0) {
        $query = "insert into purchase_reciepts  values(
            NULL ,
            'مربوط بل نمبر.$bill_id',
            '$payment',
            '$date_meladi',
            '$date_shamsi',
            '$company',
            '$purchase_id','raft','$dakhl'
            )";
        $result6 = mysqli_query($con, $query);

        if (!empty($result1) and !empty($result3) and !empty($result5) and !empty($result6)) {
            $con->commit();
        } else {
            $con->rollback();
        }
    }
    if ($c_masraf != 0) {
        $query = "insert into company_expans values(
            NULL ,
            '$bill_id',
            '$c_masraf',
            '$date_meladi',
            '$company',
            '$purchase_id',
            'c_amad'
            )";
        $result7 = mysqli_query($con, $query);
        if (!empty($result1) and !empty($result3) and !empty($result5) and !empty($result7)) {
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