<?php

ob_start();
session_start();
$_SESSION['title'] = 'ثبت گدام جدید';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_POST['submit'])) {
    if (!empty($_POST['name'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $query = "insert into stock values(NULL, '$name','$description')";
        $result = mysqli_query($con, $query);
        echo "
                <script>
                    function redirect(){
                        window.location='list.php';
                    }
                    setTimeout('redirect()',0);
                </script>
            ";
    } else {
        echo "<script>alert('please fill the text box');</script>";
    }
}
?>


<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1 no_print">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن گدام جدید</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">
            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">موقعیت گدام</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' name='name'>
                </div>
            </div>
            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">رنگ</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control form-control-color w-100" type='color' name='description'>
                </div>
            </div>
            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>