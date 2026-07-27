<?php

session_start();
$_SESSION['title'] = 'لیست یادآوری ها';
include('../home/menu.php');

if (isset($_POST['reminder_btn'])) {
    $con->query("insert into reminder values (null,'" . $_POST['date'] . "',
    '" . $_POST['tafsel'] . "','" . $_POST['customer'] . "',1)");
}

?>

<div class="box">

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
                    <div class="my-1"><input type="search" name="search" class="form-control" placeholder="جستجو..."></div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن یادآوری</div>
        </h5>
    </div>

    <form method="post" class="row">

        <div class="form-floating my-1 col-lg col-sm col-12">
            <input autofocus type="text" class="form-control ltr" placeholder="تاریخ" id="date" name="date" required value="<?php echo toShamsi(date('Y-m-d')); ?>">
            <label for="date">تاریخ یادآوری</label>
        </div>

        <div class="form-floating my-1 col-lg col-sm col-12 position-relative">
            <label for="customer" class="lablepicker">نام مشتری</label>
            <select class="selectpicker" required id="customer" name="customer" data-live-search="true">
                <?php $select = $con->query("select * from `customers`");
                while ($read = $select->fetch_assoc()) {
                    echo '<option value="' . $read['id'] . '">' . $read['name'] . '</option>';
                } ?>
            </select>
        </div>

        <div class="form-floating my-1 col-lg col-sm col-12">
            <input type="text" class="form-control" placeholder="تفصیل" id="tafsel" name="tafsel" required>
            <label for="tafsel">تفصیل</label>
        </div>

        <div class="col-lg-1 col-sm-2 col-12 p-2"><button type="submit" class="btn btn-sm btn-primary w-100 h-100" name="reminder_btn">ذخیره</button></div>
    </form>

    <hr>

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-clock"></i></div>
            <div class="Pinar brand_color">لیست یادآوری ها</div>
        </h5>
        <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تاریخ یادآوری</th>
                <th>نام مشتری</th>
                <th>تفصیل</th>
                <th>حالت</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php $search = '';
            $date = '';
            if (isset($_POST['filter'])) {
                $date = "where reminder.date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $_POST['search'] == '' ? $search = '' : $search = "and `name` like '%" . $_POST['search'] . "%' or `tafsel` like '%" . $_POST['search'] . "%' ";
            }
            $query = mysqli_query($con, "select *,
            reminder.date as reminder_date,
            customers.id as customer_id
            from reminder join customers on customers.id=reminder.customer_id
            $date $search order by reminder.date desc");
            while ($row = mysqli_fetch_assoc($query)) {

                $deadline = '';
                if ($row['status'] == 1) {
                    countDaysBetween(toMiladi($row['reminder_date']), date('Y-m-d')) >= 0 ? $deadline = 'background:tomato;' : $deadline = '';
                }

            ?>

                <tr style="<?php echo $deadline; ?>">
                    <td><?php echo $row['reminder_id']; ?></td>
                    <td><?php echo $row['reminder_date']; ?></td>
                    <td><a href="../customars/list.php?id=<?php echo $row['customer_id']; ?>"><?php echo $row['name']; ?></a></td>
                    <td><?php echo $row['tafsel']; ?></td>
                    <td><?php $row['status'] == 1 ? print 'فعال' : print 'غیرفعال'; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?page=reminder&id=<?php echo $row['reminder_id']; ?>; ?>">ویرایش</a></td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?page=reminder&id=<?php echo $row['reminder_id']; ?>" data-propmt-msg="">حذف</a></td>
                    <?php } ?>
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