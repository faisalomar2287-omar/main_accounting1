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

$cust = $_GET['id'];
        $query = mysqli_query($con, "select * from customer_bal_vu where 
        id = '$cust'") or die (mysqli_error($con));
        $row=mysqli_fetch_assoc($query);
        $name=$row['name'];
        $cur_name=$row['cur_name'];
        

$pdf->setRTL(true);
$pdf ->setFont('xtitre','B',10);


$pdf ->SetTextColor(255,255,255);

$pdf ->MultiCell(64,4,'صورت حساب  :'.$name,0,1,false,1,5,14,true,0,true,true,0,'T',true);


$date = $_GET['date_send'];
$pdf ->MultiCell(15,4,'تاریخ:',0,0,false,1,11,8,true,0,true,true,0,'T',true);
$pdf ->MultiCell(25,4,$date,0,0,false,1,24,8,true,0,true,true,0,'T',true);




$pdf ->setFont('xtitre','B',8);
$pdf ->SetTextColor(255,255,255);
$pdf ->SetfillColor(38,108,172);


$pdf ->MultiCell(10,5,'ایدی‌معاملات',1,1,true,0,3,25,true,0,false,true,0,'',true);
$pdf ->MultiCell(17,5,'تاریخ',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(37,5,'تفصیلات',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(15,5,'بل‌نمبر',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(12,5,'نوع‌معامله',1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(14,5,'مقدار رفت '.$cur_name,1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(14,5,'مقدار آمد '.$cur_name,1,'C',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(22,5,'بیلانس '.$cur_name,1,'C',true,1,'','',true,0,false,true,0,'',true);



$id1 = $_GET['id'];
$query1="select initial_belance  from customers where id='$id1'";
    $result1=mysqli_query($con,$query1);
    $row1=mysqli_fetch_assoc($result1);
    $initial_belance=$row1['initial_belance'];
    $count = 0;


$pdf ->setFont('xtitre','',8);
$pdf ->SetTextColor(0,0,0);

            

 
$pdf ->SetfillColor(255,255,255);

$pdf ->MultiCell(10,5,$count,1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(17,5,'    ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(37,5,'معاملات اولیه',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(15,5,'    ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(12,5,'از درک معاملات اولیه',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(14,5,'    ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(14,5,'    ',1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(22,5,number_format($initial_belance,2),1,'C',true,1,'','',true,0,false,true,0,'T',true);



    $cust_id = $_GET['id'];
    $belance = $initial_belance;
    $query="select * from report_last_vu where name ='$cust_id' order by date_shamsi";


    $query1="select initial_belance  from customers where id='$cust_id'";
                $result1=mysqli_query($con,$query1);
                $row1=mysqli_fetch_assoc($result1);
                $initial_belance=$row1['initial_belance'];

    $query2="select sum(total-total_c_discount) as tot3 from order_vu where customers_id='$cust_id' and (status = 1 or status = 0)";
                $result2=mysqli_query($con,$query2);
                $row2=mysqli_fetch_assoc($result2);
                $tot3=$row2['tot3'];


    $query3="select sum(total-total_c_discount) as tot4 from order_vu where customers_id='$cust_id' and status = 2";
                $result3=mysqli_query($con,$query3);
                $row3=mysqli_fetch_assoc($result3);
                $tot4=$row3['tot4'];

    $query5="select sum(total-total_c_discount) as tot5 from order_vu where customers_id='$cust_id' and status = 3";
                $result5=mysqli_query($con,$query5);
                $row5=mysqli_fetch_assoc($result5);
                $tot5=$row5['tot5'];


    $query6="select sum(amount) as amad from receipts where customer='$cust_id' and type = 0";
                $result6=mysqli_query($con,$query6);
                $row6=mysqli_fetch_assoc($result6);
                $amad=$row6['amad'];

    $query6="select sum(amount) as raft from receipts where customer='$cust_id' and type = 2";
                $result6=mysqli_query($con,$query6);
                $row6=mysqli_fetch_assoc($result6);
                $raft=$row6['raft'];


                $c_tot3 = number_format($tot3,2);
                $c_tot4 = number_format($tot4,2);
                $c_tot5 = number_format($tot5,2);
                $c_amad = number_format($amad,2);
                $c_raft = number_format($raft,2);



            $id = 0;
            $result=mysqli_query($con,$query);
            while($row=mysqli_fetch_assoc($result)){
                    $id=$row['id'];
                    $date=$row['date'];
                    $date_shamsi=$row['date_shamsi'];
                    $name=$row['name'];
                    $total=$row['total'];
                    $description=$row['description'];
                    $type=$row['type'];
                    $bill_id=$row['bill_id'];
                    $count++;
                
                    $style_color;
                    $text;
                    $tot_amadn = "";
                    $tot_raftn = "";
                   
                    $pdf ->SetfillColor(255, 255, 255);

                if($type == 'r'){
                        $text = 'آمد پول';
                        $belance-=$total;
                        $pdf ->SetTextColor(0,0,0);
                        $tot_amadn = $total;
                        $tot_amadn = number_format($tot_amadn,2);
                    
                    if($total == 0){
                            $pdf ->SetfillColor(122, 160, 231);
                    }
                    
                    
                    }elseif($type == 'g'){
                        $text = 'رفت پول';
                        $belance+=$total;
                        $pdf ->SetTextColor(255,0,0);
                        $tot_raftn = $total;
                        $tot_raftn = number_format($tot_raftn,2);
                    }
                   elseif($type == 1){
                        $text = 'پیش فروش';
                        $belance+=$total;
                        $pdf ->SetTextColor(255,0,0);
                       $tot_raftn = $total;
                       $tot_raftn = number_format($tot_raftn,2);
                    }
                    elseif($type == 2){
                        $text = 'مستردی';
                        $belance-=$total;
                        $pdf ->SetTextColor(0,0,255);
                        $tot_amadn = $total;
                        $tot_amadn = number_format($tot_amadn,2);
                    }
                    elseif($type == 0){
                        $text = 'فروش';
                        $belance+=$total;
                        $pdf ->SetTextColor(255,0,0);
                       $tot_raftn = $total;
                       $tot_raftn = number_format($tot_raftn,2);
                    }
                    elseif($type == 3){
                        $text = 'خرید';
                        $belance-=$total;
                        $pdf ->SetTextColor(0,0,255);
                       $tot_amadn = $total;
                       $tot_amadn = number_format($tot_amadn,2);
                    }
                    
                $correct_total = number_format($total,2);
                $correct_belance = number_format($belance,2);



                
$pdf ->MultiCell(10,5,$id,1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(17,5,$date_shamsi,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(37,5,$description,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(15,5,$bill_id,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(12,5,$text,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(14,5,$tot_raftn,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(14,5,$tot_amadn,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(22,5,$correct_belance,1,'C',true,1,'','',true,0,false,true,0,'T',true);



 


 
        
        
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


   
$pdf ->SetTextColor(0,0,0);
$pdf ->MultiCell(25,5,'......',0,'C',true,1,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(25,5,'گزراشات مجموعی',0,'C',true,1,'','',true,0,false,true,0,'T',true);



$pdf ->setFont('xtitre','B',8);
$pdf ->SetTextColor(255,255,255);
$pdf ->SetfillColor(38,108,172);

$pdf ->MultiCell(20,5,'معاملات اولیه '.($cur_name),1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع فروشات '.($cur_name),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع مستردی '.($cur_name),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع خرید '.($cur_name),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع رفت پول '.($cur_name),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,'مجموع آمد پول '.($cur_name),1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(22,5,'بیلانس '.($cur_name),1,'C',true,1,'','',true,0,false,true,0,'T',true);


$pdf ->SetTextColor(0,0,0);
$pdf ->SetfillColor(255,255,255);

$pdf ->MultiCell(20,5,$initial_belance,1,'C',true,0,3,'',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$c_tot3,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$c_tot4,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$c_tot5,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$c_raft,1,'C',true,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$c_amad,1,'C',true,0,'','',true,0,false,true,0,'T',true);

$total=($initial_belance+$tot3+$raft)-($tot4+$amad+$tot5);
$correct_total = number_format($total,2);

if($correct_total <= -1){
    $pdf ->SetTextColor(255,0,0);
} else {
    $pdf ->SetTextColor(0,0,0);
}
$pdf ->MultiCell(22,5,$correct_total,1,'C',true,1,'','',true,0,false,true,0,'T',true);







// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('مشتریان', 'I');

//============================================================+
// END OF FILE
//============================================================+