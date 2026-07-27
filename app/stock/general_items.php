<?php

session_start();
$_SESSION['title'] = 'گزارش جنس گدام ها';
include('../home/menu.php');

$id1 = $_GET['id'];
$query1 = "select *  from stock where id='$id1'";
$result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_assoc($result1);
$name = $row1['name'];

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">گزارشات گدام <?php echo $name; ?></div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام جنس</th>
                <th> نام مرجع</th>
                <th>تفصیل </th>
                <th>ایدی معامله </th>
                <th>تاریخ </th>
                <th> تعداد </th>
                <th> قیمت </th>
                <th> قیمت مجموعی </th>
                <th> ارز </th>
                <th> نوع معامله </th>
            </tr>

            <?php if (isset($_GET['searchsubmit'])) {

                $dateid = $_GET['id'];
                $date2 = $_GET['date2'];
                $date1 = $_GET['date1'];
                $query = "select *,
                (select name from stock where id = general_items_vu.stock) as stock,
                (select fname from employees where id = general_items_vu.visitor) as cur_name
                from general_items_vu where stock ='$dateid' and date_shamsi between '$date1' and '$date2'";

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
                    $date_shamsi = $row['date_shamsi'];
                    $cur_name = $row['cur_name'];

                    if ($cur_name == 1) {
                        $cur_name = "افغانی";
                    }
                    if ($cur_name == 2) {
                        $cur_name = "کلداری";
                    }
                    if ($cur_name == 3) {
                        $cur_name = "دالری";
                    }


                    $style_color;
                    $text;
                    if ($mamila_type == "pr") {
                        $text = 'خرید جنس';
                        $style_color = "style='color:black;'";
                    } elseif ($mamila_type == "pr_m") {
                        $text = 'مستردی خرید';
                        $style_color = "style='color:red;'";
                    } elseif ($mamila_type == "2") {
                        $text = ' مستردی';
                        $style_color = "style='color:black; '";
                    } elseif ($mamila_type == "3") {
                        $text = ' خرید';
                        $style_color = "style='color:black; '";
                    } elseif ($mamila_type == "amad") {
                        $text = 'آمد از طریق انتقال';
                        $style_color = "style='color:black; '";
                    } elseif ($mamila_type == "raft") {
                        $text = 'رفت از طریق انتقال';
                        $style_color = "style='color:red; '";
                    } elseif ($mamila_type == "p_in") {
                        $text = 'رفت به پروسس';
                        $style_color = "style='color:red; '";
                    } elseif ($mamila_type == "p_out") {
                        $text = 'آمد از پروسس';
                        $style_color = "style='color:black; '";
                    } else {
                        $text = 'فروش';
                        $style_color = "style='color:red; '";
                    }
            ?>
                    <tr <?php echo $style_color; ?>>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $comp_name; ?></td>
                        <td><?php echo $comp_description; ?></td>
                        <td><?php echo $bill_id; ?></td>
                        <td><?php echo $date_shamsi; ?></td>
                        <td><?php echo $amount; ?></td>
                        <td><?php echo $price; ?></td>
                        <td><?php echo number_format($amount * $price, 2); ?></td>
                        <td><?php echo $cur_name; ?></td>
                        <td><?php echo $text; ?></td>
                    </tr>
            <?php }
            } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>