<?php
require_once('connection.php');

session_start();

if (isset($_GET['logout'])) {
    session_destroy();
}

?>
<!DOCTYPE html>
<html lang="fa">

<head>
    <meta charset="UTF-8">
    <title>Rayan Technology</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/image/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/icon/all.min.css">
    <link rel="stylesheet" href="assets/login/style.css">
    <script src="./assets/sweetalert/sweetalert2.all.min.js"></script>

</head>

<body class="rtl">

    <div class="flex markaz container" style="height: 100vh;">

        <div class="box">

            <form action="process.php" method="post">
                <div class="flex markaz logo" style="background: linear-gradient(to right,#fff,#fff,<?php echo $s_demo; ?>,<?php echo $s_demo; ?>,<?php echo $s_demo; ?>,#fff,#fff);">
                    <img src="assets/image/logo.png">
                </div>
                <div class="icon_box">
                    <div><input type="text" placeholder="Username" name="uid"></div>
                    <div class="icon"><i class="fa-solid fa-user"></i></div>
                </div>
                <div class="icon_box">
                    <div><input type="password" placeholder="Password" name="password"></div>
                    <div class="icon"><i class="fa-solid fa-lock"></i></div>
                </div>
                <div class="flex last_part">
                    <div><a href="forget_password.php" style="color:<?php echo $s_demo; ?> !important;">آیا رمز خود را فراموش کرده اید؟</a></div>
                    <div><input type="submit" value="ورود" name="submit" style="background-color:<?php echo $s_demo; ?> !important;"></div>
                </div>
            </form>

            <div class="info" style="background-color:<?php echo $s_demo; ?> !important;">
                <div class="name">
                    <div>ریـّــان تکنالوژی</div>
                </div>

                <div class="service">
                    <div class="item">
                        <div>
                            <div class="item_icon"></div>
                            <div class="item_text"></div>
                        </div>
                    </div>
                    <div class="bullet flex">
                        <div><input type="hidden" value="0"></div>
                        <div><input type="hidden" value="1"></div>
                        <div><input type="hidden" value="2"></div>
                    </div>
                </div>

                <div class="contact">
                    <div class="phone">
                        <div style="direction: ltr;"><a href="https://wa.me/93785240730?/text=hi">0785 240 730</a></div>
                        <div style="color: black;"><i class="fa-brands fa-whatsapp"></i></div>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <div><a href="https://maps.app.goo.gl/u286F9FPfFCin7Wf8">مزارشریف، مظفر مارکیت، منزل سوم</a></div>
                        <div style="color: black;"><i class="fa-solid fa-location-dot"></i></div>
                    </div>
                    <div>
                        <div><a href="https://rayantechnology.com">rayantechnology.com</a></div>
                        <div style="color: black;"><i class="fa-solid fa-globe"></i></div>
                    </div>
                    <div>
                        <div><a href="mailto:info@rayantechnology.com">info@rayantechnology.com</a></div>
                        <div style="color: black;"><i class="fa-solid fa-envelope"></i></div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <?php
    if (isset($_GET["empty"])) {
        echo '<script>
        
        Swal.fire({
        icon:"error",
        title:"خطا",
        text:"لطفا خانه های خالی را پر کنید!",
        confirmButtonText: "بستن",
        timer: 2000,
        timerProgressBar: true
        });
        window.history.replaceState({}, document.title, window.location.pathname);
        </script>';
    }
    if (isset($_GET["invalid"])) {
        echo '<script>
        Swal.fire({
        icon:"error",
        title:"خطا",
        text:"نام کاربر و یا رمز عبور اشتباه است!",
        confirmButtonText: "بستن",
        timer: 2000,
        timerProgressBar: true
        });
        window.history.replaceState({}, document.title, window.location.pathname);
        </script>';
    }
    ?>
    <script src="assets/icon/all.min.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/login/script.js"></script>
</body>

</html>