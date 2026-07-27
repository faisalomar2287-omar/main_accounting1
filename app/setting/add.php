<?php

ob_start();
session_start();
$_SESSION['title'] = 'کاربر جدید';
include('../home/menu.php');

if ($_SESSION['role'] == 1) {
    header('location:list.php');
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-plus"></i></div>
            <div class="Pinar brand_color">افزودن کاربر جدید</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" enctype="multipart/form-data" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام کاربری</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' name='name' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">عکس کاربر</label>
                </div>
                <div class="col-md-8 col-12">
                    <input type='file' name="photo" class="form-control">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">ایمیل کاربر</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='email' name='email' required placeholder="example@gmail.com">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">صلاحیت</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="role">
                        <option value="4">دیدن + افزودن + ویرایش + حذف</option>
                        <option value="3">دیدن + افزودن + ویرایش</option>
                        <option value="2">دیدن + افزودن</option>
                        <option value="1">دیدن</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کمپنی ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="comp">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">رسیدات کمپنی ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="raft">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">خریداری ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="kharid">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کته گوری مصارف</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="catagori">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">مصارف</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="masraf">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کارمندان</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="employee">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">راپور عمومی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="rapor">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">سرمایه عمومی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="belance">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">گدام ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="gudam">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">لیست اموال</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="items">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">دخل ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="dakhl">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                    <table class="table table-bordered">
                        <tr>
                            <th>دسترسی</th>
                            <th>نام دخل</th>
                            <th>ارز</th>
                        </tr>
                        <?php $query = "select *,
                        (select currency from currency where id = d.fname) as cur_name
                        from employees as d where status=1 or status=3";
                        $result = mysqli_query($con, $query);
                        $dakhl_counter = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['id'];
                            $currency = $row['cur_name'];
                            $name = $row['name'];
                            $dakhl_counter++;
                        ?>
                            <tr>
                                <td><input class="form-check-input" style="scale: 2;" type="checkbox" value="<?php echo $id; ?>" name="dakhl<?php echo $dakhl_counter; ?>"> </td>
                                <td><?php echo $name; ?></td>
                                <td><?php echo $currency; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>


            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">مشتریان</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="customers">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">لیست فروشات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="frosh">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">رسیدات مشتریان</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="amad">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتقالات پولی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="exchange">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ انقضاء</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="expire">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">خسارات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="loan">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تنظیمات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-select" name="setting">
                        <option value="1"> بلی</option>
                        <option value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور را وارد نمایید..." name='pass1'>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تایید پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور را تایید نمایید..." name='pass2'>
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='ذخیره'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $comp = $_POST['comp'];
    $raft = $_POST['raft'];
    $kharid = $_POST['kharid'];
    $catagori = $_POST['catagori'];
    $masraf = $_POST['masraf'];
    $employee = $_POST['employee'];
    $rapor = $_POST['rapor'];
    $belance = $_POST['belance'];
    $gudam = $_POST['gudam'];
    $items = $_POST['items'];
    $dakhl = $_POST['dakhl'];
    $customers = $_POST['customers'];
    $frosh = $_POST['frosh'];
    $amad = $_POST['amad'];
    $exchange = $_POST['exchange'];
    $expire = $_POST['expire'];
    $loan = $_POST['loan'];
    $setting = $_POST['setting'];

    if ($pass1 != $pass2) {
        echo "<script> alert('پسورد تایید شما درست نیست!!!')</script>";
    } else {

        if (isset($_FILES['photo']['name'])) {
            move_uploaded_file($_FILES['photo']['tmp_name'], '../../assets/file/' . $_FILES['photo']['name']);
            $photo = $_FILES['photo']['name'];
        } else {
            $photo = '';
        }

        $pass = $pass2;
        $query = "insert into user values(NULL,'$name','$email','$pass','$role','$photo','$comp','$raft','$kharid','$catagori','$masraf','$employee','$rapor','$belance','$gudam','$items','$dakhl','$customers','$frosh','$amad','$exchange','$expire','$loan','$setting')";
        $result = mysqli_query($con, $query);
    }

    $query2 = "SELECT u_id from user order by u_id DESC limit 1";
    $result2 = mysqli_query($con, $query2);
    $row2 = mysqli_fetch_assoc($result2);
    $user_id = $row2['u_id'];

    for ($i = 1; $i <= $dakhl_counter; $i++) {
        if (isset($_POST['dakhl' . $i])) {
            $dakhl_id = $_POST['dakhl' . $i];
            $query3 = "insert into dakhl_access values('$user_id','$dakhl_id',1)";
            $result3[] = mysqli_query($con, $query3);
        }
    }

    echo "
        <script>
            function redirect(){
                window.location='user_list.php';
            }
            setTimeout('redirect()',0);
        </script>
    ";
}
?>