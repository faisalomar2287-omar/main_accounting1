<?php

ob_start();
session_start();
$_SESSION['title'] = 'افزودن کتگوری';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

if (isset($_POST['submit'])) {
    if (!empty($_POST['name'])) {
        $name = $_POST['name'];
        $type = $_POST['type'];
        
        $query = "insert into categories (name,type) values('$name','$type')";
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

    <h5 class="d-flex align-items-start gap-2">
        <div><i class="fa-solid fa-plus"></i></div>
        <div class="Pinar brand_color">افزودن کتگوری جدید</div>
    </h5>

    <form method="POST" class="row">

        <div class="form-floating col-lg col-md col-12 my-1">
            <input class="form-control" type='text' id="name" required name='name' placeholder="">
            <label for="name">نام کتگوری</label>
        </div>

        <div class="form-floating col-lg col-md col-12 my-1">
            <select class="form-select" name="type" id="type">
                <option value="0">مصارف شرکت</option>
                <option value="1">برداشت شرکاء</option>
                <option value="2">عواید شرکت</option>
            </select>
            <label for="type" class="form-label">نوع</label>
        </div>

        <div class="col-lg-1 col-md-2 col-12 my-1"><input class="btn btn-success h-100" type="submit" name="submit" value="ذخیره"></div>
    </form>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>