<?php

session_start();
$_SESSION['title'] = 'گزارش اموال';
include('../home/menu.php');

if (isset($_POST['add_item'])) {
    $con->query("insert into items values(null,
    '" . $_POST['name'] . "','',
    'کارتن',
    '',0,0,0,0,0,
    '" . $_POST['stock'] . "',
    3,0,0,0,0,0,'',0,'',0,'')");
}

$last_id = $con->query("select max(id) from items")->fetch_row()[0] + 1;

?>

<div class="box">

    <form class="modal fade overflow-auto" id="add_item" method="post">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-plus"></i></div>
                    <div class="brand_color">افزودن جنس جدید</div>
                </h5>
                <div class="modal-body d-flex gap-2 align-items-center justify-content-center">
                    <div class="form-floating col-lg">
                        <input class="form-control" value="موتر <?= $last_id; ?> - " id="name" required type='text' placeholder="نام جنس" name='name'>
                        <label for="name">جنس</label>
                    </div>
                    <div class="form-floating col-lg">
                        <select id="stock" name="stock" class="form-select">
                            <?php $select = $con->query("select * from stock");
                            while ($row = $select->fetch_assoc()) {
                                $selected = $row['id'] == $stock_id ? 'selected' : '';
                                echo '<option ' . $selected . ' value="' . $row['id'] . '" ' . $selected . '>' . $row['name'] . '</option>';
                            } ?>
                        </select>
                        <label for="stock">گدام</label>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <div><button type="submit" name="add_item" class="btn btn-sm btn-primary" data-bs-dismiss="modal">ذخیره</button></div>
                    <div><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body d-flex gap-2 align-items-center justify-content-center">
                    <div class="form-floating my-1 col-6">
                        <input type="text" value="<?= toShamsi(date('Y-m-d')); ?>" class="form-control" id="from_date" name="from_date" required>
                        <label for="from_date">از تاریخ</label>
                    </div>
                    <div class="form-floating my-1 col-6">
                        <input type="text" value="<?= toShamsi(date('Y-m-d')); ?>" class="form-control" id="to_date" name="to_date" required>
                        <label for="to_date">الی تاریخ</label>
                    </div>
                </div>
                <div class="position-relative my-1 col-12 px-2">
                    <label class="lablepicker position-absolute">گدام</label>
                    <select id="stock" name="stock" class="selectpicker" data-live-search="true">
                        <option value="all">همه</option>
                        <?php $select = $con->query("select * from stock");
                        while ($row = $select->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        } ?>
                    </select>
                </div>
                <hr>
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <div><button type="submit" name="filter" class="btn btn-sm btn-primary" data-bs-dismiss="modal">جستجو</button></div>
                    <div><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between">
        <h5 class="d-flex align-items-center gap-2">
            <?php if (!($_SESSION['role'] == 1)) { ?>
                <div class="no_print"><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#add_item">افزودن</button></div>
            <?php } ?>
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">لیست اموال</div>
        </h5>
        <div class="d-flex gap-2 no_print">
            <div><button class="btn btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#filter">فلتر</button></div>
            <div><button class="btn btn-sm btn-warning" onclick="print();">چاپ</button></div>
        </div>
    </div>

    <div class="mytable overflow-auto bg-white rounded-3 shadow-sm border">
        <table id="item_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام جنس</th>
                <th>تاریخ خرید</th>
                <th>مقدار خرید</th>
                <th>مقدار ضایعات</th>
                <th>قیمت خرید</th>
                <th>ارزش مجموعی</th>
                <th>مجموع مصرف</th>
                <th>مجموع هزینه</th>
                <th>مقدار فروش</th>
                <th>مجموع فروش</th>
                <th>موجودی جنس</th>
                <th>مفاد</th>
                <th>قاری عبدالغفار</th>
                <th>اکه محمد ذاکر</th>
                <th>محمد فهیم</th>
                <th>محمد یونس</th>
                <th>احسان الله</th>
                <th>احمد الله</th>
            </tr>
            <?php

            $date = '';
            $date_shamsi = '';
            $stock = '';
            if (isset($_POST['filter'])) {
                $between = "between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $date = "and date $between";
                $date_shamsi = "and date_shamsi $between";
                $stock = $_POST['stock'] == 'all' ? '' : 'where stock=' . $_POST['stock'];
            }

            $order = "order by
            case when `name` regexp '[0-9]' then 0 else 1 end,
            case when `name` regexp '[0-9]' then cast(regexp_substr(`name`, '[0-9]+') as signed)
            else null end";

            $select = $con->query("select *,

            ifnull((select concat(date_shamsi ,',', amount ,',', pesh_amount ,',', price) from purchase_details
            join purchase on purchase.id=pid
            where item_id = items.id $date_shamsi order by purchase.id desc limit 1),'0000-00-00,0,0,0') as purchase,

            ifnull((select concat(sum(amount) ,',', sum(amount*price)) from order_details
            join orders on orders.id=o_id where item_id = items.id $date_shamsi),'0,0') as orders,
            
            ifnull((select sum(expenditures.amount) from expenditures 
            join purchase_details on purchase_details.pid=expenditures.pid
            where item_id=items.id $date_shamsi),0)
            +
            ifnull((select sum(emp_salary.amount * emp_salary.price) from emp_salary 
            join purchase_details on purchase_details.pid=emp_salary.pid
            where item_id=items.id $date),0) as outcome
            
            from items $stock $order desc limit $row_number offset $show_row");

            $sum_row = 0;
            $sum_purchase_amount = 0;
            $sum_waste = 0;
            $sum_purchase_total = 0;
            $sum_outcome = 0;
            $sum_outcome_total = 0;
            $sum_orders_amount = 0;
            $sum_orders_total = 0;
            $sum_exist = 0;
            $sum_profit = 0;
            $sum_part_1 = 0;
            $sum_part_2 = 0;
            $sum_part_3 = 0;
            $sum_part_4 = 0;
            $sum_part_5 = 0;
            $sum_part_6 = 0;

            while ($row = $select->fetch_assoc()) {

                $sum_row++;

                $id = $row['id'];
                $name = $row['name'];
                $date = explode(',', $row['purchase'])[0];

                $purchase_amount = explode(',', $row['purchase'])[1];
                $pesh_amount = explode(',', $row['purchase'])[2];
                $waste = $purchase_amount - $pesh_amount;
                $purchase_price = explode(',', $row['purchase'])[3];
                $purchase_total = $purchase_amount * $purchase_price;

                $outcome = $row['outcome'];
                $outcome_total = $purchase_total + $outcome;

                $orders_amount = explode(',', $row['orders'])[0];
                $orders_total = explode(',', $row['orders'])[1];

                $exist = $purchase_amount - $waste - $orders_amount;

                $profit = $orders_total - $outcome_total;

                if ($date == '0000-00-00') {
                    $date = '';
                    $purchase_amount = '';
                    $waste = '';
                    $purchase_price = '';
                    $purchase_total = '';
                    $outcome = '';
                    $outcome_total = '';
                    $orders_amount = '';
                    $orders_total = '';
                    $exist = '';
                    $profit = '';
                    $part_1 = '';
                    $part_2 = '';
                    $part_3 = '';
                    $part_4 = '';
                    $part_5 = '';
                    $part_6 = '';
                } else {
                    $sum_purchase_amount += $purchase_amount;
                    $purchase_amount = my_number_format($purchase_amount);

                    $sum_waste += $waste;
                    $waste = my_number_format($waste);

                    $purchase_price = my_number_format($purchase_price);

                    $sum_purchase_total += $purchase_total;
                    $purchase_total = my_number_format($purchase_total);

                    $sum_outcome += $outcome;
                    $outcome = '<a href="outcome_info.php?id=' . $id . '" class="btn btn-sm btn-light shadow-sm border">' . my_number_format($outcome) . '</a>';

                    $sum_outcome_total += $outcome_total;
                    $outcome_total = my_number_format($outcome_total);

                    $sum_orders_amount += $orders_amount;
                    $orders_amount = my_number_format($orders_amount);

                    $sum_orders_total += $orders_total;
                    $orders_total = my_number_format($orders_total);

                    $sum_exist += $exist;
                    $exist = my_number_format($exist);

                    $part_1 = '';
                    $part_2 = '';
                    $part_3 = '';
                    $part_4 = '';
                    $part_5 = '';
                    $part_6 = '';

                    if ($row['stock'] == 1) {
                        $part_1 = ($profit * 25) / 100;
                        $sum_part_1 += $part_1;
                        $part_1 = my_number_format($part_1);

                        $part_2 = ($profit * 75) / 100;
                        $sum_part_2 += $part_2;
                        $part_2 = my_number_format($part_2);

                    } else if ($row['stock'] == 2) {
                        $part_1 = ($profit * 12.5) / 100;
                        $sum_part_1 += $part_1;
                        $part_1 = my_number_format($part_1);

                        $part_2 = ($profit * 37.5) / 100;
                        $sum_part_2 += $part_2;
                        $part_2 = my_number_format($part_2);

                        $part_3 = ($profit * 50) / 100;
                        $sum_part_3 += $part_3;
                        $part_3 = my_number_format($part_3);

                    } else if ($row['stock'] == 3) {
                         
                        $part_2 = ($profit * 50) / 100;
                        $sum_part_2 += $part_2;
                        $part_2 = my_number_format($part_2);
                        
                        $part_4 = ($profit * 50) / 100;
                        $sum_part_4 += $part_4;
                        $part_4 = my_number_format($part_4);
                    } else if ($row['stock'] == 4) {

                        $part_2 = ($profit * 33.333) / 100;
                        $sum_part_2 += $part_2;
                        $part_2 = my_number_format($part_2);

                        $part_5 = ($profit * 33.333) / 100;
                        $sum_part_5 += $part_5;
                        $part_5 = my_number_format($part_5);

                        $part_6 = ($profit * 33.333) / 100;
                        $sum_part_6 += $part_6;
                        $part_6 = my_number_format($part_6);
                    }

                    $sum_profit += $profit;
                    $profit = my_number_format($profit);
                }

            ?>
                <tr>
                    <td><a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-light shadow-sm border"><?= $id; ?></a></td>
                    <td><a href="general.php?id=<?php echo $id; ?>" class="btn btn-sm btn-light shadow-sm border"><?= $name; ?></a></td>
                    <td><?= $date; ?></td>
                    <td><?= $purchase_amount; ?></td>
                    <td><?= $waste; ?></td>
                    <td><?= $purchase_price; ?></td>
                    <td><?= $purchase_total; ?></td>
                    <td><?= $outcome; ?></td>
                    <td><?= $outcome_total; ?></td>
                    <td><?= $orders_amount; ?></td>
                    <td><?= $orders_total; ?></td>
                    <td><?= $exist; ?></td>
                    <td><?= $profit; ?></td>
                    <td><?= $part_1; ?></td>
                    <td><?= $part_2; ?></td>
                    <td><?= $part_3; ?></td>
                    <td><?= $part_4; ?></td>
                    <td><?= $part_5; ?></td>
                    <td><?= $part_6; ?></td>
                </tr>
            <?php } ?>
            <tr>
                <th>+</th>
                <th>مجموعه</th>
                <th><?= my_number_format($sum_row); ?> موتر</th>
                <th><?= my_number_format($sum_purchase_amount); ?></th>
                <th><?= my_number_format($sum_waste); ?></th>
                <th></th>
                <th><?= my_number_format($sum_purchase_total); ?></th>
                <th><?= my_number_format($sum_outcome); ?></th>
                <th><?= my_number_format($sum_outcome_total); ?></th>
                <th><?= my_number_format($sum_orders_amount); ?></th>
                <th><?= my_number_format($sum_orders_total); ?></th>
                <th><?= my_number_format($sum_exist); ?></th>
                <th><?= my_number_format($sum_profit); ?></th>
                <th><?= my_number_format($sum_part_1); ?></th>
                <th><?= my_number_format($sum_part_2); ?></th>
                <th><?= my_number_format($sum_part_3); ?></th>
                <th><?= my_number_format($sum_part_4); ?></th>
                <th><?= my_number_format($sum_part_5); ?></th>
                <th><?= my_number_format($sum_part_6); ?></th>
            </tr>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <?php

    $sum_parts = $sum_part_1 + $sum_part_2;

    $expenditures = $con->query("select sum(amount / rate) as total from expenditures where pid=0")->fetch_assoc()['total'];
    $expenditure_1 = ($expenditures * 25) / 100;
    $expenditure_2 = ($expenditures * 75) / 100;

    $profit_1 = $sum_part_1 - $expenditure_1;
    $profit_2 = $sum_part_2 - $expenditure_2;
    $profits = $sum_parts - $expenditures;

    $payment_1 = $con->query("select sum(amount / rate) as total from emp_payments where emp_id=10")->fetch_assoc()['total'];
    $payment_2 = $con->query("select sum(amount / rate) as total from emp_payments where emp_id=6")->fetch_assoc()['total'];
    $payments = $payment_1 + $payment_2;

    $remain_1 = $profit_1 - $payment_1;
    $remain_2 = $profit_2 - $payment_2;
    $remains = $profits - $payments;

    ?>

    <div class="d-none overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th></th>
                <th>مجموعه</th>
                <th>قاری عبدالغفار</th>
                <th>اکه محمد ذاکر</th>
            </tr>
            <tr>
                <th>مفاد</th>
                <td><?= my_number_format($sum_parts); ?></td>
                <td><?= my_number_format($sum_part_1); ?></td>
                <td><?= my_number_format($sum_part_2); ?></td>
            </tr>
            <tr>
                <th>مصرف</th>
                <td><?= my_number_format($expenditures) ?></td>
                <td><?= my_number_format($expenditure_1) ?></td>
                <td><?= my_number_format($expenditure_2) ?></td>
            </tr>
            <tr>
                <th>مفاد خالص</th>
                <td><?= my_number_format($profits) ?></td>
                <td><?= my_number_format($profit_1) ?></td>
                <td><?= my_number_format($profit_2) ?></td>
            </tr>
            <tr>
                <th>برداشت</th>
                <td><?= my_number_format($payments); ?></td>
                <td><?= my_number_format($payment_1); ?></td>
                <td><?= my_number_format($payment_2); ?></td>
            </tr>
            <tr>
                <th>باقی مانده</th>
                <td><?= my_number_format($remains); ?></td>
                <td><?= my_number_format($remain_1); ?></td>
                <td><?= my_number_format($remain_2); ?></td>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>