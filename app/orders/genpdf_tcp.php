<?php
require_once('../../connection.php');

require('../../assets/TCPDF-master/tcpdf.php');

$query2 = "SELECT * from system_setting order by id DESC limit 1";
$result2 = mysqli_query($con, $query2);
$row = mysqli_fetch_assoc($result2);

$s_takhfif_frosh = $row['S_takhfif_frosh'];
$s_omda_parchon = $row['S_omda_parchon'];
$s_checkbox = $row['S_checkbox'];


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
        $this->Image('../../assets/image/bill.jpg', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);

        // $this->Image('../../assets/image/c_logo.jpg', 2, 2, 30, 30, '', '', '', false, 10, '', false, false, 0);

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
$pdf->setFont('xtitre', 'b', 17);
$pdf->SetTextColor(1, 1, 1);
$pdf->Ln(10);


///content
//data select
$id = $_GET['id'];
$con->query('update orders set print=1 where id = ' . $id);
$query = mysqli_query($con, "select *,
taim_daqiq as time_daqiq
from order_vu where id = '$id'");
$data = mysqli_fetch_array($query);
$cust_id = $data['customers_id'];
$time_daqiq = $data['time_daqiq'];
$extra_price = $data['extra_price'];

$query = mysqli_query($con, "select *,(select currency from currency where id = c.type) as currency from customers as c where id = '$cust_id'");
$datac = mysqli_fetch_array($query);


$pdf->setFont('xtitre', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(22, 3, '', '', '', false, 0, '1', '', false, 0, false, true, 0, 'T', true);

$pdf->MultiCell(22, 3, '', '', '', false, 0, '', '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(22, 3, '', '', '', false, 2, '', '', false, 0, false, true, 0, 'T', true);
/////
$pdf->Ln(4);
$pdf->SetTextColor(255, 255, 255);
//$pdf->MultiCell(35, 5, $data['time_daqiq'], 0, 'R', false, 2, 100, 36.5, true, 0, false, true, 0, 'T', true);

$pdf->SetTextColor(255, 255, 255);
$pdf->SetfillColor(223, 223, 223);
// $pdf->MultiCell(5, 5, 'test', 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);

$pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 105.5, 39, true, 0, false, true, 0, 'T', true);



//$pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(120, 1, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
////------



$query = "select *,
(select c_discount from order_details where id = order_details_list_vu.id)as c_discount,
(select checkbox from order_details where id = order_details_list_vu.id)as checkbox,
(select date from items where items.id =item_id)as expire_date,
(select type_frosh from order_details where id = order_details_list_vu.id)as type_frosh
from order_details_list_vu where o_id='$id'";
$result = mysqli_query($con, $query);
$numloop = 1;

$pdf->SetTextColor(255, 255, 255);
$pdf->SetfillColor(38, 108, 172);

$id_width = 12;
if ($s_checkbox == 1) {
    $id_width = 7;
}
$pdf->MultiCell($id_width, 5, 'شماره', 1, 1, true, 0, '1', '', true, 0, false, true, 0, '', true);
if ($s_checkbox == 1) {
    $pdf->MultiCell(5, 5, '', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
}
$item_width = 50;
if ($s_tarikh_inqiza == 1) {
    $item_width = 42;
}
$pdf->MultiCell($item_width, 5, 'نام جنس', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
if ($s_tarikh_inqiza == 1) {
    $pdf->MultiCell(21, 5, 'تاریخ انقضا', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
}
$pdf->MultiCell(15, 5, 'تعداد', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 5, 'واحد', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 5, 'فیات', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$jamrate = 38;
if ($s_takhfif_frosh == 1) {
    $pdf->MultiCell(10, 5, 'تخفیف', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
    $jamrate = 25;
}
$pdf->MultiCell($jamrate, 5, 'جمع کل', 1, 'C', true, 1, '', '', true, 0, false, true, 0, '', true);


$total_allnawidkhan = 0;
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $name = $row['name'];

    $price = $row['price'];
    $amount = $row['amount'];
    $c_discount = $row['c_discount'];
    $type_frosh = $row['type_frosh'];
    $total_price = $amount * $price;
    $count++;

    $pdf->setFont('xtitre', '', 8);
    $pdf->SetTextColor(0, 0, 0);

    if ($count % 2 == 1) {
        $pdf->SetfillColor(226, 222, 254);
    } else {
        $pdf->SetfillColor(255, 255, 255);
    }

    $row['checkbox'] == 1 ? $checkbox = '+' : $checkbox = '';

    $id_width = 12;
    if ($s_checkbox == 1) {
        $id_width = 7;
    }
    $pdf->MultiCell($id_width, 5, $numloop, 1, 'C', true, 0, '1', '', true, 0, false, true, 0, 'T', false);
    if ($s_checkbox == 1) {
        $pdf->MultiCell(5, 5, $checkbox, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);
    }
    $item_width = 50;
    if ($s_tarikh_inqiza == 1) {
        $item_width = 42;
    }
    $pdf->MultiCell($item_width, 5, $name, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);

    $pdf->MultiCell(15, 5, $amount, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(15, 5, $type_frosh, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(15, 5, $price, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);
    if ($s_takhfif_frosh == 1) {
        $pdf->MultiCell(10, 5, $c_discount, 1, 'C', true, 0, '', '', true, 0, false, true, 0, 'T', false);
    }

    $pdf->MultiCell($jamrate, 5, number_format($total_price, 2), 1, 'C', true, 1, '', '', true, 0, false, true, 0, 'T', false);

    $numloop++;



    if ($count == 28) {

        $pdf->AddPage();
        $pdf->Ln(26);
        $pdf->setFont('xtitre', '', 8);

        $pdf->MultiCell(140, 15, 'صفحه دوم بل', 0, 'R', false, 2, 5, 25, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(140, 15, '', 0, 'R', false, 2, 30, 38, true, 0, false, true, 0, 'T', true);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 107, 39.5, true, 0, false, true, 0, 'T', true);
        //    $pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        //      $pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        ////------

    }
    if ($count == 57) {

        $pdf->AddPage();
        $pdf->Ln(26);
        $pdf->setFont('xtitre', '', 8);

        $pdf->MultiCell(140, 15, 'صفحه سوم بل', 0, 'R', false, 2, 5, 25, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(140, 15, '', 0, 'R', false, 2, 30, 38, true, 0, false, true, 0, 'T', true);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 107, 39.5, true, 0, false, true, 0, 'T', true);
        //   $pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        // $pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        ////------
    }




    if ($count == 86) {

        $pdf->AddPage();
        $pdf->Ln(26);
        $pdf->setFont('xtitre', '', 8);

        $pdf->MultiCell(140, 15, 'صفحه چهارم بل', 0, 'R', false, 2, 5, 25, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(140, 15, '', 0, 'R', false, 2, 30, 38, true, 0, false, true, 0, 'T', true);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 107, 39.5, true, 0, false, true, 0, 'T', true);
        //  $pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        //$pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        ////------



    }
    if ($count == 114) {

        $pdf->AddPage();
        $pdf->Ln(26);
        $pdf->setFont('xtitre', '', 8);

        $pdf->MultiCell(140, 15, 'صفحه پنجم بل', 0, 'R', false, 2, 5, 25, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(140, 15, '', 0, 'R', false, 2, 30, 38, true, 0, false, true, 0, 'T', true);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 107, 39.5, true, 0, false, true, 0, 'T', true);
        //  $pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        // $pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        ////------

    }
    if ($count == 132) {

        $pdf->AddPage();
        $pdf->Ln(26);
        $pdf->setFont('xtitre', '', 8);

        $pdf->MultiCell(140, 15, 'صفحه ششم بل', 0, 'R', false, 2, 5, 25, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(140, 15, '', 0, 'R', false, 2, 30, 38, true, 0, false, true, 0, 'T', true);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->MultiCell(35, 5, $data['cust_name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(40, 5, $data['description'], 0, 'R', false, 2, 62, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
        $pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 107, 39.5, true, 0, false, true, 0, 'T', true);
        //  $pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        //  $pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
        ////------

    }
}

$pdf->Ln(1);





//$pdf->MultiCell(23, 5, '', 0, 1, false, 0, '16.5', 176, false, 0, false, true, 0, '', false);




$pdf->SetfillColor(226, 222, 254);
$pdf->SetTextColor(0, 0, 0);
$pdf->setFont('xtitre', '', 8);

$pdf->MultiCell(23, 5, 'مجموع بل', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, number_format($data['total'], 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, 'مصرف بل', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, number_format($data['expan'], 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, 'مبلغ اضافه', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, number_format($data['extra_price'], 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);

$data['total'] += $data['extra_price'];

if ($s_takhfif_frosh == 1) {


    $pdf->MultiCell(23, 5, 'مجموع تخفیف', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(23, 5, number_format($data['total_c_discount'], 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);
}



//$pdf->MultiCell(23, 5, 'بل بعدازتخفیف', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
//$pdf->MultiCell(23, 5, number_format($data['total'] - $data['total_c_discount'] , 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);

$query = mysqli_query($con, "select initial_belance from customers where id = '$cust_id'");
$datai = mysqli_fetch_array($query);

$query = mysqli_query($con, "select sum(total+extra_price) as total_l, sum(total_c_discount) as takhfif_l from order_vu where customers_id = '$cust_id' and (status = 0 or status = 1) and id < '$id'");
$data2 = mysqli_fetch_array($query);


$query12 = mysqli_query($con, "select sum(total+extra_price) as total_mustaradi, sum(total_c_discount) as takhfif_mustaradi from order_vu where customers_id = '$cust_id' and status = 2 and id < '$id'");
$data12 = mysqli_fetch_array($query12);

$query13 = mysqli_query($con, "select sum(total+extra_price) as total_khaid , sum(total_c_discount) as takhfif_kharid from order_vu where customers_id = '$cust_id' and status = 3 and id < '$id'");
$data13 = mysqli_fetch_array($query13);

$date = $data['date'];
$shamsi_date = $data['date_shamsi'];
$query = mysqli_query($con, "select sum(amount) as receipt from receipts where customer = '$cust_id' and (shamsi_date < '$shamsi_date' or (shamsi_date = '$shamsi_date' and time_daqiq < '$time_daqiq')) and type = 0");
$data3 = mysqli_fetch_array($query);

$query = mysqli_query($con, "select sum(amount) as receipt from receipts where customer = '$cust_id' and (shamsi_date < '$shamsi_date' or (shamsi_date = '$shamsi_date' and time_daqiq < '$time_daqiq')) and type = 2");
$data_cust_greft = mysqli_fetch_array($query);






$baqeiat_l = 0;


if (!isset($_GET['states'])) {

    $baqeiat_l = ($datai['initial_belance'] + $data2['total_l'] + $data_cust_greft['receipt'] + $data12['takhfif_mustaradi']) - ($data2['takhfif_l'] + $data3['receipt'] + $data12['total_mustaradi'] + $data13['total_khaid'] - $data13['takhfif_kharid']);


    $pdf->MultiCell(23, 5, 'باقیات گذشته', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(23, 5, number_format($baqeiat_l, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);
}



$total_belance = $baqeiat_l + $data['total'] - $data['total_c_discount'] + $data['expan'];

if (!isset($_GET['states'])) {



    $pdf->MultiCell(23, 5, 'مجموع حسابات', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(23, 5, number_format($total_belance, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);
}



$pdf->MultiCell(23, 5, 'مقدار رسید', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, number_format($data['receipt'], 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);


$total_final = $data['total'] + $baqeiat_l + $data['expan'] - ($data['total_c_discount'] + $data['receipt']);



$pdf->MultiCell(23, 5, 'مجموع باقیمانده', 1, 'C', true, 0, 97, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(23, 5, number_format($total_final, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);








// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output($id . $data['date'] . '.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+