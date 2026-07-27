<?php

session_start();
$_SESSION['title'] = 'انتقالات پولی';
include('../home/menu.php');

if (isset($_POST['filter'])) {
    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
} else {
    $date1 = toShamsi(date('Y-m-d'));
    $date2 = toShamsi(date('Y-m-d'));
}
?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-center gap-2">
            <?php if (!($_SESSION['role'] == 1)) { ?>
                <div><a href="add.php" class="btn btn-sm btn-primary no_print">افزودن</a></div>
            <?php } ?>
            <div><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="Pinar brand_color">لیست انتقالات</div>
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
                    <div class="d-flex gap-2 my-2">
                        <div class="w-100">
                            <select required="" name="from" class="form-select">
                                <option>دخل اولی</option>
                                <?php
                                $query = "select * from employees where (status=1 or status=3)";
                                $result = mysqli_query($con, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="w-100">
                            <select required="" name="for" class="form-select">
                                <option>دخل دوم</option>
                                <?php
                                $query = "select * from employees where (status=1 or status=3)";
                                $result = mysqli_query($con, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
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
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>تاریخ </th>
                <th hidden="">تاریخ شمسی</th>
                <th>تفصیل تبادله</th>
                <th> تبادله از دخل</th>
                <th> مقدار</th>
                <th> تبادله به دخل</th>
                <th> به مقدار </th>
                <th> نوع تبادله </th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
                <?php if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                ($_POST['from_date'] == '' || $_POST['to_date']) ? $date = '' : $date = "and date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "' ";
                $query = "select *,
                (select rate from transactions where id = tv.id) as rate,
                (select date_shamsi from transactions where id = tv.id) as date_shamsi
                from transactions_vu as tv where tv.from = " . $_POST['from'] . " and tv.for = " . $_POST['for'] . " $date order by id desc";
            } else {
                $query = "select *,
                (select rate from transactions where id = tv.id) as rate,
                (select date_shamsi from transactions where id = tv.id) as date_shamsi
                from transactions_vu as tv order by id desc";
            }

            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $date = $row['date'];
                $date_shamsi = $row['date_shamsi'];
                $from = $row['from'];
                $amount_from = $row['amount_from'];
                $for = $row['for'];
                $rate = $row['rate'];
                $amount_for = $row['amount_for'];
                $dakhl_raft = $row['dakhl_raft'];
                $dakhl_amad = $row['dakhl_amad'];
                $r_id = $row['r_id'];
                $o_id = $row['o_id'];
                $type = $row['type'];
                $desc = "";
                if ($type == 're') {
                    $desc = "تبادله پولی رسید مشتری نمبر" . $r_id;
                } else if ($type == 'pr') {

                    $desc = "تبادله پولی مربوط رسید کمپنی نمبر" . $r_id;
                } else {
                    $desc = " انتقال دخل به دخل";
                }

                $amount_from == 0 && $amount_for == 0 ? $delete_btn = '<a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=' . $id . '" data-propmt-msg="">حذف</a>' : $delete_btn = '';

            ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $date_shamsi; ?></td>
                    <td><?php echo $rate; ?></td>
                    <td><?php echo $dakhl_raft; ?></td>
                    <td><?php echo $amount_from; ?></td>
                    <td><?php echo $dakhl_amad; ?></td>
                    <td><?php echo $amount_for; ?></td>
                    <td><?php echo $desc; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php } ?>
                    <?php if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><?php echo $delete_btn; ?></td>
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