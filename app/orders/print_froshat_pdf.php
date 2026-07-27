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



// ---------------------------------------------------------

// set font
$pdf->SetFont('times', '', 48);

// add a page
$pdf->AddPage();

// Print a text

$date1 = $_GET['date1'];
$date2 = $_GET['date2'];
$cat_name = $_GET['cat_name'];
$type = $_GET['type'];



        

$pdf->setRTL(true);
$pdf ->setFont('xtitre','B',10);


$pdf ->SetTextColor(255,255,255);
$pdf ->MultiCell(64,4,'گزارش فروشات',0,1,false,1,5,14,true,0,true,true,0,'T',true);



$pdf ->setFont('xtitre','B',8);
$pdf ->SetTextColor(255,255,255);
$pdf ->SetfillColor(38,108,172);


$pdf ->MultiCell(8,5,'ایدی',1,1,true,0,3,25,true,0,false,true,0,'',true);
$pdf ->MultiCell(20,5,'نام مشتری',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(10,5,'بل‌نمبر',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(14,5,'تاریخ',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(19,5,'مجموع بل ',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(16,5,'سهم کارمند',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(18,5,'معامله‌کننده',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(10,5,'تعداد قلم',1,'C',true,0,'','',true,0,false,true,0,'',true);


if($type == 'yes'){
$pdf ->MultiCell(10,5,'مفاد بل',1,'C',true,0,'','',true,0,false,true,0,'',true);
}

$pdf ->MultiCell(17,5,'حالت بل ',1,'C',true,1,'','',true,0,false,true,0,'',true);



        $tot_bill = 0;
        $tot_mostarad = 0;
        $tot_kharid = 0;
        $tot_peshfrosh = 0;
        $tot_expan = 0;
        $tot_takhfif = 0;
        $tot_karmand = 0;
        $tot_mafad = 0;
        
        $tot_bill2 = 0;
        $tot_mostarad2 = 0;
        $tot_kharid2 = 0;
        $tot_peshfrosh2 = 0;
        $tot_expan2 = 0;
        $tot_takhfif2 = 0;
        $tot_karmand2 = 0;
        $tot_mafad2 = 0;
        
        $tot_bill3 = 0;
        $tot_mostarad3 = 0;
        $tot_kharid3 = 0;
        $tot_peshfrosh3 = 0;
        $tot_expan3 = 0;
        $tot_takhfif3 = 0;
        $tot_karmand3 = 0;
        $tot_mafad3 = 0;




        if(isset($_GET['type']))
            {
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $cat_name=$_GET['cat_name'];

                if($date1 != "" && $date2 != "" && $cat_name  != ""){
                    $query="select * from order_vu where date_shamsi between '$date1' and '$date2' and visitor = '$cat_name'  ";
                }
                if($date1 != "" && $date2 != "" && $cat_name  == 0){
                    $query="select * from order_vu where date_shamsi between '$date1' and '$date2'";
                }
                if($date1 == "" && $date2 == "" && $cat_name  != 0){
                    $query="select * from order_vu where visitor = '$cat_name'";
                }
            }
        else
            {
            $query="select * from order_vu order by id desc";

            }
            
        $result=mysqli_query($con,$query);
        $text = "";
        $style = "";
        $count = 0;
        
        while($row=mysqli_fetch_assoc($result)){
            $id=$row['id'];
                $date=$row['date'];
                $date_shamsi=$row['date_shamsi'];
                $cust_name=$row['cust_name'];
                $total=$row['total'];
                $total_c_discount=$row['total_c_discount'];
                $receipt=$row['receipt'];
                $expan=$row['expan'];
                $total_general_discount=$row['total_general_discount'];
                $dakhl=$row['dakhl'];
                $description=$row['description'];
                $bill_id=$row['bill_id'];
                $tot_count=$row['tot_count'];
                $status=$row['status'];
                $total_tamam=$row['total_tamam'];
                $cur_id=$row['cur_id'];
                $profit = $total - ($total_tamam+$total_c_discount+$total_general_discount);
                $correct_final_total = number_format($total-$total_c_discount,2);

            if($cur_id == 1){
                 if($status == 0){
                     $text = 'فروش‌عادی';
                     $style = 'style = "color: black;"';
                     $tot_bill += $total;
                     $tot_expan += $expan;
                     $tot_takhfif += $total_c_discount;
                     $tot_karmand += $total_general_discount;
                     $tot_mafad += $profit;
                     
                }elseif($status == 1){
                    $text = 'پیش‌فروش';
                    $style = 'style = "color:   green;"';
                    $tot_peshfrosh += $total;
                    $tot_mafad += $profit;
                     
                }elseif($status == 2){
                    $text = 'مستردی';
                    $style = 'style = "color:   #ff304f;"';
                    $profit = -$profit;
                    $tot_mostarad += $total;
                    $tot_mafad += $profit;
                    $receipt = $expan;
                    $expan = 0;
                }
                
                elseif($status == 3){
                    $text = 'خرید';
                    $style = 'style = "color:   blue;"';
                    $profit = 0;
                    $tot_kharid += $total;
                    $receipt = $expan;
                    $expan = 0;
                }
            }
            else if($cur_id == 2){
                 if($status == 0){
                     $text = 'فروش‌عادی';
                     $style = 'style = "color: black;"';
                     $tot_bill2 += $total;
                     $tot_expan2 += $expan;
                     $tot_takhfif2 += $total_c_discount;
                     $tot_karmand2 += $total_general_discount;
                     $tot_mafad2 += $profit;
                }elseif($status == 1){
                    $text = 'پیش‌فروش';
                    $style = 'style = "color:   green;"';
                    $tot_peshfrosh2 += $total;
                    $tot_mafad2 += $profit;
                }elseif($status == 2){
                    $text = 'مستردی';
                    $style = 'style = "color:   #ff304f;"';
                    $profit = -$profit;
                    $tot_mostarad2 += $total;
                    $tot_mafad2 += $profit;
                    $receipt = $expan;
                    $expan = 0;
                }
                elseif($status == 3){
                    $text = 'خرید';
                    $style = 'style = "color:   blue;"';
                    $profit = 0;
                    $tot_kharid2 += $total;
                    $receipt = $expan;
                    $expan = 0;
                }
            }
            
            else if($cur_id == 3){
                 if($status == 0){
                     $text = 'فروش‌عادی';
                     $style = 'style = "color: black;"';
                     $tot_bill3 += $total;
                     $tot_expan3 += $expan;
                     $tot_takhfif3 += $total_c_discount;
                     $tot_karmand3 += $total_general_discount;
                     $tot_mafad3 += $profit;
                }elseif($status == 1){
                    $text = 'پیش‌فروش';
                    $style = 'style = "color:   green;"';
                    $tot_peshfrosh3 += $total;
                    $tot_mafad3 += $profit;
                }elseif($status == 2){
                    $text = 'مستردی';
                    $style = 'style = "color:   #ff304f;"';
                    $profit = -$profit;
                    $tot_mostarad3 += $total;
                    $tot_mafad3 += $profit;
                    $receipt = $expan;
                    $expan = 0;
                }
                elseif($status == 3){
                    $text = 'خرید';
                    $style = 'style = "color:   blue;"';
                    $profit = 0;
                    $tot_kharid3 += $total;
                    $receipt = $expan;
                    $expan = 0;
                }
            }
            
            $remain=$total-$total_c_discount+$expan-$receipt;


            
$pdf ->setFont('xtitre','',8);
$pdf ->SetTextColor(0,0,0);
$pdf ->SetfillColor(255,255,255);          
            
            
$pdf ->MultiCell(8,5,$id,1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$cust_name,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(10,5,$bill_id,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(14,5,$date_shamsi,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(19,5,number_format($total,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(16,5,number_format($total_general_discount,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(18,5,$dakhl,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(10,5,$tot_count,1,'C',true,0,'','',true,0,false,true,0,'T',true);

if($type == 'yes'){
    $pdf ->MultiCell(10,5,number_format($profit,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
}
$pdf ->MultiCell(17,5,$text,1,'C',true,1,'','',true,0,false,true,0,'T',true);
     


            




 
        
        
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
        $count++;
        }




$pdf ->SetTextColor(0,0,0);
$pdf ->MultiCell(25,5,'......',0,'C',true,1,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(25,5,'گزراشات مجموعی',0,'C',true,1,'','',true,0,false,true,0,'T',true);



$pdf ->setFont('xtitre','B',8);
$pdf ->SetTextColor(255,255,255);
$pdf ->SetfillColor(38,108,172);

$pdf ->MultiCell(20,5,'ارز ',1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع فروشات ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع مستردی ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع خریداری',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع پیش فروش ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
if($type == 'yes')
$pdf ->MultiCell(20,5,'مجموع مفاد ',1,'C',true,0,'','',true,0,false,true,0,'T',true);

$pdf ->MultiCell(22,5,'مجموع سهام کارمندان ',1,'C',true,1,'','',true,0,false,true,0,'T',true);




$pdf ->SetTextColor(0,0,0);
$pdf ->SetfillColor(255,255,255);

$pdf ->MultiCell(20,5,'افغانی',1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_bill,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_mostarad,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_kharid,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_peshfrosh,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
if($type == 'yes'){
$pdf ->MultiCell(20,5,number_format($tot_mafad,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
}
$pdf ->MultiCell(22,5,number_format($tot_karmand,2),1,'C',true,1,'','',true,0,false,true,0,'T',true);


$pdf ->MultiCell(20,5,'کلداری',1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_bill2,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_mostarad2,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_kharid2,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_peshfrosh2,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
if($type == 'yes')
$pdf ->MultiCell(20,5,number_format($tot_mafad2,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(22,5,number_format($tot_karmand2,2),1,'C',true,1,'','',true,0,false,true,0,'T',true);


$pdf ->MultiCell(20,5,'دالری',1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_bill3,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_mostarad3,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_kharid3,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,number_format($tot_peshfrosh3,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
if($type == 'yes')
$pdf ->MultiCell(20,5,number_format($tot_mafad3,2),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(22,5,number_format($tot_karmand3,2),1,'C',true,1,'','',true,0,false,true,0,'T',true);






// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('مشتریان', 'I');

//============================================================+
// END OF FILE
//============================================================+