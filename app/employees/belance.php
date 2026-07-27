<?php

session_start();
$_SESSION['title'] = 'صورت حساب';
include('../home/menu.php');

$employees_id = $_GET['id'];
$employees = $con->query("select * from employees where id=$employees_id")->fetch_assoc();

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div class="mt-1"><i class="fa-solid fa-clipboard"></i></div>
            <div class="Pinar brand_color mt-1">صورت حساب <?php echo $employees['name']; ?></div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>تاریخ</th>
                    <th>تفصیلات</th>
                    <th>اجرا</th>
                    <th>پرداخت</th>
                    <th>بیلانس</th>
                </tr>
            </thead>
            <tbody>
                <?php $select = $con->query("select * from (

                select 'employees' as table_name,
                1 as order_list,
                id as emp_id,
                initial_belance as amount,
                start_date as date,
                'بیلانس اولیه' as description
                from `employees`

                union all
                
                select 'emp_salary' as table_name,
                2 as order_list,
                emp_id,
                amount,
                date,
                description
                from `emp_salary`

                union all

                select 'emp_payments' as table_name,
                2 as order_list,
                emp_id,
                amount,
                date,
                description
                from `emp_payments`

                ) as combined where emp_id = $employees_id order by order_list,date asc");

                $id = 0;
                $sum_salary = 0;
                $sum_payment = 0;
                $balance = 0;
                while ($row = $select->fetch_assoc()) {

                    if ($row['table_name'] == 'employees') {
                        $amount = '<td colspan="2">' . my_number_format($row['amount']) . '</td>';
                        $balance += $row['amount'];
                    } else if ($row['table_name'] == 'emp_salary') {
                        $amount = '<td>' . my_number_format($row['amount']) . '</td><td></td>';
                        $sum_salary += $row['amount'];
                        $balance += $row['amount'];
                    } else if ($row['table_name'] == 'emp_payments') {
                        $amount = '<td></td><td>' . my_number_format($row['amount']) . '</td>';
                        $sum_payment += $row['amount'];
                        $balance -= $row['amount'];
                    }

                    echo '<tr>
                            <td>' . $id . '</td>
                            <td>' . $row['date'] . '</td>
                            <td>' . $row['description'] . '</td>
                            ' . $amount . '
                            <td class="ltr">' . my_number_format($balance) . '</td>
                        </tr>';
                    $id++;
                }

                echo '<tr>
                    <th>+</th>
                    <th colspan="2">مجموع همه</th>
                    <th>' . my_number_format($sum_salary) . '</th>
                    <th>' . my_number_format($sum_payment) . '</th>
                    <th></th>
                </tr>';
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>