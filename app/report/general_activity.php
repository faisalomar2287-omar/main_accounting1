<?php

session_start();
$_SESSION['title'] = 'فعالیت ها';
include('../home/menu.php');

$from_date = toShamsi(date('Y-m-d'));
$to_date = toShamsi(date('Y-m-d'));
if (isset($_POST['filter'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-layer-group"></i></div>
            <div class="Pinar brand_color">فعالیت ها</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $from_date; ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $to_date; ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>نوع فعالیت</th>
                <th>حالت</th>
                <th>خزانه</th>
                <th>مقدار</th>
                <th>ارز</th>
                <th>درک</th>
                <th>تاریخ</th>
                <th>تفصیل</th>
            </tr>
            <?php

            $date = "date between '" . $from_date . "' and '" . $to_date . "'";
            $type_expenditures = "(select type from categories where categories.id=expenditures.name)";

            // query --------------------------
            $query = "select * from (

                select
                reminder_id as ids,
                'یادآور' as activity_type,
                null as status_type,
                null as dakhl_name,
                null as amount,
                null as currency_name,
                (select name from customers where customers.id=customer_id) as referance,
                date,
                tafsel,
                1 as order_n
                from reminder

                union all

                select
                transactions.id as ids,
                'انتقال پول' as activity_type,
                'رفت از' as status_type,
                (select name from employees where employees.id=`from`) as dakhl_name,
                amount_from as amount,
                (select currency from employees
                join currency on currency.id=fname
                where employees.id=`from`) as currency_name,
                (select name from employees where employees.id=`for`) as referance,
                date,
                rate as tafsel,
                2 as order_n
                from transactions

                union all

                select
                id as ids,
                case when status='0' then 'خرید عادی' when status='1' then 'پیش خرید' when status='2' then 'مستردی' else '' end as activity_type,
                null as status_type,
                null as dakhl_name,
                total as amount,
                (select currency from currency where currency.id=purchase_list_vu.currency) as currency_name,
                name as referance,
                date_shamsi as date,
                bill_id as tafsel,
                4 as order_n
                from purchase_list_vu

                union all

                select
                id as ids,
                'رسید کمپنی' as activity_type,
                case when type='amad' then 'آمد' when type='raft' then 'رفت' else '' end as status_type,
                dakhl as dakhl_name,
                amount,
                cur_name as currency_name,
                name as referance,
                date_shamsi as date,
                descripition as tafsel,
                5 as order_n
                from purchase_reciepts_vu

                union all

                select
                id as ids,
                case when status='0' then 'فروش عادی' when status='1' then 'پیش فروش' when status='2' then 'مستردی' when status='3' then 'خرید' else '' end as activity_type,
                null as status_type,
                dakhl as dakhl_name,
                total as amount,
                (select currency from currency where currency.id=order_vu.cur_id) as currency_name,
                cust_name as referance,
                date_shamsi as date,
                description as tafsel,
                6 as order_n
                from order_vu

                union all

                select
                id as ids,
                'رسید مشتری' as activity_type,
                case when type='2' then 'رفت' when type='0' then 'آمد' else '' end as status_type,
                dakhl_name,
                amount,
                (select currency from currency where currency.id=reciepts_vu.cur_id) as currency_name,
                name as referance,
                shamsi_date as date,
                description as tafsel,
                7 as order_n
                from reciepts_vu

                union all

                select
                id as ids,
                'انتقال جنس' as activity_type,
                null as status_type,
                null as dakhl_name,
                transfar_amount as amount,
                null as currency_name,
                concat((select concat(name,'<br>') from items where items.id=item_id),
                (select concat('از ', name, ' - ') from stock where stock.id=transfor_from),
                (select concat('به ', name) from stock where stock.id=transfar_for)) as referance,
                transfar_date as date,
                description as tafsel,
                8 as order_n
                from transfar_items_vu

                union all

                select
                id as ids,
                'پروسس عادی' as activity_type,
                case when type=1 then 'وارد' when type=2 then 'خارج' else '' end as status_type,
                null as dakhl_name,
                amount,
                null as currency_name,
                (select name from items where items.id=item_id) as referance,
                date,
                description as tafsel,
                9 as order_n
                from proccess

                union all

                select
                process_new_id as ids,
                'پروسس فرمولی' as activity_type,
                null as status_type,
                null as dakhl_name,
                amount,
                null as currency_name,
                (select name from items where items.id=item_pokhta) as referance,
                date,
                detail as tafsel,
                10 as order_n
                from process_new

                union all

                select
                id as ids,
                'تجهیزآلات' as activity_type,
                null as status_type,
                null as dakhl_name,
                amount,
                null as currency_name,
                concat(name , ' = ', amount * price) as referance,
                date,
                description as tafsel,
                11 as order_n
                from mashinary

                union all

                select
                id as ids,
                case when $type_expenditures=0 then 'مصرف'
                when $type_expenditures=1 then 'برداشت شرکاء'
                when $type_expenditures=2 then 'عاید' else '' end as activity_type,
                null as status_type,
                (select name from employees where employees.id=dakhl) as dakhl_name,
                amount,
                (select currency from currency where currency.id=expenditures.currency) as currency_name,
                (select categories.name from categories where categories.id=expenditures.name) as referance,
                date_shamsi as date,
                description as tafsel,
                12 as order_n
                from expenditures

                union all

                select
                emp_salary.id as ids,
                'اجرای معاش' as activity_type,
                null as status_type,
                null as dakhl_name,
                amount,
                (select currency from currency where currency.id=employees.fname) as currency_name,
                employees.name as referance,
                date,
                description as tafsel,
                13 as order_n
                from emp_salary join employees on employees.id=emp_id

                union all

                select
                emp_payments.id as ids,
                'پرداخت معاش' as activity_type,
                null as status_type,
                (select employees.name from employees where employees.id=emp_payments.currency) as dakhl_name,
                amount,
                (select currency from currency where currency.id=employees.fname) as currency_name,
                employees.name as referance,
                date,
                description as tafsel,
                14 as order_n
                from emp_payments join employees on employees.id=emp_id
               
                ) as combined
                where $date order by date,order_n asc";

            $id = 0;

            $result = mysqli_query($con, $query);
            //die($con->error);
            while ($row = mysqli_fetch_assoc($result)) {
                $id++;

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $row['activity_type']; ?></td>
                    <td><?php echo $row['status_type']; ?></td>
                    <td><?php echo $row['dakhl_name']; ?></td>
                    <td><?php echo my_number_format($row['amount']); ?></td>
                    <td><?php echo $row['currency_name']; ?></td>
                    <td><?php echo $row['referance']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['tafsel']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>