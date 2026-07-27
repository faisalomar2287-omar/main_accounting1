<?php

session_start();
$_SESSION['title'] = 'حذف';
include('../home/menu.php');

if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
}

$query = "delete from user where u_id = '$deleteid'";
$result = mysqli_query($con, $query);

echo "
    <script>
        function redirect(){
            window.location='user_list.php';
        }
        
        setTimeout('redirect()',0);
    </script>
";
