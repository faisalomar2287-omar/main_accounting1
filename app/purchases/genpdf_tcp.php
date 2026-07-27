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
        $this->Image('../../assets/image/bill.jpg', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);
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
$pid = $_GET['id'];
$query = mysqli_query($con, "select * from purchase_list_vu where id = '$pid'");
$data = mysqli_fetch_array($query);
$comp_id = $data['companey_id'];

$query = mysqli_query($con, "select *,
(select currency from currency where id = c.currency) as currency
from companies as c where id = '$comp_id'");
$datac = mysqli_fetch_array($query);


$pdf->setFont('xtitre', '', 8);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(22, 3, '', '', '', false, 0, '1', '', false, 0, false, true, 0, 'T', true);

$pdf->MultiCell(22, 3, '', '', '', false, 0, '', '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(22, 3, '', '', '', false, 2, '', '', false, 0, false, true, 0, 'T', true);
/////
$pdf->Ln(4);


$pdf->SetTextColor(255, 255, 255);
// $pdf ->SetfillColor(0,255,0);

$pdf->MultiCell(30, 5, $data['id'], 0, 'R', false, 2, 17, 33, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['name'], 0, 'R', false, 2, 15, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['bill_id'], 0, 'R', false, 2, 60, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['date_shamsi'], 0, 'R', false, 2, 106, 39, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $datac['currency'], 0, 'R', false, 2, 130, 39, true, 0, false, true, 0, 'T', true);



$pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
////------



$query = "select *,(select discount from purchase_details where id = purchase_details_list_vu.id)as c_discount from purchase_details_list_vu where pid='$pid'";
$result = mysqli_query($con, $query);
$numloop = 1;

$pdf->SetTextColor(0, 0, 0);
$pdf->SetfillColor(223, 223, 223);

$pdf->MultiCell(10, 5, 'شماره', 1, 1, true, 0, '6.5', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(55, 5, 'نام جنس', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 5, 'تعداد', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 5, 'فیات', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 5, 'تخفیف', 1, 'C', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(25, 5, 'جمع کل', 1, 'C', true, 1, '', '', true, 0, false, true, 0, '', true);


$total_allnawidkhan = 0;
$count = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $name = $row['name'];
    $price = $row['price'];
    $amount = $row['amount'];
    $discount = $row['discount'];
    $total_price = $amount * $price;

    $total_allnawidkhan += $total_price;

    $pdf->setFont('xtitre', '', 6);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetfillColor(223, 223, 223);

    $pdf->MultiCell(10, 4, $numloop, 1, 'C', false, 0, '6.5', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(55, 4, $name, 1, 'C', false, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(15, 4, $amount, 1, 'C', false, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(15, 4, $price, 1, 'C', false, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(15, 4, $discount, 1, 'C', false, 0, '', '', true, 0, false, true, 0, 'T', false);
    $pdf->MultiCell(25, 4, number_format($total_price, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);

    $numloop++;
    $count++;
    if ($count == 30) {

        $pdf->AddPage();
        $pdf->Ln(26);
    }
    if ($count == 60) {

        $pdf->AddPage();
        $pdf->Ln(26);
    }
    if ($count == 90) {

        $pdf->AddPage();
        $pdf->Ln(26);
    }
    if ($count == 120) {

        $pdf->AddPage();
        $pdf->Ln(26);
    }
    if ($count == 150) {

        $pdf->AddPage();
        $pdf->Ln(26);
    }
}


$pdf->MultiCell(15, 5, 'مجموع بل', 1, 'C', false, 0, 101.5, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(25, 5, number_format($total_allnawidkhan, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);

$row = $con->query("select
ifnull((select initial_belance from companies where id='$comp_id'), 0) as initial_belance,

ifnull((select sum(total) from purchase_list_vu where companey_id='$comp_id'
and (status=0 or status=1) and date_shamsi<'" . $data['date_shamsi'] . "'),0) as total,

ifnull((select sum(amount) from purchase_reciepts where type='amad'
and companey_id='$comp_id' and date_shamsi<'" . $data['date_shamsi'] . "'),0) as amad,

ifnull((select sum(amount) from company_expans where company='$comp_id'
and date<'" . $data['date_shamsi'] . "'),0) as c_masraf,

ifnull((select sum(amount) from purchase_reciepts where type='raft'
and companey_id='$comp_id' and date_shamsi<'" . $data['date_shamsi'] . "'),0) as raft,

ifnull((select sum(total) from purchase_list_vu where companey_id ='$comp_id'
and status=2 and date_shamsi<'" . $data['date_shamsi'] . "'),0) as total_mostarad

")->fetch_assoc();
$last_balance = ($row['initial_belance'] + $row['total'] + $row['amad'] + $row['c_masraf']) - ($row['raft'] + $row['total_mostarad']);

$pdf->MultiCell(15, 5, 'بیلانس گذشته', 1, 'C', false, 0, 101.5, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(25, 5, number_format($last_balance, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);

$pdf->MultiCell(15, 5, 'جمله شد', 1, 'C', false, 0, 101.5, '', true, 0, false, true, 0, 'T', false);
$pdf->MultiCell(25, 5, number_format($last_balance + $total_allnawidkhan, 2), 1, 'C', false, 1, '', '', true, 0, false, true, 0, 'T', false);


// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output($pid . $data['date_shamsi'] . '.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+