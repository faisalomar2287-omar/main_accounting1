<?php

session_start();
$_SESSION['title'] = 'راپورهای عمومی';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        <h4 class="Pinar">راپور های عمومی</h4>
        <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="d-flex gap-2 my-2">
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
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

    <hr class="no_print">

    <div class="row">
        <div class="col-lg-6 col-md-12 my-2">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-truck-ramp-box"></i></div>
                <div class="Pinar brand_color">راپور عمومی کمپنی ها</div>
            </h5>
            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <tr>
                        <th>ارز </th>
                        <th>خریداری </th>
                        <th>مستردی </th>
                        <th>رفت پول </th>
                        <th>آمد پول </th>
                    </tr>
                    <?php if (isset($_POST['filter'])) {
                        $date1 = $_POST['from_date'];
                        $date2 = $_POST['to_date'];

                        $query1 = "select id , currency,
                        IFNULL((select sum(total) from purchase_list_vu where date_shamsi BETWEEN '$date1' AND '$date2' and currency = c.id and (status = 0 or status = 1)),0) as total_kharid,
                        
                        IFNULL((select sum(total) from purchase_list_vu where date_shamsi BETWEEN '$date1' AND '$date2' and currency = c.id and status = 2),0) as total_mustarad,
                        
                        IFNULL((select sum(amount) from purchase_reciepts_vu where date_shamsi BETWEEN '$date1' AND '$date2' and currency = c.id and type = 'raft'),0) as total_raft,
                        
                        IFNULL((select sum(amount) from purchase_reciepts_vu where date_shamsi BETWEEN '$date1' AND '$date2' and currency = c.id and type = 'amad'),0) as total_amad            
                        
                        from currency as c";
                        $result1 = mysqli_query($con, $query1);

                        while ($row = mysqli_fetch_assoc($result1)) {

                            $id = $row['id'];
                            $currency = $row['currency'];
                            $total_kharid = $row['total_kharid'];
                            $total_mustarad = $row['total_mustarad'];
                            $total_raft = $row['total_raft'];
                            $total_amad = $row['total_amad'];
                    ?>
                            <tr>
                                <td><?php echo $currency; ?></td>
                                <td><?php echo number_format($total_kharid, 2); ?></td>
                                <td><?php echo number_format($total_mustarad, 2); ?></td>
                                <td><?php echo number_format($total_raft, 2); ?></td>
                                <td><?php echo number_format($total_amad, 2); ?></td>
                            </tr>
                    <?php }
                    } ?>
                </table>
            </div>
        </div>
        <div class="col-lg-6 col-md-12 my-2">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-users"></i></div>
                <div class="Pinar brand_color">راپور عمومی مشتریان</div>
            </h5>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                        <th>ارز</th>
                        <th>فروشات</th>
                        <th>مستردی</th>
                        <th>خریداری</th>
                        <th>آمد پول</th>
                        <th>رفت پول</th>
                    </tr>
                    <?php if (isset($_POST['filter'])) {
                        $date1 = $_POST['from_date'];
                        $date2 = $_POST['to_date'];
                        $query = "select id , currency , 
            
                        IFNULL((select sum(total-total_c_discount) from order_vu where (status = 0 or status = 1)  and date_shamsi BETWEEN '$date1' and '$date2' and cur_id = c.id),0) as total_frosh,
                        
                        IFNULL((select sum(total-total_c_discount) from order_vu where status = 2 and date_shamsi BETWEEN '$date1' and '$date2' and cur_id = c.id),0) as total_mostaradi,
                        
                        IFNULL((select sum(total-total_c_discount) from order_vu where status = 3 and date_shamsi BETWEEN '$date1' and '$date2' and cur_id = c.id),0) as total_kharid,
                        
                        IFNULL((select sum(amount) from reciepts_vu where shamsi_date BETWEEN '$date1' and '$date2' and cur_id = c.id and type = 0),0) as total_receipt,
                        
                        IFNULL((select sum(amount) from reciepts_vu where shamsi_date BETWEEN '$date1' and '$date2' and cur_id = c.id and type = 2),0) as total_raftpoll
                        
                        from currency as c  ";
                        $result = mysqli_query($con, $query);
                        $total_frosh = 0;
                        $total_mostaradi = 0;
                        $total_kharid = 0;
                        $total_receipt = 0;
                        $total_raftpoll = 0;

                        while ($row = mysqli_fetch_assoc($result)) {
                            $currency = $row['currency'];
                            $total_frosh = $row['total_frosh'];
                            $total_mostaradi = $row['total_mostaradi'];
                            $total_kharid = $row['total_kharid'];
                            $total_receipt = $row['total_receipt'];
                            $total_raftpoll = $row['total_raftpoll'];
                    ?>
                            <tr>
                                <td><?php echo $currency ?></td>
                                <td><?php echo number_format($total_frosh, 2); ?></td>
                                <td><?php echo number_format($total_mostaradi, 2); ?></td>
                                <td><?php echo number_format($total_kharid, 2); ?></td>
                                <td><?php echo number_format($total_receipt, 2); ?></td>
                                <td><?php echo number_format($total_raftpoll, 2); ?></td>
                            </tr>
                    <?php }
                    } ?>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-12 my-2">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
                <div class="Pinar brand_color">راپور عمومی مصارف</div>
            </h5>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                        <th>ارز</th>
                        <th>مصارفات شرکت</th>
                        <th>مصارفات شرکاء</th>
                        <th>عواید متفرقه</th>
                        <th>خسارات پولی</th>
                    </tr>

                    <?php
                    if (isset($_POST['filter'])) {
                        $date1 = $_POST['from_date'];
                        $date2 = $_POST['to_date'];
                        $query = "select id , currency,
                        IFNULL((select sum(amount) from expenditures_vu where currency = c.id and date BETWEEN '$date1' AND '$date2' and type = 0 ),0) as amount,

                        IFNULL((select sum(amount) from expenditures_vu where currency = c.id and date BETWEEN '$date1' AND '$date2' and type = 1 ),0) as amount_sharik,
                        
                        IFNULL((select sum(amount) from expenditures_vu where currency = c.id and date BETWEEN '$date1' AND '$date2' and type = 2 ),0) as amount_hawaied,
                        
                        IFNULL((select sum(amount) from lowmaney_vu where cur_name = c.id and date BETWEEN '$date1' AND '$date2' and type = 'poli' ),0) as low_poli
                        
                        from currency as c";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {

                            $id = $row['id'];
                            $currency = $row['currency'];
                            $amount_expan = $row['amount'];
                            $amount_expan_sharik = $row['amount_sharik'];
                            $amount_expan_hawaied = $row['amount_hawaied'];
                            $low_poli = $row['low_poli'];
                    ?>
                            <tr>
                                <td><?php echo $currency ?></td>
                                <td><?php echo number_format($amount_expan, 2); ?></td>
                                <td><?php echo number_format($amount_expan_sharik, 2); ?></td>
                                <td><?php echo number_format($amount_expan_hawaied, 2); ?></td>
                                <td><?php echo number_format($low_poli, 2); ?></td>
                            </tr>
                    <?php }
                    } ?>
                </table>
            </div>
        </div>
        <div class="col-lg-6 col-md-12 my-2">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-user"></i></div>
                <div class="Pinar brand_color">راپور عمومی معاشات</div>
            </h5>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                        <th>ارز</th>
                        <th>مجموع معاشات اجرا شده</th>
                        <th>مجموع معاشات تحویل شده</th>
                    </tr>

                    <?php
                    if (isset($_POST['filter'])) {
                        $date1 = $_POST['from_date'];
                        $date2 = $_POST['to_date'];

                        $query = "select sum(amount) as salary from emp_salary where date BETWEEN '$date1' AND '$date2' and currency = 1 ";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $salary = $row['salary'];

                        $query = "select sum(amount) as salary_kal from emp_salary where date BETWEEN '$date1' AND '$date2' and currency = 2 ";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $salary_kal = $row['salary_kal'];

                        $query = "select sum(amount) as salary_doll from emp_salary where date BETWEEN '$date1' AND '$date2' and currency = 3";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $salary_doll = $row['salary_doll'];


                        $query = "select sum(amount) as pay from emp_payments where date BETWEEN '$date1' AND '$date2' and currency = 1";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $pay = $row['pay'];

                        $query = "select sum(amount) as pay_kal from emp_payments where date BETWEEN '$date1' AND '$date2' and currency = 2";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $pay_kal = $row['pay_kal'];

                        $query = "select sum(amount) as pay_doll from emp_payments where date BETWEEN '$date1' AND '$date2' and currency = 3";
                        $result = mysqli_query($con, $query);
                        $row = mysqli_fetch_assoc($result);
                        $pay_doll = $row['pay_doll'];

                    ?>
                        <tr>
                            <td><?php echo 'افغانی'; ?></td>
                            <td><?php echo number_format($salary, 2); ?></td>
                            <td><?php echo number_format($pay, 2) ?></td>
                        </tr>

                        <tr>
                            <td><?php echo 'کلداری'; ?></td>
                            <td><?php echo number_format($salary_kal, 2); ?></td>
                            <td><?php echo number_format($pay_kal, 2) ?></td>
                        </tr>

                        <tr>
                            <td><?php echo 'دالری'; ?></td>
                            <td><?php echo number_format($salary_doll, 2); ?></td>
                            <td><?php echo number_format($pay_doll, 2) ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-12 my-2">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-sack-dollar"></i></div>
                <div class="Pinar brand_color">راپور عمومی انتقالات پولی</div>
            </h5>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                        <th>نام دخل </th>
                        <th>مجموع رفت پول</th>
                        <th>مجموع آمد پول</th>
                    </tr>
                    <?php
                    if (isset($_POST['filter'])) {
                        $date1 = $_POST['from_date'];
                        $date2 = $_POST['to_date'];

                        $query21 = "select *,
                        (select sum(amount_from) from transactions where transactions.from = e.id and date BETWEEN '$date1' AND '$date2') as total_from,
                        (select sum(amount_for) from transactions where transactions.for = e.id and date BETWEEN '$date1' AND '$date2') as total_for
                        from employees as e where status = 1 or status = 3 order by id desc  ";
                        $result21 = mysqli_query($con, $query21);
                        while ($row = mysqli_fetch_assoc($result21)) {
                            $name = $row['name'];
                            $fname = $row['fname'];
                            $total_from = $row['total_from'];
                            $total_for = $row['total_for'];

                    ?>
                            <tr>
                                <td><?php echo $name; ?></td>
                                <td><?php echo number_format($total_from, 2); ?></td>
                                <td><?php echo number_format($total_for, 2); ?></td>
                            </tr>
                    <?php }
                    }  ?>

                </table>
            </div>
        </div>
    </div>

</div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>