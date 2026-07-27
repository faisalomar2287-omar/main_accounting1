<?php

include("../../connection.php");

if ($_POST["type"] == "normal_purchase") {
    $query = "select sum(amount*price) from purchase_details
    join purchase on purchase.id=purchase_details.pid
    join companies on companies.id=purchase.companey_id
    where purchase.status in (0,1) and currency=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "rejected_purchase") {
    $query = "select sum(amount*price) from purchase_details
    join purchase on purchase.id=purchase_details.pid
    join companies on companies.id=purchase.companey_id
    where purchase.status=2 and currency=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "purchase_reciepts_amad") {
    $query = "select sum(amount) from purchase_reciepts
    join companies on companies.id=purchase_reciepts.companey_id
    where purchase_reciepts.type='amad' and currency=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "purchase_reciepts_raft") {
    $query = "select sum(amount) from purchase_reciepts
    join companies on companies.id=purchase_reciepts.companey_id
    where purchase_reciepts.type='raft' and currency=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "normal_order") {
    $query = "select sum(amount*price) + sum(extra_price) from order_details
    join orders on orders.id=order_details.o_id
    join customers on customers.id=orders.customers_id
    join employees on employees.id=customers.visitor
    where orders.status in (0,1) and fname=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "rejected_order") {
    $query = "select sum(amount*price) + sum(extra_price) from order_details
    join orders on orders.id=order_details.o_id
    join customers on customers.id=orders.customers_id
    join employees on employees.id=customers.visitor
    where orders.status in (2,3) and fname=" . $_POST['currency'] . "
    and date_shamsi between";
} else if ($_POST["type"] == "order_receipts_amad") {
    $query = "select sum(amount) from receipts
    join customers on customers.id=receipts.customer
    join employees on employees.id=customers.visitor
    where receipts.type='0' and fname=" . $_POST['currency'] . "
    and shamsi_date between";
} else if ($_POST["type"] == "order_receipts_raft") {
    $query = "select sum(amount) from receipts
    join customers on customers.id=receipts.customer
    join employees on employees.id=customers.visitor
    where receipts.type='2' and fname=" . $_POST['currency'] . "
    and shamsi_date between";
} else if ($_POST["type"] == "expenditures_out") {
    $query = "select sum(amount) from expenditures
    join categories on expenditures.name=categories.id
    where currency=" . $_POST["currency"] . " and type=0
    and date_shamsi between";
} else if ($_POST["type"] == "expenditures_in") {
    $query = "select sum(amount) from expenditures
    join categories on expenditures.name=categories.id
    where currency=" . $_POST["currency"] . " and type=2
    and date_shamsi between";
} else if ($_POST["type"] == "emp_salary") {
    $query = "select sum(amount) from emp_salary
    where currency=" . $_POST['currency'] . "
    and date between";
} else if ($_POST["type"] == "emp_payments") {
    $query = "select sum(amount) from emp_payments
    where currency=" . $_POST['currency'] . "
    and date between";
}

$amount = '';
for ($i = 1; $i <= 12; $i++) {
    if ($i <= 6) {
        $last_day = 31;
        $comma = ',';
    } else if ($i <= 11) {
        $last_day = 30;
        $comma = ',';
    } else if ($i == 12) {
        $last_day = 29;
        $comma = '';
    }
    $m = $i < 10 ? '0' . $i : $i;
    $amount .= "ifnull(($query '" . ($_POST['year'] . "-$m-01") . "' and '" . ($_POST['year'] . "-$m-$last_day") . "'),0) as month$i$comma";
}

$read = $con->query("select $amount")->fetch_assoc();

$max = 0;
for ($i = 1; $i <= 12; $i++) {
    if ($read["month$i" . ""] > $max) {
        $max = $read["month$i" . ""];
    }
}

echo '

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month1'], 2, '.', '') . '</div>
        <div>حمل</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month2'], 2, '.', '') . '</div>
        <div>ثور</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month3'], 2, '.', '') . '</div>
        <div>جوزا</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month4'], 2, '.', '') . '</div>
        <div>سرطان</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month5'], 2, '.', '') . '</div>
        <div>اسد</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month6'], 2, '.', '') . '</div>
        <div>سنبله</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month7'], 2, '.', '') . '</div>
        <div>میزان</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month8'], 2, '.', '') . '</div>
        <div>عقرب</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month9'], 2, '.', '') . '</div>
        <div>قوس</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month10'], 2, '.', '') . '</div>
        <div>جدی</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month11'], 2, '.', '') . '</div>
        <div>دلو</div>
    </div>

    <div class="bar text-center">
        <div></div>
        <div>' . number_format($read['month12'], 2, '.', '') . '</div>
        <div>حوت</div>
    </div>

    <input type="hidden" id="max" value="' . $max . '">
';
