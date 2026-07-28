<?php require_once('header.php'); ?>

<?php $user_info = $con->query("select * from user where u_id=" . $_SESSION['u_id'])->fetch_assoc(); ?>

<body class="bg-light">

  <div class="menu d-flex justify-content-between align-items-center shadow-sm fixed-top py-2 px-3 no_print">
    <div>
      <div title="فهرست" class="open_menu dnone"><i class="fa-solid fa-bars"></i></div>
      <div title="فهرست" class="close_menu"><i class="fa-solid fa-bars"></i></div>
    </div>
    <div style="color: rgba(0, 0, 0, 0.1);">Rayan &copy;</div>
    <div class="d-flex align-items-center gap-2">
      <div title="کاربر"><?php echo $user_info['u_name']; ?></div>
      <div style="width: 30px; height: 30px; border-radius: 50%; border: 2px solid #fff;" class="overflow-hidden shadow"><?php echo $user_info['photo'] == '' ? '<img src="../../assets/image/man.png">' : '<img src="../../assets/file/' . $user_info['photo'] . '">'; ?></div>
    </div>
  </div>

  <div class="bg_mask"></div>

  <div class="side_bar no_print shadow-sm">

    <div class="logo overflow-hidden"><img src="../../assets/image/logo.png" alt="Rayan"></div>

    <?php

    // Dashboard -----------------------------------------------------------------
    $_SESSION['title'] == 'داشبورد' ? $active = 'active_page' : $active = '';
    echo '<a href="../dashboard/dashboard.php" class="one_menu">
    <div class="pe-2">
      <div class="d-flex align-items-center gap-2 py-2 ps-3 ' . $active . '">
        <div class="menu_logo"><i class="fa-solid fa-chart-simple"></i></div>
        <div>داشبورد</div>
      </div>
    </div>
    </a>';

    // Dakhl --------------------------------------------------------
    if ($_SESSION['dakhl'] == 1 || $_SESSION['exchange'] == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-sack-dollar"></i></div>
            <div>خزانه های پولی</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['لیست دخل ها', 'انتقالات پولی'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['dakhl'] == 1) {
        $_SESSION['title'] == 'لیست دخل ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../visitor/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست دخل ها</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['exchange'] == 1) {
        $_SESSION['title'] == 'انتقالات پولی' ? $active = 'active_page' : $active = '';
        echo '<a href="../transactions/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>انتقالات پولی</div>
            </div>
          </div>
        </a>';
      }
      echo '</div></div>';
    }

    // Company -----------------------------------------------------------------
    if ($_SESSION['comp'] == 1 || $_SESSION['raft'] == 1 || $_SESSION['kharid'] == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div>حسابات کمپنی ها</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['لیست کمپنی ها', 'رسیدات کمپنی ها', 'لیست خریداری ها'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['comp'] == 1) {
        $_SESSION['title'] == 'لیست کمپنی ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../company/list.php">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                <div>لیست کمپنی</div>
              </div>
            </div>
          </a>';
      }
      if ($_SESSION['raft'] == 1) {
        $_SESSION['title'] == 'رسیدات کمپنی ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../purchases_reciept/list.php">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                <div>رسیدات کمپنی</div>
              </div>
            </div>
          </a>';
      }
      if ($_SESSION['kharid'] == 1) {
        $_SESSION['title'] == 'لیست خریداری ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../purchases/list.php">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                <div>لیست خریداری ها</div>
              </div>
            </div>
          </a>';
      }
      echo '</div></div>';
    }

    // Transport -----------------------------------------------------------------
    if ($s_transport == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-truck-plane"></i></div>
            <div>حسابات ترانسپورت</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['لیست ترانسپورت', 'رسیدات ترانسپورت', 'لیست خدمات'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';
      $_SESSION['title'] == 'لیست ترانسپورت' ? $active = 'active_page' : $active = '';
      echo '<a href="../transport/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست ترانسپورت</div>
            </div>
          </div>
        </a>';
      $_SESSION['title'] == 'رسیدات ترانسپورت' ? $active = 'active_page' : $active = '';
      echo '<a href="../transport/receipt.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>رسیدات ترانسپورت</div>
            </div>
          </div>
        </a>';
      $_SESSION['title'] == 'لیست خدمات' ? $active = 'active_page' : $active = '';
      echo '<a href="../transport/service.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست خدمات</div>
            </div>
          </div>
        </a>';
      echo '</div></div>';
    }

    // Customer --------------------------------------------------------
    if ($_SESSION['customers'] == 1 || $_SESSION['frosh'] == 1 || $_SESSION['amad'] == 1 || $s_guzarish_rasid == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-users"></i></div>
            <div>حسابات مشتریان</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['لیست مشتری', 'لیست فروشات', 'رسیدات مشتری ها', 'گزارش رسیدات مشتری', 'گزارش مشتریان پرهزینه'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['customers'] == 1) {
        $_SESSION['title'] == 'لیست مشتری' ? $active = 'active_page' : $active = '';
        echo '<a href="../customars/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست مشتری</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['amad'] == 1) {
        $_SESSION['title'] == 'رسیدات مشتری ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../orders_receipt/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>رسیدات مشتری</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['frosh'] == 1) {
        $_SESSION['title'] == 'لیست فروشات' ? $active = 'active_page' : $active = '';
        echo '<a href="../orders/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست فروشات</div>
            </div>
          </div>
        </a>';
      }
      if ($s_guzarish_rasid == 1) {
        $_SESSION['title'] == 'گزارش رسیدات مشتری' ? $active = 'active_page' : $active = '';
        echo '<a href="../orders_receipt/general_payments.php" hidden>
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>گزارش رسیدات مشتری</div>
            </div>
          </div>
        </a>';
      }
      $_SESSION['title'] == 'گزارش مشتریان پرهزینه' ? $active = 'active_page' : $active = '';
        echo '<a hidden href="../customars/rich_customers.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>گزارش مشتریان پرهزینه</div>
            </div>
          </div>
        </a>';
      echo '</div></div>';
    }

    // Item --------------------------------------------------------
    if ($_SESSION['items'] == 1 || $_SESSION['gudam'] == 1 || $s_proccess == 1 || $_SESSION['loan'] == 1) {
      echo '<div class="main_menu">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-3">
                <div class="menu_logo"><i class="fa-solid fa-cube"></i></div>
                <div>موجودی اموال</div>
              </div>
            </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['لیست اموال', 'گزارش اموال', 'گدام ها', 'پروسس عادی', 'پروسس فرمولی', 'تجهیزآلات', 'لیست انتقالات'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';
      if ($_SESSION['gudam'] == 1) {
        $_SESSION['title'] == 'گدام ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../stock/list.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>گدام ها</div>
                </div>
              </div>
            </a>';
      }
      if ($_SESSION['items'] == 1) {
        $_SESSION['title'] == 'لیست اموال' ? $active = 'active_page' : $active = '';
        echo '<a href="../items/list.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>لیست اموال</div>
                </div>
              </div>
            </a>';
      }
      if ($_SESSION['items'] == 1) {
        $_SESSION['title'] == 'گزارش اموال' ? $active = 'active_page' : $active = '';
        echo '<a class="d-none" href="../items/report_items.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>گزارش اموال</div>
                </div>
              </div>
            </a>';
      }
      if ($_SESSION['items'] == 1) {
        $_SESSION['title'] == 'لیست انتقالات' ? $active = 'active_page' : $active = '';
        echo '<a href="../items/transfar_list.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>لیست انتقالات</div>
                </div>
              </div>
            </a>';
      }
      if ($s_proccess == 1) {
        $_SESSION['title'] == 'پروسس عادی' ? $active = 'active_page' : $active = '';
        echo '<a href="../import_items/list.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>پروسس عادی</div>
                </div>
              </div>
          </a>';
      }
      if ($s_process_new == 1) {
        $_SESSION['title'] == 'پروسس فرمولی' ? $active = 'active_page' : $active = '';
        echo '<a href="../import_items/list_new.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>پروسس فرمولی</div>
                </div>
              </div>
          </a>';
      }
      if ($_SESSION['loan'] == 1) {
        $_SESSION['title'] == 'تجهیزآلات' ? $active = 'active_page' : $active = '';
        echo '<a href="../mashinary/list.php">
              <div class="pe-2">
                <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                  <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                  <div>تجهیزآلات</div>
                </div>
              </div>
            </a>';
      }
      echo '</div></div>';
    }

    // Report --------------------------------------------------------
    if ($_SESSION['rapor'] == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>گزارشات</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['راپورهای عمومی', 'گزارش اقلام', 'تعداد فروشات', 'فعالیت مشتریان', 'کمپنی و مشتری', 'رسیدات مشتریان', 'سرمایه عمومی'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['rapor'] == 1) {
        $_SESSION['title'] == 'راپورهای عمومی' ? $active = 'active_page' : $active = '';
        echo '<a href="../home/report.php" hidden>
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>راپورهای عمومی</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['rapor'] == 1) {
        $_SESSION['title'] == 'گزارشات اقلام' ? $active = 'active_page' : $active = '';
        echo '<a href="../orders/general_items.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>گزارش اقلام</div>
            </div>
          </div>
        </a>';
      }

      $_SESSION['title'] == 'تعداد فروشات' ? $active = 'active_page' : $active = '';
      echo '<a href="../report/sell_amount.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>تعداد فروشات</div>
            </div>
          </div>
        </a>';

      $_SESSION['title'] == 'کمپنی و مشتری' ? $active = 'active_page' : $active = '';
      echo '<a href="../report/comp_cust_balance.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>کمپنی و مشتری</div>
            </div>
          </div>
        </a>';

      $_SESSION['title'] == 'فعالیت مشتریان' ? $active = 'active_page' : $active = '';
      echo '<a class="d-none" href="../report/cust_activity.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>فعالیت مشتریان</div>
            </div>
          </div>
        </a>';

      $_SESSION['title'] == 'رسیدات مشتریان' ? $active = 'active_page' : $active = '';
      echo '<a class="d-none" href="../report/cust_receipt.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>رسیدات مشتریان</div>
            </div>
          </div>
        </a>';

      if ($_SESSION['belance'] == 1) {
        $_SESSION['title'] == 'سرمایه عمومی' ? $active = 'active_page' : $active = '';
        echo '<a href="../home/belance.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>سرمایه عمومی</div>
            </div>
          </div>
        </a>';
      }
      echo '</div></div>';
    }

    // Income & Outcome --------------------------------------------------------
    if ($_SESSION['catagori'] == 1 || $_SESSION['masraf'] == 1 || $_SESSION['employee'] == 1 || $_SESSION['loan'] == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-arrow-down-up-across-line"></i></div>
            <div>عواید و مصارف</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['کتگوری ها', 'عواید و مصارف', 'معاشات کارمندان', 'خسارات'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['catagori'] == 1) {
        $_SESSION['title'] == 'کتگوری ها' ? $active = 'active_page' : $active = '';
        echo '<a href="../catagori/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>کتگوری ها</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['masraf'] == 1) {
        $_SESSION['title'] == 'عواید و مصارف' ? $active = 'active_page' : $active = '';
        echo '<a href="../expenditures/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>لیست عواید و مصارف</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['employee'] == 1) {
        $_SESSION['title'] == 'معاشات کارمندان' ? $active = 'active_page' : $active = '';
        echo '<a href="../employees/list.php">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
            <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
            <div>معاشات کارمندان</div>
          </div>
        </div>
        </a>';
      }
      if ($_SESSION['loan'] == 1) {
        $_SESSION['title'] == 'خسارات' ? $active = 'active_page' : $active = '';
        echo '<a href="../lowmaney/list.php"></i>
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
            <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
            <div>خسارات</div>
          </div>
        </div>
        </a>';
      }
      echo '</div></div>';
    }

    // Activity -----------------------------------------------------------------
    $_SESSION['title'] == 'فعالیت ها' ? $active = 'active_page' : $active = '';
    echo '<a href="../report/general_activity.php" class="one_menu">
    <div class="pe-2">
      <div class="d-flex align-items-center gap-2 py-2 ps-3 ' . $active . '">
        <div class="menu_logo"><i class="fa-solid fa-layer-group"></i></div>
        <div>فعالیت ها</div>
      </div>
    </div>
    </a>';

    // Activity -----------------------------------------------------------------
    $_SESSION['title'] == 'بررسی' ? $active = 'active_page' : $active = '';
    echo '<a href="../auditing/auditing.php" class="one_menu">
    <div class="pe-2">
      <div class="d-flex align-items-center gap-2 py-2 ps-3 ' . $active . '">
        <div class="menu_logo"><i class="fa-solid fa-layer-group"></i></div>
        <div>بررسی</div>
      </div>
    </div>
    </a>';

    // Setting --------------------------------------------------------
    if ($_SESSION['setting'] == 1 || $_SESSION['expaire'] == 1 || $s_nuskha_pushtiban == 1) {
      echo '<div class="main_menu">
        <div class="pe-2">
          <div class="d-flex align-items-center gap-2 py-2 ps-3">
            <div class="menu_logo"><i class="fa-solid fa-gear"></i></div>
            <div>تنظیمات</div>
          </div>
        </div>';
      $display = 'style="display: none;"';
      if (in_array($_SESSION['title'], ['مدیریت سیستم', 'تاریخ انقضاء', 'سهمداران', 'پشتیبان گیری'])) {
        $display = 'style="display: block;"';
      }
      echo '<div class="sub_menu" ' . $display . '>';

      if ($_SESSION['setting'] == 1) {
        $_SESSION['title'] == 'مدیریت سیستم' ? $active = 'active_page' : $active = '';
        echo '<a href="../setting/list.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>مدیریت سیستم</div>
            </div>
          </div>
        </a>';
      }
      if ($_SESSION['expaire'] == 1) {
        if ($s_tarikh_inqiza == 1) {
          $_SESSION['title'] == 'تاریخ انقضاء' ? $active = 'active_page' : $active = '';
          echo '<a href="../expiredate/edit.php">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                <div>تاریخ انقضاء</div>
              </div>
            </div>
          </a>';
        }
      }
      if ($_SESSION['role'] == 4) {
        $_SESSION['title'] == 'سهمداران' ? $active = 'active_page' : $active = '';
        echo '<a href="../shareholder/list.php">
            <div class="pe-2">
              <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
                <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
                <div>سهمداران</div>
              </div>
            </div>
          </a>';
      }
      if ($s_nuskha_pushtiban == 1) {
        $_SESSION['title'] == 'پشتیبان گیری' ? $active = 'active_page' : $active = '';
        echo '<a href="../setting/backup.php">
          <div class="pe-2">
            <div class="d-flex align-items-center gap-2 py-2 ps-5 ' . $active . '">
              <div class="menu_icon"><i class="fa-solid fa-circle-dot"></i></div>
              <div>پشتیبان گیری</div>
            </div>
          </div>
        </a>';
      }
      echo '</div></div>';
    }

    // Logout -----------------------------------------------------------------
    $_SESSION['title'] == 'خروج از برنامه' ? $active = 'active_page' : $active = '';
    echo '<a href="../../index.php?logout" class="one_menu">
    <div class="pe-2">
      <div class="d-flex align-items-center gap-2 py-2 ps-3 ' . $active . '">
        <div class="menu_logo"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
        <div>خروج از برنامه</div>
      </div>
    </div>
    </a>';

    ?>
  </div>