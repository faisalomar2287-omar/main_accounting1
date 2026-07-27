<?php

session_start();
$_SESSION['title'] = 'سهمداران';
include('../home/menu.php');

if (isset($_POST['shareholder_btn'])) {
    $con->query("insert into shareholder values (null,
    '" . $_POST['shareholder_name'] . "',
    '" . $_POST['shareholder_percent'] . "',
    '" . $_POST['shareholder_date'] . "',
    '" . $_POST['shareholder_note'] . "')");
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن سهمدار جدید</div>
        </h5>
    </div>

    <form method="post" class="row">
        <div class="form-floating my-1 col-lg col-sm col-12">
            <input type="text" class="form-control" placeholder="" id="shareholder_name" name="shareholder_name" required>
            <label for="shareholder_name">نام سهمدار</label>
        </div>
        <div class="form-floating my-1 col-lg col-sm col-12">
            <input type="number" min="0" max="100" class="form-control" placeholder="" id="shareholder_percent" name="shareholder_percent" required>
            <label for="shareholder_percent">فیصدی سهمدار</label>
        </div>
        <div class="form-floating my-1 col-lg col-sm col-12">
            <input type="text" class="form-control ltr" placeholder="" id="shareholder_date" name="shareholder_date" required value="<?php echo toShamsi(date('Y-m-d')); ?>">
            <label for="shareholder_date">تاریخ شراکت</label>
        </div>
        <div class="form-floating my-1 col-lg col-sm col-12">
            <input type="text" class="form-control" placeholder="" id="shareholder_note" name="shareholder_note">
            <label for="shareholder_note">یادداشت</label>
        </div>
        <div class="col-lg-1 col-sm-2 col-12 p-2"><button type="submit" class="btn btn-sm btn-primary w-100 h-100" name="shareholder_btn">ذخیره</button></div>
    </form>

    <hr>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color">لیست سهمداران</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام سهمدار</th>
                <th>فیصدی سهمدار</th>
                <th>تاریخ شراکت</th>
                <th>یادداشت</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php $select = $con->query("select * from shareholder order by shareholder_percent desc, shareholder_name asc");
            while ($row = $select->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['shareholder_id']; ?></td>
                    <td><?php echo $row['shareholder_name']; ?></td>
                    <td><?php echo $row['shareholder_percent']; ?></td>
                    <td><?php echo $row['shareholder_date']; ?></td>
                    <td><?php echo $row['shareholder_note']; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $row['shareholder_id']; ?>; ?>">ویرایش</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include('../home/footer.php'); ?>

</body>

</html>