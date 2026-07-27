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
        $this->Image('../../assets/image/logo.png', 91, 1, 20, 20, '', '', '', false, 1, '', false, false, 0);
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
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);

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
$pdf ->setFont('xtitre','B',22);
$pdf ->SetTextColor(255,130,10);
$pdf ->MultiCell(55,4,'Afghan Dost',0,0,false,5,80,20,true,0,true,true,0,'T',true);




///content
//data select


$pdf ->setFont('xtitre','',7);



// Right to left direcation for Persian
// Restore RTL direction
$pdf->setRTL(true);
$pdf ->setFont('xtitre','B',20);
$pdf ->SetTextColor(226,43,39);
$pdf ->MultiCell(44,4,'افغان دوست',0,0,false,1,85,27,true,0,true,true,0,'T',true);
$pdf ->Ln(1);




///lines and spaces
$pdf ->setFont('xtitre','B',20);
$pdf ->SetTextColor(226,0,0);
$pdf ->MultiCell(44,3,'',0,'',false,2,99,'',false,0,false,true,0,'T',true);



$pdf ->setFont('xtitre','B',10);
$pdf ->SetTextColor(226,43,39);
$pdf ->MultiCell(44,4,'گزارش خریداری های ',0,0,false,1,85,50,true,0,true,true,0,'T',true);

$pdf ->MultiCell(22,3,'','','',false,0,'','',false,0,false,true,0,'T',true);
$pdf ->MultiCell(22,3,'','','',false,2,'','',false,0,false,true,0,'T',true);
/////
$pdf ->Ln(4);







          
        $pdf -> setFont('xtitre','B',12);
        $pdf ->SetTextColor(0,0,0);
        $pdf ->SetfillColor(223,223,223);

        $pdf ->MultiCell(20,7,'شماره',1,1,true,0,'10','',true,0,false,true,0,'',true);
        $pdf ->MultiCell(20,7,'شماره بل',1,'R',true,0,'','',true,0,false,true,0,'',true);
        $pdf ->MultiCell(20,7,'تاریخ',1,'R',true,0,'','',true,0,false,true,0,'',true);
        $pdf ->MultiCell(60,7,'نام کمپنی',1,'R',true,0,'','',true,0,false,true,0,'',true);
        $pdf ->MultiCell(30,7,'مجموعه',1,'R',true,0,'','',true,0,false,true,0,'',true);
        $pdf ->MultiCell(30,7,'رسید',1,'R',true,1,'','',true,0,false,true,0,'',true);
      
      
        $date1= $_GET['date1'];
        $date2= $_GET['date2'];
         
        $query=mysqli_query($con,"select * from purchase_list_vu where type = 1 and date between '$date1' and '$date2' order by id desc ");
       
        $count = 1;
        while($row=mysqli_fetch_assoc($query)){
            $count++;

            $id=$row['id'];
            $bill_id=$row['bill_id'];
            $date=$row['date'];
            $name=$row['name'];
            $total=$row['total'];
            $payment=$row['payment'];

            $pdf ->setFont('xtitre','',12);
            $pdf ->SetTextColor(0,0,0);
            $pdf ->SetfillColor(223,223,223);
    
            $pdf ->MultiCell(20,7,$id,1,'R',false,0,'10','',true,0,false,true,0,'T',true);
            $pdf ->MultiCell(20,7,$bill_id,1,'R',false,0,'','',true,0,false,true,0,'T',true);
            $pdf ->MultiCell(20,7,$date,1,'R',false,0,'','',true,0,false,true,0,'T',true);
            $pdf ->MultiCell(60,7,$name,1,'R',false,0,'','',true,0,false,true,0,'T',true);
            $pdf ->MultiCell(30,7,$total,1,'R',false,0,'','',true,0,false,true,0,'T',true);
            $pdf ->MultiCell(30,7,$payment,1,'R',false,1,'','',true,0,false,true,0,'T',true);
    


            
            if($count == 29){

                $pdf->AddPage();
                

            }
            if($count == 65){

              $pdf->AddPage();
          }
          if($count == 101){

            $pdf->AddPage();
        }
        if($count == 137){

          $pdf->AddPage();
      }
      if($count == 173){

        $pdf->AddPage();
    }
    if($count == 209){

      $pdf->AddPage();
  }
  if($count == 245){

    $pdf->AddPage();
}
if($count == 281){

  $pdf->AddPage();
}
if($count == 317){

$pdf->AddPage();
}
if($count == 353){

$pdf->AddPage();
}
if($count == 389){

$pdf->AddPage();
}
if($count == 425){

$pdf->AddPage();
}
if($count == 461){

$pdf->AddPage();
}
if($count == 497){

$pdf->AddPage();
}
if($count == 533){

$pdf->AddPage();
}
if($count == 569){

$pdf->AddPage();
}
if($count == 605){

$pdf->AddPage();
}
if($count == 641){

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