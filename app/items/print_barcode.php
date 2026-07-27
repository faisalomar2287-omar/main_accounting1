<?php require_once('../../connection.php'); ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8">
  <title>چاپ بارکد</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="../../assets/image/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="../../assets/bootstrap/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="../../assets/bs-select/css/bootstrap-select.css">
  <link rel="stylesheet" href="../../assets/icon/all.min.css">
  <?php echo "<style> :root {
    --theme: $s_demo;
    --theme_light: " . $s_demo . "aa;
    } </style>";
  include('../lib/style.php'); ?>
  <style>
    @media print {
      body {
        margin: 0;
      }
    }

    body {
      margin: 0;
      padding: 0;
    }

    .printable_barcode {
      width: 48mm;
      /* عرض لیبل */
      height: 30mm;
      /* ارتفاع لیبل */
      padding: 0;
    }

    svg {
      width: 100%;
      height: auto;
    }
  </style>
</head>

<body>

  <div class="no_print p-1 d-flex justify-content-center gap-2">
    <div class="input-group" style="width: fit-content;">
      <span class="input-group-text">تعداد چاپ</span>
      <input type="number" min="0" value="1" id="qty" class="form-control">
    </div>
    <div><button class="btn btn-warning" onclick="print();">چاپ</button></div>
    <div><button class="btn btn-secondary" onclick="history.back();">برگشت</button></div>
  </div>

  <?php $select = $con->query('select name,company from items where id=' . $_GET['id'])->fetch_assoc(); ?>
  <input type="hidden" id="code" value="<?php echo $select['company']; ?>">
  <div class="d-none barcode_box">
  	<div class="generated_barcode"><svg id="barcode"></svg></div>
  	<div class="text-center fw-bold"><?php echo strpos($select['name'], '/') === false ? '' : explode('/', $select['name'])[2]; ?></div>
  </div>
  <div class="printable_barcode" style="margin-right: 30px;"></div>

  <script src="../../assets/js/jquery.js"></script>
  <script src="../../assets/bootstrap/bootstrap.bundle.min.js"></script>
  <script src="../../assets/bs-select/js/bootstrap-select.js"></script>
  <script src="../../assets/icon/all.min.js"></script>
  <script src="../../assets/js/JsBarcode.js"></script>
  <?php require_once('../home/javascript.php'); ?>
  <script>
    generateBarcode($('#code').val(), '#barcode');

    copy_barcode(1);

    $(document).on('input', '#qty', function() {
      $('.printable_barcode').empty();
      var qty = $('#qty').val();
      copy_barcode(qty);
    });

    function copy_barcode(qty) {
      var barcode_box = $('.barcode_box').html();
      for (var c = 1; c <= qty; c++) {
        $('.printable_barcode').append(barcode_box);
      }
    }
  </script>

</body>

</html>