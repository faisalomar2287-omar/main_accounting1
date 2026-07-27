<?php

include("../../connection.php");
include("../home/php.php");

function date_between($date)
{
    return "$date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
}

$show = $con->query("select

ifnull((select sum(amount*price) from purchase_details
join purchase on purchase.id=purchase_details.pid
join companies on companies.id=purchase.companey_id
where purchase.status in (0,1) and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as normal_purchase,

ifnull((select sum(amount*price) from purchase_details
join purchase on purchase.id=purchase_details.pid
join companies on companies.id=purchase.companey_id
where purchase.status=2 and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as rejected_purchase,

ifnull((select sum(amount) from purchase_reciepts
join companies on companies.id=purchase_reciepts.companey_id
where purchase_reciepts.type='amad' and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as purchase_reciepts_amad,

ifnull((select sum(amount) from purchase_reciepts
join companies on companies.id=purchase_reciepts.companey_id
where purchase_reciepts.type='raft' and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as purchase_reciepts_raft,

ifnull((select sum(amount*price) + sum(extra_price) from order_details
join orders on orders.id=order_details.o_id
join customers on customers.id=orders.customers_id
join employees on employees.id=customers.visitor
where orders.status in (0,1) and fname=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as normal_order,

ifnull((select sum(amount*price) + sum(extra_price) from order_details
join orders on orders.id=order_details.o_id
join customers on customers.id=orders.customers_id
join employees on employees.id=customers.visitor
where orders.status in (2,3) and fname=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as rejected_order,

ifnull((select sum(amount) from receipts
join customers on customers.id=receipts.customer
join employees on employees.id=customers.visitor
where receipts.type='0' and fname=" . $_POST['currency'] . "
and " . date_between('shamsi_date') . "),0) as order_receipts_amad,

ifnull((select sum(amount) from receipts
join customers on customers.id=receipts.customer
join employees on employees.id=customers.visitor
where receipts.type='2' and fname=" . $_POST['currency'] . "
and " . date_between('shamsi_date') . "),0) as order_receipts_raft,

ifnull((select sum(amount) from expenditures
join categories on expenditures.name=categories.id
where categories.type=2 and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as expenditures_in,

ifnull((select sum(amount) from expenditures
join categories on expenditures.name=categories.id
where categories.type=0 and currency=" . $_POST['currency'] . "
and " . date_between('date_shamsi') . "),0) as expenditures_out,

ifnull((select sum(amount/rate) from expenditures
join categories on expenditures.name=categories.id
where categories.type=0
and " . date_between('date_shamsi') . "),0) as expenditures_out_dollar,

ifnull((select sum(amount) from emp_salary
where currency=" . $_POST['currency'] . "
and " . date_between('date') . "),0) as emp_salary,

ifnull((select sum(amount) from emp_payments
where currency=" . $_POST['currency'] . "
and " . date_between('date') . "),0) as emp_payments,

ifnull((select sum(amount/rate) from emp_payments
where id!=0
and " . date_between('date') . "),0) as emp_payments_dollar,

ifnull((select sum((amount * price) - ((amount * price) / 100 * destruction_rate)) from mashinary
where main_currency=" . $_POST['currency'] . "
and " . date_between('date') . "),0) as mashinary

")->fetch_assoc();

function card($color, $icon, $amount, $name)
{
    return '<div class="col-lg p-2">
        <div class="bg-white rounded-3 shadow-sm p-2 d-flex align-items-center gap-3">
            <div class="dashboard_icon" style="color: ' . $color . ';"><i class="fas fa-' . $icon . '"></i></div>
            <div>
                <div class="fw-bold">' . my_number_format($amount) . '</div>
                <hr class="my-1">
                <div style="color: ' . $color . ';">' . $name . '</div>
            </div>
        </div>
    </div>';
}

$expenditures_out = $show['expenditures_out'];
$emp_payments = $show['emp_payments'];
$dollar_text = '';

// if ($_POST['currency'] == 3) {
//     $expenditures_out = $show['expenditures_out_dollar'];
//     $emp_payments = $show['emp_payments_dollar'];
//     $dollar_text = ' + معادل';
// }

// $total_outcome = $show['purchase_reciepts_raft'] + $expenditures_out + $emp_payments;

echo card('#1e88e5', 'truck-ramp-box', $show['normal_purchase'], 'خرید از کمپنی') .
    card('#e53935', 'rotate-left', $show['rejected_purchase'], 'مستردی به کمپنی') .

    card('#00897b', 'receipt', $show['purchase_reciepts_amad'], 'آمد پول از کمپنی') .
    card('#f9a825', 'clipboard-list', $show['purchase_reciepts_raft'], 'رفت پول به کمپنی') .

    '<hr class="border-0 m-0">' .

    card('#43a047', 'cart-shopping', $show['normal_order'], 'فروشات به مشتریان') .
    card('#8e24aa', 'rotate-right', $show['rejected_order'], 'مستردی/خرید از مشتریان') .

    card('#3949ab', 'file-invoice-dollar', $show['order_receipts_amad'], 'آمد پول از مشتریان') .
    card('#00acc1', 'file-lines', $show['order_receipts_raft'], 'رفت پول به مشتریان') .

    '<hr class="border-0 m-0">' .

    card('#dfb704', 'money-bill-trend-up', $show['expenditures_in'], 'عواید متفرقه') .
    card('#6d4c41', 'money-bill-transfer', $expenditures_out, 'مصارف متفرقه' . $dollar_text) .
    card('#546e7a', 'user-check', $show['emp_salary'], 'معاشات اجرا شده') .
    card('#d81b60', 'hand-holding-dollar', $emp_payments, 'معاشات پرداخت شده' . $dollar_text) .
    
    '<hr class="border-0 m-0">' .
    
    card('#1bd851', 'toolbox', $show['mashinary'], 'تجهیزآلات');
