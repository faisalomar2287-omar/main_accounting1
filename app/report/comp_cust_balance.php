<?php

session_start();
$_SESSION['title'] = 'کمپنی و مشتری';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start my-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="Pinar brand_color">لیست کمپنی ها</div>
        </h5>
        <div class="no_print"><button class="btn btn-sm btn-warning" onclick="print();">چاپ</button></div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کمپنی</th>
                <th>تیلفون</th>
                <th>مجموع معاملات</th>
                <th>ارز</th>
                <th>وضعیت</th>
            </tr>
            <?php

            $qarz_afg = 0;
            $talab_afg = 0;
            $qarz_kal = 0;
            $talab_kal = 0;
            $qarz_dol = 0;
            $talab_dol = 0;

            $result = mysqli_query($con, "select * from compnies_bal_vu order by id desc");
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $phone = $row['phone'];
                $description = $row['description'];
                $initial_belance = $row['initial_belance'];
                $total = $row['total'];
                $total_mostarad = $row['total_mostarad'];
                $amad = $row['amad'];
                $raft = $row['raft'];
                $c_masraf = $row['c_masraf'];
                $currency = $row['currency'];
                $cur_name = $row['cur_name'];
                $loan = ($initial_belance + $total + $amad + $c_masraf) - ($raft + $total_mostarad);

                if ($loan <= 1) {
                    $text1 = 'قرضدار';
                    if ($cur_name == 'افغانی') {
                        $qarz_afg += $loan;
                    } else if ($cur_name == 'کلدار') {
                        $qarz_kal += $loan;
                    } else if ($cur_name == 'دالر') {
                        $qarz_dol += $loan;
                    }
                } else if ($loan >= -1) {
                    $text1 = 'طلبدار';
                    if ($cur_name == 'افغانی') {
                        $talab_afg += $loan;
                    } else if ($cur_name == 'کلدار') {
                        $talab_kal += $loan;
                    } else if ($cur_name == 'دالر') {
                        $talab_dol += $loan;
                    }
                } else {
                    $text1 = 'صفر شده';
                }

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><a href="https://wa.me/<?php echo $phone; ?>" target="_blank"><?php echo $phone; ?></a></td>
                    <td><?php echo number_format($loan, 2); ?></td>
                    <td><?php echo $cur_name; ?></td>
                    <td><?php echo $text1; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <hr>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th> ارز </th>
                <th> مجموع باقیات </th>
                <th> مجموع طلبات </th>
            </tr>
            <tr>
                <td> افغانی</td>
                <td><?php echo number_format($qarz_afg, 2); ?></td>
                <td><?php echo number_format($talab_afg, 2); ?></td>
            </tr>
            <tr>
                <td> کلدار</td>
                <td><?php echo number_format($qarz_kal, 2); ?></td>
                <td><?php echo number_format($talab_kal, 2); ?></td>
            </tr>
            <tr>
                <td> دالر</td>
                <td><?php echo number_format($qarz_dol, 2); ?></td>
                <td><?php echo number_format($talab_dol, 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color">لیست مشتری ها</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>اسم مشتری</th>
                <th>تیلفون</th>
                <th>مجموعه معاملات</th>
                <th>ارز</th>
                <th>وضعیت</th>
            </tr>
            <?php

            $qarz1_afg = 0;
            $talab1_afg = 0;
            $qarz1_kal = 0;
            $talab1_kal = 0;
            $qarz1_dol = 0;
            $talab1_dol = 0;

            $result = mysqli_query($con, "select * from customer_bal_vu where hide_customer=0 order by id desc");
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $phone = $row['phone'];
                $initial_belance = $row['initial_belance'];
                $total = $row['total'];
                $total_mostaradi = $row['total_mostaradi'];
                $total_kharid = $row['total_kharid'];
                $raft = $row['raft'];
                $amad = $row['amad'];
                $currency = $row['cur_name'];
                $remain = ($initial_belance + $total + $amad) - ($raft + $total_mostaradi + $total_kharid);

                if ($remain >= 1) {
                    $text = 'قرضدار';
                    if ($currency == 'افغانی') {
                        $qarz1_afg += $remain;
                    } else if ($currency == 'کلدار') {
                        $qarz1_kal += $remain;
                    } else if ($currency == 'دالر') {
                        $qarz1_dol += $remain;
                    }
                } else if ($remain <= -1) {
                    $text = 'طلبدار';
                    if ($currency == 'افغانی') {
                        $talab1_afg += $remain;
                    } else if ($currency == 'کلدار') {
                        $talab1_kal += $remain;
                    } else if ($currency == 'دالر') {
                        $talab1_dol += $remain;
                    }
                } else {
                    $text = 'صفر شده';
                }

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><a href="https://wa.me/<?php echo $phone; ?>" target="_blank"><?php echo $phone; ?></a></td>
                    <td><?php echo number_format($remain, 2); ?></td>
                    <td><?php echo $currency; ?></td>
                    <td><?php echo $text; ?></td>
                </tr>
            <?php } ?>

        </table>
    </div>

    <hr>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_table_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموع باقیات</th>
                <th>مجموع طلبات</th>
            </tr>
            <tr>
                <td> افغانی</td>
                <td><?php echo number_format($qarz1_afg, 2); ?></td>
                <td><?php echo number_format($talab1_afg, 2); ?></td>
            </tr>
            <tr>
                <td> کلدار</td>
                <td><?php echo number_format($qarz1_kal, 2); ?></td>
                <td><?php echo number_format($talab1_kal, 2); ?></td>
            </tr>
            <tr>
                <td> دالر</td>
                <td><?php echo number_format($qarz1_dol, 2); ?></td>
                <td><?php echo number_format($talab1_dol, 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">مجموعه همه</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="customer_table_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th>مجموع باقیات</th>
                <th>مجموع طلبات</th>
            </tr>
            <tr>
                <td> افغانی</td>
                <td><?php echo number_format(($qarz_afg * -1) + $qarz1_afg, 2); ?></td>
                <td><?php echo number_format($talab_afg + ($talab1_afg * -1), 2); ?></td>
            </tr>
            <tr>
                <td> کلدار</td>
                <td><?php echo number_format(($qarz_kal * -1) + $qarz1_kal, 2); ?></td>
                <td><?php echo number_format($talab_kal + ($talab1_kal * -1), 2); ?></td>
            </tr>
            <tr>
                <td> دالر</td>
                <td><?php echo number_format(($qarz_dol * -1) + $qarz1_dol, 2); ?></td>
                <td><?php echo number_format($talab_dol + ($talab1_dol * -1), 2); ?></td>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>