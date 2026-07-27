<?php

ob_start();
session_start();
$_SESSION['title'] = 'اطلاعات جنس';
include('../home/menu.php');

?>

<div class="box">

    <div class="form-floating">
        <input type="search" autofocus name="search_text" id="search_text" class="form-control" autocomplete="off" placeholder="">
        <label for="search_text">جستجوی نام جنس</label>
    </div>

    <div id="display"></div>

</div>

<?php include('../home/footer.php'); ?>

<script>
    close_menu();

    var data = null;
    $("#search_text").keyup(function() {
        $ss = $(this).val();
        if ($ss == "") {
            $("#display div").remove();
        } else if ($ss != "") {
            $.ajax({
                url: 'test2.php?link=' + $ss + '&cust_id=0',
                type: 'GET',
                data: data,
                success: function(data) {
                    $("#display div").remove();
                    for (var i = 0; i < data.length; i++) {
                        var amount = JSON.parse(data)[i].amount;
                        if (JSON.parse(data)[i].n == '1') {
                            amount = Number(JSON.parse(data)[i].amount).toFixed(2);
                        }
                        var last_buy_price = '';
                        <?php if ($_SESSION['role'] == 4) { ?>
                            last_buy_price = " - خرید (" + Number(JSON.parse(data)[i].last_price).toFixed(2) + ")";
                        <?php } ?>
                        $('#display').append('<div class="bg-white py-1 px-2 border shadow-sm my-2 rounded-2">' + JSON.parse(data)[i].name + ' - گدام (' + JSON.parse(data)[i].stock_name + ')  - ' + JSON.parse(data)[i].amount_label + ' (' + amount + ' ' + JSON.parse(data)[i].type + ') ' + last_buy_price + '  تفصیل (' + JSON.parse(data)[i].detail + ')</div>');
                    }
                }
            })
        }

    });
</script>

</html>