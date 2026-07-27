<?php
require_once('../../connection.php');

require('../../assets/TCPDF-master/tcpdf.php');



// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF
{
    //Page header
    public function Header()
    {
        // get the current page break margin
        $bMargin = $this->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // set bacground image
        $this->Image('../../assets/image/report.png', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);
        // restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $this->setPageMark();
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this->Cell(0, 10, 'Page' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}


// create new PDF document
$pdf = new MYPDF('P', 'mm', 'A5', true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);


// set header and footer fonts
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(0);
$pdf->SetFooterMargin(0);

// remove default footer
$pdf->setPrintFooter(false);

// set auto page breaks
$pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);



// ---------------------------------------------------------

// set font
$pdf->SetFont('times', '', 48);

// add a page
$pdf->AddPage();

// Print a text




$pdf->setRTL(true);
$pdf->setFont('xtitre', 'B', 11);


$pdf->SetTextColor(255, 255, 255);

$pdf->MultiCell(44, 4, 'نوع گزارش: لیست بازارجاری', 0, 1, false, 1, 5, 9, true, 0, true, true, 0, 'T', true);

$date = $_GET['date_send'];
$pdf->MultiCell(15, 4, 'تاریخ:', 0, 0, false, 1, 11, 15, true, 0, true, true, 0, 'T', true);
$pdf->MultiCell(25, 4, $date, 0, 0, false, 1, 24, 15, true, 0, true, true, 0, 'T', true);


$pdf->setFont('xtitre', 'B', 8);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetfillColor(38, 108, 172);


$pdf->MultiCell(5, 5, '#', 1, 1, true, 0, 3, 25, true, 0, false, true, 0, '', true);
$pdf->MultiCell(23, 5, 'اسم مشتری', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(18, 5, 'موقیعت', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(6, 5, 'امتیاز', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(10, 5, 'رسید قبلی', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(14, 5, 'تاریخ رسید', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(10, 5, 'بل قبلی', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(14, 5, 'تاریخ بل', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(12, 5, 'مربوط دخل', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(18, 5, 'مجموعه‌قرض', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(13, 5, 'پرداخت‌فعلی', 1, 'R', true, 1, '', '', true, 0, false, true, 0, '', true);


if ($_GET['visitor'] != "all" && $_GET['txtsearch'] != "all") {
    $visitor = $_GET['visitor'];
    $txtsearch = $_GET['txtsearch'];
    $searchquery1 = mysqli_query($con, "select *,
        (select ifnull(total,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as total_last_order,
    (select ifnull(date_shamsi,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as date_last_order,
    (select shamsi_date from receipts where customer = c.id order by id DESC limit 1) as shamsi_date,
    (select amount from receipts where customer = c.id order by id DESC limit 1) as amount,
    (select point from customers where customers.id=c.id) as point
    from customer_bal_vu as c where 
    (visitor ='$visitor' and (name like '%$txtsearch%' or location like '%$txtsearch%')) and 
    (((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) >= 1  OR  ((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) <= -1)
    order by location,name ASC") or die(mysqli_error($con));
} else  if ($_GET['visitor'] == "all" && $_GET['txtsearch'] != "all") {
    $visitor = $_GET['visitor'];
    $txtsearch = $_GET['txtsearch'];
    $searchquery1 = mysqli_query($con, "select *,
        (select ifnull(total,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as total_last_order,
    (select ifnull(date_shamsi,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as date_last_order,
    (select shamsi_date from receipts where customer = c.id order by id DESC limit 1) as shamsi_date,
    (select amount from receipts where customer = c.id order by id DESC limit 1) as amount,
    (select point from customers where customers.id=c.id) as point
    from customer_bal_vu as c where 
    (name like '%$txtsearch%' or location like '%$txtsearch%') and 
    (((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) >= 1  OR  ((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) <= -1)
    order by location,name ASC") or die(mysqli_error($con));
} else if ($_GET['visitor'] != "all" && $_GET['txtsearch'] == "all") {
    $visitor = $_GET['visitor'];
    $txtsearch = $_GET['txtsearch'];
    $searchquery1 = mysqli_query($con, "select *,
        (select ifnull(total,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as total_last_order,
    (select ifnull(date_shamsi,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as date_last_order,
    (select shamsi_date from receipts where customer = c.id order by id DESC limit 1) as shamsi_date,
    (select amount from receipts where customer = c.id order by id DESC limit 1) as amount,
    (select point from customers where customers.id=c.id) as point
    from customer_bal_vu as c where 
    (visitor ='$visitor') and 
    (((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) >= 1  OR  ((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) <= -1)
    order by location,name ASC") or die(mysqli_error($con));
} else {

    $searchquery1 = mysqli_query($con, "select *,
    (select ifnull(total,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as total_last_order,
    (select ifnull(date_shamsi,0) from order_vu where order_vu.customers_id=c.id order by order_vu.id desc limit 1) as date_last_order,
    (select shamsi_date from receipts where customer = c.id order by id DESC limit 1) as shamsi_date,
    (select amount from receipts where customer = c.id order by id DESC limit 1) as amount,
    (select point from customers where customers.id=c.id) as point
    from customer_bal_vu as c where 
    (((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) >= 1  OR  ((initial_belance+total+amad) - (total_mostaradi + total_kharid + raft)) <= -1) order by location,name ASC") or die(mysqli_error($con));
}

$count = 1;
$text1 = 0;
$tot_af = 0;
$tot_kal = 0;
$tot_doll = 0;

$tot_af1 = 0;
$tot_kal1 = 0;
$tot_doll1 = 0;


while ($row = mysqli_fetch_assoc($searchquery1)) {
    $id = $row['id'];
    $name = $row['name'];
    $phone = $row['phone'];
    $visitor_name = $row['visitor_name'];
    $location = $row['location'];
    $initial_belance = $row['initial_belance'];
    $total = $row['total'];
    $raft = $row['raft'];
    $currency = $row['cur_name'];
    $shamsi_date = $row['shamsi_date'];
    $amount = $row['amount'];
    $total_mostaradi = $row['total_mostaradi'];
    $description = $row['description'];
    $amad = $row['amad'];
    $point = $row['point'];
    $cur_name = $row['cur_name'];
    $total_kharid = $row['total_kharid'];

    $remain = ($initial_belance + $total + $amad) - ($raft + $total_mostaradi + $total_kharid);


    if ($remain >= 1) {
        $text1 = 'قرضدار';

        if ($_GET['status'] == 'talab') {
            continue;
        }

        if ($cur_name == 'افغانی') {
            $tot_af += $remain;
        }
        if ($cur_name == 'کلدار') {
            $tot_kal += $remain;
        }
        if ($cur_name == 'دالر') {
            $tot_doll += $remain;
        }
    } elseif ($remain <= -1) {
        $text1 = 'طلبدار';

        if ($_GET['status'] == 'qarz') {
            continue;
        }

        if ($cur_name == 'افغانی') {
            $tot_af1 += $remain;
        }
        if ($cur_name == 'کلدار') {
            $tot_kal1 += $remain;
        }
        if ($cur_name == 'دالر') {
            $tot_doll1 += $remain;
        }
    } else {
        if ($_GET['status'] != 'normal') {
            continue;
        }
        $text1 = 'عادی';
    }


    $pdf->setFont('xtitre', '', 8);
    $pdf->SetTextColor(0, 0, 0);


    if ($count % 2 == 1) {
        $pdf->SetfillColor(226, 222, 254);
    } else {
        $pdf->SetfillColor(255, 255, 255);
    }



    $pdf->MultiCell(5, 5, $count, 0, 'R', true, 0, 3, '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(23, 5, $name . ' ' . $currency, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(18, 5, $location, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(6, 5,  $point, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(10, 5, $amount, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(14, 5, $shamsi_date, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(10, 5,number_format($row['total_last_order'],2), 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(14, 5, $row['date_last_order'], 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(12, 5, $visitor_name, 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(18, 5, number_format($remain, 1), 0, 'R', true, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(13, 5, "", 0, 'R', true, 1, '', '', true, 0, false, true, 0, 'T', true);


    $count++;
    if ($count == 30) {

        $pdf->AddPage();
    }
    if ($count == 60) {

        $pdf->AddPage();
    }
    if ($count == 90) {

        $pdf->AddPage();
    }
    if ($count == 120) {

        $pdf->AddPage();
    }
    if ($count == 150) {

        $pdf->AddPage();
    }
    if ($count == 180) {

        $pdf->AddPage();
    }
    if ($count == 210) {

        $pdf->AddPage();
    }
    if ($count == 240) {

        $pdf->AddPage();
    }
    if ($count == 270) {

        $pdf->AddPage();
    }
    if ($count == 300) {

        $pdf->AddPage();
    }
    if ($count == 330) {

        $pdf->AddPage();
    }
    if ($count == 360) {

        $pdf->AddPage();
    }
    if ($count == 390) {

        $pdf->AddPage();
    }
    if ($count == 420) {

        $pdf->AddPage();
    }
    if ($count == 450) {

        $pdf->AddPage();
    }
    if ($count == 480) {

        $pdf->AddPage();
    }
    if ($count == 510) {

        $pdf->AddPage();
    }
    if ($count == 540) {

        $pdf->AddPage();
    }
    if ($count == 570) {

        $pdf->AddPage();
    }
    if ($count == 600) {

        $pdf->AddPage();
    }
    if ($count == 630) {

        $pdf->AddPage();
    }
    if ($count == 660) {

        $pdf->AddPage();
    }
    if ($count == 690) {

        $pdf->AddPage();
    }
    if ($count == 720) {

        $pdf->AddPage();
    }
    if ($count == 750) {

        $pdf->AddPage();
    }
    if ($count == 780) {

        $pdf->AddPage();
    }
    if ($count == 810) {

        $pdf->AddPage();
    }
    if ($count == 840) {

        $pdf->AddPage();
    }
    if ($count == 870) {

        $pdf->AddPage();
    }
    if ($count == 900) {

        $pdf->AddPage();
    }
    if ($count == 930) {

        $pdf->AddPage();
    }
    if ($count == 960) {

        $pdf->AddPage();
    }
}


$pdf->SetfillColor(226, 222, 254);



$pdf->MultiCell(10, 5, 'ارز', 1, 1, true, 0, 84, '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(25, 5, 'مجموع قروض', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(25, 5, 'مجموع طلبات', 1, 'R', true, 1, '', '', true, 0, false, true, 0, '', true);


$pdf->MultiCell(10, 5, 'افغانی', 1, 'R', true, 0, 84, '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_af, 2), 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_af1, 2), 1, 'R', false, 1, '', '', true, 0, false, true, 0, 'T', true);

$pdf->MultiCell(10, 5, 'کلدار', 1, 'R', true, 0, 84, '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_kal, 2), 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_kal1, 2), 1, 'R', false, 1, '', '', true, 0, false, true, 0, 'T', true);

$pdf->MultiCell(10, 5, 'دالر', 1, 'R', true, 0, 84, '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_doll, 2), 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(25, 5, number_format($tot_doll1, 2), 1, 'R', false, 1, '', '', true, 0, false, true, 0, 'T', true);






// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('مشتریان', 'I');

//============================================================+
// END OF FILE
//============================================================+