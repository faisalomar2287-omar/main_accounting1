<?php
require_once('../../connection.php');

require('../../assets/TCPDF-master/tcpdf.php');



// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    //Page header
    public function Header() {
        // get the current page break margin
        $bMargin = $this->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // set bacground image
        $this->Image('../../assets/image/import.jpg', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);
         // restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $this->setPageMark();
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this-> Cell(0,10,'Page'.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,false,'C',0,'',0,false,'T','M');
    }
}


// create new PDF document
$pdf = new MYPDF('P', 'mm', 'A5', true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);


// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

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
$pdf ->setFont('xtitre','b',17);
$pdf ->SetTextColor(1,1,1);
$pdf ->Ln(10);



$query="select * from information where id=1";
$result=mysqli_query($con,$query);
$row=mysqli_fetch_assoc($result);
$id=$row['id'];
$f_name=$row['f_name'];
$e_name=$row['e_name'];
$address=$row['address'];
$phone=$row['phone'];
$account_number=$row['account_number'];
$email=$row['email'];
$website=$row['website'];


$pdf ->MultiCell(140,15,$f_name,0,'R',false,2,5,3,true,0,false,true,0,'T',true);

$pdf ->setFont('xtitre','b',12);

$pdf ->MultiCell(140,15,$e_name,0,'R',false,2,5,11,true,0,false,true,0,'T',true);

$pdf ->setFont('xtitre','b',11);
$pdf ->MultiCell(140,15,$address,0,'R',false,2,5,16,true,0,false,true,0,'T',true);

$pdf ->setFont('xtitre','b',9);
$pdf ->MultiCell(140,15,$phone,0,'R',false,2,5,21,true,0,false,true,0,'T',true);

$pdf ->setFont('xtitre','b',9);
$pdf ->MultiCell(140,15,$account_number,0,'R',false,2,5,25,true,0,false,true,0,'T',true);


///content
//data select
$id = $_GET['id'];

$query=mysqli_query($con,"select *, (select name from items where id = tawlid.item_id) as item_name from tawlid where id = '$id'");
$data=mysqli_fetch_array($query);


$pdf ->setFont('xtitre','',8);
$pdf ->SetTextColor(0,0,0);
$pdf ->MultiCell(22,3,'','','',false,0,'1','',false,0,false,true,0,'T',true);

$pdf ->MultiCell(22,3,'','','',false,0,'','',false,0,false,true,0,'T',true);
$pdf ->MultiCell(22,3,'','','',false,2,'','',false,0,false,true,0,'T',true);
/////
$pdf ->Ln(4);


$pdf ->SetTextColor(0,0,0);
$pdf ->SetfillColor(223,223,223);

$pdf ->MultiCell(30,5,$data['item_name'],0,'R',false,2,29,61,true,0,false,true,0,'T',true);
$pdf ->MultiCell(30,5,$data['description'],0,'R',false,2,29,67,true,0,false,true,0,'T',true);
$pdf ->MultiCell(12,5,$data['id'],0,'R',false,2,60,47,true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($data['amount'],2),0,'R',false,2,69,61,true,0,false,true,0,'T',true);
$pdf ->MultiCell(30,5,$data['date'],0,'R',false,2,109,61,true,0,false,true,0,'T',true);
$pdf ->MultiCell(30,5,$data['date2'],0,'R',false,0,109,67,true,0,false,true,0,'T',true);



$pdf ->MultiCell(420,5,'','','',false,1,0,'',false,0,false,true,0,'T',true);
$pdf ->MultiCell(120,3,'','','',false,1,0,'',false,0,false,true,0,'T',true);
////------





// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output($id.$data['date'].'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+