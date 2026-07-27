<?php

session_start();
$_SESSION['title'] = 'لیست کاربران';
include('../home/menu.php');

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <?php if ($_SESSION['role'] == 4) { ?>
                <div><a class="btn btn-sm btn-primary" href="add.php">افزودن</a></div>
            <?php } ?>
            <div class="mt-1"><i class="fa-solid fa-gear"></i></div>
            <div class="Pinar brand_color mt-1">لیست کاربران</div>
        </h5>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>نام کاربر</th>
                <th>صلاحیت</th>
                <th class="td-btn"></th>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <th class="td-btn"></th>
            </tr>
            <?php
            $query = "select * from user order by u_id desc ";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $u_id = $row['u_id'];
                $u_name = $row['u_name'];
                $role = $row['role'];

                if ($role == '4') {
                    $role = 'دیدن + افزودن + ویرایش + حذف';
                } else if ($role == '3') {
                    $role = 'دیدن + افزودن + ویرایش';
                } else if ($role == '2') {
                    $role = 'دیدن + افزودن';
                } else if ($role == '1') {
                    $role = 'دیدن';
                }

            ?>
                <tr>
                    <td><?php echo $u_id; ?></td>
                    <td><?php echo $u_name; ?></td>
                    <td><?php echo $role; ?></td>
                    <td class="td-btn"><a class="btn btn-sm btn-light border" href="editpass.php?id=<?php echo $u_id ?>">تغییر رمز</a></td>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $u_id ?>">دسترسی</a></td>
                    <?php } ?>
                    <td>
                        <?php if ($_SESSION['role'] == 4 && $row['role'] != 4) { ?><a class="btn btn-sm btn-light border btn-delete" href="delete.php?id=<?php echo $u_id; ?>">حذف</a><?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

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