<?php

session_start();
$_SESSION['title'] = 'خسارات';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن</div>
        </h5>
        <div class="d-flex gap-1 mb-2">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
        </div>
    </div>

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='text' placeholder=" تفصیل" name='description'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control " required type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='date'></div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='number' step="any" placeholder="مقدار پول " name='amount'></div>
            <div class="col-lg col-md-3 col-12">
                <select class="form-select" name="type">
                    <option value="mali" selected>خسارات مالی </option>
                    <option value="poli"> خسارات پولی</option>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12">
                <select id="ctrl-cid" name="dakhl" class="form-select">
                    <option>انتخاب دخل</option>
                    <?php
                    $query = "select * from employees where (status=1 or status=3)";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="col-lg-1 col-md-2 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

    <?php } ?>

    <?php
    if (isset($_POST['submit'])) {
        $description = $_POST['description'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];
        $type = $_POST['type'];
        $dakhl = $_POST['dakhl'];

        $query = "insert into lowmoney  values(NULL ,'$description','$date','$amount','$dakhl','$type')";
        $result = mysqli_query($con, $query);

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

    <hr class="no_print">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
            <div class="Pinar brand_color">لیست خسارات</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تفصیل</th>
                <th> مقدار پول</th>
                <th> دخل</th>
                <th>تاریخ</th>
                <th>نوع خساره </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php
            $query = "select *,(select name from employees where id = lowmoney.currency) as dakhl from lowmoney order by id desc limit $row_number offset $show_row";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $description = $row['description'];
                $amount = $row['amount'];
                $date = $row['date'];
                $dakhl = $row['dakhl'];
                $type = $row['type'];

                if ($type == 'mali') {
                    $type = 'خساراه مالی';
                } elseif ($type == 'poli') {
                    $type = 'خساراه پولی';
                }

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php $amount = number_format($amount, 2);
                        echo $amount; ?></td>
                    <td><?php echo $dakhl; ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $type; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>