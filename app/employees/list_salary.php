<?php

session_start();
$_SESSION['title'] = 'معاشات اجرا شده';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-center mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div class="mt-1"><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color mt-1">لیست معاشات اجرا شده</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'معاشات اجرا شده',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#salary_table', skipLastColumns: 2}]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <form method="post" class="d-flex gap-1 mb-2 no_print">
                <div><input type="search" placeholder="جستجو" class="form-control input-sm" name="txtsearch"></div>
                <div><input class="btn btn-sm btn-secondary" type="submit" name="searchsubmit" value="نمایش"></div>
            </form>
        </div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="salary_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کارمند</th>
                <th>تفصیل</th>
                <th> تاریخ اجرا</th>
                <th>روز های غیر حاضر</th>
                <th>مقدار معاش</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            if (isset($_POST['searchsubmit'])) {
                $search = $_POST['txtsearch'];
                $searchquery = mysqli_query($con, "select * from emp_salary_vu where name like '%$search%'") or die(mysqli_error($con));
                while ($row = mysqli_fetch_assoc($searchquery)) {
                    $id = $row['id'];
                    $name = $row['name'];
                    $description = $row['description'];
                    $date = $row['date'];
                    $absence = $row['absence'];
                    $amount = $row['amount'];
            ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $description; ?></td>
                        <td><?php echo $date; ?></td>
                        <td><?php echo $absence; ?></td>
                        <td><?php echo $amount; ?></td>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" style="border:none;" href="edit_salary.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                        <?php } ?>
                        <?php if ($_SESSION['role'] == 4) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id ?>" data-propmt-msg="">حذف</a></td>
                        <?php } ?>
                    </tr>
                <?php
                }
            } else {

                if (isset($_GET['id'])) {
                    $pay_id = $_GET['id'];
                    $query = "select * from emp_salary_vu where emp_id = '$pay_id' order by id desc";
                } else {
                    $query = "select * from emp_salary_vu order by id desc limit $row_number offset $show_row";
                }

                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $name = $row['name'];
                    $description = $row['description'];
                    $date = $row['date'];
                    $absence = $row['absence'];
                    $amount = $row['amount'];
                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $description; ?></td>
                        <td><?php echo $date; ?></td>
                        <td><?php echo $absence; ?></td>
                        <td><?php echo $amount; ?></td>
                        <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border" style="border:none;" href="edit_salary.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                        <?php } ?>
                        <?php if ($_SESSION['role'] == 4) { ?>
                            <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id ?>" data-propmt-msg="">حذف</a></td>
                        <?php } ?>
                    </tr>
            <?php }
            } ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal.fire({
            title: 'آیا مطمین هستید؟',
            text: 'این ریکارد حذف خواهد شد',
            type: 'warning',
            showCancelButton: true,
            cancelButtonText: 'لغو',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'حذف',

        }).then((result) => {
            if (result.value) {
                document.location.href = href;
            }
        })

    })
</script>

</body>

</html>