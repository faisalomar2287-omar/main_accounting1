<?php

require_once('../../connection.php');
mysqli_set_charset($con, "utf8");

echo $con->query("select ifnull(sum(
initial_belance+total+amad-raft-total_mostaradi-total_kharid),0) as customer_balance
from customer_bal_vu where id=" . $_GET['id'])->fetch_assoc()['customer_balance'];