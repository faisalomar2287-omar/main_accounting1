<?php

session_start();
$_SESSION['title'] = 'لیست دخل ها';
include('../home/menu.php');

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $currency = $_POST['currency'];
    $discripition = $_POST['description'];
    $type = $_POST['type'];
    $initial_belance = $_POST['initial_belance'];
    $date = $_POST['date'];
    $u_id = $_SESSION['u_id'];


    $query = "insert into employees values(NULL,'$name','$currency','.','.','$date','$discripition','0','$type','$initial_belance')";
    $result = mysqli_query($con, $query);


    $query2 = "SELECT id from employees order by id DESC limit 1";
    $result2 = mysqli_query($con, $query2);
    $row = mysqli_fetch_assoc($result2);
    $dakhl_new_id = $row['id'];


    $query3 = "insert into dakhl_access values('$u_id','$dakhl_new_id',1)";
    $result3 = mysqli_query($con, $query3);
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن دخل جدید</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست دخل ها',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#dakhl_table', skipLastColumns: 3}
                        ]
                    })">چاپ اکسل</button></div>
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>
        <?php if (!($_SESSION['role'] == 1)) { ?>
            <form method="post" class="row no_print">
                <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="نام دخل" name='name'></div>
                <div class="col-lg-1 col-md-4 col-6">
                    <select required name="currency" class="form-select">
                        <option value="">ارز</option>
                        <?php
                        $query = "select * from currency";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '" >' . $row['currency'] . '</option>';
                        } ?>
                    </select>
                </div>
                <div class="col-lg col-md-4 col-6">
                    <select required="" name="type" class="form-select">
                        <option value="1"> مربوط شرکت </option>
                        <option <?php echo $c_sahm_karmand; ?> value="3"> مربوط کارمند </option>
                    </select>
                </div>
                <div class="col-lg col-md-4 col-12" hidden><input class="form-control" type='text' placeholder="تفصیلات" value='0' name='description'></div>
                <div class="col-lg col-md col-12"><input class="form-control" step="any" type='number' placeholder="بیلانس اولیه" name='initial_belance'></div>
                <div class="col-lg col-md col-6"><input class="form-control" type='text' value="<?php echo toShamsi(date("Y-m-d")); ?>" name='date'></div>
                <div class="col-lg-1 col-md-2 col-6"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
            </form>
        <?php } ?>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="Pinar brand_color">لیست دخل ها</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="dakhl_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام دخل</th>
                <th>ارز</th>
                <th hidden="">تفصیل</th>
                <th>تاریخ ایجاد</th>
                <th hidden="">بیلانس اولیه </th>
                <th>مقدار پول موجود </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if (!($_SESSION['role'] == 1)) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
            </tr>
            <?php

            $query = "select id,name,fname,job,initial_belance,start_date,
        (select currency from currency where id = d.fname) as cur_name,
    
        (select sum(amount) from emp_payments where currency=d.id) as emp_payment,
        
        (select sum(amount) from expenditures_vu where dakhl=d.id and (type = '0' OR type = '1')) as expan,
        
        (select sum(amount) from expenditures_vu where dakhl=d.id and type = '2') as haieed,

        (select sum(amount) from lowmoney where currency = d.id  and type = 'poli') as lowmaney,
            
        (select sum(amount) from purchase_reciepts where dakhl = d.id and type='raft')as purcb_raft,

        (select sum(amount) from purchase_reciepts where dakhl = d.id and type='amad')as purcb_amad,

        (select sum(amount) from receipts where dakhl = d.id and type=0)as rec_amad,
        
        (select sum(amount) from receipts where dakhl = d.id and type=2)as rec_raft,
        
        (select sum(amount_from) from transactions where transactions.from = d.id) as amount_kam,

        (select sum(price*amount) from mashinary where mashinary.currency = d.id) as mashinary,
    
        (select sum(amount_for) from transactions where transactions.for = d.id) as amount_zaiad
        
        from employees  as d where status = 1 or status = 3 ";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {

                $id = $row['id'];
                $description = $row['job'];
                $currency = $row['cur_name'];
                $name = $row['name'];
                $date = $row['start_date'];
                $initial_belance = $row['initial_belance'];
                $emp_payment = $row['emp_payment'];
                $expan = $row['expan'];
                $haieed = $row['haieed'];
                $lowmaney = $row['lowmaney'];
                $purcb_raft = $row['purcb_raft'];
                $purcb_amad = $row['purcb_amad'];
                $rec_amad = $row['rec_amad'];
                $rec_raft = $row['rec_raft'];
                $amount_kam = $row['amount_kam'];
                $amount_zaiad = $row['amount_zaiad'];
                $mashinary = $row['mashinary'];


                $total_money = ($initial_belance + $purcb_amad + $rec_amad + $amount_zaiad + $haieed) - ($expan + $purcb_raft + $emp_payment + $amount_kam + $lowmaney + $rec_raft + $mashinary);

                $total_money = number_format($total_money, 2);

                    if ((isset($_SESSION['dakhl_access' . $id]) && $_SESSION['dakhl_access' . $id] == $id) || $_SESSION['role'] == 4) { ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td><?php echo $name; ?></td>
                            <td><?php echo $currency; ?></td>
                            <td hidden=""><?php echo $description; ?></td>
                            <td><?php echo $date; ?></td>
                            <td hidden=""><?php echo $initial_belance; ?></td>
                            <td><?php echo $total_money; ?></td>
                            <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش </a></td>
                            <?php } ?>
                            <?php if (!($_SESSION['role'] == 1)) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-light border" href="../transactions/add.php?id=<?php echo $id; ?>">انتقال پول </a></td>
                            <?php } ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="general.php?id=<?php echo $id; ?>">صورت حساب</a></td>
                            <td class="td-btn" hidden=""><a class="btn btn-sm btn-light border" href="../orders_receipt/list.php?v_id=<?php echo $id; ?> ">آمد پول</a></td>
                        </tr>
            <?php
                    }
                }
            ?>

        </table>

    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>