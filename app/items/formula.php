<?php

ob_start();
session_start();
$_SESSION['title'] = 'فرمول مقدار';
include('../home/menu.php');

$isExist = $con->query('select * from process_formula where item_pokhta=' . $_GET['id']);

if (isset($_POST['submit'])) {
    if ($isExist->num_rows > 0) {

        $count = substr_count($_POST['update_id'], ',');
        $update_id = explode(',', $_POST['update_id']);
        for ($i = 0; $i < $count; $i++) {
            if (isset($_POST["equality" . $update_id[$i] . ","])) {
                $con->query("update process_formula set equality = '" . $_POST["equality" . $update_id[$i] . ","] . "' where process_formula_id=" . $update_id[$i]);
            }
        }

        $count = substr_count($_POST['delete_id'], ',');
        $delete_id = explode(',', $_POST['delete_id']);
        for ($i = 0; $i < $count; $i++) {
            $con->query("delete from process_formula where process_formula_id=" . $delete_id[$i]);
        }
    }

    if ($_POST['insert_id'] != '') {
        $count = substr_count($_POST['insert_id'], ',');
        $id = explode(',', $_POST['insert_id']);
        for ($i = 0; $i < $count; $i++) {
            if (isset($_POST["new_item_kham" . $id[$i]])) {
                $con->query("insert into process_formula values(null,'" . $_GET['id'] . "','" . $_POST["new_item_kham" . $id[$i]] . "','" . $_POST["new_equality" . $id[$i]] . "')");
            }
        }
    }

    header('location:list.php');
}

?>

<form class="box" method="post">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex gap-2">
            <div><i class="fa-solid fa-cube"></i></div>
            <div class="Pinar brand_color"><?php echo $con->query('select name from items where id=' . $_GET['id'])->fetch_assoc()['name']; ?></div>
        </h5>
        <div><input type="submit" name="submit" value="ذخیره" class="btn btn-sm btn-success"></div>
    </div>

    <div class="my-1 position-relative">
        <label for="items" class="position-absolute lablepicker text-success">افزودن مواد خام</label>
        <select class="selectpicker" required id="items" data-live-search="true">
            <?php $select = $con->query("select * from `items` where stock=2");
            while ($read = $select->fetch_assoc()) {
                echo '<option value="' . $read['id'] . ',' . $read['name'] . ',' . $read['buy_price'] . '">' . $read['name'] . '</option>';
            } ?>
        </select>
    </div>

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width: 10px;"></th>
                    <th>#</th>
                    <th>مواد خام</th>
                    <th>تعداد</th>
                    <th>قیمت تمام شد</th>
                </tr>
            </thead>
            <tbody>
                <?php $counter = 1;
                $update_id = '';
                $query = "select *,
                (select buy_price from items where id=item_kham) as buy_price
                from process_formula join items on items.id=item_kham
                where item_pokhta=" . $_GET['id'] . " order by process_formula_id desc";
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $update_id .= $id = $row['process_formula_id'] . ',';
                    echo '<tr>
                        <td>
                            <button type="button" class="btn btn-sm btn-light border delete_row"></button>
                            <input type="hidden" value="' . $row['process_formula_id'] . '">
                        </td>
                        <td>' . $counter . '</td>
                        <td>' . $row['name'] . '<input type="hidden" name="item_kham' . $id . '" value="' . $row['item_kham'] . '"></td>
                        <td><input type="number" min="0" step="any" name="equality' . $id . '" value="' . $row['equality'] . '"  class="form-control text-center"></td>
                        <td>' . $row['buy_price'] . '</td>
                    </tr>';
                    $counter++;
                }

                echo '<input type="hidden" name="insert_id">';
                echo '<input type="hidden" name="update_id" value="' . $update_id . '">';
                echo '<input type="hidden" name="delete_id">';
                ?>
            </tbody>
        </table>
    </div>

</form>

<?php include('../home/footer.php'); ?>
<script>
    var id = 1;
    var insert_id = '';
    $(document).on('click', '.dropdown-item', function() {
        insert_id += id + ',';
        $('tbody').prepend(`<tr>
            <td><button type="button" class="btn btn-sm btn-light border delete_new_row">حذف</button></td>
            <td></td>
            <td>` + $('#items').val().split(',')[1] + `<input type="hidden" name="new_item_kham` + id + `" value="` + $('#items').val().split(',')[0] + `"></td>
            <td><input type="number" step="any" name="new_equality` + id + `" class="form-control text-center"></td>
            <td>` + $('#items').val().split(',')[2] + `</td>
        </tr>`);
        $('input[name=insert_id]').val(insert_id);
        id++;
    })

    $(document).on('click', '.delete_row', function() {
        var delete_id = $('input[name=delete_id]').val() || '';
        delete_id += $(this).next().val() + ',';
        $('input[name=delete_id]').val(delete_id);
        $(this).parentsUntil('tbody').remove();
    })

    $(document).on('click', '.delete_new_row', function() {
        $(this).parentsUntil('tbody').remove();
    })
</script>

</body>

</html>