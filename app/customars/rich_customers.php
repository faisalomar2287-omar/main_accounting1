<?php

session_start();
$_SESSION['title'] = 'گزارش مشتریان پرهزینه';
include('../home/menu.php');


$hide_customer_query = 'hide_customer=0';
$hide_customer_link = 'hide_customer=1';
if (isset($_GET['hide_customer'])) {
    if ($_GET['hide_customer'] == 1) {
        $hide_customer_query = 'hide_customer=1';
        $hide_customer_link = 'hide_customer=0';
    }
}


?>
<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><a href="list.php?<?php echo $hide_customer_link; ?>" class="text-black"><i class="fa-solid fa-users"></i></a></div>
            <div class="Pinar brand_color">لیست مشتری ها</div>
        </h5>
        <form method="post" class="d-flex align-items-center gap-1 mb-2 no_print">
            <div class="my-1">
                <select name="most" class="rounded-1 px-2">
                    <option value="orders">بیشترین فروش</option>
                    <option value="receipts">بیشترین رسید</option>
                </select>
            </div>
            <div class="my-1">
                <select name="currency" class="rounded-1 px-2">
                    <?php $select = $con->query("select * from currency");
                        while ($row = $select->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '">' . $row['currency'] . '</option>';
                        }
                    ?>
                </select>
            </div>
            <div class="my-1"><input type="search" placeholder="جستجو" class="form-control input-sm" name="search"></div>
            <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">جستجو</button></div>
            <div><button class="btn btn-sm btn-warning" onclick="print();">چاپ</button></div>
        </form>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>اسم مشتری</th>
                <th>ارز</th>
                <th>مجموع بل ها</th>
                <th>مجموع رسیدات</th>
            </tr>
            <?php if (isset($_POST['filter'])) {
                $most = $_POST['most'];
                $currency = 'and type=' . $_POST['currency'];
                $search = $_POST['search'] == '' ? '' : "and name like '%" . $_POST['search'] . "%'";
            } else {
                $most = 'orders';
                $currency = 'and type=1';
                $search = '';
            }

            $select = $con->query("select *,

            ifnull((select sum(total - total_c_discount + extra_price) from order_vu
            where status in (0,1) and order_vu.customers_id=customers.id),0) as orders,

            ifnull((select sum(amount) from receipts
            where type=0 and receipts.customer=customers.id),0) as receipts
            
            from customers where $hide_customer_query $currency $search
            order by $most desc limit $row_number offset $show_row");

            while ($row = $select->fetch_assoc()) {
                
                if ($row['type'] == 1) {
                    $currency_name = 'افغانی';
                } else if ($row['type'] == 2) {
                    $currency_name = 'کلدار';
                } else {
                    $currency_name = 'دالر';
                } 
                
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $currency_name; ?></td>
                    <td><?php echo my_number_format($row['orders']); ?></td>
                    <td><?php echo my_number_format($row['receipts']); ?></td>
                </tr>
            <?php } ?>

        </table>
    </div>

    <?php include('../home/paging.php');  ?>


</div>

<?php include('../home/footer.php'); ?>

</body>

</html>