<?php

session_start();
$_SESSION['title'] = 'سرمایه عمومی';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <div id="set_btn"></div>
        <h4 class="Pinar">سرمایه عمومی</h4>
        <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
    </div>

    <hr>

    <h5 class="d-flex align-items-start gap-2">
        <div><i class="fa-solid fa-sack-dollar"></i></div>
        <div class="Pinar brand_color">ارزش پولی اموال موجود</div>
    </h5>
    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام گدام</th>
                <th>ارز</th>
                <th> موجودی جنس</th>
            </tr>
            <?php

            $total_belance_af = 0;
            $total_belance_kal = 0;
            $total_belance_doll = 0;
            $total_amwal = 0;

            $gudam_id = "";
            $flag = true;

            $query = "select s.id ,s.name ,c.currency, 
                    IFNULL((select sum(amount*buy_price) from items where currency = c.id and stock = s.id),0) as total_amwal 
                    from stock as s 
                    cross join 
                    currency as c order by s.id";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $currency = $row['currency'];
                $name = $row['name'];
                $total_amwal = $row['total_amwal'];

                if ($currency == 'افغانی') {
                    $total_belance_af += $total_amwal;
                } elseif ($currency == 'کلدار') {
                    $total_belance_kal += $total_amwal;
                } elseif ($currency == 'دالر') {
                    $total_belance_doll += $total_amwal;
                }

                if ($gudam_id != $id) {
                    $gudam_id = $id;
                    $flag = true;
                } else {
                    $flag = false;
                }

            ?>
                <tr>
                    <td><?php if ($flag)  echo $id; ?></td>
                    <td><?php if ($flag)  echo $name; ?></td>
                    <td><?php echo $currency; ?></td>
                    <td><?php $total_amwal = number_format($total_amwal, 2);
                        echo $total_amwal; ?></td>
                </tr>
            <?php
            }
            ?>
            <tr>
                <td>ارزش مجموعی دالر</td>
                <td><?php echo number_format($total_belance_doll, 2); ?></td>
            </tr>
            <tr>
                <td>ارزش مجموعی افغانی</td>
                <td><?php echo number_format($total_belance_af, 2); ?></td>
            </tr>
            <tr>
                <td>ارزش مجموعی کلداری</td>
                <td><?php echo number_format($total_belance_kal, 2); ?></td>
            </tr>

        </table>
    </div>

    <h5 class="d-flex align-items-start gap-2 mt-3">
        <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
        <div class="Pinar brand_color">مجموع قروض و طلبات</div>
    </h5>
    <div class="bg-white rounded-3 shadow-sm pt-3">
        <table class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموع طلب کمپنی ها</th>
                <th>مجموع طلب کارمندان</th>
                <th>مجموع قرض بالای مشتریان</th>
            </tr>
            <?php
            $query1 = "select *,
            (select sum((initial_belance+total+amad)-(total_mostaradi+raft+total_kharid)) from customer_bal_vu where type=c.id)as loan,
            (select sum((initial_belance+total+amad+c_masraf)-(raft+total_mostarad)) from compnies_bal_vu where currency= c.id)as talab,
            (select sum((initial_belance+total_salary)-(total_payment)) from emp_belance_vu where fname = c.id and status = 2)as talab_employees, 
            (select sum(total_salary - total_payment) from emp_belance_vu where fname = c.id and status = 3)as talab_employees_dakhl 
            
            from currency as c ";
            $result1 = mysqli_query($con, $query1);
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $id = $row1['id'];
                $loan = $row1['loan'];
                $talab = $row1['talab'];
                $talab_employees = $row1['talab_employees'];
                $talab_employees_dakhl = $row1['talab_employees_dakhl'];

                $talab_employees  += $talab_employees_dakhl;

                $currency = $row1['currency'];
                $total_mamila = $loan - ($talab + $talab_employees);

                if ($id == 1) {
                    $total_belance_af += $total_mamila;
                } elseif ($id == 2) {
                    $total_belance_kal += $total_mamila;
                } elseif ($id == 3) {
                    $total_belance_doll += $total_mamila;
                }

            ?>
                <tr>
                    <td><?php echo $currency; ?></td>
                    <td><?php echo number_format($talab, 2); ?></td>
                    <td><?php echo number_format($talab_employees, 2); ?></td>
                    <td><?php echo number_format($loan, 2); ?></td>
                </tr>

            <?php

            }
            ?>

        </table>
    </div>

    <h5 class="d-flex align-items-start gap-2 mt-3">
        <div><i class="fa-solid fa-sack-dollar"></i></div>
        <div class="Pinar brand_color">مجموع سرمایه</div>
    </h5>
    <div class="bg-white rounded-3 shadow-sm pt-3">
        <table class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموع پول نقد موجود</th>
                <th>ارزش تجهیزآلات</th>
                <th>اصل سرمایه</th>
            </tr>

            <?php
            $query1 = "select * ,
                
            (select sum(initial_belance)from dakhl_money_vu where fname=c.id)as initial_belance,

            (select sum(rec_amad)from dakhl_money_vu where fname=c.id)as rec_amad,
            (select sum(rec_raft)from dakhl_money_vu where fname=c.id)as rec_raft,

            (select sum(purcb_amad)from dakhl_money_vu where fname=c.id)as purcb_amad,

            (select sum(purcb_raft)from dakhl_money_vu where fname=c.id)as purcb_raft,

            (select sum(expan)from dakhl_money_vu where fname=c.id)as expan,
            
            (select sum(hawaied)from dakhl_money_vu where fname=c.id)as hawaied,

            (select sum(amount)from expenditures_vu where currency=c.id and type=1)as sharik_expan,

            (select sum(emp_payment)from dakhl_money_vu where fname=c.id)as emp_payment,

            (select sum(amount_kam)from dakhl_money_vu where fname=c.id)as amount_kam,

            (select sum(amount_zaiad)from dakhl_money_vu where fname=c.id)as amount_zaiad,

            (select sum(lowmaney)from dakhl_money_vu where fname=c.id)as lowmaney,

            (select sum(amount*price)from mashinary where currency != 0 and main_currency=c.id)as mashinary,
            
            (select sum((amount*price) - ((amount*price)/100*destruction_rate)) from mashinary where main_currency=c.id)as tot_tajhizalat


                from  currency as c ";
            $result1 = mysqli_query($con, $query1);
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $id = $row1['id'];
                $currency = $row1['currency'];
                $initial_belance = $row1['initial_belance'];
                $expan = $row1['expan'];
                $hawaied = $row1['hawaied'];
                $purcb_amad = $row1['purcb_amad'];
                $purcb_raft = $row1['purcb_raft'];
                $rec_amad = $row1['rec_amad'];
                $rec_raft = $row1['rec_raft'];
                $amount_kam = $row1['amount_kam'];
                $amount_zaiad = $row1['amount_zaiad'];
                $lowmaney = $row1['lowmaney'];
                $mashinary = $row1['mashinary'];
                $sharik_expan = $row1['sharik_expan'];
                $emp_payment = $row1['emp_payment'];
                $tot_tajhizalat = $row1['tot_tajhizalat'];

                $dakhl_money = ($initial_belance + $purcb_amad + $rec_amad + $amount_zaiad + $hawaied) - ($expan + $purcb_raft + $amount_kam + $lowmaney + $mashinary + $emp_payment + $rec_raft);

                if ($id == 1) {
                    $total_belance_af += $dakhl_money + $tot_tajhizalat;
                    $total_belance_af += $sharik_expan;
                } elseif ($id == 2) {
                    $total_belance_kal += $dakhl_money + $tot_tajhizalat;
                    $total_belance_kal += $sharik_expan;
                } elseif ($id == 3) {
                    $total_belance_doll += $dakhl_money + $tot_tajhizalat;
                    $total_belance_doll += $sharik_expan;
                }


            ?>



                <tr>
                    <td><?php echo $currency; ?></td>
                    <td>
                        <?php
                        $ndakhl_money = number_format($dakhl_money, 2);
                        echo $ndakhl_money;
                        ?>
                    </td>

                    <td><?php echo number_format($tot_tajhizalat, 2); ?></td>
                    <td>

                        <?php


                        if ($id == 1) {
                            $belance_af = number_format($total_belance_af, 2);
                            echo $belance_af;
                        } elseif ($id == 2) {
                            $belance_kal = number_format($total_belance_kal, 2);
                            echo $belance_kal;
                        } elseif ($id == 3) {
                            $belance_doll = number_format($total_belance_doll, 2);
                            echo $belance_doll;
                        }


                        ?></td>

                </tr>

            <?php } ?>

        </table>
    </div>
    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div id="get_btn"><a class="btn btn-sm btn-teal" href="belances_list.php?af=<?php echo str_replace(',', '', $belance_af); ?>&&kal=<?php echo str_replace(',', '', $belance_kal); ?>&&doll=<?php echo str_replace(',', '', $belance_doll); ?>">تثبیت سرمایه</a></div>
    <?php } ?>
</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {
        $('#set_btn').html($('#get_btn').html());
        $('#get_btn').html('');
    })
</script>

</body>

</html>