<?php

session_start();
$_SESSION['title'] = 'کتگوری ها';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <?php if (!($_SESSION['role'] == 1)) { ?>
                <div><a href="add.php" class="btn btn-sm btn-primary no_print">افزودن</a></div>
            <?php } ?>
            <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
            <div class="Pinar brand_color">کتگوری مصارف</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کتگوری</th>
                <th>نوع مصرف </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php
            $query = "select * from categories  ";
            $result = mysqli_query($con, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $type = $row['type'];
                if ($type == 0) {
                    $type = 'مصارف شرکت';
                }
                if ($type == 1) {
                    $type = 'برداشت شرکاء';
                }
                if ($type == 2) {
                    $type = 'عواید';
                }
            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $type; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id ?>&&name=<?php echo $name; ?>">ویرایش</a></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>