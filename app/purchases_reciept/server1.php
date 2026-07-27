<?php


require_once('../../connection.php');



$query = "select * from purchase where id=" . $_POST["id"];
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);


$date_shamsi = $row['date_shamsi'];
$description = $row['bill_id'];
$bill_id = $row['id'];


                    





print '
         <div class="row">
            <div class="col-lg text-right">تاریخ</div>
            <div class="col-lg text-right">تفصیل</div>
            <div class="col-lg text-right">بل نمبر</div>
        </div>
        <div class="row">
            <div class="col-lg"><input class="form-control bg-white" value="'. $date_shamsi .'" readonly></div>
            <div class="col-lg"><input class="form-control bg-white" value="'. $description .'" readonly></div>
            <div class="col-lg"><input class="form-control bg-white" value="'. $bill_id .'" readonly></div>
        </div>
        
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                   
                    <th>نام جنس</th>
                    <th>تعداد</th>
                    <th>واحد خرید</th>
                    <th>قیمت</th>
                    <th>قیمت مجموعی</th>
                    <th>قیمت ‌تمام شد</th>
                </tr>
    ';


$query = "select *,(select pesh_amount from purchase_details where id = p.id) as pesh_amount,(select typek from purchase_details where id = p.id) as typek,(select type from items where id = p.item_id) as itype from purchase_details_list_vu as p  where pid=" . $_POST["id"];
$result = mysqli_query($con, $query);


$total = 0;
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

    $total += $total_price;

    print '
        
           <tr>
                
                <td>' . $name . '</td>
                <td>' . $amount . '</td>
                <td>' . $typek . '</td>
                <td>' . $price . '</td>
                <td>' . $total_price . '</td>
                <td>' . $final_price . '</td>

            </tr>
    ';
}

print ' 
        <tr><th colspan="8" class="text-center"> مجموع: ' . $total . '</th></tr>
    </table> 
    ';
