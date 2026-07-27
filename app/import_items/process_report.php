<?php

session_start();
$_SESSION['title'] = 'گزارش پروسس';
include('../home/menu.php');

if (isset($_POST['submit'])) {
    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
    $date = "and date between '". $date1 ."' and '". $date2 ."'";
} else {
    $date1 = toShamsi(date('Y-m-d'));
    $date2 = toShamsi(date('Y-m-d'));
    $date = "";
}

?>

<div class="box">

    <div class="px-2 d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color">گزارش اموال پروسس شده</div>
        </h5>
        <form method="post" class="d-flex gap-2">
            <div><input type="text" name="date1" class="form-control input-sm" value="<?php echo $date1; ?>"></div>
            <div><input type="text" name="date2" class="form-control input-sm" value="<?php echo $date2; ?>"></div>
            <div><input type="submit" name="submit" class="btn btn-sm btn-teal" value="نمایش"></div>
            <div><input type="button" onclick="print();" class="btn btn-sm btn-warning" value="چاپ"></div>
        </form>
    </div>

    <div class="row">
        <div class="p-2 col-lg-6 col-sm-12">
            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اموال پخته</th>
                            <th>تعداد</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1;
                        $query = "select *,
                        (select sum(amount) from process_new where item_pokhta=id $date) as amount
                        from items where stock=1";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>
                        <td>' . $counter . '</td>
                        <td>' . $row['name'] . '</td>
                        <td>' . my_number_format($row['amount']) . '</td>
                    </tr>';
                            $counter++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-2 col-lg-6 col-sm-12">
            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اموال خام</th>
                            <th>تعداد</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1;
                        $query = "select *,
                        (select sum(equality*amount) from process_new
                        join process_formula on process_formula.item_pokhta=process_new.item_pokhta
                        where item_kham=id $date) as amount
                        from items where stock=2";
                        $result = mysqli_query($con, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>
                                <td>' . $counter . '</td>
                                <td>' . $row['name'] . '</td>
                                <td>' . my_number_format($row['amount']) . '</td>
                            </tr>';
                            $counter++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include('../home/footer.php'); ?>
</body>

</html>