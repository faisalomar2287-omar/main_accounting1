<?php

session_start();
$_SESSION['title'] = 'راپور اموال';
include('../home/menu.php');

$id1 = $_GET['id'];
if (isset($_GET['item_name'])) {
    $item_name = $_GET['item_name'];
}
$query1 = "select *  from customer_bal_vu where id='$id1'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$name = $row1['name'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">مجموع گزارشات جنس <?php echo $name; ?></div>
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
        <table class="table table-bordered" id="table">
            <tr>
                <th>ID</th>
                <th>نام جنس</th>
                <th> گدام </th>
                <th>بل نمبر </th>
                <th>تاریخ </th>
                <th hidden="">تاریخ شمسی </th>
                <th> تعداد </th>
                <th> قیمت </th>
                <th> قیمت مجموعی </th>
                <th> نوع معامله </th>
            </tr>
            <?php

            if (isset($_POST['filter'])) {

                $dateid = $_GET['id'];
                $cust_id = $_GET['id'];
                $date1 = $_POST['from_date'];
                $date2 = $_POST['from_date'];
                $item_name = $_POST['item_name'];
                $belance = 0;

                if ($date1 != "" && $date2 != "" && $item_name != "") {
                    $query = "select *,(select name from stock where id = general_items_vu.stock) as stock from general_items_vu where comp_id ='$dateid' and (mamila_type ='0' or mamila_type ='1' or mamila_type ='2') and name LIKE '%$item_name%'  and date_meladi between '$date1' and '$date2' order by date_meladi ";
                } elseif ($date1 != "" && $date2 != "" && $item_name == "") {
                    $query = "select *,(select name from stock where id = general_items_vu.stock) as stock from general_items_vu where comp_id ='$dateid' and (mamila_type ='0' or mamila_type ='1' or mamila_type ='2') and date_meladi between '$date1' and '$date2' order by date_meladi ";
                } elseif ($date1 == "" && $date2 == "" && $item_name != "") {
                    $query = "select *,(select name from stock where id = general_items_vu.stock) as stock from general_items_vu where comp_id ='$dateid' and (mamila_type ='0' or mamila_type ='1' or mamila_type ='2') and name LIKE '%$item_name%' order by date_meladi ";
                }
            } else {
                $company = $_GET['id'];
                $query = "select *,(select name from stock where id = general_items_vu.stock) as stock from general_items_vu
                where comp_id ='$company' and (mamila_type ='0' or mamila_type ='1' or mamila_type ='2')  order by date_meladi ";
            }
            $id = 0;
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id++;
                $name = $row['name'];
                $stock = $row['stock'];
                $comp_name = $row['comp_name'];
                $comp_description = $row['comp_description'];
                $bill_id = $row['bill_id'];
                $amount = $row['amount'];
                $price = $row['price'];
                $mamila_type = $row['mamila_type'];
                $date_meladi = $row['date_meladi'];
                $date_shamsi = $row['date_shamsi'];

                $style_color;
                $text;
                if ($mamila_type == "pr") {
                    $text = 'خرید جنس';
                    $style_color = "style='color:black;'";
                } elseif ($mamila_type == "0") {
                    $text = 'فروش جنس';
                    $style_color = "style='color:#fd7e14; '";
                } elseif ($mamila_type == "1") {
                    $text = ' پیش فروش  ';
                    $style_color = "style='color:#fd7e14; '";
                } elseif ($mamila_type == "2") {
                    $text = ' مستردی  ';
                    $style_color = "style='color:red; '";
                } elseif ($mamila_type == "amad") {
                    $text = 'آمد از طریق انتقال';
                    $style_color = "style='color:black; '";
                } elseif ($mamila_type == "raft") {
                    $text = 'رفت از طریق انتقال';
                    $style_color = "style='color:#fd7e14; '";
                }
            ?>
                <tr>
                    <td <?php echo $style_color; ?>><?php echo $id; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $name; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $stock; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $bill_id; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $date_meladi; ?></td>
                    <td hidden="" <?php echo $style_color; ?>><?php echo $date_shamsi; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $amount; ?></td>
                    <td <?php echo $style_color; ?>>
                        <?php $price1 = number_format($price, 2);
                        echo $price1;
                        $total = $price * $amount; ?></td>
                    <td <?php echo $style_color; ?>>
                        <?php $total = number_format($total, 2);
                        echo $total; ?></td>
                    <td <?php echo $style_color; ?>><?php echo $text; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>