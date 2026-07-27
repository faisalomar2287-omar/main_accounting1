<?php
require_once('connection.php');
session_start();

if (isset($_POST['submit'])) {
    if (empty($_POST['uid']) || empty($_POST['password'])) {
        header("location:index.php?empty=لطفا خانه های خالی را پر کنید!");
    } else {

        $user = $_POST['uid'];
        $pass = $_POST['password'];

        $query = "select * from user where u_name='$user'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $hashed_password = $row['u_pass'];
        $user_id = $row['u_id'];

        if ($pass == $hashed_password) {
            $_SESSION['u_id'] = $user_id;
            foreach ($result as $row) {
                $_SESSION['role'] = $row['role'];
                $_SESSION['comp'] = $row['comp'];
                $_SESSION['raft'] = $row['raft'];
                $_SESSION['kharid'] = $row['kharid'];
                $_SESSION['catagori'] = $row['catagori'];
                $_SESSION['masraf'] = $row['masraf'];
                $_SESSION['employee'] = $row['employee'];
                $_SESSION['rapor'] = $row['rapor'];
                $_SESSION['belance'] = $row['belance'];
                $_SESSION['gudam'] = $row['gudam'];
                $_SESSION['items'] = $row['items'];
                $_SESSION['dakhl'] = $row['dakhl'];
                $_SESSION['customers'] = $row['customers'];
                $_SESSION['frosh'] = $row['frosh'];
                $_SESSION['amad'] = $row['amad'];
                $_SESSION['exchange'] = $row['exchange'];
                $_SESSION['expaire'] = $row['expaire'];
                $_SESSION['loan'] = $row['loan'];
                $_SESSION['setting'] = $row['setting'];
                $_SESSION['u_id'] = $row['u_id'];
            }

            $query2 = "select * from dakhl_access where user_id='$user_id'";
            $result2 = mysqli_query($con, $query2);

            while ($row2 = mysqli_fetch_assoc($result2)) {
                $dakhl_id = $row2['dakhl_id'];
                $_SESSION['dakhl_access' . $dakhl_id] = $row2['dakhl_id'];
            }
            header("location:app/dashboard/dashboard.php");
        } else {
            header("location:index.php?invalid=نام کاربر و یا رمز عبور اشتباه است!");
        }
    }
} else {
    echo "Not warning!";
}