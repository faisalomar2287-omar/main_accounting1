<?php

session_start();
$_SESSION['title'] = 'معاشات کارمندان';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <?php if (!($_SESSION['role'] == 1)) { ?>
                <div><a href="add.php" class="btn btn-sm btn-primary no_print">افزودن</a></div>
            <?php } ?>
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">لیست کارمندان</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><a class="btn btn-sm btn-chocolate" href="list_payment.php">معاشات پرداخت شده</a></div>
            <div><a class="btn btn-sm btn-teal" href="list_salary.php">معاشات اجرا شده</a></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست کارمندان',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#employess_table', skipLastColumns: 6}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <form method="post" class="d-flex gap-1 mb-2 no_print">
                <div><input type="search" placeholder="جستجو" class="form-control input-sm" name="txtsearch"></div>
                <div><input class="btn btn-sm btn-secondary" type="submit" name="searchsubmit" value="نمایش"></div>
            </form>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="employess_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کارمند</th>
                <th>ارز</th>
                <th> تلفن</th>
                <th>آدرس</th>
                <th>تاریخ شروع کار</th>
                <th>وظیفه</th>
                <th> معاش</th>
                <th>بیلانس</th>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            if (isset($_POST['searchsubmit'])) {
                $search = $_POST['txtsearch'];
                $searchquery = mysqli_query($con, "select *,
                initial_belance +
                (select ifnull(sum(amount),0) from emp_salary where emp_id=employees.id) -
                (select ifnull(sum(amount),0) from emp_payments where emp_id=employees.id) as balance
                from employees where status = 2 or status = 3 and  name like '%$search%'") or die(mysqli_error($con));

                while ($row = mysqli_fetch_assoc($searchquery)) {
                    $id = $row['id'];
                    $name = $row['name'];
                    $fname = $row['fname'];
                    $phone = $row['phone'];
                    $address = $row['address'];
                    $start_date = $row['start_date'];
                    $job = $row['job'];
                    $salary = $row['salary'];
                    $status = $row['status'];
                    $balance = $row['balance'];
                    if ($fname == 1) {
                        $fname = 'افغانی';
                    }
                    if ($fname == 2) {
                        $fname = 'کلدار';
                    }
                    if ($fname == 3) {
                        $fname = 'دالر';
                    }
            ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $fname; ?></td>
                        <td><?php echo $phone; ?></td>
                        <td><?php echo $address; ?></td>
                        <td><?php echo $start_date; ?></td>
                        <td><?php echo $job; ?></td>
                        <td><?php echo $salary; ?></td>
                        <td class="ltr"><?php echo $balance; ?></td>
                        <?php if (!($_SESSION['role'] == 1)) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border has-tooltip" href="add_payment.php?id=<?php echo $id; ?> ">پرداخت</a></td>
                        <?php } ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="list_payment.php?id=<?php echo $id; ?> ">لیست پرداخت</a></td>
                        <?php if (!($_SESSION['role'] == 1)) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="add_salary.php?id=<?php echo $id; ?> ">اجرای معاش</a></td>
                        <?php } ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="list_salary.php?id=<?php echo $id; ?> ">معاشات</a></td>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="belance.php?id=<?php echo $id; ?> ">صورت حساب</a></td>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" style="border:none;" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                        <?php } ?>
                    </tr>
                <?php
                }
            } else {
                $query = "select *,
                 initial_belance +
                (select ifnull(sum(amount),0) from emp_salary where emp_id=employees.id) -
                (select ifnull(sum(amount),0) from emp_payments where emp_id=employees.id) as balance
                from employees where status = 2 or status = 3 order by id desc limit $row_number offset $show_row";
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $name = $row['name'];
                    $fname = $row['fname'];
                    $phone = $row['phone'];
                    $address = $row['address'];
                    $start_date = $row['start_date'];
                    $job = $row['job'];
                    $salary = $row['salary'];
                    $status = $row['status'];
                    $balance = $row['balance'];
                    if ($fname == 1) {
                        $fname = 'افغانی';
                    }
                    if ($fname == 2) {
                        $fname = 'کلدار';
                    }
                    if ($fname == 3) {
                        $fname = 'دالر';
                    }
                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $fname; ?></td>
                        <td><?php echo $phone; ?></td>
                        <td><?php echo $address; ?></td>
                        <td><?php echo $start_date; ?></td>
                        <td><?php echo $job; ?></td>
                        <td><?php echo $salary; ?></td>
                        <td class="ltr"><?php echo $balance; ?></td>
                        <?php if (!($_SESSION['role'] == 1)) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border has-tooltip" href="add_payment.php?id=<?php echo $id; ?> ">پرداخت</a></td>
                        <?php } ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="list_payment.php?id=<?php echo $id; ?> ">لیست پرداخت</a></td>
                        <?php if (!($_SESSION['role'] == 1)) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="add_salary.php?id=<?php echo $id; ?> ">اجرای معاش</a></td>
                        <?php } ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="list_salary.php?id=<?php echo $id; ?> ">معاشات</a></td>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="belance.php?id=<?php echo $id; ?> ">صورت حساب</a></td>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" style="border:none;" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                        <?php } ?>
                    </tr>
            <?php }
            } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>