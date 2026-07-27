<?php 
session_start();

require './../../connection.php';


$new_password = $_POST['new_password'] ?? '';
$user_name = $_POST['user_name'] ?? '';

if(!$new_password) {
    die('رمز عبور جدید نامعتبر است');
}

if(!isset($_SESSION['otp_email'])) {
    die('درخواست نامعتبر یا منقضی شده است');
}

$con->query("UPDATE user SET u_name = '$user_name', u_pass= '$new_password' where u_email='{$_SESSION['otp_email']}'");
echo "success";

?>