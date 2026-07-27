<?php

session_start();
$_SESSION['title'] = 'گدام ها';
include('../home/menu.php');

?>

<div class="box">

    <div class="row">

        <div class="col-lg-8 col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
                <h5 class="d-flex align-items-center gap-2">

                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <div><a href="add.php" class="btn btn-sm btn-primary no_print">افزودن</a></div>
                    <?php } ?>
                    <div><i class="fa-solid fa-cube"></i></div>
                    <div class="Pinar brand_color">لیست گدام ها</div>
                </h5>
            </div>

            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <th>موقعیت گدام</th>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <th class="td-btn"></th>
                        <?php } ?>
                        <th class="td-btn"></th>
                        <th class="td-btn"></th>
                        <th class="td-btn"></th>
                    </tr>
                    <?php
                    $query = "select * from stock  ";
                    $result = mysqli_query($con, $query);

                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $name = $row['name'];
                        $description = $row['description'];
                    ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td style="color: <?php echo $description; ?> !important;"><?php echo $name; ?></td>
                            <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id ?>&&name=<?php echo $name; ?>">ویرایش</a></td>
                            <?php } ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="../items/list.php?id=<?php echo $id ?>"> اموال گدام</a></td>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="transfar_list.php?id=<?php echo $id ?>"> اموال انتقال یافته</a></td>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" href="general_items.php?id=<?php echo $id ?>">راپور رفت آمد </a></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
                <h5 class="d-flex align-items-center gap-2">

                    <?php if (!($_SESSION['role'] == 1)) { ?>
                        <div><a href="add_unit.php" class="btn btn-sm btn-primary no_print">افزودن</a></div>
                    <?php } ?>
                    <div><i class="fa-solid fa-cube"></i></div>
                    <div class="Pinar brand_color">لیست واحدات</div>
                </h5>
            </div>

            <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <th>نام واحد</th>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <th class="td-btn"></th>
                        <?php } ?>
                    </tr>
                    <?php $id = 0;
                    $query = "select * from unit";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id++;
                    ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td><?php echo $row['unit_name']; ?></td>
                            <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                                <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit_unit.php?id=<?php echo $row['unit_id'] ?>">ویرایش</a></td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>