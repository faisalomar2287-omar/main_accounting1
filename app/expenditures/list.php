<?php

session_start();
$_SESSION['title'] = 'عواید و مصارف';
include('../home/menu.php');

$query = "select * from expenditures_vu order by id desc";
$result = mysqli_query($con, $query);

?>

<div class="box">

    <?php if (!($_SESSION['role'] == 1)) { ?>

        <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
            <h5 class="d-flex align-items-start gap-2">
                <div><i class="fa-solid fa-plus"></i></div>
                <div class="Pinar brand_color">افزودن</div>
            </h5>
            <div class="d-flex gap-1 mb-2">
                <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            </div>
        </div>

        <form method="post" class="row no_print">
            <div class="col-lg col-md-3 col-12">
                <select name="name" required class="form-select">
                    <?php $query = "select * from categories";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value=" . $row['id'] . ">" . $row['name'] . "</option>";
                    } ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12"><input class="form-control" required type='text' placeholder="تفصیل" name='discripition'></div>
            <div class="col-lg col-md-3 col-12"><input required class="form-control" type='text' value='<?php echo toShamsi(date('Y-m-d')); ?>' name='date'></div>
            <hr class="m-0 border-0">
            <div class="col-lg col-md-3 col-12"><input class="form-control" step="any" required type='number' placeholder="مقدار" name='amount'></div>
            <div class="col-lg col-md-3 col-12">
                <select id="currency" name="currency" required placeholder=" یک ارز را انتخاب کنید " class="form-select">
                    <option value=""> انتخاب ارز </option>
                    <?php
                    $query = "select * from currency";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" cur_id="' . $row['id'] . '">' . $row['currency'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg col-md-3 col-12 d-none"><input class="form-control" step="any" required type='number' value="1" placeholder="نرخ دالر" name='rate'></div>
            <div class="col-lg col-md-3 col-12">
                <select id="dakhl" required name="dakhl" placeholder=" یک ارز را انتخاب کنید " class="form-select">
                    <option value=""> انتخاب دخل </option>
                    <?php
                    $query = "select * from employees where status = 1 or status = 3";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '" cur_id="' . $row['fname'] . '">' . $row['name'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-lg-1 col-md-2 col-12"><button class="btn btn-success" type="submit" name="submit">افزودن</button></div>
        </form>

    <?php } ?>

    <?php

    $afghani = 0;
    $afghani_h = 0;
    $afg_dol = 0;
    $afg_dol_h = 0;

    $kaldar = 0;
    $kaldar_h = 0;
    $kal_dol = 0;
    $kal_dol_h = 0;

    $dolar = 0;
    $dolar_h = 0;

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $amount = $_POST['amount'];
        $rate = $_POST['rate'];
        $date = $_POST['date'];
        $discripition = $_POST['discripition'];
        $dakhl = $_POST['dakhl'];
        $date_shamsi = $_POST['date'];
        $currency = $_POST['currency'];

        $query = "insert into expenditures  values(NULL ,'$name','$amount', '$rate', '$date','$date_shamsi',$currency,'$discripition',0,'$dakhl')";
        $result = mysqli_query($con, $query);
        if ($result) {
            echo "
                    <script>
                        function redirect(){
                           ('مصرف جدید موفقانه اضافه شد');
                        }
                        setTimeout('redirect()',0);
                    </script>
                ";
        }
    }

    ?>

    <hr class="no_print">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
            <div class="Pinar brand_color">لیست</div>
        </h5>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><button class="btn btn-primary btn-sm" onclick="exportTablesToCSV({
                    filename: 'عواید و مصارف',
                    emptyRowsAtStart: 0,
                    emptyColsAtStart: 0,
                    tables: [
                        { selector: '#expenditure_table', skipLastColumns: 2},
                        { selector: '#expenditure_table_total', skipLastColumns: 0}
                        ]
                    })">چاپ اکسل</button></div>
            <div><input type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="d-flex gap-2 my-2">
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="date1" name="date1" required>
                            <label for="date1">از تاریخ</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="text" value="<?php echo toShamsi(date('Y-m-d')); ?>" class="form-control ltr" placeholder="" id="date2" name="date2" required>
                            <label for="date2">الی تاریخ</label>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex flex-wrap gap-2">
                        <div class="p-2 border shadow-sm bg-secondary text-white rounded-2">
                            <input class="form-check-input" type="checkbox" id="all_checkbox">
                            <label for="all_checkbox">انتخاب همه</label>
                        </div>
                        <?php $counter = 0;
                        $select = $con->query("select * from categories");
                        while ($read = $select->fetch_assoc()) {
                            $counter++;
                            echo '<div class="p-2 border shadow-sm bg-white rounded-2">
                                <input class="form-check-input" type="checkbox" id="id' . $counter . '" name="categories' . $counter . '" value="' . $read['name'] . '">
                                <label for="id' . $counter . '">' . $read['name'] . '</label>
                            </div>';
                        }
                        echo '<input type="hidden" name="counter" value="' . $counter . '">'; ?>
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
        <table id="expenditure_table" class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>کتگوری</th>
                <th>مقدار</th>
                <th>ارز</th>
                <th hidden>نرخ</th>
                <th hidden>معادل دالر</th>
                <th>تاریخ </th>
                <th>تفصیل</th>
                <th>دخل</th>
                <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                    <th class="td-btn"></th>
                <?php }
                if ($_SESSION['role'] == 4) { ?>
                    <th class="td-btn"></th>
                <?php } ?>
            </tr>
            <?php

            $style = "";
            if (isset($_POST['filter'])) {

                $checked = false;
                $type = 'and catagory in (';
                for ($c = 1; $c <= $_POST["counter"]; $c++) {
                    if (isset($_POST["categories$c"])) {
                        $type .= "'" . $_POST["categories$c"] . "',";
                        $checked = true;
                    }
                }
                $checked ? $type = rtrim($type, ',') . ')' : $type = '';

                $searchquery = "select *,
                (select rate from expenditures where expenditures.id=e.id) as rate
                from expenditures_vu as e
                where date between '" . $_POST['date1'] . "' and '" . $_POST['date2'] . "'
                $type order by date desc";
            } else {
                $searchquery = "select *,
                (select rate from expenditures where expenditures.id=e.id) as rate
                from expenditures_vu as e order by date desc limit $row_number offset $show_row";
            }
            $result = mysqli_query($con, $searchquery);
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $catagory = $row['catagory'];
                $type = $row['type'];
                $amount = $row['amount'];
                $rate = $row['rate'];
                $date = $row['date'];
                $description = $row['description'];
                $currency = $row['currency'];
                $dakhl_name = $row['dakhl_name'];


                if ($currency == 1) {
                    $currency = 'افغانی';
                    if ($type == 0 or $type == 1) {
                        $afghani += $row['amount'];
                        $afg_dol += $row['amount'] / $rate;
                    }
                    if ($type == 2) {
                        $afghani_h += $row['amount'];
                        $afg_dol_h += $row['amount'] / $rate;
                    }
                } elseif ($currency == 2) {
                    $currency = 'کلدار';
                    if ($type == 0 or $type == 1) {
                        $kaldar += $row['amount'];
                        $kal_dol += $row['amount'] / $rate;
                    }
                    if ($type == 2) {
                        $kaldar_h += $row['amount'];
                        $kal_dol_h += $row['amount'] / $rate;
                    }
                } elseif ($currency == 3) {
                    $currency = 'دالر';
                    if ($type == 0 or $type == 1) {
                        $dolar += $row['amount'];
                    }
                    if ($type == 2) {
                        $dolar_h += $row['amount'];
                    }
                }

                $style = '';

                if ($type == 0) {
                    $type = 'مصارف شرکت';
                }
                if ($type == 1) {
                    $type = 'برداشت شرکاء';
                }
                if ($type == 2) {
                    $type = 'عواید';
                    $style = "style ='color:blue;'";
                }
            ?>
                <tr <?php echo $style; ?>>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $catagory; ?></td>
                    <td><?php echo my_number_format($amount); ?></td>
                    <td><?php echo $currency; ?></td>
                    <td hidden><?php echo $rate; ?></td>
                    <td hidden><?php echo my_number_format($amount / $rate); ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $description; ?></td>
                    <td><?php echo $dakhl_name; ?></td>
                    <?php if ($_SESSION['role'] == 4 || $_SESSION['role'] == 3) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border" href="edit.php?id=<?php echo $id; ?> ">ویرایش</a></td>
                    <?php }
                    if ($_SESSION['role'] == 4) { ?>
                        <td class="td-btn"><a class="btn btn-sm btn-light border recordDeletePromptAction btn-delete" href="delete.php?id=<?php echo $id ?>" data-propmt-msg="">حذف</a></td>
                    <?php } ?>
                </tr>
            <?php }  ?>
        </table>
    </div>

    <?php include('../home/paging.php'); ?>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table id="expenditure_table_total" class="table table-bordered">
            <tr>
                <th> ارز</th>
                <th>مجموع مصارف</th>
                <th hidden>معادل مصارف به دالر</th>
                <th>مجموع عواید</th>
                <th hidden>معادل عواید به دالر</th>
            </tr>
            <tr>
                <th>افغانی</th>
                <th> <?php echo my_number_format($afghani); ?></th>
                <th hidden> <?php echo my_number_format($afg_dol); ?></th>
                <th> <?php echo my_number_format($afghani_h); ?></th>
                <th hidden> <?php echo my_number_format($afg_dol_h); ?></th>
            </tr>
            <tr>
                <th>کلدار</th>
                <th> <?php echo my_number_format($kaldar); ?></th>
                <th hidden> <?php echo my_number_format($kal_dol); ?></th>
                <th> <?php echo my_number_format($kaldar_h); ?></th>
                <th hidden> <?php echo my_number_format($kal_dol_h); ?></th>
            </tr>
            <tr>
                <th>دالر</th>
                <th><?php echo my_number_format($dolar); ?></th>
                <th hidden><?php echo my_number_format($dolar); ?></th>
                <th><?php echo my_number_format($dolar_h); ?></th>
                <th hidden><?php echo my_number_format($dolar_h); ?></th>
            </tr>
            <tr hidden>
                <th colspan="5"></th>
            </tr>
            <tr hidden>
                <th>همه به دالر</th>
                <th></th>
                <th><?php echo my_number_format($afg_dol + $kal_dol + $dolar); ?></th>
                <th></th>
                <th><?php echo my_number_format($afg_dol_h + $kal_dol_h + $dolar_h); ?></th>
            </tr>
        </table>
    </div>

</div>

<?php include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>
    $('#currency').change(function() {
        disable_dakhl();
    });

    disable_dakhl();

    function disable_dakhl() {
        $('#dakhl').val('');
        $('#dakhl option').prop('disabled', true);
        var currency_cur_id = $('#currency').find('option:selected').attr('cur_id');
        $('#dakhl option').each(function() {
            var dakhl_cur_id = $(this).attr('cur_id');
            if (currency_cur_id == dakhl_cur_id) {
                $(this).prop('disabled', false);
            }
        });
    }


    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal.fire({
            title: 'آیا مطمین هستید؟',
            text: 'این مصرف حذف خواهد شد',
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

    // Checkbox -------------------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', function() {
        const allCheckbox = document.getElementById('all_checkbox');

        // Delegate the event handling for dynamically loaded checkboxes
        document.addEventListener('change', function(event) {
            if (event.target.matches('input[type="checkbox"]:not(#all_checkbox)')) {
                // Handle individual checkbox change
                const individualCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(#all_checkbox)');
                if (!event.target.checked) {
                    allCheckbox.checked = false; // Uncheck #all_checkbox if any individual checkbox is unchecked
                } else if (Array.from(individualCheckboxes).every(cb => cb.checked)) {
                    allCheckbox.checked = true; // Check #all_checkbox if all individual checkboxes are checked
                }
            } else if (event.target.matches('#all_checkbox')) {
                // Handle #all_checkbox checkbox change
                const individualCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(#all_checkbox)');
                individualCheckboxes.forEach(checkbox => {
                    checkbox.checked = allCheckbox.checked;
                });
            }
        });
    });
</script>

</body>

</html>