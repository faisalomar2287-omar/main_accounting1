<?php

session_start();
$_SESSION['title'] = 'پروسس عادی';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن پروسس جدید</div>
        </h5>
        <div class="d-flex gap-1 mb-2">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-4 col-12"><input class="form-control" type='text' placeholder=" تفصیلات..." name='description'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='text' placeholder=" تاریخ شمسی" value="<?php echo toShamsi(date('Y-m-d')); ?>" name='date'></div>
            <div class="col-lg col-md-4 col-12"><input class="form-control" required type='number' step="any" placeholder="مقدار" autocomplete="off" name='amount'></div>
            <div class="col-lg col-md-4 col-12 filter_sm position-relative">
                <select class="selectpicker" required id="item_id" name="item_id" data-live-search="true">
                    <?php $select = $con->query("select *,
                    items.id as items_id,
                    items.name as items_name,
                    stock.id as stock_id,
                    stock.name as stock_name
                    from `items` join stock on stock.id=items.stock");
                    while ($read = $select->fetch_assoc()) {
                        echo '<option value="' . $read['items_id'] . '">' . $read['type'] . ' - ' . $read['items_name'] . ' - ' . $read['stock_name'] . '</option>';
                    } ?>
                </select>
            </div>
            <div class="col-lg col-md col">
                <select class="form-select" name="type">
                    <option value="1">وارد به پروسس</option>
                    <option value="2">خارج از پروسس</option>
                </select>
            </div>
            <div class="col-lg-1 col-md-2 col-4"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
            <hr class="border-0 m-0">
            <div class="d-none col-md-2 col-12"><input class="form-control" type='number2' step="any" placeholder="مقدار دوم" autocomplete="off" name='amount2'></div>
            <div class="d-none col-md-4 col-12 filter_sm position-relative">
                <select class="selectpicker" id="item_id2" name="item_id2" data-live-search="true">
                    <option value="0">جنس دوم</option>
                    <?php $select = $con->query("select *,
                    items.id as items_id,
                    items.name as items_name,
                    stock.id as stock_id,
                    stock.name as stock_name
                    from `items` join stock on stock.id=items.stock");
                    while ($read = $select->fetch_assoc()) {
                        echo '<option value="' . $read['items_id'] . '">' . $read['type'] . ' - ' . $read['items_name'] . ' - ' . $read['stock_name'] . '</option>';
                    } ?>
                </select>
            </div>
        </form>

    <?php } ?>

    <?php
    if (isset($_POST['submit'])) {
        $description = $_POST['description'];
        $amount = $_POST['amount'];
        $item_id = $_POST['item_id'];
        $amount2 = $_POST['amount2'];
        $item_id2 = $_POST['item_id2'];
        $date = $_POST['date'];
        $type = $_POST['type'];

        $query = "insert into proccess values(NULL ,'$item_id','$description','$amount','$date','$type')";
        $result = mysqli_query($con, $query);

        if ($result) {
            if ($type == 1) {
                $query = "update items set amount = amount - '$amount' where id = '$item_id'";
                $result = mysqli_query($con, $query);
            }
            if ($type == 2) {
                $query = "update items set amount = amount + '$amount' where id = '$item_id'";
                $result = mysqli_query($con, $query);
            }
        }

        if ($item_id2 != 0) {

            $type = $type == 1 ? 2 : 1;

            $query = "insert into proccess values(NULL ,'$item_id2','$description','$amount2','$date','$type')";
            $result = mysqli_query($con, $query);

            if ($result) {
                if ($type == 1) {
                    $query = "update items set amount = amount - '$amount' where id = '$item_id'";
                    $result = mysqli_query($con, $query);
                }
                if ($type == 2) {
                    $query = "update items set amount = amount + '$amount' where id = '$item_id'";
                    $result = mysqli_query($con, $query);
                }
            }
        }
    }
    ?>

    <hr class="no_print">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">لیست اموال وارد به پروسس</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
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
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تفصیل</th>
                <th> مقدار </th>
                <th> واحد جنس </th>
                <th> نام جنس</th>
                <th>تاریخ شمسی</th>
                <th>نوع</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $date = "where date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $search = $_POST['search'] == '' ?  '' : "and description like '%" . $_POST['search'] . "%'";
                $paging = '';
            } else {
                $date = '';
                $search = '';
                $paging = "limit $row_number offset $show_row";
            }

            $query = "select proccess.*,
            items.name as items_name,
            items.type as item_type,
            stock.name as stock_name
            from proccess
            join items on proccess.item_id=items.id
            join stock on items.stock=stock.id
            $date $search order by proccess.id desc $paging";


            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $description = $row['description'];
                $amount = $row['amount'];
                $date = $row['date'];
                $items_name = $row['items_name'];
                $stock_name = $row['stock_name'];
                $type = $row['type'];
                $item_type = $row['item_type'];

                $style = "";
                if ($type == 1) {
                    $type = "وارد به پروسس";
                    $style = "color: var(--theme);";
                }
                if ($type == 2) {
                    $type = "خارج از پروسس";
                }

            ?>
                <tr style="<?php echo $style; ?>">
                    <td><?php echo $id; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo number_format($amount, 2); ?></td>
                    <td><?php echo $item_type; ?></td>
                    <td><?php echo $items_name . ' - ' . $stock_name; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $type; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?>">ویرایش</a></td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id; ?>" data-propmt-msg="">حذف<input type="hidden" value="<?php echo $amount; ?>"></a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام جنس</th>
                <th>تعداد وارد شده به پروسس</th>
                <th>تعداد خارج شده از پروسس</th>
            </tr>
            <?php
            if (isset($_POST['filter'])) {
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];

                $query = "select *,
                (select sum(amount) from proccess where item_id = items.id and type = 1 and date between '$date1' and '$date2') as tot_import,
                (select sum(amount) from proccess where item_id = items.id and type = 2 and date between '$date1' and '$date2') as tot_export
                from items where type != 3 order by id ASC";
            } else {
                $query = "select *,
                (select sum(amount) from proccess where item_id = items.id and type = 1) as tot_import,
                (select sum(amount) from proccess where item_id = items.id and type = 2) as tot_export
                from items where type != 3 order by id ASC";
            }

            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $tot_import = $row['tot_import'];
                $tot_export = $row['tot_export'];

                if ($tot_import == 0 && $tot_export == 0) {
                    continue;
                }
            ?>
                <tr>
                    <td> <?php echo $id; ?> </td>
                    <td> <?php echo $name; ?></td>
                    <td> <?php echo my_number_format($tot_import); ?></td>
                    <td> <?php echo my_number_format($tot_export); ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.order_details_btn').click(function() {
        $('.order_details_column').toggle();
    })
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');

        var amount = $(this).find('input').val();

        if (amount == 0) {
            var mytext = 'این ریکارد حذف خواهد شد';
            var show_ok_btn = true;
        } else {
            var mytext = 'در ابتدا مقدار را صفر نمایید';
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

    })
</script>

</body>

</html>