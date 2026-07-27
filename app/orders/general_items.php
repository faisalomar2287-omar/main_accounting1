<?php

session_start();
$_SESSION['title'] = 'گزارش اقلام';
include('../home/menu.php');

$from_date = toShamsi(date('Y-m-d', strtotime('last year')));
$to_date = toShamsi(date('Y-m-d'));
if (isset($_POST['filter'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-clipboard"></i></div>
            <div class="Pinar brand_color">گزارش اقلام</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'گزارش اقلام',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#general_item', skipLastColumns: 0},
                        { selector: '#general_item_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $from_date; ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $to_date; ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                        <div class="col-6 my-1">
                            <select name="type" class="form-select">
                                <option value="all" <?php isset($_POST['type']) ? ($_POST['type'] == 'all' ? print 'selected' : '') : '';  ?>>معاملات</option>
                                <option value="buy" <?php isset($_POST['type']) ? ($_POST['type'] == 'buy' ? print 'selected' : '') : '';  ?>>خرید</option>
                                <option value="sell" <?php isset($_POST['type']) ? ($_POST['type'] == 'sell' ? print 'selected' : '') : '';  ?>>فروش</option>
                            </select>
                        </div>
                        <div class="col-6 my-1">
                            <select name="currency" class="form-select">
                                <option <?php isset($_POST['currency']) ? ($_POST['currency'] == 'all' ? print 'selected' : '') : '';  ?>>همه ارز ها</option>
                                <?php $select = $con->query('select * from currency');
                                while ($row = $select->fetch_assoc()) { ?>
                                    <option <?php isset($_POST['currency']) ? ($_POST['currency'] == $row['currency'] ? print 'selected' : '') : '';  ?>><?php echo $row['currency']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 my-1">
                            <input type="search" name="reference" class="form-control" placeholder="فلتر مرجع" list="reference" <?php isset($_POST['reference']) ? print 'value="' . $_POST['reference'] . '"' : ''; ?> autocomplete="off">
                            <datalist id="reference">
                                <option value="همه مرجع">
                                    <?php $select = $con->query('
                                    select * from (
                                    select name from customers
                                    union all
                                    select name from companies
                                    ) as combined');
                                    while ($row = $select->fetch_assoc()) { ?>
                                <option value="<?php echo $row['name']; ?>" <?php isset($_POST['reference']) ? ($_POST['reference'] == $row['name'] ? print 'selected' : '') : '';  ?>>
                                <?php } ?>
                            </datalist>
                        </div>
                        <div class="col-6 my-1">
                            <input type="search" name="stock" class="form-control" placeholder="فلتر گدام" list="stock" <?php isset($_POST['stock']) ? print 'value="' . $_POST['stock'] . '"' : ''; ?> autocomplete="off">
                            <datalist id="stock">
                                <option value="همه گدام">
                                    <?php $select = $con->query('select * from stock');
                                    while ($row = $select->fetch_assoc()) { ?>
                                <option value="<?php echo $row['name']; ?>" <?php isset($_POST['stock']) ? ($_POST['stock'] == $row['name'] ? print 'selected' : '') : '';  ?>>
                                <?php } ?>
                            </datalist>
                        </div>
                        <div class="col-12 my-1">
                            <input type="search" name="item" class="form-control" placeholder="فلتر اموال" list="item" <?php isset($_POST['item']) ? print 'value="' . $_POST['item'] . '"' : ''; ?> autocomplete="off">
                            <datalist id="item">
                                <option value="همه اموال">
                                    <?php $select = $con->query('select * from items');
                                    while ($row = $select->fetch_assoc()) { ?>
                                <option value="<?php echo $row['name']; ?>" <?php isset($_POST['item']) ? ($_POST['item'] == $row['name'] ? print 'selected' : '') : '';  ?>>
                                <?php } ?>
                            </datalist>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="general_item" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام جنس</th>
                <th>گدام</th>
                <th>نام مرجع</th>
                <th>بل نمبر</th>
                <th>تاریخ شمسی</th>
                <th>تعداد</th>
                <th>واحد</th>
                <th>قیمت</th>
                <th>مجموع</th>
                <th>قیمت تمام شد</th>
                <th>مفاد</th>
                <th>ارز</th>
                <th>نوع معامله</th>
                <th>تفصیل</th>
            </tr>
            <?php

            $sum_buy_afg = 0;
            $sum_buy_kal = 0;
            $sum_buy_dol = 0;

            $sum_amount = 0;

            $sum_sell_afg = 0;
            $sum_sell_kal = 0;
            $sum_sell_dol = 0;

            $sum_profit_afg = 0;
            $sum_profit_kal = 0;
            $sum_profit_dol = 0;

            if (isset($_POST['filter'])) {

                // conditions ------------------------
                $date = "date_shamsi between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                if ($_POST['reference'] == 'همه مرجع') {
                    $reference_cust = '';
                    $reference_comp = '';
                } else {
                    $reference_cust = " where customers.name = '" . $_POST['reference'] . "' ";
                    $reference_comp = " where companies.name = '" . $_POST['reference'] . "' ";
                }
                $_POST['item'] == 'همه اموال' ? $item = '' : $item = "and items.name = '" . $_POST['item'] . "'";
                $_POST['stock'] == 'همه گدام' ? $stock = '' : $stock = "and stock.name = '" . $_POST['stock'] . "'";
                $_POST['currency'] == 'همه ارز ها' ? $currency = '' : $currency = "and currency.currency = '" . $_POST['currency'] . "'";

                // if ($_POST['type']  == 'sell') {
                //     $types = "and types='sell'";
                // } else if ($_POST['type']  == 'buy') {
                //     $types = "and types='buy'";
                // } else {
                //     $types = '';
                // }

                // query --------------------------
                $query = "select *,
                items.name as item_name,
                stock.name as stock_name
                from (

                select
                'sell' as types,
                item_id,
                date_shamsi,
                currency.currency as currency_name,
                customers.name as reference,
                bill_id,
                type_frosh,
                orders.description as tafsel,
                order_details.amount as amounts,
                order_details.price as prices,
                orders.status as statuss,
                order_details.buy_price as price_tamam
                from order_details
                join orders on orders.id=o_id
                join customers on customers.id=orders.customers_id
                join currency on currency.id=customers.type
                $reference_cust $currency

                union all

                select
                'buy' as types,
                item_id,
                date_shamsi,
                currency.currency as currency_name,
                companies.name as reference,
                bill_id,
                typek as type_frosh,
                null as tafsel,
                purchase_details.amount as amounts,
                purchase_details.price as prices,
                purchase.status as statuss,
                price_tamam
                from purchase_details
                join purchase on purchase.id=pid
                join companies on companies.id=purchase.companey_id
                join currency on currency.id=companies.currency
                $reference_comp $currency

                ) as combined
                join items on items.id = item_id
                join stock on stock.id = items.stock
                where $date $item $stock order by date_shamsi,bill_id asc";

                function sum($type, $profit_type)
                {
                    global $sum_buy_afg;
                    global $sum_buy_kal;
                    global $sum_buy_dol;

                    global $sum_sell_afg;
                    global $sum_sell_kal;
                    global $sum_sell_dol;

                    global $sum_profit_afg;
                    global $sum_profit_kal;
                    global $sum_profit_dol;

                    global $row;
                    $amount = $row['amounts'] * $row['prices'];

                    if ($row['currency_name'] == 'افغانی') {
                        $type == 'buy' ? $sum_buy_afg += $amount : $sum_sell_afg += $amount;
                        $profit_type == 'on_profit' ? $sum_profit_afg += ($row['prices'] - $row['price_tamam']) * $row['amounts'] : $sum_profit_afg += 0;
                    } else if ($row['currency_name'] == 'کلدار') {
                        $type == 'buy' ? $sum_buy_kal += $amount : $sum_sell_kal += $amount;
                        $profit_type == 'on_profit' ? $sum_profit_kal += ($row['prices'] - $row['price_tamam']) * $row['amounts'] : $sum_profit_kal += 0;
                    } else if ($row['currency_name'] == 'دالر') {
                        $type == 'buy' ? $sum_buy_dol += $amount : $sum_sell_dol += $amount;
                        $profit_type == 'on_profit' ? $sum_profit_dol += ($row['prices'] - $row['price_tamam']) * $row['amounts'] : $sum_profit_dol += 0;
                    }
                }

                $id = 0;
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $id++;

                    $type = '';
                    $profit = '';
                    $color = 'black';
                    if ($row['types'] == 'buy' && $row['statuss'] == '0') {
                        if ($_POST['type']  == 'sell') {
                            continue;
                        }
                        $type = 'خرید عادی';
                        sum('buy', 'off_profit');
                        $color = 'darkblue';
                    } else if ($row['types'] == 'buy' && $row['statuss'] == '1') {
                        if ($_POST['type']  == 'sell') {
                            continue;
                        }
                        $type = 'پیش خرید';
                        sum('buy', 'off_profit');
                        $color = 'darkblue';
                    } else if ($row['types'] == 'buy' && $row['statuss'] == '0') {
                        if ($_POST['type']  == 'sell') {
                            continue;
                        }
                        $type = 'مستردی خرید';
                        sum('sell', 'off_profit');
                        $color = 'green';
                    } else if ($row['types'] == 'sell' && $row['statuss'] == '0') {
                        if ($_POST['type']  == 'buy') {
                            continue;
                        }
                        $type = 'فروش عادی';
                        sum('sell', 'on_profit');
                        $color = 'green';
                        $profit = number_format(($row['prices'] - $row['price_tamam']) * $row['amounts'], 2);
                    } else if ($row['types'] == 'sell' && $row['statuss'] == '1') {
                        if ($_POST['type']  == 'buy') {
                            continue;
                        }
                        $type = 'پیش فروش';
                        sum('sell', 'on_profit');
                        $color = 'green';
                        $profit = number_format(($row['prices'] - $row['price_tamam']) * $row['amounts'], 2);
                    } else if ($row['types'] == 'sell' && $row['statuss'] == '2') {
                        if ($_POST['type']  == 'buy') {
                            continue;
                        }
                        $type = 'مستردی فروش';
                        sum('buy', 'off_profit');
                        $color = 'darkblue';
                    } else if ($row['types'] == 'sell' && $row['statuss'] == '3') {
                        if ($_POST['type']  == 'sell') {
                            continue;
                        }
                        $type = 'خرید (مشتری)';
                        sum('buy', 'off_profit');
                        $color = 'darkblue';
                    }

                    $sum_amount += $row['amounts'];

            ?>
                    <tr>
                        <td style="color: <?php echo $color; ?>;"><?php echo $id; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['item_name']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['stock_name']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['reference']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['bill_id']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['date_shamsi']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo number_format($row['amounts'], 2); ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['type_frosh']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo number_format($row['prices'], 2); ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo number_format($row['amounts'] * $row['prices'], 2); ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo number_format($row['price_tamam'], 2); ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $profit; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['currency_name']; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $type; ?></td>
                        <td style="color: <?php echo $color; ?>;"><?php echo $row['tafsel']; ?></td>
                    </tr>
            <?php }
            } ?>
        </table>
    </div>

    <hr>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="general_item_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموع تعداد</th>
                <th>مجموع خریدات</th>
                <th>مجموع فروشات</th>
                <th>مجموع مفاد</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th rowspan="3"><?php echo number_format($sum_amount, 2); ?></th>
                <td><?php echo number_format($sum_buy_afg, 2); ?></td>
                <td><?php echo number_format($sum_sell_afg, 2); ?></td>
                <td><?php echo number_format($sum_profit_afg, 2); ?></td>
            </tr>
            <tr>
                <th>کلدار</th>
                <td><?php echo number_format($sum_buy_kal, 2); ?></td>
                <td><?php echo number_format($sum_sell_kal, 2); ?></td>
                <td><?php echo number_format($sum_profit_kal, 2); ?></td>
            </tr>
            <tr>
                <th>دالر</th>
                <td><?php echo number_format($sum_buy_dol, 2); ?></td>
                <td><?php echo number_format($sum_sell_dol, 2); ?></td>
                <td><?php echo number_format($sum_profit_dol, 2); ?></td>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>