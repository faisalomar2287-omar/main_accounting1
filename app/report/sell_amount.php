<?php

session_start();
$_SESSION['title'] = 'تعداد فروشات';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color mt-1">تعداد فروشات</div>
        </h5>
        <div class="d-flex flex-wrap gap-1 mb-2 no_print">
            <div class="my-1"><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div class="my-1"><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="d-flex gap-2">
                        <div class="form-floating w-100 my-1">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100 my-1">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="w-100 my-1">
                            <input type="search" list="items_name" name="items_name" placeholder="نام جنس" class="form-control" autocomplete="off">
                            <datalist id="items_name">
                                <option value="همه اجناس">
                                    <?php
                                    $select = $con->query('select name from items');
                                    while ($read = $select->fetch_assoc()) {
                                        echo '<option value="' . $read['name'] . '">';
                                    }
                                    ?>
                            </datalist>
                        </div>

                        <div class="w-100 my-1">
                            <input type="search" list="type" name="type" placeholder="واحد جنس" class="form-control" autocomplete="off">
                            <datalist id="type">
                                <option value="همه واحدات">
                                    <?php
                                    $select = $con->query('select type from items group by type');
                                    while ($read = $select->fetch_assoc()) {
                                        echo '<option value="' . $read['type'] . '">';
                                    }
                                    ?>
                            </datalist>
                        </div>

                        <div class="w-100 my-1">
                            <input type="search" list="stock" name="stock" placeholder="نام گدام" class="form-control" autocomplete="off">
                            <datalist id="stock">
                                <option value="همه گدام ها">
                                    <?php
                                    $select = $con->query('select name from stock');
                                    while ($read = $select->fetch_assoc()) {
                                        echo '<option value="' . $read['name'] . '">';
                                    }
                                    ?>
                            </datalist>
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
                <th>ID</th>
                <th>نام جنس</th>
                <th>واحد جنس</th>
                <th>گدام</th>
                <th>تعداد فروشات</th>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $paging = "";
                $date = "and date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $_POST['items_name'] == 'همه اجناس' ? $item = '' : $item = "and items.name='" . $_POST['items_name'] . "'";
                $_POST['type'] == 'همه واحدات' ? $type = '' : $type = "and items.type='" . $_POST['type'] . "'";
                $_POST['stock'] == 'همه گدام ها' ? $stock = '' : $stock = "and stock.name='" . $_POST['stock'] . "'";
            } else {
                $paging = "limit $row_number offset $show_row";
                $date = "";
                $item = "";
                $type = "";
                $stock = "";
            }

            $query = "select *,
            items.id as items_id,
            items.name as items_name,
            stock.name as stock_name,

            (select ifnull(sum(amount),0) from order_details join orders on orders.id=o_id
            where status in (0,1) and order_details.item_id=items.id $date) as total_amount

            from items join stock on stock.id=items.stock
            where items.id!=0 $item $type $stock order by total_amount desc $paging";
            $sum_total_amount = 0;
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $sum_total_amount += $row['total_amount'];
            ?>
                <tr>
                    <td><?php echo $row['items_id']; ?></td>
                    <td><?php echo $row['items_name']; ?></td>
                    <td><?php echo $row['type']; ?></td>
                    <td><?php echo $row['stock_name']; ?></td>
                    <td><?php echo my_number_format($row['total_amount']); ?></td>
                </tr>
            <?php } ?>
            <tr>
                <th>+</th>
                <th colspan="3">مجموع همه</th>
                <th><?php echo my_number_format($sum_total_amount); ?></th>
            </tr>
        </table>
    </div>

    <?php if (!isset($_POST['filter'])) {
        include('../home/paging.php');
    } ?>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>