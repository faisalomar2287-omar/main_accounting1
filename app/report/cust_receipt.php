<?php

session_start();
$_SESSION['title'] = 'رسیدات مشتریان';
include('../home/menu.php');

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-2">
        <h5 class="d-flex align-items-end gap-2">
            <div><i class="fa-solid fa-users"></i></div>
            <div class="Pinar brand_color">رسیدات مشتریان</div>
        </h5>
        <div class="d-flex flex-wrap gap-2">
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
                    <div class="my-2 d-flex gap-2">
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d', strtotime('last month'))); ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                    <div class="my-2">
                        <select name="dakhl" class="form-select">
                            <option value="all">همه دخل ها</option>
                            <?php $select = $con->query("select * from employees");
                            while ($read = $select->fetch_assoc()) {
                                echo '<option value="' . $read['id'] . '">' . $read['name'] . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="my-2"><input type="search" placeholder="جستجو" class="form-control" name="customer_name"></div>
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
                <th>مشتری</th>
                <th>شمارۀ تماس</th>
                <th style="color: orange">امتیاز</th>
                <th class="text-right ps-3">رسیدات</th>
            </tr>
            <?php

            if (isset($_POST['filter'])) {
                $date = "and shamsi_date between '" . $_POST['from_date'] . "' and '" . $_POST['to_date'] . "'";
                $_POST['dakhl'] == 'all' ? $dakhl = '' : $dakhl = "and visitor=" . $_POST['dakhl'];
                $_POST['customer_name'] == '' ? $name = '' : $name = "and `name` like '" . $_POST['customer_name'] . "' ";;
                $paging = '';
            } else {
                $date = "and shamsi_date between '" . toShamsi(date('Y-m-d', strtotime('last month'))) . "' and '" . toShamsi(date('Y-m-d')) . "'";
                $dakhl = '';
                $name = '';
                $paging = "limit $row_number offset $show_row";
            }

            $query = "select * from customers where id!=0 $dakhl $name order by id asc $paging";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {

                $receipt = '';
                $result2 = mysqli_query($con, "select amount,shamsi_date from receipts where customer=" . $row['id'] . " $date");
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    $receipt .= '<div class="receipt_box">
                        <div class="bg-light mt-2 rounded-2">' . my_number_format($row2['amount']) . '</div>
                        <div class="brand_color px-2" style=font-size:13px >' . $row2['shamsi_date'] . '</div>
                    </div>';
                }

                echo '<tr>
                    <td>' . $row['id'] . '</td>
                    <td>' . $row['name'] . '</td>
                    <td>' . $row['phone'] . '</td>
                    <td style= "cursor: pointer" class="pointBtn" data-bs-toggle="modal" data-bs-target="#point_edit">
                        <div style="scale: 1.7; color: orange !important;">' . $row['point'] . '</div>
                        <input type="hidden" class="cust_id" value="' . $row['id'] . '">
                        <input type="hidden" class="point_v" value="' . $row['point'] . '">
                    </td>
                    <td><div class="d-flex flex-wrap justify-content-start">' . $receipt . '</div></td>
                </tr>';
            } ?>
        </table>
    </div>


    <form class="modal fade overflow-auto" id="point_edit" method="post">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">ویرایش امتیاز</div>
                </h5>
                <div class="modal-body">
                    <input type="hidden" name="customerId" id="customerId">
                    <div class="my-2">
                        <select class="form-control" name="point" style="font-size: 1.5em;">
                            <option value="***">***</option>
                            <option value="**">**</option>
                            <option value="*">*</option>
                            <option value="-">-</option>
                            <option value="- -">- -</option>
                            <option value="- - -">- - -</option>
                        </select>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="point_edit">ویرایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>
    <?php
    if (isset($_POST['point_edit'])) {
        $point = $_POST['point'];
        $updateId = $_POST['customerId'];


        $query2 = "update customers set point='$point' where id='$updateId'";
        $result = mysqli_query($con, $query2);


        echo "
        <script>
            function redirect(){
                window.location='cust_receipt.php';
            }

            setTimeout('redirect()',0);
        </script>
        ";
    }

    ?>


    <?php include('../home/paging.php'); ?>

</div>

<?php include('../home/footer.php'); ?>
<script>
    $(document).ready(function() {
        $('.pointBtn').click(function() {
            var id = $(this).find('.cust_id').val();
            $('#customerId').val(id);

            var point = $(this).find('.point_v').val();


            $('select[name=point]').val(point);

        });
    });
</script>
</body>

</html>