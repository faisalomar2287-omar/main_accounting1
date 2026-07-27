<?php
session_start();

header('Content-Type: application/json');

if (!isset($_POST['otp'])) {
    die('درخواست نامعتبر');
}

// تبدیل آرایه OTP به عدد
$userOtp = $_POST['otp'];

if ($userOtp <= 0) {
    die('کد تایید نامعتبر است');
}

require './../../connection.php';

if (
    $userOtp == $_SESSION['otp'] &&
    isset($_SESSION['otp_expire']) && time() <= $_SESSION['otp_expire']
) {

    // پاکسازی
    unset($_SESSION['otp'], $_SESSION['otp_expire']);

    $user_name = $_SESSION['user_name'];


    echo json_encode(["success" => true, "user_name" => "$user_name"]);
    exit;
} else {


    if (time() > $_SESSION['otp_expire']) {
        echo json_encode(["success" => false, "error" => "expired"]);
        exit;
    }
    echo json_encode(['success' => false, "error" => "invalid"]);
    exit;
}
