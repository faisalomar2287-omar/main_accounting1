<?php

session_start();
$_SESSION['title'] = 'اموال انتقال یافته';
include('../home/menu.php');


?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">اموال انتقال یافته</div>
        </h5>
        <form method="post" class="d-flex gap-1 mb-2 no_print">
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
                    <div><input type="search" name="item_name" class="form-control" placeholder="جستجوی نام جنس"></div>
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
                <th>شماره</th>
                <th>نام جنس</th>
                <th> انتقال از گدام </th>
                <th> مقدار انتقال یافته</th>
                <th>انتقال به گدام </th>
                <th>تفصیل</th>
                <th>تاریخ انتفال </th>

            </tr>

            <?php
            if (isset($_POST['filter'])) {

                $dateid = $_GET['id'];
                $cust_id = $_GET['id'];
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];
                $item_name = $_POST['item_name'];
                if ($date1 != "" && $date2 != "" && $item_name != "") {
                    $query = "select *,(select name from stock where id = t.transfor_from) as stock1,(select name from stock where id = t.transfar_for) as stock2 from transfar_items_vu as t where transfor_from ='$dateid' and item_name LIKE '%$item_name%'  and transfar_date between '$date1' and '$date2' order by id desc ";
                } elseif ($date1 != "" && $date2 != "" && $item_name == "") {

                    $query = "select *,(select name from stock where id = t.transfor_from) as stock1,(select name from stock where id = t.transfar_for) as stock2 from transfar_items_vu as t where transfor_from ='$dateid' and transfar_date between '$date1' and '$date2' order by id desc ";
                } elseif ($date1 == "" && $date2 == "" && $item_name != "") {

                    $query = "select *,(select name from stock where id = t.transfor_from) as stock1,(select name from stock where id = t.transfar_for) as stock2 from transfar_items_vu as t where transfor_from ='$dateid' and item_name LIKE '%$item_name%' order by id desc ";
                }
            } else {
                if (isset($_GET['id'])) {
                    $company = $_GET['id'];
                    $query = "select *,
                    (select name from stock where id = t.transfor_from) as stock1,
                    (select name from stock where id = t.transfar_for) as stock2 
                    from transfar_items_vu as t where transfor_from ='$company' order by id desc limit $row_number offset $show_row";
                }
            }
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $item_name = $row['item_name'];
                $stock1 = $row['stock1'];
                $stock2 = $row['stock2'];
                $transfar_amount = $row['transfar_amount'];
                $description = $row['description'];
                $transfar_date = $row['transfar_date'];
            ?>

                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $item_name; ?></td>
                    <td><?php echo $stock1; ?></td>
                    <td><?php echo $transfar_amount; ?></td>
                    <td><?php echo $stock2; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $transfar_date; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>