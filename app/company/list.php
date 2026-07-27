<?php

session_start();
$_SESSION['title'] = 'لیست کمپنی ها';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $description = $_POST['description'];
    $initial_belance = $_POST['initial_belance'];
    $currency = $_POST['currency'];
    $query = "insert into companies  values(NULL ,'$name','$phone','$description','$initial_belance','$currency')";
    $result = mysqli_query($con, $query);

    echo "<script>
        function redirect(){
            window.location='list.php';
        }
        setTimeout('redirect()',0);
    </script>";
}

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>
        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن کمپنی جدید</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
    
                <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'لیست کمپنی ها',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#company_table', skipLastColumns: 5},
                        { selector: '#company_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="نام کمپنی" name='name'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="تیلفون" name='phone'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder="مشخصات" name='description'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='number' step="any" placeholder="معاملات اولیه" name='initial_belance'></div>
            <div class="col-lg col-md-4 col-6">
                <select required id="ctrl-cid" class="form-select" name="currency" placeholder=" یک ارز را انتخاب کنید ...">
                    <option value=""> انتخاب ارز </option>
                    <?php
                    $query = "select * from currency";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['id'] == $cid) {
                            $selected = "selected";
                        } else {
                            $selected = "";
                        }
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['currency'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg-1 col-md-4 col-6"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

        <hr class="no_print">

    <?php } ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="Pinar brand_color">لیست کمپنی ها</div>
        </h5>
        <form method="post" class="d-flex gap-1 mb-2 no_print">
            <div class="my-1">
                <select name="status" class="rounded-2 px-1">
                    <option value="all">همه کمپنی ها</option>
                    <option value="normal">عادی</option>
                    <option value="talab">طلبدار</option>
                    <option value="qarz">قرضدار</option>
                </select>
            </div>
            <div class="my-1"><input type="search" autofocus placeholder="جستجو" class="form-control input-sm" name="search"></div>
            <div class="my-1"><input class="btn btn-sm btn-secondary" type="submit" name="searchsubmit" value="نمایش"></div>
        </form>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="company_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کمپنی</th>
                <th>تیلفون</th>
                <th>ارز</th>
                <th hidden=""> معاملات اولیه</th>
                <th hidden=""> مجموع خریداری</th>
                <th hidden=""> مجموع آمد پول</th>
                <th hidden=""> مجموع رسید پول</th>
                <th> مجموع معاملات</th>
                <th>حالت</th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
                <th class="td-btn"></th>
            </tr>
            <?php
            $total_amount_af = 0;
            $total_amount_kal = 0;
            $total_amount_doll = 0;

            if (isset($_POST['search'])) {
                $search = $_POST['search'];
                $searchquery = "select * from compnies_bal_vu where name like '%$search%'";
            } else {
                $searchquery = "select * from compnies_bal_vu order by id desc limit $row_number offset $show_row";
            }
            $result = mysqli_query($con, $searchquery);

            $qarz_afg = 0;
            $talab_afg = 0;
            $qarz_kal = 0;
            $talab_kal = 0;
            $qarz_dol = 0;
            $talab_dol = 0;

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

                if ($cur_name == 'افغانی') {
                    $color = 'row_color1';
                } else if ($cur_name == 'کلدار') {
                    $color = 'row_color2';
                } else if ($cur_name == 'دالر') {
                    $color = 'row_color3';
                }

                $status = isset($_POST['status']) ? $_POST['status'] : '';

                if ($loan <= 1) {
                    if ($status == 'normal' || $status == 'talab') {
                        continue;
                    }
                    $text1 = 'قرضدار';
                    if ($cur_name == 'افغانی') {
                        $qarz_afg += $loan;
                    } else if ($cur_name == 'کلدار') {
                        $qarz_kal += $loan;
                    } else if ($cur_name == 'دالر') {
                        $qarz_dol += $loan;
                    }
                } else if ($loan >= -1) {
                    if ($status == 'normal' || $status == 'qarz') {
                        continue;
                    }
                    $text1 = 'طلبدار';
                    if ($cur_name == 'افغانی') {
                        $talab_afg += $loan;
                    } else if ($cur_name == 'کلدار') {
                        $talab_kal += $loan;
                    } else if ($cur_name == 'دالر') {
                        $talab_dol += $loan;
                    }
                } else {
                    if ($status == 'qarz' || $status == 'talab') {
                        continue;
                    }
                    $text1 = 'صفر شده';
                }

            ?>
                <tr class="<?php echo $color . ' ' . $status; ?>">
                    <td><?php echo $id; ?></td>
                    <td>
                        <a <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) {
                                echo 'href="edit.php?id=' . $id . '"';
                            } ?>> <?php echo $name; ?> </a>
                    </td>
                    <td><a href="https://wa.me/<?php echo $phone; ?>" target="_blank"><?php echo $phone; ?></a></td>
                    <td><?php echo $cur_name; ?></td>
                    <td hidden=""><?php echo $initial_belance; ?></td>
                    <td hidden=""><?php echo number_format($total, 0); ?></td>
                    <td hidden=""><?php echo number_format($amad, 0); ?></td>
                    <td hidden=""><?php echo number_format($raft, 0); ?></td>
                    <td><?php echo number_format($loan, 2); ?></td>
                    <td><?php echo $text1; ?></td>
                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="../purchases/add.php?id=<?php echo $id; ?>">خرید جدید</a></td>
                    <?php } ?>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" id="bordar" href="../purchases/list.php?id=<?php echo $id; ?>">خریداری</a></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="../purchases_reciept/list.php?id=<?php echo $id; ?>">رسیدات</a></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="../purchases_reciept/general.php?id=<?php echo $id; ?>">صورت حساب</a></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="general_items.php?id=<?php echo $id; ?>">راپور اموال</a></td>
                    <td hidden="" class="td-btn"><a class="btn btn-sm btn-light border" href="guzareshat.php?id=<?php echo $id; ?>">گزارشات</a></td>
                </tr>

            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="company_table_total" class="table table-bordered">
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

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>