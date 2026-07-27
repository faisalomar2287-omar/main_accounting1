<?php

session_start();
$_SESSION['title'] = 'تنظیمات متفرقه سیستم';
include('../home/menu.php');

$query2 = "SELECT * from system_setting order by id DESC limit 1";
$result2 = mysqli_query($con, $query2);
$row = mysqli_fetch_assoc($result2);

$sid = $row['id'];
$qS_roznamch = $row['S_roznamch'];
$qS_item_img = $row['S_item_img'];
$qS_file = $row['S_file'];
$qS_several_unit = $row['S_several_unit'];
$S_paging = $row['S_paging'];
$qS_one_row = $row['S_one_row'];
$qS_transport = $row['S_transport'];
$qS_price_tamam = $row['S_price_tamam'];
$qS_checkbox = $row['S_checkbox'];
$qS_omda_parchon = $row['S_omda_parchon'];
$qS_takhfif_frosh = $row['S_takhfif_frosh'];
$qS_kameshan = $row['S_kameshan'];
$qS_sahm_karmand = $row['S_sahm_karmand'];
$qS_bazar_jari = $row['S_bazar_jari'];
$qS_fisadi_pardakht = $row['S_fisadi_pardakht'];
$qS_mafad_bill = $row['S_mafad_bill'];
$qS_tarikh_shamsi = $row['S_tarikh_shamsi'];
$qS_tarikh_heswai = $row['S_tarikh_heswai'];
$qS_tarikh_inqiza = $row['S_tarikh_inqiza'];
$qS_nuskha_pushtiban = $row['S_nuskha_pushtiban'];
$qS_chap_bill = $row['S_chap_bill'];
$qS_chap_chik_gudam = $row['S_chap_chik_gudam'];
$qS_chap_chik_rasid = $row['S_chap_chik_rasid'];
$qS_mostarad_kharid = $row['S_mostarad_kharid'];
$qS_mostarad_frosh = $row['S_mostarad_frosh'];
$qS_pesh_kharid = $row['S_pesh_kharid'];
$qS_pesh_frosh = $row['S_pesh_frosh'];
$qS_guzarish_rasid = $row['S_guzarish_rasid'];
$qS_proccess = $row['S_proccess'];
$qS_process_new = $row['S_process_new'];
$qS_metraj_items = $row['S_metraj_items'];
$qS_faraii_items = $row['S_faraii_items'];
$S_demo = $row['S_demo'];

$qS_roznamch1 = '';
$qS_item_img1 = '';
$qS_file1 = '';
$qS_several_unit1 = '';
$qS_one_row1 = '';
$qS_transport1 = '';
$qS_price_tamam1 = '';
$qS_checkbox1 = '';
$qS_omda_parchon1 = '';
$qS_takhfif_frosh1 = '';
$qS_kameshan1 = '';
$qS_sahm_karmand1 = '';
$qS_bazar_jari1 = '';
$qS_fisadi_pardakht1 = '';
$qS_mafad_bill1 = '';
$qS_tarikh_shamsi1 = '';
$qS_tarikh_heswai1 = '';
$qS_tarikh_inqiza1 = '';
$qS_nuskha_pushtiban1 = '';
$qS_chap_bill1 = '';
$qS_chap_chik_gudam1 = '';
$qS_chap_chik_rasid1 = '';
$qS_mostarad_kharid1 = '';
$qS_mostarad_frosh1 = '';
$qS_pesh_kharid1 = '';
$qS_pesh_frosh1 = '';
$qS_guzarish_rasid1 = '';
$qS_proccess1 = '';
$qS_process_new1 = '';
$qS_metraj_items1 = '';
$qS_faraii_items1 = '';

$qS_roznamch0 = '';
$qS_item_img0 = '';
$qS_file0 = '';
$qS_several_unit0 = '';
$qS_one_row0 = '';
$qS_transport0 = '';
$qS_price_tamam0 = '';
$qS_checkbox0 = '';
$qS_omda_parchon0 = '';
$qS_takhfif_frosh0 = '';
$qS_kameshan0 = '';
$qS_sahm_karmand0 = '';
$qS_bazar_jari0 = '';
$qS_fisadi_pardakht0 = '';
$qS_mafad_bill0 = '';
$qS_tarikh_shamsi0 = '';
$qS_tarikh_heswai0 = '';
$qS_tarikh_inqiza0 = '';
$qS_nuskha_pushtiban0 = '';
$qS_chap_bill0 = '';
$qS_chap_chik_gudam0 = '';
$qS_chap_chik_rasid0 = '';
$qS_mostarad_kharid0 = '';
$qS_mostarad_frosh0 = '';
$qS_pesh_kharid0 = '';
$qS_pesh_frosh0 = '';
$qS_guzarish_rasid0 = '';
$qS_proccess0 = '';
$qS_process_new0 = '';
$qS_metraj_items0 = '';
$qS_faraii_items0 = '';

if ($qS_roznamch == 1) {
    $qS_roznamch1 = 'selected';
} else {
    $qS_roznamch0 = 'selected';
}

if ($qS_item_img == 1) {
    $qS_item_img1 = 'selected';
} else {
    $qS_item_img0 = 'selected';
}

if ($qS_file == 1) {
    $qS_file1 = 'selected';
} else {
    $qS_file0 = 'selected';
}

if ($qS_transport == 1) {
    $qS_transport1 = 'selected';
} else {
    $qS_transport0 = 'selected';
}

if ($qS_several_unit == 1) {
    $qS_several_unit1 = 'selected';
} else {
    $qS_several_unit0 = 'selected';
}

if ($qS_one_row == 1) {
    $qS_one_row1 = 'selected';
} else {
    $qS_one_row0 = 'selected';
}

if ($qS_price_tamam == 1) {
    $qS_price_tamam1 = 'selected';
} else {
    $qS_price_tamam0 = 'selected';
}

if ($qS_checkbox == 1) {
    $qS_checkbox1 = 'selected';
} else {
    $qS_checkbox0 = 'selected';
}

if ($qS_omda_parchon == 1) {
    $qS_omda_parchon1 = 'selected';
} else {
    $qS_omda_parchon0 = 'selected';
}

if ($qS_takhfif_frosh == 1) {
    $qS_takhfif_frosh1 = 'selected';
} else {
    $qS_takhfif_frosh0 = 'selected';
}

if ($qS_kameshan == 1) {
    $qS_kameshan1 = 'selected';
} else {
    $qS_kameshan0 = 'selected';
}

if ($qS_sahm_karmand == 1) {
    $qS_sahm_karmand1 = 'selected';
} else {
    $qS_sahm_karmand0 = 'selected';
}

if ($qS_bazar_jari == 1) {
    $qS_bazar_jari0 = 'selected';
} else {
    $qS_bazar_jari1 = 'selected';
}

if ($qS_fisadi_pardakht == 1) {
    $qS_fisadi_pardakht1 = 'selected';
} else {
    $qS_fisadi_pardakht0 = 'selected';
}

if ($qS_mafad_bill == 1) {
    $qS_mafad_bill1 = 'selected';
} else {
    $qS_mafad_bill0 = 'selected';
}

if ($qS_tarikh_shamsi == 1) {
    $qS_tarikh_shamsi1 = 'selected';
} else {
    $qS_tarikh_shamsi0 = 'selected';
}

if ($qS_tarikh_heswai == 1) {
    $qS_tarikh_heswai1 = 'selected';
} else {
    $qS_tarikh_heswai0 = 'selected';
}

if ($qS_tarikh_inqiza == 1) {
    $qS_tarikh_inqiza1 = 'selected';
} else {
    $qS_tarikh_inqiza0 = 'selected';
}

if ($qS_nuskha_pushtiban == 1) {
    $qS_nuskha_pushtiban1 = 'selected';
} else {
    $qS_nuskha_pushtiban0 = 'selected';
}

if ($qS_chap_bill == 1) {
    $qS_chap_bill1 = 'selected';
} else {
    $qS_chap_bill0 = 'selected';
}

if ($qS_chap_chik_gudam == 1) {
    $qS_chap_chik_gudam1 = 'selected';
} else {
    $qS_chap_chik_gudam0 = 'selected';
}

if ($qS_chap_chik_rasid == 1) {
    $qS_chap_chik_rasid1 = 'selected';
} else {
    $qS_chap_chik_rasid0 = 'selected';
}

if ($qS_mostarad_kharid == 1) {
    $qS_mostarad_kharid1 = 'selected';
} else {
    $qS_mostarad_kharid0 = 'selected';
}

if ($qS_mostarad_frosh == 1) {
    $qS_mostarad_frosh1 = 'selected';
} else {
    $qS_mostarad_frosh0 = 'selected';
}

if ($qS_pesh_kharid == 1) {
    $qS_pesh_kharid1 = 'selected';
} else {
    $qS_pesh_kharid0 = 'selected';
}

if ($qS_pesh_frosh == 1) {
    $qS_pesh_frosh1 = 'selected';
} else {
    $qS_pesh_frosh0 = 'selected';
}
if ($qS_guzarish_rasid == 1) {
    $qS_guzarish_rasid1 = 'selected';
} else {
    $qS_guzarish_rasid0 = 'selected';
}
if ($qS_proccess == 1) {
    $qS_proccess1 = 'selected';
} else {
    $qS_proccess0 = 'selected';
}
if ($qS_process_new == 1) {
    $qS_process_new1 = 'selected';
} else {
    $qS_process_new0 = 'selected';
}
if ($qS_metraj_items == 1) {
    $qS_metraj_items1 = 'selected';
} else {
    $qS_metraj_items0 = 'selected';
}

if ($qS_faraii_items == 1) {
    $qS_faraii_items1 = 'selected';
} else {
    $qS_faraii_items0 = 'selected';
}

?>

<div class="box">

    <div class="d-flex flex-wrap justify-content-between align-items-start mt-1">
        <h5 class="d-flex align-items-start gap-2">
            <div><i class="fa-solid fa-gear"></i></div>
            <div class="Pinar brand_color">تنظیمات کاربردی سیستم</div>
        </h5>
    </div>

    <div class="row">
        <form method="POST" class="bg-white p-2 rounded-3 shadow-sm col-lg-6 col-6">

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> روزنامچه یومیه </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_roznamch">
                        <option <?php echo $qS_roznamch1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_roznamch0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">عکس اجناس</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_item_img">
                        <option <?php echo $qS_item_img1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_item_img0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">فایل در خرید و فروش</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_file">
                        <option <?php echo $qS_file1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_file0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">چنده واحد</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_several_unit">
                        <option <?php echo $qS_several_unit1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_several_unit0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تک قلمی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_one_row">
                        <option <?php echo $qS_one_row1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_one_row0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">قیمت تمام شد</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_price_tamam">
                        <option <?php echo $qS_price_tamam1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_price_tamam0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">Checkbox در خرید و فروش</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_checkbox">
                        <option <?php echo $qS_checkbox1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_checkbox0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">عمده و پرچون</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_omda_parchon">
                        <option <?php echo $qS_omda_parchon1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_omda_parchon0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تخفیف در فروشات </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_takhfif_frosh">
                        <option <?php echo $qS_takhfif_frosh1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_takhfif_frosh0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">کمیشن</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_kameshan">
                        <option <?php echo $qS_kameshan1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_kameshan0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">ترانسپورت</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_transport">
                        <option <?php echo $qS_transport1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_transport0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> سهم کارمند در فروشات </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_sahm_karmand">
                        <option <?php echo $qS_sahm_karmand1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_sahm_karmand0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> بازار جاری </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_bazar_jari">
                        <option <?php echo $qS_bazar_jari0; ?> value="1"> باشد</option>
                        <option <?php echo $qS_bazar_jari1; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> محدودیت فیصدی پرداخت برای مشتریان </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_fisadi_pardakht">
                        <option <?php echo $qS_fisadi_pardakht1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_fisadi_pardakht0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> محاسبه مفاد بل وار </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_mafad_bill">
                        <option <?php echo $qS_mafad_bill1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_mafad_bill0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1 d-none">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ شمسی </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_tarikh_shamsi">
                        <option <?php echo $qS_tarikh_shamsi1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_tarikh_shamsi0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1 d-none">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> تاریخ عیسوی </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_tarikh_heswai">
                        <option <?php echo $qS_tarikh_heswai1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_tarikh_heswai0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تاریخ انقضاء اموال </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_tarikh_inqiza">
                        <option <?php echo $qS_tarikh_inqiza1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_tarikh_inqiza0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> دانلود نسخه پشتیبان </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_nuskha_pushtiban">
                        <option <?php echo $qS_nuskha_pushtiban1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_nuskha_pushtiban0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> چاپ بل فروشات </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_chap_bill">
                        <option <?php echo $qS_chap_bill1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_chap_bill0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> چاپ چک گدام </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_chap_chik_gudam">
                        <option <?php echo $qS_chap_chik_gudam1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_chap_chik_gudam0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> چاپ چک رسید پول </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_chap_chik_rasid">
                        <option <?php echo $qS_chap_chik_rasid1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_chap_chik_rasid0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مستردی در خریداری </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_mostarad_kharid">
                        <option <?php echo $qS_mostarad_kharid1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_mostarad_kharid0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> مستردی در فروشات </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_mostarad_frosh">
                        <option <?php echo $qS_mostarad_frosh1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_mostarad_frosh0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> پیش خرید </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_pesh_kharid">
                        <option <?php echo $qS_pesh_kharid1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_pesh_kharid0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> پیش فروش </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_pesh_frosh">
                        <option <?php echo $qS_pesh_frosh1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_pesh_frosh0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> گزارش رسیدات </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_guzarish_rasid">
                        <option <?php echo $qS_guzarish_rasid1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_guzarish_rasid0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> پروسس عادی </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_proccess">
                        <option <?php echo $qS_proccess1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_proccess0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">پروسس فرمولی</label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_process_new">
                        <option <?php echo $qS_process_new1; ?> value="1">باشد</option>
                        <option <?php echo $qS_process_new0; ?> value="0">نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> اموال متراژی </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_metraj_items">
                        <option <?php echo $qS_metraj_items1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_metraj_items0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> فروشات متفرقه </label>
                </div>
                <div class="col-md-8 col-12">
                    <select class="form-control" name="S_faraii_items">
                        <option <?php echo $qS_faraii_items1; ?> value="1"> باشد</option>
                        <option <?php echo $qS_faraii_items0; ?> value="0"> نباشد</option>
                    </select>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color"> دیموی سیستم </label>
                </div>
                <div class="col-md-8 col-12">
                    <input type="color" name="S_demo" class="form-control form-control-color w-100" value="<?php echo $S_demo; ?>">
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-4 col-12">
                    <label class="brand_color">تعداد سطر در جدول ها</label>
                </div>
                <div class="col-md-8 col-12">
                    <input type="number" min="10" max="9999" name="S_paging" class="form-control form-control-color w-100" value="<?php echo $S_paging; ?>">
                </div>
            </div>

            <div class="text-left"><input class="btn btn-success fit-content" type='submit' name='submit' value='بروزرسانی'></div>
        </form>
    </div>

</div>

<?php include('../home/footer.php'); ?>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $S_roznamch = $_POST['S_roznamch'];
    $S_item_img = $_POST['S_item_img'];
    $S_file = $_POST['S_file'];
    $S_several_unit = $_POST['S_several_unit'];
    $S_one_row = $_POST['S_one_row'];
    $S_paging = $_POST['S_paging'];
    $S_transport = $_POST['S_transport'];
    $S_price_tamam = $_POST['S_price_tamam'];
    $S_checkbox = $_POST['S_checkbox'];
    $S_omda_parchon = $_POST['S_omda_parchon'];
    $S_takhfif_frosh = $_POST['S_takhfif_frosh'];
    $S_kameshan = $_POST['S_kameshan'];
    $S_sahm_karmand = $_POST['S_sahm_karmand'];
    $S_bazar_jari = $_POST['S_bazar_jari'];
    $S_fisadi_pardakht = $_POST['S_fisadi_pardakht'];
    $S_mafad_bill = $_POST['S_mafad_bill'];
    $S_tarikh_shamsi = $_POST['S_tarikh_shamsi'];
    $S_tarikh_heswai = $_POST['S_tarikh_heswai'];
    $S_tarikh_inqiza = $_POST['S_tarikh_inqiza'];
    $S_nuskha_pushtiban = $_POST['S_nuskha_pushtiban'];
    $S_chap_bill = $_POST['S_chap_bill'];
    $S_chap_chik_gudam = $_POST['S_chap_chik_gudam'];
    $S_chap_chik_rasid = $_POST['S_chap_chik_rasid'];
    $S_mostarad_kharid = $_POST['S_mostarad_kharid'];
    $S_mostarad_frosh = $_POST['S_mostarad_frosh'];
    $S_pesh_kharid = $_POST['S_pesh_kharid'];
    $S_pesh_frosh = $_POST['S_pesh_frosh'];
    $S_guzarish_rasid = $_POST['S_guzarish_rasid'];
    $S_proccess = $_POST['S_proccess'];
    $S_process_new = $_POST['S_process_new'];
    $S_metraj_items = $_POST['S_metraj_items'];
    $S_faraii_items = $_POST['S_faraii_items'];
    $S_demo = $_POST['S_demo'];

    if ($sid != 1) {

        $query = "insert into system_setting values(NULL, '$S_roznamch', '$S_item_img', '$S_file', '$S_several_unit','$S_paging', '$S_one_row', '$S_transport', '$S_price_tamam','$S_checkbox','$S_omda_parchon','$S_takhfif_frosh','$S_kameshan','$S_sahm_karmand','$S_bazar_jari','$S_fisadi_pardakht','$S_mafad_bill','$S_tarikh_shamsi','$S_tarikh_heswai','$S_tarikh_inqiza','$S_nuskha_pushtiban','$S_chap_bill','$S_chap_chik_gudam','$S_chap_chik_rasid','$S_mostarad_kharid','$S_mostarad_frosh','$S_pesh_kharid','$S_pesh_frosh','$S_guzarish_rasid','$S_proccess','$S_process_new','$S_metraj_items','$S_faraii_items')";
        $result = mysqli_query($con, $query);
    } else {

        $query = " update system_setting set 
                S_roznamch = '$S_roznamch',
                S_item_img = '$S_item_img',
                S_file = '$S_file',
                S_several_unit = '$S_several_unit',
                S_paging = '$S_paging',
                S_one_row = '$S_one_row',
                S_transport = '$S_transport',
                S_price_tamam = '$S_price_tamam',
                S_checkbox = '$S_checkbox',
                S_omda_parchon = '$S_omda_parchon',
                S_takhfif_frosh = '$S_takhfif_frosh',
                S_kameshan = '$S_kameshan',
                S_sahm_karmand = '$S_sahm_karmand',
                S_bazar_jari = '$S_bazar_jari',
                S_fisadi_pardakht = '$S_fisadi_pardakht',
                S_mafad_bill = '$S_mafad_bill',
                S_tarikh_shamsi = '$S_tarikh_shamsi',
                S_tarikh_heswai = '$S_tarikh_heswai',
                S_tarikh_inqiza = '$S_tarikh_inqiza',
                S_nuskha_pushtiban = '$S_nuskha_pushtiban',
                S_chap_bill = '$S_chap_bill',
                S_chap_chik_gudam = '$S_chap_chik_gudam',
                S_chap_chik_rasid = '$S_chap_chik_rasid',
                S_mostarad_kharid ='$S_mostarad_kharid',
                S_mostarad_frosh = '$S_mostarad_frosh',
                S_pesh_kharid = '$S_pesh_kharid',
                S_pesh_frosh = '$S_pesh_frosh', 
                S_guzarish_rasid = '$S_guzarish_rasid', 
                S_proccess = '$S_proccess',
                S_process_new = '$S_process_new',
                S_metraj_items = '$S_metraj_items', 
                S_faraii_items = '$S_faraii_items',
                S_demo = '$S_demo'

                where id = 1  ";
        $result = mysqli_query($con, $query);
    }

    echo "
        <script>
            function redirect(){
                window.location='list.php';
            }
            setTimeout('redirect()',0);
        </script>
    ";
}
?>