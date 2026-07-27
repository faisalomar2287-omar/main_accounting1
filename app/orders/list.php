<?php

session_start();
$_SESSION['title'] = 'لیست فروشات';
include('../home/menu.php');

$hide_customer_query = 'hide_customer=0';
$hide_customer_link = 'hide_customer=1';
if (isset($_GET['hide_customer'])) {
    if ($_GET['hide_customer'] == 1) {
        $hide_customer_query = 'hide_customer=1';
        $hide_customer_link = 'hide_customer=0';
    }
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><a href="list.php?<?= $hide_customer_link; ?>" class="text-black"><i class="fa-solid fa-users"></i></a></div>
            <div class="Pinar brand_color">لیست فروشات</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div <?= $c_one_row; ?>><button class="btn btn-info btn-sm order_details_btn">نمایش اقلام</button></div>
            <div>
                <select class="rounded-1 px-1 print_all">
                    <option value="yes">چاپ</option>
                    <option value="yes">با مفاد</option>
                    <option value="no">بدون‌ مفاد</option>
                </select>
            </div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست فروشات',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#order_table', skipLastColumns: 3},
                        { selector: '#order_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><button type="button" onclick="sendToPrint()" class="btn btn-sm btn-secondary">چاپ انتخابی</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body row">
                    <div class="col-lg-6 form-floating">
                        <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                        <label for="from_date">از تاریخ</label>
                    </div>
                    <div class="col-lg-6 form-floating">
                        <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                        <label for="to_date">الی تاریخ</label>
                    </div>
                    <div class="col-lg-6 form-floating">
                        <select id="visitor" name="visitor" class="form-select">
                            <option value="0">همه</option>
                            <?php $query = "select * from employees where status != 2";
                            $result = mysqli_query($con, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value=" . $row['id'] . ">" . $row['name'] . "</option>";
                            } ?>
                        </select>
                        <label for="visitor">کتگوری ها</label>
                    </div>
                    <div class="col-lg-6 form-floating">
                        <select id="status" name="status" class="form-select">
                            <option value="all">همه</option>
                            <option value="0">فروش عادی</option>
                            <option value="1">پیش فروش</option>
                            <option value="2">مستردی</option>
                            <option value="3">خرید</option>
                        </select>
                        <label for="status">حالت بل</label>
                    </div>
                    <div class="col-lg-6 form-floating">
                        <select id="remain" name="remain" class="form-select">
                            <option value="all">همه</option>
                            <option value="0">صفر شده</option>
                            <option value="1">باقی مانده</option>
                        </select>
                        <label for="remain">حسابات</label>
                    </div>
                    <div class="col-lg-6 form-floating">
                        <input type="search" id="search" name="search" class="form-control" placeholder="">
                        <label for="search">جستجو</label>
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
        <table id="order_table" class="table table-bordered">
            <tr>
                <th>همه<input type="checkbox" class="form-check-input shadow-sm noClean" id="all2" value="all"></th>
                <th>ID</th>
                <th> نام‌ مشتری</th>
                <th> تفصیل </th>
                <th> بل نمبر </th>
                <th>تاریخ‌</th>
                <th class="order_details_column dnone">نام جنس</th>
                <th class="order_details_column dnone">تعداد جنس</th>
                <th class="order_details_column dnone">قیمت جنس</th>
                <th> مجموع بل</th>
                <th> مصارف بل</th>
                <th <?php echo $c_takhfif_frosh; ?>> مجموع‌ تخفیف</th>
                <th <?php echo $c_takhfif_frosh; ?>> مجموع‌ نهایی</th>
                <th> مقدار رسید</th>
                <th>باقی مانده</th>
                <th <?php echo $c_sahm_karmand; ?>>سهم کارمند</th>
                <th <?php echo $c_kameshan; ?>> کمیشن‌ بل</th>
                <th> فروشنده</th>
                <th>تعداد قلم</th>
                <th> حالت بل </th>
                <th <?php echo $c_mafad_bill; ?>> مفاد بل </th>
                <th class="td-btn" <?php echo $c_file; ?>></th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $tot_bill = 0;
            $tot_mostarad = 0;
            $tot_kharid = 0;
            $tot_peshfrosh = 0;
            $tot_expan = 0;
            $tot_takhfif = 0;
            $tot_karmand = 0;
            $tot_mafad = 0;
            $tot_kameshan = 0;
            $tot_kameshan_kharid = 0;

            $tot_bill2 = 0;
            $tot_mostarad2 = 0;
            $tot_kharid2 = 0;
            $tot_peshfrosh2 = 0;
            $tot_expan2 = 0;
            $tot_takhfif2 = 0;
            $tot_karmand2 = 0;
            $tot_mafad2 = 0;
            $tot_kameshan2 = 0;
            $tot_kameshan_kharid2 = 0;

            $tot_bill3 = 0;
            $tot_mostarad3 = 0;
            $tot_kharid3 = 0;
            $tot_peshfrosh3 = 0;
            $tot_expan3 = 0;
            $tot_takhfif3 = 0;
            $tot_karmand3 = 0;
            $tot_mafad3 = 0;
            $tot_kameshan3 = 0;
            $tot_kameshan_kharid3 = 0;

            if (isset($_POST['filter'])) {
                $id = isset($_GET['id']) ? 'and customers_id=' . $_GET['id'] : '';
                $visitor = $_POST['visitor'] == '0' ? '' : 'and visitor=' . $_POST['visitor'];
                $date = ($_POST['from_date'] == '' || $_POST['to_date'] == '') ? '' : "and date_shamsi between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "' ";
                $status = $_POST['status'] == 'all' ? '' : 'and status=' . $_POST['status'];
                $search = $_POST['search'] == '' ? '' : "and (description like '%" . $_POST['search'] . "%' or bill_id like '%" . $_POST['search'] . "%') ";
                $query = "select * from order_vu where $hide_customer_query $id $visitor $date $status $search order by id desc";
            } else if (isset($_GET['id'])) {
                $query = "select * from order_vu where $hide_customer_query and customers_id =" . $_GET['id'] . " order by id desc";
            } else {
                $query = "select * from order_vu where $hide_customer_query order by id desc limit $row_number offset $show_row";
            }

            $result = mysqli_query($con, $query);
            $text = "";
            $color = "";

            $sum_afg_amount = 0;
            $sum_kal_amount = 0;
            $sum_dol_amount = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $date_shamsi = $row['date_shamsi'];
                $cust_name = $row['cust_name'];
                $total = $row['total'] + $row['extra_price'];
                $cust_kameshan = $row['total_cust_kameshan'];
                $total_c_discount = $row['total_c_discount'];
                $receipt = $row['receipt'];
                $expan = $row['expan'];
                $total_general_discount = $row['total_general_discount'];
                $dakhl = $row['dakhl'];
                $description = $row['description'];
                $bill_id = $row['bill_id'];
                $tot_count = $row['tot_count'];
                $status = $row['status'];
                $total_tamam = $row['total_tamam'];
                $cur_id = $row['cur_id'];
                $profit = $total - ($total_tamam + $total_c_discount + $total_general_discount);
                $correct_final_total = number_format($total - $total_c_discount, 2);

                $remain = $total - $total_c_discount + $expan - $receipt;

                if (isset($_POST['filter'])) {
                    if ($_POST['remain'] == '1' && $remain == 0) {
                        continue;
                    } else if ($_POST['remain'] == '0' && $remain != 0) {
                        continue;
                    }
                }

                if ($cur_id == 1) {
                    if ($status == 0) {
                        $text = 'فروش‌عادی';
                        $color = 'color: black;';
                        $tot_bill += $total;
                        $tot_expan += $expan;
                        $tot_takhfif += $total_c_discount;
                        $tot_karmand += $total_general_discount;
                        $tot_mafad += $profit;
                        $tot_kameshan += $cust_kameshan;
                    } elseif ($status == 1) {
                        $text = 'پیش‌فروش';
                        $color = 'color:   green;';
                        $tot_peshfrosh += $total;
                        $tot_mafad += $profit;
                        $tot_kameshan += $cust_kameshan;
                    } elseif ($status == 2) {
                        $text = 'مستردی';
                        $color = 'color:   #ff304f;';
                        $profit = -$profit;
                        $cust_kameshan = -$cust_kameshan;
                        $tot_mostarad += $total;
                        $tot_mafad += $profit;
                        $receipt = $expan;
                        $expan = 0;
                        $tot_kameshan += $cust_kameshan;
                    } elseif ($status == 3) {
                        $text = 'خرید';
                        $color = 'color:   blue;';
                        $profit = 0;
                        $tot_kharid += $total;
                        $receipt = $expan;
                        $expan = 0;
                        $tot_kameshan_kharid += $cust_kameshan;
                    }
                } else if ($cur_id == 2) {
                    if ($status == 0) {
                        $text = 'فروش‌عادی';
                        $color = 'color: black;';
                        $tot_bill2 += $total;
                        $tot_expan2 += $expan;
                        $tot_takhfif2 += $total_c_discount;
                        $tot_karmand2 += $total_general_discount;
                        $tot_mafad2 += $profit;
                        $tot_kameshan2 += $cust_kameshan;
                    } elseif ($status == 1) {
                        $text = 'پیش‌فروش';
                        $color = 'color: green;';
                        $tot_peshfrosh2 += $total;
                        $tot_mafad2 += $profit;
                        $tot_kameshan2 += $cust_kameshan;
                    } elseif ($status == 2) {
                        $text = 'مستردی';
                        $color = 'color:   #ff304f;';
                        $profit = -$profit;
                        $cust_kameshan = -$cust_kameshan;
                        $tot_mostarad2 += $total;
                        $tot_mafad2 += $profit;
                        $receipt = $expan;
                        $tot_kameshan2 += $cust_kameshan;
                        $expan = 0;
                    } elseif ($status == 3) {
                        $text = 'خرید';
                        $color = 'color:   blue;';
                        $profit = 0;
                        $tot_kharid2 += $total;
                        $receipt = $expan;
                        $expan = 0;
                        $tot_kameshan_kharid2 += $cust_kameshan;
                    }
                } else if ($cur_id == 3) {
                    if ($status == 0) {
                        $text = 'فروش‌عادی';
                        $color = 'color: black;';
                        $tot_bill3 += $total;
                        $tot_expan3 += $expan;
                        $tot_takhfif3 += $total_c_discount;
                        $tot_karmand3 += $total_general_discount;
                        $tot_mafad3 += $profit;
                        $tot_kameshan3 += $cust_kameshan;
                    } elseif ($status == 1) {
                        $text = 'پیش‌فروش';
                        $color = 'color:   green;';
                        $tot_peshfrosh3 += $total;
                        $tot_mafad3 += $profit;
                        $tot_kameshan3 += $cust_kameshan;
                    } elseif ($status == 2) {
                        $text = 'مستردی';
                        $color = 'color:   #ff304f;';
                        $profit = -$profit;
                        $cust_kameshan = -$cust_kameshan;
                        $tot_mostarad3 += $total;
                        $tot_mafad3 += $profit;
                        $receipt = $expan;
                        $expan = 0;
                        $tot_kameshan3 += $cust_kameshan;
                    } elseif ($status == 3) {
                        $text = 'خرید';
                        $color = 'color: blue;';
                        $profit = 0;
                        $tot_kharid3 += $total;
                        $receipt = $expan;
                        $expan = 0;
                        $tot_kameshan_kharid3 += $cust_kameshan;
                    }
                }

                $item_name = '';
                $item_amount = '';
                $item_price = '';

                if ($s_one_row == 1) {
                    $select = $con->query("select *,
                    order_details.amount as sell_amount,
                    order_details.price as sell_price
                    from order_details
                    join items on items.id=item_id where o_id=$id");
                    while ($read = $select->fetch_assoc()) {
                        $item_name .= $read['name'] . '<br>';
                        $item_amount .= my_number_format($read['sell_amount']) . '<br>';
                        $item_price .= my_number_format($read['sell_price']) . '<br>';

                        if ($row['cur_id'] == 1) {
                            $sum_afg_amount += $read['sell_amount'];
                        } else if ($row['cur_id'] == 2) {
                            $sum_kal_amount += $read['sell_amount'];
                        } else if ($row['cur_id'] == 3) {
                            $sum_dol_amount += $read['sell_amount'];
                        }
                    }
                }

                $file = $row['file'] == '' ? '' : '<a class="btn btn-sm btn-light border" href="../../assets/file/' . $row['file'] . '">فایل</a>';
                $bg = $row['print'] == 1 ? 'background-color: pink;' : '';
            ?>
                <tr style="<?php echo $color; ?>">
                    <td><input type="checkbox" class="form-check-input shadow-sm" name="ids[]" value="<?php echo $id; ?>"></td>
                    <td><a <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) {
                                echo 'href="edit.php?id=' . $id . '"';
                            } ?>> <?php echo $id; ?> </a></td>
                    <td><?php echo $cust_name; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $bill_id; ?></td>
                    <td><?php echo $date_shamsi; ?></td>
                    <td class="order_details_column dnone"><?php echo $item_name; ?></td>
                    <td class="order_details_column dnone"><?php echo $item_amount; ?></td>
                    <td class="order_details_column dnone"><?php echo $item_price; ?></td>
                    <td><?php echo number_format($total, 2); ?></td>
                    <td><?php echo number_format($expan, 2); ?></td>
                    <td <?php echo $c_takhfif_frosh; ?>><?php echo number_format($total_c_discount, 2); ?></td>
                    <td <?php echo $c_takhfif_frosh; ?>><?php echo $correct_final_total; ?></td>
                    <td><?php echo number_format($receipt, 2); ?></td>
                    <td><?php echo number_format($remain, 2); ?></td>
                    <td class="sahmBtn" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#sahm_edit" <?php echo $c_sahm_karmand; ?>><?php echo $total_general_discount; ?>
                        <input type="hidden" class="order_id" value="<?php echo $row['id'] ?>">
                        <input type="hidden" class="sahm_v" value=" <?php echo $total_general_discount ?> ">
                    </td>
                    <td <?php echo $c_kameshan; ?>><?php echo $cust_kameshan; ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <td><?php echo $tot_count; ?></td>
                    <td><?php echo $text; ?></td>
                    <td <?php echo $c_mafad_bill; ?>><?php echo number_format($profit, 2); ?></td>
                    <td <?php echo $c_file; ?>><?php echo $file; ?></td>

                    <td class="td-btn">
                        <?php
                        if ($status == 0 || $status == 1) {
                        ?>
                            <select autofocus class="form-select print_bill" style="<?= $bg ?> width: fit-content;" onchange="print_bill_new(this);">
                                <option value="<?php echo $id; ?>">چاپ</option>
                                <option value="<?php echo $id; ?>">باقیات</option>
                                <option value="a_<?php echo $id; ?>">عادی</option>
                            </select>

                            <script>
                                function print_bill_new(v) {

                                    var id = v.value;

                                    if (id.indexOf("a") == 0) {
                                        var x = id.split("_");
                                        window.open("genpdf.php?id=" + x[1] + "&states=normal", "_blank");
                                    } else {
                                        window.open("genpdf.php?id=" + id, "_blank");
                                    }
                                }
                            </script>
                        <?php
                        }
                        ?>
                    </td>
                    <td class="td-btn">
                        <?php
                        if ($status == 0 || $status == 1) {
                        ?>
                            <a class="btn btn-sm btn-light border" href="set_gudam_check.php?id=<?php echo $id; ?> ">چک گدام</a>
                        <?php
                        }
                        ?>
                    </td>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id; ?>" data-propmt-msg="">حذف<input type="hidden" value="<?php echo $tot_count; ?>"></a></td>
                    <?php } ?>
                </tr>


            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="order_table_total" class="table table-bordered">
            <tr>
                <th>ارز</th>
                <th class="order_details_column dnone">مجموع تعداد جنس</th>
                <th>مجموع فروشات</th>
                <th <?php echo $c_kameshan; ?>>مجموع کمیشن فروشات</th>
                <th>مجموع مستردی</th>
                <th>مجموع خریداری</th>
                <th <?php echo $c_kameshan; ?>>مجموع کمیشن خریداری</th>
                <th hidden>مجموع پیش فروش</th>
                <th>مجموع مصارفات بل</th>
                <th <?php echo $c_takhfif_frosh; ?>>مجموع تخفیف بل</th>
                <th <?php echo $c_sahm_karmand; ?>>مجموع سهام کارمندان</th>
                <th <?php echo $c_mafad_bill; ?>>مجموع مفاد</th>
            </tr>
            <tr class="font-weight-bold">
                <td><?php echo 'افغانی'; ?></td>
                <td class="order_details_column dnone"><?php echo number_format($sum_afg_amount, 2); ?></td>
                <td><?php echo number_format($tot_bill, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan, 2); ?></td>
                <td><?php echo number_format($tot_mostarad, 2); ?></td>
                <td><?php echo number_format($tot_kharid, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan_kharid, 2); ?></td>
                <td hidden><?php echo number_format($tot_peshfrosh, 2); ?></td>
                <td><?php echo number_format($tot_expan, 2); ?></td>
                <td <?php echo $c_takhfif_frosh; ?>><?php echo number_format($tot_takhfif, 2); ?></td>
                <td <?php echo $c_sahm_karmand; ?>><?php echo number_format($tot_karmand, 2); ?></td>
                <td <?php echo $c_mafad_bill; ?>><?php echo number_format($tot_mafad, 2); ?></td>
            </tr>
            <tr class="font-weight-bold">
                <td><?php echo 'کلداری'; ?></td>
                <td class="order_details_column dnone"><?php echo number_format($sum_kal_amount, 2); ?></td>
                <td><?php echo number_format($tot_bill2, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan2, 2); ?></td>
                <td><?php echo number_format($tot_mostarad2, 2); ?></td>
                <td><?php echo number_format($tot_kharid2, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan_kharid2, 2); ?></td>
                <td hidden><?php echo number_format($tot_peshfrosh2, 2); ?></td>
                <td><?php echo number_format($tot_expan2, 2); ?></td>
                <td <?php echo $c_takhfif_frosh; ?>><?php echo number_format($tot_takhfif2, 2); ?></td>
                <td <?php echo $c_sahm_karmand; ?>><?php echo number_format($tot_karmand2, 2); ?></td>
                <td <?php echo $c_mafad_bill; ?>><?php echo number_format($tot_mafad2, 2); ?></td>
            </tr>
            <tr class="font-weight-bold">
                <td><?php echo 'دالری'; ?></td>
                <td class="order_details_column dnone"><?php echo number_format($sum_dol_amount, 2); ?></td>
                <td><?php echo number_format($tot_bill3, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan3, 2); ?></td>
                <td><?php echo number_format($tot_mostarad3, 2); ?></td>
                <td><?php echo number_format($tot_kharid3, 2); ?></td>
                <td <?php echo $c_kameshan; ?>><?php echo number_format($tot_kameshan_kharid3, 2); ?></td>
                <td hidden><?php echo number_format($tot_peshfrosh3, 2); ?></td>
                <td><?php echo number_format($tot_expan3, 2); ?></td>
                <td <?php echo $c_takhfif_frosh; ?>><?php echo number_format($tot_takhfif3, 2); ?></td>
                <td <?php echo $c_sahm_karmand; ?>><?php echo number_format($tot_karmand3, 2); ?></td>
                <td <?php echo $c_mafad_bill; ?>><?php echo number_format($tot_mafad3, 2); ?></td>
            </tr>
        </table>
    </div>

</div>



<form class="modal fade overflow-auto" id="sahm_edit" method="post">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-light px-2">
            <h5 class="d-flex gap-2 pt-4 ps-2">
                <div><i class="fa-solid fa-filter"></i></div>
                <div class="brand_color">ویرایش سهم کارمند</div>
            </h5>
            <div class="modal-body">
                <input type="hidden" name="sahm_id" id="sahm_id">
                <div class="my-2">
                    <input class="form-control py-2" type="number" id="sahm_carmandan" name="sahm_carmandan" placeholder="سهم کارمند">
                </div>
            </div>
            <hr>
            <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="sahm_edit">ویرایش</button></div>
                <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
            </div>
        </div>
    </div>
</form>


<?php
if (isset($_POST['sahm_edit'])) {
    $sahm_carmandan = $_POST['sahm_carmandan'];
    $sahm_id = $_POST['sahm_id'];


    $query2 = "update orders set total_general_discount=$sahm_carmandan where id='$sahm_id'";
    $result = mysqli_query($con, $query2);


    echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
        ";
}

?>



<?php include('../home/footer.php');

if (isset($_POST['visitor'])) {
    $date1 = $_POST['from_date'];
    $date2 = $_POST['to_date'];
    $cat_name = $_POST['visitor'];
} else {
    $date1 = toShamsi(date('Y-m-d'));
    $date2 = toShamsi(date('Y-m-d'));
    $cat_name = 0;
}

?>
<script>
    $('.print_all').change(function() {
        if ($(this).val() == 'yes') {
            window.open("print_froshat_pdf.php?date1=<?php echo $date1; ?>&date2=<?php echo $date2; ?>&cat_name=<?php echo $cat_name; ?>&type=yes", "_blank");
        } else if ($(this).val() == 'no') {
            window.open("print_froshat_pdf.php?date1=<?php echo $date1; ?>&date2=<?php echo $date2; ?>&cat_name=<?php echo $cat_name; ?>&type=no", "_blank");
        }
    })



    $('.sahmBtn').click(function() {
        var id = $(this).find('.order_id').val();
        $('#sahm_id').val(id);

        var sahm = parseFloat($(this).find('.sahm_v').val());


        $('#sahm_carmandan').val(sahm);

    });
</script>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.order_details_btn').click(function() {
        $('.order_details_column').toggle();
    })
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');

        var tot_count = $(this).find('input').val();

        if (tot_count == 0) {
            var mytext = 'این ریکارد حذف خواهد شد';
            var show_ok_btn = true;
        } else {
            var mytext = 'در ابتدا اقلام را حذف نمایید';
            var show_ok_btn = false;
        }

        swal.fire({
            title: 'هشدار',
            text: mytext,
            type: 'warning',
            showCancelButton: true,
            showConfirmButton: show_ok_btn,
            cancelButtonText: 'لغو',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'حذف',

        }).then((result) => {
            if (result.value) {
                document.location.href = href;

            }
        })

    });


    function sendToPrint() {
        // Get all checked checkboxes
        const checkedBoxes = document.querySelectorAll('input[type="checkbox"]:checked');

        // Get their values
        const values = Array.from(checkedBoxes).map(cb => cb.value);

        if (values.length === 0) {
            alert("هیچ موردی انتخاب نشده است");
            return;
        }

        // Redirect with query string
        const queryString = values.map(id => `ids[]=${id}`).join('&');
        window.location.href = `print.php?${queryString}`;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const allCheckbox = document.getElementById('all2');

        // Delegate the event handling for dynamically loaded checkboxes
        document.addEventListener('change', function(event) {
            if (event.target.matches('input[type="checkbox"]:not(#all2)')) {
                // Handle individual checkbox change
                const individualCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(#all2)');
                if (!event.target.checked) {
                    allCheckbox.checked = false; // Uncheck #all if any individual checkbox is unchecked
                } else if (Array.from(individualCheckboxes).every(cb => cb.checked)) {
                    allCheckbox.checked = true; // Check #all if all individual checkboxes are checked
                }
            } else if (event.target.matches('#all2')) {
                // Handle #all checkbox change
                const individualCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(#all2)');
                individualCheckboxes.forEach(checkbox => {
                    checkbox.checked = allCheckbox.checked;
                });
            }
        });
    });
</script>

</body>

</html>