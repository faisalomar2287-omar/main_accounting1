<?php

session_start();
$_SESSION['title'] = 'گزارش مصارف';
include('../home/menu.php');

$item_name = $con->query('select name from items where id=' . $_GET['id'])->fetch_assoc()['name'];
$sum_outcome = 0;

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-arrow-up"></i></div>
            <div class="Pinar brand_color">لیست مصارف خرید <?= $item_name; ?></div>
        </h5>
    </div>

    <div class="mytable overflow-auto bg-white rounded-3 shadow-sm border">
        <table id="item_table" class="table table-bordered">
            <tr>
                <th>#</th>
                <th>کتگوری</th>
                <th>مقدار</th>
                <th>تفصیلات</th>
                <th>دخل</th>
                <th>تاریخ</th>
            </tr>
            <?php $select = $con->query("select 
            
            categories.name as categories_name,
            expenditures.amount as ex_amount,
            expenditures.description as ex_description,
            employees.name as dakhl_name,
            expenditures.date_shamsi as ex_date_shamsi

            from expenditures 
            join purchase_details on purchase_details.pid=expenditures.pid
            join categories on categories.id=expenditures.name
            join employees on employees.id=dakhl
            where item_id='" . $_GET['id'] . "'");
            $id = 0;
            while ($row = $select->fetch_assoc()) {
                $id++;
                $sum_outcome += $row['ex_amount'];

                ?><tr>
                    <td><?= $id; ?></td>
                    <td><?= $row['categories_name']; ?></td>
                    <td><?= my_number_format($row['ex_amount']); ?></td>
                    <td><?= $row['ex_description']; ?></td>
                    <td><?= $row['dakhl_name']; ?></td>
                    <td><?= $row['ex_date_shamsi']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <hr>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>نام ترانسپورت</th>
                <th>نمبر بارنامه</th>
                <th>واحد</th>
                <th>تعداد</th>
                <th>فیات</th>
                <th>مجموع</th>
                <th>تاریخ</th>
                <th>تفصیلات</th>
            </tr>
            <?php $select = $con->query("select

            emp_salary.*,
            employees.name as employees_name
            
            from emp_salary 
            join purchase_details on purchase_details.pid=emp_salary.pid
            join employees on employees.id=emp_id
            where item_id='" . $_GET['id'] . "'");
            $id = 0;
            while ($row = $select->fetch_assoc()) {
                $id++;
                $sum_outcome += $row['amount'] * $row['price'];

                ?><tr>
                    <td><?= $id; ?></td>
                    <td><?= $row['employees_name']; ?></td>
                    <td><?= $row['bar_number']; ?></td>
                    <td><?= $row['unit']; ?></td>
                    <td><?= my_number_format($row['amount']); ?></td>
                    <td><?= my_number_format($row['price']); ?></td>
                    <td><?= my_number_format($row['amount'] * $row['price']); ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= $row['description']; ?></td>
                </tr><?php } ?>
        </table>
    </div>

    <hr>

    <h3 class="text-center">مجموع مصارف: <?= my_number_format($sum_outcome); ?></h3>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>