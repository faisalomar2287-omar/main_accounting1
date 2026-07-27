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
    <link rel="stylesheet" href="assets/login/swal2.min.css">
    <script src="./assets/sweetalert/sweetalert2.all.min.js"></script>

    <style>
        .markaz.logo {
            margin-bottom: 0px;
        }

        .otp-box {
            width: 45px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.2s;
            background: #f7f7f7;
        }

        .otp-box:focus {
            border-color: <?php echo $s_demo; ?>;
            box-shadow: 0 0 0 2px <?php echo $s_demo; ?>40;
            background: #fff;
        }

        .otp-inputs {
            justify-content: center;
        }

        .btn-loading {
            position: relative;
            pointer-events: none;
            /* جلوگیری از کلیک مجدد */
            opacity: 0.7;
            color: transparent !important;
            /* مخفی کردن متن اصلی */
        }

        .btn-loading::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #fff;
            border-radius: 50%;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        @media (max-width: 580px) {
            .small-swal {
                width: 250px !important;
                padding: 10px;
                font-size: 12px;
            }

            .small-swal .swal2-title {
                font-size: 18px;
            }

            .small-swal .swal2-confirm {
                font-size: 12px;
                padding: 6px 12px;
            }

        }
    </style>
</head>

<body class="rtl">

    <div class="flex markaz container" style="height: 100vh;">

        <div class="box">

            <div>
                <div class="flex markaz logo" style="background: linear-gradient(to right,#fff,#fff,<?php echo $s_demo; ?>,<?php echo $s_demo; ?>,<?php echo $s_demo; ?>,#fff,#fff);">
                    <img src="assets/image/logo.png">
                </div>
                <div id="title" style="color:<?php echo $s_demo; ?> !important;">برای بازیابی رمز عبور لطفا ایمیل خودرا وارد کنید</div>



                <div class="icon_box">
                    <div><input type="email" id="email" placeholder="Email" name="uid"></div>
                    <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                </div>

                <div class="icon_box" id="otp-container">
                </div>

                <div class="icon_box " style="justify-content: center;">
                    <button type="button" id="send-otp" style="width:100%;height: 40px !important; color: #fff; cursor: pointer; background-color:<?php echo $s_demo; ?> !important; border: none; border-radius: 5px;">تایید ایمیل</button>
                </div>


            </div>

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
    <script src="assets/icon/all.min.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/login/script.js"></script>
    <script>
        $(document).ready(function() {
            $('#send-otp').click(function() {
                var email = $('#email').val();
                if (email == '') {
                    alert('لطفا ایمیل خود را وارد کنید!');
                    return;
                }

                var $btn = $(this); // ذخیره ارجاع به دکمه
                $btn.addClass("btn-loading"); // فعال‌سازی حالت loading
                $.ajax({
                    url: './assets/forget_password/send_otp.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        email: email
                    },
                    success: function(response) {
                        $btn.removeClass("btn-loading");

                        if (response.success) {

                            console.log(response.otp);

                            $("#title").text("کد تایید با موفقیت به ایمیل شما ارسال شد!.");
                            $("#title").css("color", "green");
                            $("#title").append("<br> لطفا ایمیل خود را بررسی کنید.");
                            $("#email").prop("disabled", true);
                            $("#send-otp").hide();
                            $("#otp-container").html(`
                            
                                <div class="icon_box" style="flex-wrap: wrap; gap: 10px;">
                                    <div class="otp-inputs" style="display: flex; direction: ltr; gap: 6px;">
                                        <input type="text" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]">
                                        <input type="text" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]">
                                        <input type="text" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]">
                                        <input type="text" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]">
                                        <input type="text" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]">
                                    </div>

                                </div>
                                <div class="icon_box">
                                    <input type="button" id="verify-otp" value="بررسی کد تایید" style="color: #fff; cursor: pointer; background-color:<?php echo $s_demo; ?> !important;">
                                </div>
                            `);
                            $('#otp-container').show();
                            $('.otp-inputs').children().first().focus();




                        } else if (response.error == "not_exists") {
                            $("#title").html("<div style='color: red;'><br> ایمیل وارد شده در سیستم ثبت نشده است!<br> لطفا دوباره تلاش کنید. </div>");

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: res.message || 'خطا در ارسال کد تایید لطفا دوباره تلاش کنید!',
                            });
                        }
                    },
                    error: function() {
                        $btn.removeClass("btn-loading");
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: 'خطا در ارسال درخواست! لطفا دوباره تلاش کنید.',
                        });
                    }
                });

            });

            $(document).on('click', '#verify-otp', function() {
                var otp = '';
                $('.otp-box').each(function() {
                    otp += $(this).val();
                });

                if (otp.length < 5) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'کد تایید ناقص است',
                        text: 'لطفا هر 5 رقم کد تایید را وارد کنید.',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'small-swal'
                        }
                    });
                    return;
                }

                $.ajax({
                    url: './assets/forget_password/verify_otp.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        otp: otp
                    },
                    success: function(response) {

                        if (response.success) {
                            $('#title').html("<div style='color: green;'><br> کد تایید صحیح است!<br> لطفا رمز عبور جدید خود را وارد کنید. </div>");
                            $('#otp-container').html(`
                                <div class="icon_box">
                                    <div><input type="text" id="user_name" value="${response.user_name}" placeholder="نام کاربری"></div>
                                    <div class="icon"><i class="fa-solid fa-user"></i></div>
                                </div>
                                <div class="icon_box">
                                    <div><input type="password" id="new-password" placeholder="رمز عبور جدید"></div>
                                    <div class="icon"><i class="fa-solid fa-lock"></i></div>
                                </div>
                                <div class="icon_box">
                                    <div><input type="password" id="re-new-password" placeholder="تکرار رمز عبور جدید"></div>
                                    <div class="icon"><i class="fa-solid fa-lock"></i></div>
                                </div>
                                <div class="icon_box">
                                    <input type="button" id="reset-password" value="تغییر رمز عبور" style="color: #fff; cursor: pointer; background-color:<?php echo $s_demo; ?> !important;">
                                </div>
                            `);
                        } else if (response.error == "expired") {
                            $('#title').html("<div style='color: red;'><br> کد تایید منقضی شده است!<br> لطفا دوباره تلاش کنید. </div>");
                            $('#otp-container').hide();
                            $('#email').prop('disabled', false);
                            $('#send-otp').show();
                            $('#verify-otp').hide();

                        } else {
                            $('#title').html("<div style='color: red; margin-top: -30px;'><br> کد تایید نامعتبر است!<br> لطفا دوباره تلاش کنید. </div>");
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: 'خطا در ارسال درخواست! لطفا دوباره تلاش کنید.',
                        });
                    }
                });
            });

            $(document).on('click', '#reset-password', function() {
                var newPassword = $('#new-password').val();
                var reNewPassword = $('#re-new-password').val();
                var user_name = $('#user_name').val();
                if (newPassword == '' || reNewPassword == '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'رمز عبور ناقص است',
                        text: 'لطفا هر دو فیلد رمز عبور را پر کنید.',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'small-swal'
                        }
                    });
                    return;
                }
                if (newPassword !== reNewPassword) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'رمزهای عبور مطابقت ندارند',
                        text: 'لطفاً رمزهای عبور را صحیح وارد کنید.',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'small-swal'
                        }
                    });
                    return;
                }

                $.ajax({
                    url: './assets/forget_password/reset_password.php',
                    type: 'POST',
                    data: {
                        new_password: newPassword,
                        user_name: user_name
                    },
                    success: function(response) {
                        if (response == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'رمز عبور با موفقیت تغییر کرد',
                                text: 'شما اکنون می توانید با رمز عبور جدید وارد شوید.',
                                confirmButtonText: 'درست است',
                                customClass: {
                                    popup: 'small-swal'
                                }
                            }).then(() => {
                                window.location.href = 'index.php';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: 'خطا در تغییر رمز عبور! لطفا دوباره تلاش کنید.',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                customClass: {
                                    popup: 'small-swal'
                                }
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: 'خطا در ارسال درخواست! لطفا دوباره تلاش کنید.',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'small-swal'
                            }
                        });
                    }
                });

            })

            // مدیریت فوکوس و ورود خودکار در فیلدهای OTP
            $(document).on('input', '.otp-box', function(e) {
                // فقط عدد قبول کن
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value) {
                    $(this).next('.otp-box').focus();
                }
            });

            $(document).on('keydown', '.otp-box', function(e) {
                // اگر کلید Backspace زده شد و فیلد خالی باشه، فوکوس به قبلی برگرده
                if (e.key === 'Backspace' && !this.value) {
                    $(this).prev('.otp-box').focus();
                }
            });


            $(document).on('paste', '.otp-box', function(e) {
                e.preventDefault();
                var pastedData = (e.originalEvent.clipboardData || window.clipboardData).getData('text');
                var digits = pastedData.replace(/\D/g, '').split('');
                $('.otp-box').each(function(index) {
                    if (digits[index]) {
                        $(this).val(digits[index]);
                    }
                });
                $('.otp-box').last().focus();
            });

        })
    </script>
</body>

</html>