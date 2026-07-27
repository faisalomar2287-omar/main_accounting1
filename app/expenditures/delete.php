<?php

session_start();
$_SESSION['title'] = 'حذف';
include('../home/menu.php');

if (isset($_GET['id'])) {
    $deleteid = $_GET['id'];
}

$query = "delete from expenditures where id = '$deleteid'";
$result = mysqli_query($con, $query);

echo " 
    <script>
        function redirect(){
            window.location='list.php';
        }
        
        setTimeout('redirect()',0);
    </script>    
";
