<?php

session_start();
$_SESSION['title'] = 'راپور جنس';
include('../home/menu.php');

$id1 = $_GET['id'];
$query1 = "select *  from items_vu where id='$id1'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$name = $row1['name'];
$amount = $row1['amount'];
$stock_name = $row1['stock_name'];
$initial_belance = $row1['initial_belance'];

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">راپور <?php echo $name; ?> (<?php echo $stock_name; ?>)</div>
        </h5>
        <form method="post" class="d-flex gap-1 mb-2 no_print">
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'صورت حساب جنس',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#item_info', skipLastColumns: 0},
                        { selector: '#item_info_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </form>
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
                    <div><input type="search" name="search" class="form-control" placeholder="جستجو"></div>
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
        <table id="item_info" class="table table-bordered">
            <tr>
                <th>شماره</th>
                <th> نام مرجع</th>
                <th>تفصیل </th>
                <th>بل نمبر </th>
                <th>تاریخ </th>
                <th> تعداد </th>
                <th> تعداد در موجودی </th>
                <th> قیمت </th>
                <th> مجموعه </th>
                <th> مفاد جنس </th>
                <th> نوع معامله </th>
                <th> بیلانس </th>
            </tr>
            <?php
            $tot_kharid = 0;
            $tot_kharid_m = 0;
            $tot_mostarad = 0;
            $tot_frosh = 0;
            $tot_mafad = 0;
            $tot_mawjodi = 0;
            $tot_amad = 0;
            $tot_raft = 0;
            $tot_pin = 0;
            $tot_pout = 0;


            if (isset($_POST['filter'])) {

                $dateid = $_GET['id'];
                $cust_id = $_GET['id'];
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];
                $belance = 0;


                $query = "select *,
                (select name from stock where id = general_items_vu.stock) as stock
                from general_items_vu where item_id ='$dateid' and date_meladi between '$date1' and '$date2' order by date_shamsi asc, mamila_type desc ";
                $initial_belance = 0;
            } else {

            ?>

                <tr class="font-weight-bold">
                    <td>0</td>
                    <td> </td>
                    <td> از درک تعداد اولیه </td>
                    <td> </td>
                    <td> </td>
                    <td hidden=""> </td>
                    <td> <?php echo $initial_belance; ?> </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td> <?php echo $initial_belance; ?> </td>

                </tr>

                <?php

                if (isset($_GET['id'])) {
                    $company = $_GET['id'];
                    $belance = $initial_belance;
                    $query = "select *,
                    (select name from stock where id = gi.stock) as stock
                    from general_items_vu as gi where item_id ='$company' order by date_shamsi asc, mamila_type desc ";
                }
            }
            $id = 0;
            $tot_mafad_jense = 0;
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id++;
                $table_id = $row['table_id'];
                $name = $row['name'];
                $stock = $row['stock'];
                $comp_name = $row['comp_name'];
                $comp_description = $row['comp_description'];
                $bill_id = $row['bill_id'];
                $amount = $row['amount'];
                $pesh_amount = $row['pesh_amount'];
                $price = $row['price'];
                $buy_price = $row['buy_price'];
                $mamila_type = $row['mamila_type'];
                $date_meladi = $row['date_meladi'];
                $date_shamsi = $row['date_shamsi'];
                $mafad_jense = '';

                $style_color;
                $text;
                if ($mamila_type == "pr") {
                    $text = 'خرید جنس';
                    $belance += $pesh_amount;
                    $style_color = "style='color:black;'";
                    $tot_kharid += $pesh_amount;
                } elseif ($mamila_type == "pr_m") {
                    $text = 'مستردی خرید';
                    $belance -= $pesh_amount;
                    $style_color = "style='color:red;'";
                    $tot_kharid_m += $pesh_amount;
                } elseif ($mamila_type == "2") {
                    $text = ' مستردی';
                    $belance += $pesh_amount;
                    $style_color = "style='color:black; '";
                    $tot_mostarad += $pesh_amount;
                } elseif ($mamila_type == "3") {
                    $text = ' خرید';
                    $belance += $pesh_amount;
                    $style_color = "style='color:black; '";
                    $tot_mostarad += $pesh_amount;
                } elseif ($mamila_type == "amad") {
                    $text = 'آمد از طریق انتقال';
                    $belance += $amount;
                    $style_color = "style='color:black; '";
                    $tot_amad += $amount;
                } elseif ($mamila_type == "raft") {
                    $text = 'رفت از طریق انتقال';
                    $belance -= $amount;
                    $style_color = "style='color:red; '";
                    $tot_raft += $amount;
                } elseif ($mamila_type == "p_in" || $mamila_type == "p_in_new") {
                    $text = 'رفت به پروسس';
                    $belance -= $amount;
                    $style_color = "style='color:red; '";
                    $tot_pin += $amount;
                } elseif ($mamila_type == "p_out" || $mamila_type == "p_out_new") {
                    $text = 'آمد از پروسس';
                    $belance += $amount;
                    $style_color = "style='color:black; '";
                    $tot_pout += $amount;
                } else {
                    $text = 'فروش';
                    $belance -= $pesh_amount;
                    $style_color = "style='color:red; '";
                    $tot_frosh += $pesh_amount;
                    $tot_price = $amount * $price;
                    $tot_tamam = $amount * $buy_price;
                    $mafad_jense = $tot_price - $tot_tamam;
                    $tot_mafad_jense += $mafad_jense;
                    $mafad_jense = number_format($mafad_jense, 2);
                }
                $correct_belance = number_format($belance, 2);

                if ($mamila_type == "p_in_new" || $mamila_type == "p_out_new") {
                    $date_shamsi = $date_shamsi;
                }

                $pesh_amount == '' ? $pesh_amount = 0 : $pesh_amount;
                $price == '' ? $price = 0 : $price;
                ?>

                <tr>
                    <td <?php echo $style_color; ?>><?php echo $id; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $comp_name; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $comp_description; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $table_id; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $date_shamsi; ?></td>
                    <td <?php echo $style_color; ?>><?php echo my_number_format($amount); ?></td>
                    <td <?php echo $style_color; ?>><?php echo my_number_format($pesh_amount); ?></td>
                    <td <?php echo $style_color; ?>><?php echo my_number_format($price); ?></td>
                    <td <?php echo $style_color; ?>><?php echo $price == '' ? '' : my_number_format($amount * $price); ?></td>
                    <td <?php echo $style_color; ?>><?php echo $mafad_jense; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $text; ?></td>
                    <td><?php echo $correct_belance; ?></td>
                </tr>
            <?php } ?>
        </table>

    </div>

    <hr>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="Pinar brand_color">گزارشات عمومی</div>
        </h5>
    </div>

    <div class="bg-white rounded-3 shadow-sm pt-3">
        <table id="item_info_total" class="table table-bordered">
            <tr>
                <th>تعداد_اولیه</th>
                <th>خرید(کمپنی)</th>
                <th>فروش/مستردی(کمپنی)</th>
                <th> انتقال_گدام(رفت)</th>
                <th>انتقال_گدام(آمد)</th>
                <th> پروسس(رفت)</th>
                <th>پروسس(آمد)</th>
                <th>خرید/مستردی(مشتری)</th>
                <th>فروش(مشتری)</th>
                <th>موجودی فعلی</th>
                <th>مفاد مجموعی</th>
            </tr>


            <tr class="font-weight-bold">
                <td><?php echo number_format($initial_belance, 2); ?></td>
                <td><?php echo number_format($tot_kharid, 2); ?></td>
                <td><?php echo number_format($tot_kharid_m, 2); ?></td>
                <td><?php echo number_format($tot_raft, 2); ?></td>
                <td><?php echo number_format($tot_amad, 2); ?></td>
                <td><?php echo number_format($tot_pin, 2); ?></td>
                <td><?php echo number_format($tot_pout, 2); ?></td>
                <td><?php echo number_format($tot_mostarad, 2); ?></td>
                <td><?php echo number_format($tot_frosh, 2); ?></td>

                <?php
                $tot_remain = ($initial_belance + $tot_kharid + $tot_amad + $tot_mostarad + $tot_pout) - ($tot_frosh + $tot_raft + $tot_pin + $tot_kharid_m);
                ?>


                <td><?php echo number_format($tot_remain, 2); ?></td>
                <td style="direction:ltr; float:right;"><?php echo number_format($tot_mafad_jense, 2); ?></td>

            </tr>

        </table>

    </div>

    <?php include('../home/footer.php'); ?>

    </body>

    </html>