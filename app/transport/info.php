<?php

session_start();
$_SESSION['title'] = 'گزارشات';
include('../home/menu.php');

$employees = $con->query('select * from employees where id=' . $_GET['id'])->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="Pinar brand_color">صورت حساب <?php echo $employees['name']; ?></div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>صفحه</th>
                <th>درک</th>
                <th>رفت</th>
                <th>آمد</th>
                <th>بیلانس</th>
                <th>وضعیت</th>
                <th>تاریخ</th>
                <th>تفصیلات</th>
            </tr>
            <?php $select = $con->query("select * from (

            select id,
            id as emp_id,
            'ترانسپورت' as page,
            'بیلانس اولیه' as reference,
            case when initial_belance < 0 then -1*initial_belance else initial_belance end as amount,
            case when initial_belance < 0 then 'out' else 'in' end as type,
            start_date as date,
            concat(phone, ' - ', address) as description
            from employees

            union all

            select id,
            emp_id,
            'خدمات' as page,
            bar_number as reference,
            price * amount as amount,
            'in' as type,
            date,
            description
            from emp_salary

            union all

            select id,
            emp_id,
            'رسیدات ترانسپورت' as page,
            (select name from employees where employees.id=currency) as reference,
            amount,
            'out' as type,
            date,
            description
            from emp_payments

            union all

            select id,
            dakhl as emp_id,
            'رسیدات کمپنی' as page,
            (select name from companies where companies.id=purchase_reciepts.companey_id) as reference,
            amount,
            case when type='raft' then 'in' else 'out' end as type,
            date_shamsi as date,
            descripition as description
            from purchase_reciepts

            union all

            select id,
            dakhl as emp_id,
            'رسیدات مشتری' as page,
            (select name from customers where customers.id=receipts.customer) as reference,
            amount,
            case when type=2 then 'in' else 'out' end as type,
            shamsi_date asdate,
            description
            from receipts
            
            ) as combined where emp_id=" . $_GET['id'] . " order by date asc");

            $balance = 0;
            while ($row = $select->fetch_assoc()) { 
                
                if ($row['type'] == 'in') {
                    $balance += $row['amount'];
                    $amount = '<td></td><td>' . my_number_format($row['amount']) . '</td>';
                } else { // out
                    $balance -= $row['amount'];
                    $amount = '<td>' . my_number_format($row['amount']) . '</td><td></td>';
                }

                if ($balance > 0) {
                    $balance_status = 'طلبدار';
                    $b = $balance;
                } else if ($balance < 0) {
                    $b = $balance * -1;
                    $balance_status = 'قرضدار';
                } else {
                    $b = $balance;
                    $balance_status = 'صفر';
                }
                
            ?><tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['page']; ?></td>
                <td><?php echo $row['reference']; ?></td>
                <?php echo $amount; ?>
                <td><?php echo my_number_format($b); ?></td>
                <td><?php echo $balance_status; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr><?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>