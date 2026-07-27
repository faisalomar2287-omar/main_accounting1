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
        $this->Image('../../assets/image/receipt.jpg', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);

        //  $this->Image('../../image/c_logo.jpg', 2, 10, 40, 40, '', '', '', false, 10, '', false, false, 0);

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
$pdf->setFont('xtitre', 'b', 15);
$pdf->SetTextColor(1, 1, 1);
$pdf->Ln(10);


///content
//data select
$id = $_GET['id'];

$query = mysqli_query($con, "select * from reciepts_vu as c where id = '$id'");
$data = mysqli_fetch_array($query);
$cust_id = $data['customer_id'];


$pdf->setFont('xtitre', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(22, 3, '', '', '', false, 0, '1', '', false, 0, false, true, 0, 'T', true);

$pdf->MultiCell(22, 3, '', '', '', false, 0, '', '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(22, 3, '', '', '', false, 2, '', '', false, 0, false, true, 0, 'T', true);
/////
$pdf->Ln(4);


$pdf->SetTextColor(0, 0, 0);
$pdf->SetfillColor(223, 223, 223);

$pdf->MultiCell(30, 5, $data['name'], 0, 'R', false, 2, 32, 46.5, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(50, 5, $data['description'], 0, 'R', false, 2, 32, 58, true, 0, false, true, 0, 'T', true);
$pdf->MultiCell(30, 5, $data['dakhl_name'], 0, 'R', false, 2, 32, 69, true, 0, false, true, 0, 'T', true);

$pdf->SetTextColor(255, 255, 255);


$pdf->MultiCell(12, 5, $data['id'], 0, 'R', false, 2, 16, 31.5, true, 0, false, true, 0, 'T', true);

$pdf->SetTextColor(0, 0, 0);

$pdf->MultiCell(20, 5, number_format($data['amount'], 2), 0, 'R', false, 2, 105, 58, true, 0, false, true, 0, 'T', true);


$pdf->MultiCell(20, 5, number_format($data['amount'] / 2, 2), 0, 'R', false, 2, 105, 69.5, true, 0, false, true, 0, 'T', true);



$amount2 = $data['amount'];

$searchquery = mysqli_query($con, "select * from customer_bal_vu where id = '$cust_id'") or die(mysqli_error($con));
$row = mysqli_fetch_assoc($searchquery);
$initial_belance = $row['initial_belance'];
$total = $row['total'];
$total_mostaradi = $row['total_mostaradi'];
$total_kharid = $row['total_kharid'];
$raft = $row['raft'];
$amad = $row['amad'];
$currency = $row['cur_name'];
$date = $row['date'];
$fesadi_pardakht = $row['fesadi_pardakht'];
$remain = ($initial_belance + $total + $amad) - ($raft + $total_mostaradi + $total_kharid);



$pdf->MultiCell(20, 5, number_format($amount2 + $remain, 2), 0, 'R', false, 2, 105, 46.5, true, 0, false, true, 0, 'T', true);

$pdf->MultiCell(20, 5, number_format($remain, 2), 0, 'R', false, 2, 105, 80, true, 0, false, true, 0, 'T', true);


$pdf->MultiCell(30, 5, $data['date'], 0, 'R', false, 2, 32, 80, true, 0, false, true, 0, 'T', true);








$pdf->MultiCell(420, 5, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
$pdf->MultiCell(120, 3, '', '', '', false, 1, 0, '', false, 0, false, true, 0, 'T', true);
////------





// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output($id . $data['date'] . '.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+