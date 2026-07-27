<script src="../../assets/js/jquery.js"></script>
<script src="../../assets/bootstrap/bootstrap.bundle.min.js"></script>
<script src="../../assets/bs-select/js/bootstrap-select.js"></script>
<script src="../../assets/icon/all.min.js"></script>
<script src="../../assets/js/JsBarcode.js"></script>
<?php include('javascript.php'); ?>

<script>

    // expire_alert------------------------------
    $('.expire_alert_btn').click(function() {
        $('.expire_alert_box').remove();
    });

    // shotcusts ----------------------------------
    $(document).keydown(function(e) {

        let url = window.location.pathname;
        let parentPath = url.substring(0, url.lastIndexOf('/'));
        let parentName = parentPath.substring(parentPath.lastIndexOf('/') + 1);

        // To find key code use from this
        // alert(e.keyCode);

        if (e.keyCode == 27) { // Esc
            window.close();
        }

        if (e.shiftKey && e.keyCode == 70) { // F
            var path = parentName == 'orders' ? '' : '../orders/';
            window.open(path + 'add.php?id=1', '_blank');
        }

        if (e.shiftKey && e.keyCode == 81) { // Q
            var path = parentName == 'reminder' ? '' : '../reminder/';
            window.open(path + 'list.php', '_blank');
        }

        if (e.shiftKey && e.keyCode == 75) { // K
            var path = parentName == 'purchases' ? '' : '../purchases/';
            window.open(path + 'add.php?id=1', '_blank');
        }

        if (e.shiftKey && e.keyCode == 77) { // M
            var path = parentName == 'customars' ? '' : '../customars/';
            window.open(path + 'list.php', '_blank');
        }

        if (e.shiftKey && e.keyCode == 90) { // Z
            var path = parentName == 'company' ? '' : '../company/';
            window.open(path + 'list.php', '_blank');
        }

        if (e.shiftKey && e.keyCode == 84) { // T
            var path = parentName == 'items' ? '' : '../items/';
            window.open(path + 'transfar.php?id=1', '_blank');
        }

        if (e.shiftKey && e.keyCode == 82) { // R
            var path = parentName == 'orders_receipt' ? '' : '../orders_receipt/';
            window.open(path + 'list.php', '_blank');
        }

        if (e.shiftKey && e.keyCode == 80) { // P
            var path = parentName == 'import_items' ? '' : '../import_items/';
            window.open(path + 'list.php', '_blank');
        }

        if (e.shiftKey && e.keyCode == 68) { // D
            var path = parentName == 'orders' ? '' : '../orders/';

            var w = 800;
            var h = 400;

            // calculate center
            var left = (window.screen.width / 2) - (w / 2);
            var top = (window.screen.height / 2.5) - (h / 2);
            window.open(path + 'item_info.php', '_blank', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top + ',resizable=yes,scrollbars=yes');
        }

    });
    
</script>