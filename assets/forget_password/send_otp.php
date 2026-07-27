<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

require './vendor/autoload.php';
require './../../connection.php';


$email = $_POST['email'] ?? '';
if (!$email) die('ایمیل نامعتبر است');



$result = $con->query("select u_id, u_name from user where u_email='$email' limit 1");


if ($result->num_rows == 0) {
    echo json_encode(["success" => false, "error" => "not_exists"]);
    exit;
}

$user = $result->fetch_assoc();
$user_name = $user['u_name'];
$_SESSION['user_name'] = $user_name;

// OTP
$otp = rand(10000, 99999);

$_SESSION['otp'] = $otp;
$_SESSION['otp_email'] = $email;

$_SESSION['otp_expire'] = time() + 300;

$mail = new PHPMailer(true);

try {
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->isSMTP();
    $mail->Host       = 'mail.stabledisks.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@rayantechnology.com';
    $mail->Password   = 'Ehsan$$491625';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->setFrom('info@rayantechnology.com', 'Rayan Technology');


    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'کد تایید ایمیل برای بازیابی رمز عبور دیتابیس';

    $mail->Body = "
    <div style='direction:rtl;font-family:tahoma;text-align:center'>
        <h2>کد تایید ایمیل برای بازیابی رمز عبور دیتابیس</h2>
        <h3>کد تأیید شما</h3>
        <h1 style='letter-spacing:6px;'>$otp</h1>
        <p>این کد تا <b>۵ دقیقه</b> اعتبار دارد.</p>
        <hr>
        <small>rayantechnology.com</small>
    </div>
    ";

    $mail->AltBody = "کد تایید شما: $otp";

    if ($mail->send()) {
        echo json_encode([
            'success' => true,
            'message' => 'OTP sent',
            "user_name" => "$user_name",
            "otp" => "$otp"
        ]);
        exit;
    } else {
        echo json_encode([
            'success' => false,
            'message' => $mail->ErrorInfo
        ]);
        exit;
    }


    echo json_encode(["success" => true, "user_name" => "$user_name", "otp" => "$otp"]);
} catch (Exception $e) {
    echo   "failed";
    echo json_encode(["success" => false, "erro" => "failed"]);
    die("خطا در ارسال ایمیل: {$mail->ErrorInfo}");
}
