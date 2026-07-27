<?php

session_start();
$_SESSION['title'] = 'ویرایش';
include('../home/menu.php');

$query = "select * from information where id=1";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$f_name = $row['f_name'];
$e_name = $row['e_name'];
$address = $row['address'];
$phone = $row['phone'];
$account_number = $row['account_number'];
$email = $row['email'];
$website = $row['website'];

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-12">

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">نام شرکت به دری </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $f_name; ?>' name='f_name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">نام شرکت به انگلیسی </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $e_name; ?>' name='e_name'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">آدرس شرکت </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $address; ?>' name='address'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">شماره های تماس </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $phone; ?>' name='phone'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">اکونت نمبر ها </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $account_number; ?>' name='account_number'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">ایمیل آدرس </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $email; ?>' name='email'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-2 col-12">
                    <label class="brand_color">آدرس های مجازی </label>
                </div>
                <div class="col-md-10 col-12">
                    <input class="form-control" type='text' value='<?php echo $website; ?>' name='website'>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>