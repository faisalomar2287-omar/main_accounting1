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

///lines and spaces

$pdf->setRTL(true);

$pdf ->setFont('xtitre','B',15);
$pdf ->SetTextColor(226,43,39);
$pdf ->MultiCell(66,4,'گزارش مصارفات ',0,0,false,1,75,5,true,0,true,true,0,'T',true);

$pdf ->MultiCell(22,3,'','','',false,0,'','',false,0,false,true,0,'T',true);
$pdf ->MultiCell(22,3,'','','',false,2,'','',false,0,false,true,0,'T',true);
/////
$pdf ->Ln(4);



///lines and spaces
$pdf ->MultiCell(320,3,'','B','',false,1,0,'',false,0,false,true,0,'T',true);
$pdf ->MultiCell(120,3,'','','',false,1,0,'',false,0,false,true,0,'T',true);
////------



          
        $pdf ->setFont('xtitre','B',12);
        $pdf ->SetTextColor(0,0,0);
        $pdf ->SetfillColor(223,223,223);

$pdf ->MultiCell(15,7,'شماره',1,1,true,0,'6.5','',true,0,false,true,0,'',true);
$pdf ->MultiCell(45,7,'کته گوری',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,7,'نوع',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,7,'مقدار',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(15,7,'تاریخ',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,7,'تفصیل',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,7,'ارز',1,'R',true,0,'','',true,0,false,true,0,'',true);
$pdf ->MultiCell(20,7,'دخل',1,'R',true,1,'','',true,0,false,true,0,'',true);



if($_GET['date1'] != ''){
     echo "<script> alert('date1'); </script>";
}



/*

if($_GET['date1'] !='' and $_GET['date2'] !='' and $_GET['cat_name'] !=0){
    
        echo "<script> alert('3 case'); </script>";

    
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $search = $_GET['cat_name'];

    
                
    $searchquery = "select *,
    (select date_shamsi from expenditures where id = e.id) as date_shamsi from expenditures_vu as e where cat_id = '$search' and date between '$date1' and '$date2'"; 

}
            
else if(isset($_GET['date2']) and isset($_GET['date1']) and $_GET['cat_name'] ==0){
    
            echo "<script> alert('2 date'); </script>";

    
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];


    
                
    $searchquery = "select *,
    (select date_shamsi from expenditures where id = e.id) as date_shamsi from expenditures_vu as e where 
     date between '$date1' and '$date2'"; 

}
            
else if($_GET['cat_name'] != '0'){
            
    
        echo "<script> alert('cat'); </script>";

    
    $search = $_GET['cat_name'];
    
    

                                
    $searchquery = "select *,
    (select date_shamsi from expenditures where id = e.id) as date_shamsi from expenditures_vu as e where 
     cat_id = '$search'"; 

}

        
$result=mysqli_query($con,$searchquery);


        $count = 1;

             while($row=mysqli_fetch_assoc($result)){
                    $id=$row['id'];
                    $catagory=$row['catagory'];
                    $type=$row['type'];
                    $amount=$row['amount'];
                    $date=$row['date'];
                    $description=$row['description'];
                    $currency=$row['currency'];
                    $dakhl_name=$row['dakhl_name'];
                    $date_shamsi=$row['date_shamsi'];
                    
                    
                    if($currency == 1){ 
                            $currency = 'افغانی';
                            if($type == 0 OR $type == 1){
                                $afghani +=$row['amount'];
                            }
                            if($type == 2){
                                $afghani_h +=$row['amount'];
                            }
                        }
                        
                        elseif($currency == 2){
                            $currency ='کلدار';
                            if($type == 0 OR $type == 1){
                                $kaldar +=$row['amount'];
                                }
                            if($type == 2){
                                $kaldar_h +=$row['amount'];
                            }
                        }
                        elseif($currency == 3){
                            $currency ='دالر';
                            if($type == 0 OR $type == 1){
                                $dolar +=$row['amount'];
                                }
                            if($type == 2){
                                $dolar_h +=$row['amount'];
                            }
                        }
                        
                            $style = '';
                        
                            if($type == 0){
                                $type = 'مصارف شرکت';
                            }if($type == 1){
                                $type = 'برداشت شرکاء';
                            }if($type == 2){
                                $type = 'عواید';
                                $style = "style ='color:blue;'";
                            }



$pdf ->setFont('xtitre','',8);
$pdf ->SetTextColor(0,0,0);
$pdf ->SetfillColor(223,223,223);

$pdf ->MultiCell(15,5,$id,1,'R',false,0,'6.5','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(45,5,$catagory,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$type,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$amount,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(15,5,$date,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$description,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$currency,1,'R',false,0,'','',true,0,false,true,0,'T',true);
$pdf ->MultiCell(20,5,$dakhl_name,1,'R',false,1,'','',true,0,false,true,0,'T',true);


            $count++;
            
            if($count == 50){

                $pdf->AddPage();
            }
            if($count == 100){

              $pdf->AddPage();
          }
          if($count == 150){

            $pdf->AddPage();
        }
        if($count == 200){

          $pdf->AddPage();
      }
      if($count == 250){

        $pdf->AddPage();
    }
    if($count == 300){

      $pdf->AddPage();
  }
  if($count == 350){

    $pdf->AddPage();
}
if($count == 400){

  $pdf->AddPage();
}
if($count == 450){

$pdf->AddPage();
}
if($count == 500){

$pdf->AddPage();
}
if($count == 550){

$pdf->AddPage();
}
if($count == 600){

$pdf->AddPage();
}
if($count == 650){

$pdf->AddPage();
}
if($count == 700){

$pdf->AddPage();
}
if($count == 750){

$pdf->AddPage();
}
if($count == 800){

$pdf->AddPage();
}
if($count == 850){

$pdf->AddPage();
}
if($count == 900){

$pdf->AddPage();
}
            
    


        }

*/   




// --- example with background set on page ---

// remove default header
$pdf->setPrintHeader(false);


//Close and output PDF document
$pdf->Output('.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+