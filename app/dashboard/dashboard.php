<?php

session_start();
$_SESSION['title'] = 'داشبورد';
include('../home/menu.php');

$reminder_qty = $con->query("select ifnull(count(reminder_id),0) as qty from reminder
where date<='" . toShamsi(date('Y-m-d')) . "' and  status=1")->fetch_assoc()['qty'];

?>

<div class="box">

    <div class="row">
        <div class="col-lg-6 col-12 px-2 fixed_font_size">
            <div class="bg-white rounded-3 shadow-sm p-4 pb-0">
                <h4 class="text-secondary Pinar">به دیتابیس حسابداری ریـــان</h4>
                <div class="d-flex justify-content-between pt-1">
                    <h2 class="brand_color">خوش آمدید!</h2>
                    <div class="dashboard_img"><img src="../../assets/image/user.png"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12 px-2">
            <div class="bg-white rounded-3 shadow-sm p-3">
                <div>
                    <h1 class="text-center Pinar clock_font" id="clock"></h1>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <div><?php print date('Y-m-d'); ?></div>
                        <div><?php print toShamsi(date('Y-m-d')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <form class="modal fade overflow-auto" id="filter_date" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="my-2 d-flex gap-2">
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('2000-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="button" class="fit-content btn btn-sm btn-primary" data-bs-dismiss="modal" id="filter_date_btn">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2">
        <div>
            <div class="Pinar btn btn-primary">مجموعه ها</div>
        </div>
        <div>
            <div class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#filter_date">فلتر تاریخ</div>
        </div>
        <div>
            <div class="input-group shadow-sm">
                <span class="input-group-text"><i class="fa-solid fa-money-bill-wave"></i></span>
                <select id="card_currency" class="form-select">
                    <?php $select = $con->query("select * from currency");
                    while ($read = $select->fetch_assoc()) {
                        echo '<option value="' . $read['id'] . '">' . $read['currency'] . '</option>';
                    } ?>
                </select>
            </div>
        </div>
    </div>

    <div class="set_card dnone">
        <div class="row"></div>
    </div>

    <hr>

    <div class="d-flex justify-content-between flex-wrap align-items-center">
        <div class="d-flex flex-wrap gap-2 my-2">
            <div>
                <div class="Pinar btn btn-primary">نمودار ها</div>
            </div>
            <div>
                <div class="input-group shadow-sm">
                    <span class="input-group-text"><i class="fa-solid fa-chart-simple"></i></span>
                    <select id="type" class="form-select">
                        <option value="normal_purchase">خرید از کمپنی</option>
                        <option value="rejected_purchase">مستردی به کمپنی</option>
                        <option value="purchase_reciepts_amad">آمد پول از کمپنی</option>
                        <option value="purchase_reciepts_raft">رفت پول به کمپنی</option>
                        <option value="normal_order">فروشات به مشتریان</option>
                        <option value="rejected_order">مستردی/خرید از مشتریان</option>
                        <option value="order_receipts_amad">آمد پول از مشتریان</option>
                        <option value="order_receipts_raft">رفت پول به مشتریان</option>
                        <option value="expenditures_in">عواید متفرقه</option>
                        <option value="expenditures_out">مصارف متفرقه</option>
                        <option value="emp_salary">معاشات اجرا شده</option>
                        <option value="emp_payments">معاشات پرداخت شده</option>
                    </select>
                </div>
            </div>
            <div>
                <div class="input-group shadow-sm">
                    <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                    <input type="number" id="year" class="form-control ltr" value="<?php echo explode('-', toShamsi(date('Y-m-d')))[0]; ?>">
                </div>
            </div>
            <div>
                <div class="input-group shadow-sm">
                    <span class="input-group-text"><i class="fa-solid fa-money-bill-wave"></i></span>
                    <select id="currency" class="form-select">
                        <?php $select = $con->query("select * from currency");
                        while ($read = $select->fetch_assoc()) {
                            echo '<option value="' . $read['id'] . '">' . $read['currency'] . '</option>';
                        } ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="my-2">
            <a href="../reminder/list.php" class="d-flex gap-2 btn <?php $reminder_qty == 0 ? print 'btn-primary' : print 'btn-danger'; ?>">
                <span>یادآور</span>
                <b><?php echo $reminder_qty; ?></b>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3 shadow-sm p-2 mx-2">
        <div class="overflow-auto d-flex justify-content-between align-items-end gap-2 p-2 set_bar" style="height: 350px;">

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>حمل</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>ثور</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>جوزا</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>سرطان</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>اسد</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>سنبله</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>میزان</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>عقرب</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>قوس</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>جدی</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>دلو</div>
            </div>

            <div class="bar text-center">
                <div></div>
                <div>0</div>
                <div>حوت</div>
            </div>

        </div>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script>
    setInterval(setClock, 1000);
    setClock();

    function setClock() {
        let d = new Date();
        let hours = d.getHours();
        let ampm = '';
        hours >= 12 ? ampm = 'ب.ظ' : ampm = 'ق.ظ';
        let formattedHours = hours % 12 || 12; // Converts 0 to 12
        $('#clock').html('<span class="brand_color">' + formattedHours + '</span><span class="text-black">:</span><span class="brand_color">' + d.getMinutes() + '</span><span class="text-black">:</span><span class="text-secondary">' + d.getSeconds() + '</span> <span class="ampm">' + ampm + '</span>');
    }

    load_bar($('#type').val(), $('#year').val(), $('#currency').val());
    var ajax;
    $(document).on('change keyup', '#type, #year, #currency', function() {
        if (ajax) {
            ajax.abort();
        }
        load_bar($('#type').val(), $('#year').val(), $('#currency').val());
    });

    function load_bar(type, year, currency) {
        ajax = $.ajax({
            type: 'POST',
            url: 'bar.php',
            data: {
                type: type,
                year: year,
                currency: currency
            },
            success: function(msg) {
                $('.set_bar').html(msg);
            },
            error: function() {}
        });
    };



    load_card($('#from_date').val(), $('#to_date').val(), $('#card_currency').val());
    var ajax_card;
    $(document).on('change', '#card_currency', function() {
        if (ajax_card) {
            ajax_card.abort();
        }
        load_card($('#from_date').val(), $('#to_date').val(), $('#card_currency').val());
    });
    $(document).on('click', '#filter_date_btn', function() {
        load_card($('#from_date').val(), $('#to_date').val(), $('#card_currency').val());
    });

    function load_card(from_date, to_date, currency) {
        ajax = $.ajax({
            type: 'POST',
            url: 'card.php',
            data: {
                from_date: from_date,
                to_date: to_date,
                currency: currency
            },
            success: function(msg) {
                $('.set_card > div').html(msg);
            },
            error: function() {}
        });
    };
    
    setTimeout(function(){
        $('.set_card').slideDown('slow');
    },700)
</script>

</body>

</html>