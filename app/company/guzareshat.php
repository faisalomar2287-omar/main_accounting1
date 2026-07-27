<?php

session_start();
$_SESSION['title'] = 'گزارشات خرید و فروش اموال';
include('../home/menu.php');

$id1 = $_GET['id'];
$query1 = "select *  from compnies_bal_vu where id='$id1'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$name = $row1['name'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">مجموع گزارشات اموال <?php echo $name; ?></div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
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
                <th>تعداد خرید </th>
                <th>تعداد فروش </th>
                <th>تعداد مستردی </th>
                <th> تعداد موجود </th>
            </tr>
            <?php
            if (isset($_POST['filter'])) {
                $dateid = $_GET['id'];
                $cust_id = $_GET['id'];
                $date1 = $_POST['from_date'];
                $date2 = $_POST['to_date'];
                $item_name = $_GET['item_name'];
                $belance = 0;
            } else {

                $company = $_GET['id'];
                $query = "SELECT DISTINCT(item_id), name,
            (select sum(amount) from general_items_vu where item_id = g.item_id and comp_id = g.comp_id and mamila_type = 'pr') as tot_kharid_comp,
            (select sum(amount) from general_items_vu where item_id = g.item_id and  mamila_type = 0) as tot_frosh
            FROM `general_items_vu` as g where comp_id = '$company' and mamila_type = 'pr' order by name";
            }
            $id = 0;
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id++;
                $name = $row['name'];
                $kharid_comp = $row['tot_kharid_comp'];
                $tot_frosh = $row['tot_frosh'];
            ?>
                <tr>
                    <td class="font-weight-bold"><?php echo $id; ?></td>
                    <td class="font-weight-bold"><?php echo $name; ?></td>
                    <td class="font-weight-bold"><?php echo number_format($kharid_comp, 2); ?></td>
                    <td class="font-weight-bold"><?php echo number_format($tot_frosh, 2); ?></td>
                    <td class="font-weight-bold"><?php  ?></td>
                    <td class="font-weight-bold"><?php  ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>