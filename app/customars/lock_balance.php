<?php

session_start();
$_SESSION['title'] = 'قیدی بیلانس';
include('../home/menu.php');

$cust_id = $_GET['id'];
$result = mysqli_query($con, "select * from lock_balance where customer_id=$cust_id") or die(mysqli_error($con));
            

?>

<div class="box">

    <div class="overflow-auto bg-white rounded-3 shadow-sm pt-3 border">
        <table class="table table-bordered" id="table">
            <tr>
                <th>ID</th>
                <th>تاریخ</th>
                <th>ساعت</th>
                <th>تفصیلات</th>
                <th>بیلانس</th>
                <th style="width: 10px;"></th>
            </tr>
            <?php
           
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['lock_balance_id'];
                $date = toShamsi(explode(' ',$row['time_daqiq'])[0]);
                $time = explode(' ',$row['time_daqiq'])[1];
                $tafsel = $row['tafsel'];
                $last_balance = $row['last_balance'];
            ?>
                <tr>
                    <td> <?php echo $row['lock_balance_id']; ?> </td>
                    <td> <?php echo $date; ?> </td>
                    <td> <?php echo $time; ?> </td>
                    <td> <?php echo $row['tafsel']; ?> </td>
                    <td> <?php echo my_number_format($row['last_balance']); ?> </td>
                    <td><a class="btn btn-sm btn-light border btn-delete" href="delete.php?id=<?php echo $row['lock_balance_id']; ?>&cust_id=<?php echo $cust_id; ?>">حذف</a></td>
                    </tr>
            <?php } ?>
        </table>
    </div>
    </div>

<?php

include('../home/footer.php'); ?>
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
<script src="../../assets/sweetalert/sweetalert2.all.min.js"></script>
<script>

    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal.fire({
            title: 'آیا مطمین هستید؟',
            text: 'این ریکارد حذف خواهد شد',
            type: 'warning',
            showCancelButton: true,
            cancelButtonText: 'لغو',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'حذف',

        }).then((result) => {
            if (result.value) {
                document.location.href = href;

            }
        })

    })

</script>

</body>

</html>