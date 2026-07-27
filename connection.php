<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "main_accounting";
$customer_name = '';

$con = @mysqli_connect($host, $user, $password, $db) or die('Some error:' . mysqli_connect_error());
mysqli_set_charset($con, "utf8");

date_default_timezone_set("Asia/Kabul");

$query2 = "SELECT * from system_setting order by id DESC limit 1";
$result2 = mysqli_query($con, $query2);
$row = mysqli_fetch_assoc($result2);


$sid = $row['id'];
$s_roznamch = $row['S_roznamch'];
$s_item_img = $row['S_item_img'];
$s_file = $row['S_file'];
$s_several_unit = $row['S_several_unit'];
$s_paging = $row['S_paging'];
$s_one_row = $row['S_one_row'];
$s_transport = $row['S_transport'];
$s_price_tamam = $row['S_price_tamam'];
$s_checkbox = $row['S_checkbox'];
$s_omda_parchon = $row['S_omda_parchon'];
$s_takhfif_frosh = $row['S_takhfif_frosh'];
$s_kameshan = $row['S_kameshan'];
$s_sahm_karmand = $row['S_sahm_karmand'];
$s_bazar_jari = $row['S_bazar_jari'];
$s_fisadi_pardakht = $row['S_fisadi_pardakht'];
$s_mafad_bill = $row['S_mafad_bill'];
$s_tarikh_shamsi = $row['S_tarikh_shamsi'];
$s_tarikh_heswai = $row['S_tarikh_heswai'];
$s_tarikh_inqiza = $row['S_tarikh_inqiza'];
$s_nuskha_pushtiban = $row['S_nuskha_pushtiban'];
$s_chap_bill = $row['S_chap_bill'];
$s_chap_chik_gudam = $row['S_chap_chik_gudam'];
$s_chap_chik_rasid = $row['S_chap_chik_rasid'];
$s_mostarad_kharid = $row['S_mostarad_kharid'];
$s_mostarad_frosh = $row['S_mostarad_frosh'];
$s_pesh_kharid = $row['S_pesh_kharid'];
$s_pesh_frosh = $row['S_pesh_frosh'];
$s_guzarish_rasid = $row['S_guzarish_rasid'];
$s_proccess = $row['S_proccess'];
$s_process_new = $row['S_process_new'];
$s_metraj_items = $row['S_metraj_items'];
$s_faraii_items = $row['S_faraii_items'];
$s_demo = $row['S_demo'];

if ($s_several_unit == 1) {
    $c_several_unit = "";
} else {
    $c_several_unit = "hidden";
}

if ($s_item_img == 1) {
    $c_item_img = "";
} else {
    $c_item_img = "hidden";
}

if ($s_one_row == 1) {
    $c_one_row = "";
} else {
    $c_one_row = "hidden";
}

if ($s_file == 1) {
    $c_file = "";
} else {
    $c_file = "hidden";
}

if ($s_transport == 1) {
    $c_transport = "";
} else {
    $c_transport = "hidden";
}

if ($s_metraj_items == 1) {
    $c_metraj_items = "";
} else {
    $c_metraj_items = "hidden";
}

if ($s_price_tamam == 1) {
    $c_price_tamam = "";
} else {
    $c_price_tamam = "hidden";
}

if ($s_checkbox == 1) {
    $c_checkbox = "";
} else {
    $c_checkbox = "hidden";
}

if ($s_omda_parchon == 1) {
    $c_omda_parchon = "";
} else {
    $c_omda_parchon = "hidden";
}

if ($s_tarikh_heswai == 1) {
    $c_tarikh_heswai = "";
} else {
    $c_tarikh_heswai = "hidden";
}

if ($s_tarikh_shamsi == 1) {
    $c_tarikh_shamsi = "";
} else {
    $c_tarikh_shamsi = "hidden";
}

if ($s_takhfif_frosh == 1) {
    $c_takhfif_frosh = "";
} else {
    $c_takhfif_frosh = "hidden";
}

if ($s_kameshan == 1) {
    $c_kameshan = "";
} else {
    $c_kameshan = "hidden";
}

if ($s_sahm_karmand == 1) {
    $c_sahm_karmand = "";
} else {
    $c_sahm_karmand = "hidden";
}

if ($s_pesh_frosh == 1) {
    $c_pesh_frosh = "";
} else {
    $c_pesh_frosh = "hidden";
}

if ($s_tarikh_inqiza == 1) {
    $c_tarikh_inqiza = "";
} else {
    $c_tarikh_inqiza = "hidden";
}

if ($s_faraii_items == 1) {
    $c_faraii_items = "";
} else {
    $c_faraii_items = "hidden";
}

if ($s_mafad_bill == 1) {
    $c_mafad_bill = "";
} else {
    $c_mafad_bill = "hidden";
}

if ($s_fisadi_pardakht == 1) {
    $c_fisadi_pardakht = "";
} else {
    $c_fisadi_pardakht = "hidden";
}