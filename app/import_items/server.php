<?php

require_once('../../connection.php');
mysqli_set_charset($con, "utf8");

$query = "select *,
(select buy_price from items where id=item_kham) as buy_price
from process_formula
join items on items.id=process_formula.item_kham
where item_pokhta=" . explode(',', $_POST['items'])[0];
$result = mysqli_query($con, $query);
$counter = 1;

echo '<div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>لیست مواد خام ' . explode(',', $_POST['items'])[1] . '</th>
                <th>تعداد</th>
                <th>فیات</th>
                <th>مجموع</th>
            </tr>
        </thead>
    <tbody>';
$sum_total_kham = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $sum_total_kham += $row['equality'] * $row['buy_price'];
    echo '<tr>
        <td>' . $counter . '</td>
        <td>' . $row['name'] . '</td>
        <td class="equality"><span>' . $row['equality'] . '</span><input type="hidden" value="' . $row['equality'] . '"></td>
        <td class="buy_price">' . $row['buy_price'] . '</td>
        <td class="total_kham">' . $row['equality'] * $row['buy_price'] . '</td>
    </tr>';
    $counter++;
}
echo '<tr class="text-success">
    <th>+</th>
    <th colspan="3">جمله شد</th>
    <th class="sum_total_kham">' . $sum_total_kham . '</th>
</tr>
</tbody>
</table>
</div';
