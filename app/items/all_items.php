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
        $this->Image('../../assets/image/report.png', 0, 0, 148, 210, '', '', '', false, 10, '', false, false, 0);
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



// add a page
$pdf->AddPage();

// Print a text

$pdf->setRTL(true);
$pdf ->setFont('xtitre','B',11);


$pdf ->SetTextColor(255,255,255);

$pdf ->MultiCell(44,4,'نوع گزارش: لیست اموال گدام',0,1,false,1,5,9,true,0,true,true,0,'T',true);

$date = $_GET['date_send'];
$pdf ->MultiCell(15,4,'تاریخ:',0,0,false,1,11,15,true,0,true,true,0,'T',true);
$pdf ->MultiCell(25,4,$date,0,0,false,1,24,15,true,0,true,true,0,'T',true);




          
$pdf ->setFont('xtitre','B',10);
$pdf ->SetTextColor(255,255,255);
$pdf ->SetfillColor(38,108,172);

$pdf ->MultiCell(7,5,'#',1,1,true,0,4,25,true,0,false,true,0,'',true);
$pdf ->MultiCell(50,5,'نام جنس',1,'R',true,0,'','',true,0,false,true,0,'',true);
//$pdf ->MultiCell(15,5,'کمپنی',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,5,'نوع جنس',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,5,'تعداد',1,'R',true,0,'','',true,0,false,true,0,'',true);
//$pdf ->MultiCell(12,5,'آخرین خرید',1,'R',true,0,'','',true,0,false,true,0,'',true);
//$pdf ->MultiCell(9,5,'تمام شد',1,'R',true,0,'','',true,0,false,true,0,'',true);
//$pdf ->MultiCell(15,5,'مجموعه',1,'R',true,0,'','',true,0,false,true,0,'',true);
//$pdf ->MultiCell(10,5,'ارز',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(40,5,'گدام',1,'R',true,1,'','',true,0,false,true,0,'',true);


        $stock_id = $_GET['id'];

        if($stock_id == 0){
            $query="select *,
            (select final_price from purchase_details where purchase_details.item_id=items_vu.id order by purchase_details.id desc limit 1) as final_price,
            (select name from companies where id = items_vu.company) as comp_name
            from items_vu where amount != 0 ";
        }else{
            $query="select *,
            (select final_price from purchase_details where purchase_details.item_id=items_vu.id order by purchase_details.id desc limit 1) as final_price,
            (select name from companies where id = items_vu.company) as comp_name
            from items_vu where amount != 0 and stock = '$stock_id'";
        }
        $result=mysqli_query($con,$query);

        $count = 1;
        $tot_afg = 0;
        $tot_kall = 0;
        $tot_doll = 0;


        while($row=mysqli_fetch_assoc($result)){
            

            $id=$row['id'];
            $name=$row['name'];
            $company=$row['company'];
            $type=$row['type'];
            $amount=$row['amount'];
            $buy_price=$row['buy_price'];
            $price=$row['price'];
            $limition=$row['limition'];
            $stock_name=$row['stock_name'];
            $comp_name=$row['comp_name'];
            $i_currency=$row['i_currency'];
            $currency=$row['currency'];
            $final_price=$row['final_price'];
            $total = $amount*$buy_price;
            
            
            if($currency == 1){
                $tot_afg += $total;
            }
            if($currency == 2){
                $tot_kall += $total;
            }
            if($currency == 3){
                $tot_doll += $total;
            }


$pdf ->setFont('xtitre','',10);
$pdf ->SetTextColor(0,0,0);

            
if($count % 2 == 1){
    $pdf ->SetfillColor(226,222,254);
}else{
    $pdf ->SetfillColor(255,255,255);
}
//$pdf ->MultiCell(7,5,$numloop,0,'C',true,0,'3.5','',true,0,false,true,0,'T',false);

            
$pdf ->MultiCell(7,5,$id,0,'C',true,0,4,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(50,5,$name,0,'C',true,0,'','',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(15,5,$comp_name,0,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$type,0,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($amount,2),0,'C',true,0,'','',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(12,5,number_format($final_price,2),0,'C',true,0,'','',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(9,5,number_format($buy_price,2),0,'C',true,0,'','',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(15,5,number_format($total,2),0,'C',true,0,'','',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(10,5,$i_currency,0,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(40,5,$stock_name,0,'C',true,1,'','',true,0,false,true,0,'T',true);

$count++;
if($count == 30){

    $pdf->AddPage();
}
if($count == 60){

  $pdf->AddPage();
}
if($count == 90){

$pdf->AddPage();
}
if($count == 120){

$pdf->AddPage();
}
if($count == 150){

$pdf->AddPage();
}
if($count == 180){

$pdf->AddPage();
}
if($count == 210){

$pdf->AddPage();
}
if($count == 240){

$pdf->AddPage();
}
if($count == 270){

$pdf->AddPage();
}
if($count == 300){

$pdf->AddPage();
}
if($count == 330){

$pdf->AddPage();
}
if($count == 360){

$pdf->AddPage();
}
if($count == 390){

$pdf->AddPage();
}
if($count == 420){

$pdf->AddPage();
}
if($count == 450){

$pdf->AddPage();
}
if($count == 480){

$pdf->AddPage();
}
if($count == 510){

$pdf->AddPage();
}
if($count == 540){

$pdf->AddPage();
}if($count == 570){

$pdf->AddPage();
}if($count == 600){

$pdf->AddPage();
}if($count == 630){

$pdf->AddPage();
}if($count == 660){

$pdf->AddPage();
}if($count == 690){

$pdf->AddPage();
}if($count == 720){

$pdf->AddPage();
}if($count == 750){

$pdf->AddPage();
}if($count == 780){

$pdf->AddPage();
}if($count == 810){

$pdf->AddPage();
}if($count == 840){

$pdf->AddPage();
}if($count == 870){

$pdf->AddPage();
}if($count == 900){

$pdf->AddPage();
}if($count == 930){

$pdf->AddPage();
}if($count == 960){

$pdf->AddPage();
}
}

$pdf ->SetfillColor(226,222,254);


//$pdf ->MultiCell(10,5,'ارز',1,1,true,0,109,'',true,0,false,true,0,'',true);
//$pdf ->MultiCell(25,5,'ارزش مجموعی',1,'R',true,1,'','',true,0,false,true,0,'',true);


//$pdf ->MultiCell(10,5,'افغانی',1,'R',true,0,109,'',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(25,5,$tot_afg,1,'R',false,1,'','',true,0,false,true,0,'T',true);

//$pdf ->MultiCell(10,5,'کلداری',1,'R',true,0,109,'',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(25,5,$tot_kall,1,'R',false,1,'','',true,0,false,true,0,'T',true);

//$pdf ->MultiCell(10,5,'دالری',1,'R',true,0,109,'',true,0,false,true,0,'T',true);
//$pdf ->MultiCell(25,5,$tot_doll,1,'R',false,1,'','',true,0,false,true,0,'T',true);

      




// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('Item report'.$_GET['date_send'].'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+