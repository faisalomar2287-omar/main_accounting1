<?php


require_once('../../connection.php');


$query = "select * from orders where id=" . $_POST["id"];
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$date = $row['date'];
$date_shamsi = $row['date_shamsi'];
$customer = $row['customers_id'];
$description = $row['description'];
$bill_id = $row['bill_id'];
$status = $row['status'];
$visitor = $row['visitor'];
$total_general_discount = $row['total_general_discount'];
$timedaqiq = $row['taim_daqiq'];

$query = "select * from  customer_bal_vu where id=" . $_POST["id"];
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);



print '
    
         <div class="row">
            <div class="col-lg text-right">تاریخ</div>
            <div class="col-lg text-right">تفصیل</div>
            <div class="col-lg text-right">بل نمبر</div>
        </div>
        <div class="row">
            <div class="col-lg"><input class="form-control bg-white" value="' . $date_shamsi . '" readonly></div>
            <div class="col-lg"><input class="form-control bg-white" value="' . $description . '" readonly></div>
            <div class="col-lg"><input class="form-control bg-white" value="' . $bill_id . '" readonly></div>
        </div>
        
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                    <th>گدام</th>
                    <th>نام جنس</th>
                    <th>تعداد</th>
                    <th>واحد فروش</th>
                    <th>قیمت</th>
                    <th>قیمت مجموعی</th>
                    <th>قیمت ‌تمام شد</th>
                    <th>واحد جنس</th>
                </tr>
    ';


$query = "select *,
        (select stock_name from items_vu where id =od.item_id)as stock_name,
        (select name from items_vu where id =od.item_id)as name ,
        (select type from items_vu where id =od.item_id)as item_type
        from order_details as od where o_id=" . $_POST["id"];
$result = mysqli_query($con, $query);

$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $barcode = $row['item_id'];
    $stock_name = $row['stock_name'];
    $amount = $row['amount'];
    $price = $row['price'];
    $total_price = $amount * $price;
    $name = $row['name'];
    $buy_price = $row['buy_price'];
    $item_type = $row['item_type'];
    $discount = $row['discount'];
    $c_discount = $row['c_discount'];
    $pesh_amount = $row['pesh_amount'];
    $type_frosh = $row['type_frosh'];
    $tot_discount = ($total_price / 100) * $c_discount;
    $tafriq = $total_price - $tot_discount;

    $total += $total_price;

    print '
        
           <tr>
                <td>' . $stock_name . '</td>
                <td>' . $name . '</td>
                <td>' . $amount . '</td>
                <td>' . $type_frosh . '</td>
                <td>' . $price . '</td>
                <td>' . $total_price . '</td>
                <td>' . $buy_price . '</td>
                <td>' . $item_type . '</td>
            </tr>
    ';
}

print ' 
        <tr><th colspan="8" class="text-center"> مجموع: ' . $total . '</th></tr>
    </table> 
    ';
