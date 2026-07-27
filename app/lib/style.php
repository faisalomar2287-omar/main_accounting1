<style>
    @font-face {
        font-family: 'Yekan';
        src: url('../../assets/font/Yekan.ttf');
    }

    @font-face {
        font-family: 'Pinar';
        src: url('../../assets/font/PinarBold.ttf');
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none !important;
    }

    html {
        overflow-y: scroll;
    }

    *:not(.Pinar) {
        font-family: 'Yekan';
    }

    .btn {
        width: 100%;
    }

    .remove_row {
        height: 33px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .row {
        padding: 3px 10px;
    }

    .row>div {
        padding: 3px;
    }

    .brand_color {
        color: var(--theme);
    }

    .Pinar,
    .Pinar * {
        font-family: 'Pinar';
        font-weight: bold;
    }

    *:not(.ltr) {
        direction: rtl;
    }

    .ltr {
        direction: ltr;
    }

    .redline {
        border: 1px solid red;
    }

    .dnone {
        display: none;
    }

    input[type=number] {
        direction: ltr !important;
        text-align: right;
    }

    .dblock {
        display: block;
    }

    .input-sm {
        height: 31px;
        padding: .25rem .5rem;
        font-size: 14px;
        line-height: 1.5;
    }

    .text-right {
        text-align: right;
    }

    .text-left {
        text-align: left;
    }

    img {
        width: 100%;
    }

    .redline {
        border: 1px solid red;
    }

    .fit-content {
        width: fit-content;
    }

    ::-webkit-scrollbar {
        width: 13px;
        background-color: #eee;
    }

    ::-webkit-scrollbar-thumb {
        background-color: #bbb;
        border-radius: 10px;
        border: 3px solid #eee;
    }

    /* dashboard */
    .dashboard_img {
        width: 109px;
        margin-left: 20px;
        background-color: var(--theme);
        transform: scale(1.3);
        transform-origin: bottom;
    }

    .dashboard_icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 40px;
        border: 3px solid #fff;
        background: radial-gradient(#fff, #fff, #ddd);
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
    }

    .dashboard_img img {
        transform-origin: bottom;
        transform: scale(1.2);
    }

    .clock_font * {
        font-size: 55px;
    }

    .ampm {
        font-size: 15px !important;
    }

    /* side bar */
    .side_bar {
        width: 230px;
        position: fixed;
        top: 0;
        z-index: 2;
        height: 100vh;
        overflow-y: scroll;
        padding: 50px 0;
        background-color: var(--theme);
    }

    .bg_mask {
        width: 100%;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(2px);
        position: fixed;
        left: 0px;
        z-index: 1;
        display: none;
    }

    .side_bar>div:first-child {
        margin: 0 auto 15px;
        background-color: var(--theme);
        border-radius: 0 0 30px 0px;
        box-shadow: 1px 1px 10px 1px rgba(0, 0, 0, 0.3);
        transition-duration: .5s;
    }

    .side_bar:hover>div:first-child {
        border-radius: 0 0 90px 0px;
        transition-duration: .5s;
    }

    .side_bar a>div>div:first-child {
        border: 1px solid var(--theme);
        border-right: none;
        border-radius: 5px 0 0 5px;
    }

    .active_page {
        background: linear-gradient(to left, #00000022, #00000000);
        border-color: rgba(255, 255, 255, .5) !important;
    }

    /* menu */
    .menu {
        background: var(--theme);
        color: #fff;
        border-bottom: 5px solid #fff;
    }

    .open_menu,
    .close_menu {
        transform: scale(1.7);
    }

    .main_menu {
        cursor: pointer;
    }

    .one_menu {
        display: block;
    }

    .main_menu>div:first-child {
        margin-left: .5rem !important;
    }

    .main_menu>div:first-child:hover,
    .one_menu:hover {
        background: linear-gradient(to left, #00000022, #00000000);
    }

    .sub_menu a {
        background: linear-gradient(to left, #bbb, #00000000);
        display: block;
        margin: 3px auto !important;
    }

    .sub_menu div:hover {
        border-color: rgba(255, 255, 255, .5) !important;
    }

    .menu_icon,
    .menu_logo {
        color: #333;
        width: 20px;
        text-align: center;
    }

    .menu_logo {
        width: 25px;
        height: 25px;
        background: #fff;
        border-radius: 5px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .menu_icon~div,
    .menu_logo~div {
        color: #fff;
    }

    .menu_icon {
        font-size: small;
    }

    /* box  */
    .box {
        padding: 65px 245px 20px 20px;
    }

    /* table */

    .mytable tr:first-child {
        position: sticky;
        top: 0px;
    }

    .mytable {
        max-height: 70vh;
    }

    .row_color1 * {
        color: black !important;
    }

    .row_color2 * {
        color: green !important;
    }

    .item_name_width {
        width: 250px !important;
    }

    .row_color3 * {
        color: blue !important;
    }

    .td-btn {
        width: 10px;
    }

    .fixed_head {
        position: sticky;
        top: 50px;
        background-color: #ccc !important;
    }

    th,
    td {
        text-align: center;
        vertical-align: middle;
    }

    tr:nth-child(odd) {
        background-color: #eee;
    }

    tr:first-child th {
        background-color: var(--theme_light);
        color: #fff;
        text-shadow: 1px 1px 1px #000 !important;
    }

    .receipt_box {
        border: 1px solid #ccc;
        margin: 7px;
        padding: 0 5px;
        border-radius: 5px;
    }

    .total_sum {
        width: 50%;
        margin: 0 auto;
    }

    /* --- select --- */
    .bootstrap-select>.dropdown-toggle {
        height: calc(3.5rem + 2px) !important;
        border: 1px solid #ced4da;
        padding-top: 1.52rem;
        padding-bottom: .625rem;
    }

    .filter_sm .bootstrap-select>.dropdown-toggle {
        height: fit-content !important;
        padding: 6px 10px !important;
    }



    .lablepicker {
        z-index: 1;
        top: 10px;
        right: 15px;
        color: #a0a1a3;
        font-size: 13px;
    }

    /* myBtn */
    .btn-chocolate {
        color: #fff !important;
        background-color: #D2691E;
        border-color: #D2691E;
    }

    .btn-chocolate:hover {
        background-color: #a0522d;
        border-color: #8b4513;
    }

    .btn-chocolate:focus,
    .btn-chocolate:active {
        background-color: #8b4513;
        border-color: #5a2c0e;
        box-shadow: 0 0 0 0.2rem rgba(210, 105, 30, 0.5);
    }

    .btn-chocolate.disabled,
    .btn-chocolate:disabled {
        background-color: #d2691e;
        border-color: #d2691e;
        opacity: 0.65;
    }

    .btn-teal {
        color: #fff !important;
        background-color: #008080;
        border-color: #008080;
    }

    .btn-teal:hover {
        background-color: #006666;
        border-color: #005555;
    }

    .btn-teal:focus,
    .btn-teal:active {
        background-color: #005555;
        border-color: #003d3d;
        box-shadow: 0 0 0 0.2rem rgba(0, 128, 128, 0.5);
    }

    .btn-teal.disabled,
    .btn-teal:disabled {
        background-color: #008080;
        border-color: #008080;
        opacity: 0.65;
    }

    /* Buy & Sell */
    .display_box {
        position: absolute;
        top: 0px;
        padding-top: 65px !important;
        width: fit-content;
        z-index: 9;
    }

    #display {
        cursor: pointer;
    }

    #display option:hover {
        background-color: #eee;
    }

    #display_kashi option {
        cursor: pointer;
    }

    .paper {
        padding: 0 10px;
    }

    .paper table * {
        border: 1px solid #000;
    }

    .paper tr:first-child th {
        background-color: var(--theme);
    }

    /* alert_box */
    .alert_box {
        width: 100%;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 99999;
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(5px);
        background-color: rgba(0, 0, 0, .1);
    }

    .alert_box>div {
        padding: 30px;
        background-color: #eee;
        border-radius: 10px;
        box-shadow: 0px 0px 5px 2px rgba(0, 0, 0, .1);
    }

    /* myBar */
    .bar>div:first-child {
        margin: auto;
        border-radius: 5px 5px 0 0;
        width: 50px;
        background: #fff;
        /* height: 250px; */
        background: linear-gradient(150deg, var(--theme_light), #eee);
    }

    .bar>div:nth-child(2) {
        background: linear-gradient(#eeeeee88, #fff);
        border-radius: 5px;
        padding: 5px 0;
        width: 90px;
    }

    .bar>div:last-child {
        margin: auto;
        color: #0dcaf0;
        font-weight: bold;
    }


    /* responsive ------------------------------------------------------------------------ */
    @media (max-width: 1000px) {

        .side_bar {
            right: -250px;
        }

        * {
            font-size: 12px !important;
        }

        .fixed_font_size * {
            font-size: initial !important;
        }

        .clock_font * {
            font-size: 45px !important;
        }

        .ampm {
            font-size: 15px !important;
        }

        .open_menu {
            display: block;
        }

        .close_menu {
            display: none;
        }

        .box {
            padding: 65px 20px 20px 20px;
        }

        .total_sum {
            width: 100%;
        }

    }

    @media (max-width: 1300px) {

        .dashboard_img {
            margin-left: 0px;
            transform: scale(1);
            transform-origin: bottom;
        }

        .dashboard_img img {
            transform-origin: bottom;
            transform: scale(1.1);
        }
    }

    /* print ----------------------------------------------------------------------------- */
    @media print {

        .mytable {
            max-height: fit-content;
        }

        .no_print,
        .td-btn {
            display: none !important;
        }

        .box {
            padding: 0;
            page-break-before: auto;
        }

        .printed {
            display: block;
        }

        .total_sum {
            margin-top: 20px;
        }

    }
</style>