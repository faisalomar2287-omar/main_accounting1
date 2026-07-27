<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش کتگوری';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_GET['id'])) {
    $updateid = $_GET['id'];
}
$query = "select * from categories where id='$updateid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$name = $row['name'];
$type = $row['type'];

?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
            <div class="Pinar brand_color">ویرایش کتگوری</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کتگوری</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' value='<?php echo $name; ?>' name='name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نوع کتگوری</label>
                </div>
                <div class="col-md-8 col-12">
                    <?php
                    $selected0 = "";
                    $selected1 = "";
                    $selected2 = "";
                    if ($type == 0) {
                        $selected0 = 'selected';
                    }
                    if ($type == 1) {
                        $selected1 = 'selected';
                    }
                    if ($type == 2) {
                        $selected2 = 'selected';
                    }
                    ?>
                    <select class="form-select" name="type">
                        <option <?php echo $selected0; ?> value="0">مصارف شرکت</option>
                        <option <?php echo $selected1; ?> value="1">برداشت شرکاء</option>
                        <option <?php echo $selected2; ?> value="2">عواید شرکت</option>
                    </select>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>
<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $updateid = $_GET['id'];
    $query = "update categories set name='$name', type='$type' where id='$updateid'";
    $result = mysqli_query($con, $query);


    echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            
            setTimeout('redirect()',0);
        </script>
        ";
}
?>