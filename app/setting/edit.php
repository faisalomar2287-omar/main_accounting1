<?php

ob_start();
session_start();
$_SESSION['title'] = 'ویرایش کاربر';
include('../home/menu.php');

if ($_SESSION['role'] == 2 || $_SESSION['role'] == 1) {
    header('location:list.php');
}

$user = $_GET['id'];
$query = "select * from user where u_id='$user'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$hashed_password = $row['u_pass'];
$user_id = $row['u_id'];
$u_name = $row['u_name'];
$u_email = $row['u_email'];
$role = $row['role'];
$comp = $row['comp'];
$raft = $row['raft'];
$kharid = $row['kharid'];
$catagori = $row['catagori'];
$masraf = $row['masraf'];
$employee = $row['employee'];
$rapor = $row['rapor'];
$belance = $row['belance'];
$gudam = $row['gudam'];
$items = $row['items'];
$dakhl = $row['dakhl'];
$customers = $row['customers'];
$frosh = $row['frosh'];
$amad = $row['amad'];
$exchange = $row['exchange'];
$expaire = $row['expaire'];
$loan = $row['loan'];
$setting = $row['setting'];

$comp0 = "";
$raft0 = "";
$kharid0 = "";
$catagori0 = "";
$masraf0 = "";
$employee0 = "";
$rapor0 = "";
$belance0 = "";
$gudam0 = "";
$items0 = "";
$dakhl0 = "";
$customers0 = "";
$frosh0 = "";
$amad0 = "";
$exchange0 = "";
$expaire0 = "";
$loan0 = "";
$setting0 = "";

$role1 = "";
$role2 = "";
$role3 = "";
$role4 = "";

$comp1 = "";
$raft1 = "";
$kharid1 = "";
$catagori1 = "";
$masraf1 = "";
$employee1 = "";
$rapor1 = "";
$belance1 = "";
$gudam1 = "";
$items1 = "";
$dakhl1 = "";
$customers1 = "";
$frosh1 = "";
$amad1 = "";
$exchange1 = "";
$expaire1 = "";
$loan1 = "";
$setting1 = "";

if ($role == 1) {
    $role1 = "selected";
} elseif ($role == 2) {
    $role2 = "selected";
} elseif ($role == 3) {
    $role3 = "selected";
} elseif ($role == 4) {
    $role4 = "selected";
}

if ($comp == 1) {
    $comp1 = "selected";
} elseif ($comp == 0) {
    $comp0 = "selected";
}

if ($raft == 1) {
    $raft1 = "selected";
} elseif ($raft == 0) {
    $raft0 = "selected";
}

if ($kharid == 1) {
    $kharid1 = "selected";
} elseif ($kharid == 0) {
    $kharid0 = "selected";
}

if ($catagori == 1) {
    $catagori1 = "selected";
} elseif ($catagori == 0) {
    $catagori0 = "selected";
}

if ($masraf == 1) {
    $masraf1 = "selected";
} elseif ($masraf == 0) {
    $masraf0 = "selected";
}

if ($employee == 1) {
    $employee1 = "selected";
} elseif ($employee == 0) {
    $employee0 = "selected";
}

if ($rapor == 1) {
    $rapor1 = "selected";
} elseif ($rapor == 0) {
    $rapor0 = "selected";
}

if ($belance == 1) {
    $belance1 = "selected";
} elseif ($belance == 0) {
    $belance0 = "selected";
}

if ($gudam == 1) {
    $gudam1 = "selected";
} elseif ($gudam == 0) {
    $gudam0 = "selected";
}

if ($items == 1) {
    $items1 = "selected";
} elseif ($items == 0) {
    $items0 = "selected";
}

if ($dakhl == 1) {
    $dakhl1 = "selected";
} elseif ($dakhl == 0) {
    $dakhl0 = "selected";
}

if ($customers == 1) {
    $customers1 = "selected";
} elseif ($customers == 0) {
    $customers0 = "selected";
}

if ($frosh == 1) {
    $frosh1 = "selected";
} elseif ($frosh == 0) {
    $frosh0 = "selected";
}

if ($amad == 1) {
    $amad1 = "selected";
} elseif ($amad == 0) {
    $amad0 = "selected";
}

if ($exchange == 1) {
    $exchange1 = "selected";
} elseif ($exchange == 0) {
    $exchange0 = "selected";
}

if ($expaire == 1) {
    $expaire1 = "selected";
} elseif ($expaire == 0) {
    $expaire0 = "selected";
}

if ($loan == 1) {
    $loan1 = "selected";
} elseif ($loan == 0) {
    $loan0 = "selected";
}

if ($setting == 1) {
    $setting1 = "selected";
} elseif ($setting == 0) {
    $setting0 = "selected";
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-pen"></i></div>
            <div class="Pinar brand_color">ویرایش کاربر</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" enctype="multipart/form-data" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-12">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">نام کاربری</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='text' name='name' value='<?php echo $u_name; ?>' required>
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
                    <input class="form-control" type='email' name='email' value="<?php echo $u_email; ?>" required placeholder="example@gmail.com">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">صلاحیت</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="role">
                        <option <?php echo $role4; ?> value="4">دیدن + افزودن + ویرایش + حذف</option>
                        <option <?php echo $role3; ?> value="3">دیدن + افزودن + ویرایش</option>
                        <option <?php echo $role2; ?> value="2">دیدن + افزودن</option>
                        <option <?php echo $role1; ?> value="1">دیدن</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کمپنی ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="comp">
                        <option <?php echo $comp1; ?> value="1"> بلی</option>
                        <option <?php echo $comp0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">رسیدات کمپنی ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="raft">
                        <option <?php echo $raft1; ?> value="1"> بلی</option>
                        <option <?php echo $raft0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">خریداری ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="kharid">
                        <option <?php echo $kharid1; ?> value="1"> بلی</option>
                        <option <?php echo $kharid0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کته گوری مصارف</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="catagori">
                        <option <?php echo $catagori1; ?> value="1"> بلی</option>
                        <option <?php echo $catagori0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">مصارف</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="masraf">
                        <option <?php echo $masraf1; ?> value="1"> بلی</option>
                        <option <?php echo $masraf0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کارمندان</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="employee">
                        <option <?php echo $employee1; ?> value="1"> بلی</option>
                        <option <?php echo $employee0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">راپور عمومی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="rapor">
                        <option <?php echo $rapor1; ?> value="1"> بلی</option>
                        <option <?php echo $rapor0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">سرمایه عمومی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="belance">
                        <option <?php echo $belance1; ?> value="1"> بلی</option>
                        <option <?php echo $belance0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">گدام ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="gudam">
                        <option <?php echo $gudam1; ?> value="1"> بلی</option>
                        <option <?php echo $gudam0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">لیست اموال</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="items">
                        <option <?php echo $items1; ?> value="1"> بلی</option>
                        <option <?php echo $items0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">دخل ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="dakhl">
                        <option <?php echo $dakhl1; ?> value="1"> بلی</option>
                        <option <?php echo $dakhl0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
                    <table class="table table-bordered">
                        <tr>
                            <th>انتخاب دسترسی</th>
                            <th>نام دخل</th>
                            <th>ارز</th>
                        </tr>
                        <?php

                        $dakhl_list = [];
                        $select = $con->query("select * from dakhl_access where user_id=$user");
                        while ($read = $select->fetch_assoc()) {
                            array_push($dakhl_list, $read['dakhl_id']);
                        }

                        $query = "select *,
                        (select currency from currency where id = d.fname) as cur_name
                        from employees as d where status=1 or status=3";
                        $result = mysqli_query($con, $query);
                        $dakhl_counter = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['id'];
                            $currency = $row['cur_name'];
                            $name = $row['name'];
                            $dakhl_counter++;
                            $checked = in_array($id, $dakhl_list) ? 'checked' : '';
                        ?>
                            <tr>
                                <td><input <?php echo $checked; ?> class="form-check-input" style="scale: 2;" type="checkbox" value="<?php echo $id; ?>" name="dakhl<?php echo $dakhl_counter; ?>"> </td>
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
                    <select class="form-control" name="customers">
                        <option <?php echo $customers1; ?> value="1"> بلی</option>
                        <option <?php echo $customers0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">لیست فروشات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="frosh">
                        <option <?php echo $frosh1; ?> value="1"> بلی</option>
                        <option <?php echo $frosh0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">رسیدات مشتریان</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="amad">
                        <option <?php echo $amad1; ?> value="1"> بلی</option>
                        <option <?php echo $amad0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">انتقالات پولی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="exchange">
                        <option <?php echo $exchange1; ?> value="1"> بلی</option>
                        <option <?php echo $exchange0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ انقضاء</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="expire">
                        <option <?php echo $expaire1; ?> value="1"> بلی</option>
                        <option <?php echo $expaire0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">خسارات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="loan">
                        <option <?php echo $loan1; ?> value="1"> بلی</option>
                        <option <?php echo $loan0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تنظیمات</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="setting">
                        <option <?php echo $setting1; ?> value="1"> بلی</option>
                        <option <?php echo $setting0; ?> value="0"> خیر</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پسورد قبلی</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور قبلی را وارد نمایید..." name='l_pass' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور جدید را وارد نمایید..." name='pass1' required>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تایید پسورد</label>
                </div>
                <div class="col-md-8 col-12">
                    <input class="form-control" type='password' placeholder="رمز عبور جدید را تایید نمایید..." name='pass2' required>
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
    $email = $_POST['email'];
    $role = $_POST['role'];
    $l_pass = $_POST['l_pass'];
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

    if ($l_pass == $hashed_password) {

        if ($pass1 != $pass2) {
            echo "<script> alert('پسورد تایید شما درست نیست!!!')</script>";
        } else {

            $pass = $pass2;

            if (isset($_FILES['photo']['name'])) {
                move_uploaded_file($_FILES['photo']['tmp_name'], '../../assets/file/' . $_FILES['photo']['name']);
                $photo = $_FILES['photo']['name'];
                $con->query("update user set photo='$photo' where u_id = '$user'");
            }

            $query = "update user set u_name = '$name', u_email = '$email' , u_pass = '$pass', role = '$role', comp = '$comp', raft = '$raft', kharid = '$kharid', catagori = '$catagori', masraf = '$masraf', employee = '$employee', rapor = '$rapor',  belance = '$belance', gudam = '$gudam', items = '$items', dakhl = '$dakhl', customers = '$customers', frosh = '$frosh', amad = '$amad', exchange = '$exchange', expaire = '$expire', loan = '$loan', setting = '$setting' where u_id = '$user'";
            $result = mysqli_query($con, $query);

            $con->query("delete from dakhl_access where user_id=$user");
            for ($i = 1; $i <= $dakhl_counter; $i++) {
                if (isset($_POST['dakhl' . $i])) {
                    $dakhl_id = $_POST['dakhl' . $i];
                    $query3 = "insert into dakhl_access values('$user','$dakhl_id',1)";
                    $result3[] = mysqli_query($con, $query3);
                }
            }

            header('location:user_list.php');
        }
    } else {
        echo "<script> alert('پسورد قبلی را درست وارد نمایید!!!')</script>";
    }
}
?>