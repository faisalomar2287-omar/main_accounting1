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
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);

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

///lines and spaces

$pdf->setRTL(true);

$pdf->setFont('xtitre', 'B', 15);
$pdf->SetTextColor(226, 43, 39);
$pdf->MultiCell(66, 4, 'لیست اجناس نزدیک به انقضاء', 0, 0, false, 1, 75, 5, true, 0, true, true, 0, 'T', true);

$pdf->MultiCell(22, 3, '', '', '', false, 0, '', '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(22, 3, '', '', '', false, 2, '', '', false, 0, false, true, 0, 'T', true);
/////
$pdf->Ln(4);







///lines and spaces
$pdf->MultiCell(320, 3, '', 'B', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
////------







$pdf->setFont('xtitre', 'B', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetfillColor(223, 223, 223);

$pdf->MultiCell(15, 7, 'بارکود', 1, 1, true, 0, '6.5', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(45, 7, 'نام جنس', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(20, 7, 'کمپنی', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(20, 7, 'نوع جنس', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(15, 7, 'تعداد', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(20, 7, 'قیمت خرید', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);

$pdf->MultiCell(20, 7, 'قیمت فروش', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(20, 7, 'تاریخ انقضاء', 1, 'R', true, 0, '', '', true, 0, false, true, 0, '', true);
$pdf->MultiCell(20, 7, 'گدام', 1, 'R', true, 1, '', '', true, 0, false, true, 0, '', true);

$query = "select expire  from expire_date where id = 1 ";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$expire = $row['expire'];

$stock_id = $_GET['id'];

if ($stock_id == 0) {
    $query = "select * from items_vu where amount > 0 and  date <= DATE_ADD(CURRENT_DATE(),INTERVAL " . $expire . " MONTH) ";
} else {
    $query = "select * from items_vu where stock = '$stock_id' and amount != 0 and date <= DATE_ADD(CURRENT_DATE(),INTERVAL " . $expire . " MONTH) ";
}

$result = mysqli_query($con, $query);


$count = 1;

while ($row = mysqli_fetch_assoc($result)) {


    $id = $row['id'];
    $name = $row['name'];
    $company = $row['company'];
    $type = $row['type'];
    $amount = $row['amount'];
    $buy_price = $row['buy_price'];
    $price = $row['price'];
    $date = $row['date'];
    $stock_name = $row['stock_name'];



    $pdf->setFont('xtitre', '', 8);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetfillColor(223, 223, 223);

    $pdf->MultiCell(15, 5, $id, 1, 'R', false, 0, '6.5', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(45, 5, $name, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $company, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $type, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(15, 5, $amount, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $buy_price, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $price, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $date, 1, 'R', false, 0, '', '', true, 0, false, true, 0, 'T', true);
    $pdf->MultiCell(20, 5, $stock_name, 1, 'R', false, 1, '', '', true, 0, false, true, 0, 'T', true);


    $count++;

    if ($count == 50) {

        $pdf->AddPage();
    }
    if ($count == 100) {

        $pdf->AddPage();
    }
    if ($count == 150) {

        $pdf->AddPage();
    }
    if ($count == 200) {

        $pdf->AddPage();
    }
    if ($count == 250) {

        $pdf->AddPage();
    }
    if ($count == 300) {

        $pdf->AddPage();
    }
    if ($count == 350) {

        $pdf->AddPage();
    }
    if ($count == 400) {

        $pdf->AddPage();
    }
    if ($count == 450) {

        $pdf->AddPage();
    }
    if ($count == 500) {

        $pdf->AddPage();
    }
    if ($count == 550) {

        $pdf->AddPage();
    }
    if ($count == 600) {

        $pdf->AddPage();
    }
    if ($count == 650) {

        $pdf->AddPage();
    }
    if ($count == 700) {

        $pdf->AddPage();
    }
    if ($count == 750) {

        $pdf->AddPage();
    }
    if ($count == 800) {

        $pdf->AddPage();
    }
    if ($count == 850) {

        $pdf->AddPage();
    }
    if ($count == 900) {

        $pdf->AddPage();
    }
}






// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+