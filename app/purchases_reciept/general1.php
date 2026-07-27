<?php
include('../home/menu.php');
include('../home/said_bar.php');

require_once('../../connection.php');

        mb_http_input("utf-8");
        mb_http_output("utf-8");
?>


<style media="print">
 @page{
     size:auto;
     margin:0;
 }


</style>
   
    

<title>راپور عمومی</title>

<link rel="stylesheet" href="../company/item.css">


<br>
<br>
<br>
<div class="menu">

 <h3 class="text-center" id="title"  style="position:absolute; margin-left:70%; margin-top:-35px;">:صورت حساب </h3>  
    <?php
    
    $cust = $_GET['id'];
        $query = mysqli_query($con, "select * from companies where 
        id = '$cust'") or die (mysqli_error($con));
        $row=mysqli_fetch_assoc($query);
        $name=$row['name'];
    ?>
    
    <h3 id="nameh" style="position:absolute; margin-left:43%; margin-top:-35px; "><?php echo $name; ?> </h3> 
    
    
    <form method="get" <?php echo $c_tarikh_heswai; ?> >
    <input type="date" name="date1" class="form-control col-1" style="position:absolute; margin-left:44%; margin-top:-35px;"
    value="<?php if(isset($_GET['date1'])){ echo $_GET['date1'];}?>">
    <input type="date" name="date2" class="form-control col-1" style="position:absolute; margin-left:34%; margin-top:-35px;"
    value="<?php if(isset($_GET['date1'])){ echo $_GET['date2'];}?>">
    <input hidden="" type="text" name="id" value="<?php echo $cust;?>" class="form-control col-1" style="position:absolute; margin-left:4%; margin-top:-35px;">
    <input type="submit" name="searchsubmit" class="form-control col-1" id="list" value="لیست کن" style="position:absolute; margin-left:24%; margin-top:-35px;" >
    <input type="submit" name="searchsubmit" class="form-control col-1" id="print" value="چاپ" style="position:absolute; margin-left:14%; margin-top:-35px;" >

    <br>
    </form>

        <form method="get" <?php echo $c_tarikh_shamsi;?> >
        <input type="text" name="date1" id="date1" class="form-control col-1" style="position:absolute; margin-left:34%; margin-top:-35px;"
        value="<?php if(isset($_GET['date1'])){ echo $_GET['date1'];} else{
         echo gregorian_to_jalali($y,$m,$d,'-'); }?>">
        <input type="text" name="date2" id="date2" class="form-control col-1" style="position:absolute; margin-left:25%; margin-top:-35px;"
        value="<?php if(isset($_GET['date1'])){ echo $_GET['date2'];}else{
         echo gregorian_to_jalali($y,$m,$d,'-'); }?>">
        <input hidden="" type="text" name="id" value="<?php echo $cust;?>" class="form-control col-1" style="position:absolute; margin-left:4%; margin-top:-35px;">
        <input type="submit" name="searchsubmit" class="form-control col-1" id="list" value="لیست کن" style="position:absolute; margin-left:14%; margin-top:-35px;" >
        <input type="button"  class="form-control col-1" id="print" value="چاپ" style="position:absolute; margin-left:4%; margin-top:-35px;" >


        <br>
        </form>
       
    
    

	<table class="table table-bordered table-sm" style="direction:rtl; " id="table">
		<tr>
			<th>شماره</th>
            <th>نوع معامله</th>
			<th>نمبر بل</th>
			<th> نمبر خریدid </th>
			<th> مقدار آمد</th>
			<th> مقدار رسید</th>
			<th>تاریخ </th>
			<th>معاملات </th>
            
		</tr>
        <?php
        $id1 = $_GET['id'];
        $query1="select initial_belance  from companies where id='$id1'";
            $result1=mysqli_query($con,$query1);
            $row1=mysqli_fetch_assoc($result1);
            $initial_belance=$row1['initial_belance'];

        ?>
        
        
		<?php

        $pageNo = 1;
        $show_records = 50000; //per page show 3 records
        $offset = ($pageNo - 1) * $show_records;
        
 
        if(isset($_GET['searchsubmit'])){
            
            $dateid = $_GET['id'];
            $cust_id = $_GET['id'];
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $belance = 0;
            $query="select * from report_last_from_company_vu where companey_id ='$dateid' and date_shamsi BETWEEN '$date1' and '$date2' order by date_meladi ASC";
            
            
            $initial_belance=0;
            $query2="select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id'  and date_shamsi BETWEEN '$date1' and '$date2'";
                        $result2=mysqli_query($con,$query2);
                        $row2=mysqli_fetch_assoc($result2);
                        $tot3=$row2['tot3'];
        
        
            $query5="select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft'  and date_shamsi BETWEEN '$date1' and '$date2'";
                        $result5=mysqli_query($con,$query5);
                        $row5=mysqli_fetch_assoc($result5);
                        $raft=$row5['raft'];
                        
                        
            $query7="select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type = 'amad'  and date_shamsi BETWEEN '$date1' and '$date2'";
                        $result7=mysqli_query($con,$query7);
                        $row7=mysqli_fetch_assoc($result7);
                        $amad=$row7['amad'];
            
        
        $c_tot3 = number_format($tot3,2);
        $c_raft = number_format($raft,2);
        $c_amad = number_format($amad,2);    
        }
        
        else{
            
             ?>
                 
        <tr class="font-weight-bold">
            <td>0</td>
            <td>معاملات اولیه</td>
            <td> از درک معاملات اولیه </td>
            <td></td>
            <td> <?php echo $initial_belance; ?> </td>
            <td></td>
            <td></td>
            <td> <?php echo $initial_belance;?> </td>
        
        </tr>
            
            
            <?php
            
            if(isset($_GET['id']))
                {
                $company=$_GET['id'];
                $belance = $initial_belance;
                    $query="select * from report_last_from_company_vu where companey_id ='$company' order by date_shamsi ASC ";
                }
                
            $cust_id = $_GET['id'];
            $query1="select initial_belance, cur_name  from compnies_bal_vu where id='$cust_id'";
                        $result1=mysqli_query($con,$query1);
                        $row1=mysqli_fetch_assoc($result1);
                        $initial_belance=$row1['initial_belance'];
                        $cur_name=$row1['cur_name'];
        
            $query2="select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id' and (status = 0 or status = 1)";
                        $result2=mysqli_query($con,$query2);
                        $row2=mysqli_fetch_assoc($result2);
                        $tot3=$row2['tot3'];
            
            
            $query3="select sum(total) as tot4 from purchase_list_vu where companey_id='$cust_id' and status = 2";
                        $result3=mysqli_query($con,$query3);
                        $row3=mysqli_fetch_assoc($result3);
                        $tot4=$row3['tot4'];
        
          
        
            $query5="select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft' ";
                        $result5=mysqli_query($con,$query5);
                        $row5=mysqli_fetch_assoc($result5);
                        $raft=$row5['raft'];
            
            
            $query7="select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type = 'amad' ";
                        $result7=mysqli_query($con,$query7);
                        $row7=mysqli_fetch_assoc($result7);
                        $amad=$row7['amad'];
                        
                        $c_tot3 = number_format($tot3,2);
                        $c_tot4 = number_format($tot4,2);
                        $c_raft = number_format($raft,2);
                        $c_amad = number_format($amad,2);   
            
            }
            $id = 0;
             $result=mysqli_query($con,$query);
            while($row=mysqli_fetch_assoc($result)){
                    $id++;
                    $id1=$row['id'];
                    $date=$row['date_meladi'];
                    $date_shamsi=$row['date_shamsi'];
                    $name=$row['companey_id'];
                    $total=$row['total'];
                    $description=$row['description'];
                    $type=$row['type'];
                
                    $amount_amad = "";
                    $amount_rasid = "";
                    
                    $style_color;
                    $text;
                
                
                    if($type == '0'){
                        $text = 'خریداری';
                        $belance+=$total;
                        $style_color = "style='color:black; '";
                        $amount_amad = $total;
                        $amount_amad = number_format($amount_amad,2);
                    }
                
               
                    if($type == '1'){
                        $text = 'پیش خرید';
                        $belance+=$total;
                        $style_color = "style='color:black; '";
                        $amount_amad = $total;
                        $amount_amad = number_format($amount_amad,2);
                    }
                    
                    
                    if($type == '2'){
                        $text = 'مستردی خرید';
                        $belance-=$total;
                        $style_color = "style='color:red; '";
                        $amount_rasid = $total;
                        $amount_rasid = number_format($amount_rasid,2);
                    }
                
                    if($type == 'amad'){
                        $text = 'آمد پول';
                        $belance+=$total;
                         $style_color = "style='color:black;'";
                        $amount_amad = $total;
                        $amount_amad = number_format($amount_amad,2);
                    }
                    if($type == 'raft'){
                        $text = 'رفت پول';
                        $belance -=$total;
                        $style_color = "style='color:red; '";
                        $amount_rasid = $total;
                        $amount_rasid = number_format($amount_rasid,2);
                    }
                    
                
                $correct_total = number_format($total,2);
                $correct_belance = number_format($belance,2);
                ?>
	
<tr <?php echo $style_color;?> >
    <td class="font-weight-bold"><?php echo $id; ?></td>
    <td  class="font-weight-bold"><?php echo $text; ?></td>
    <td class="font-weight-bold"><?php echo $description; ?></td>
    <td class="font-weight-bold"><?php echo $id1; ?></td>
    <td  class="font-weight-bold"><?php echo $amount_amad;?></td>

    <td  class="font-weight-bold"><?php echo $amount_rasid;?></td>
    <td class="font-weight-bold"><?php echo $date_shamsi; ?></td>
    <td hidden="" class="font-weight-bold"><?php echo $name; ?></td>
    <td hidden=""  class="font-weight-bold"><?php echo $type; ?></td>
    <td  class="font-weight-bold"><?php echo $correct_belance; ?></td>

</tr>

        <?php
            }   // end in get recard if not searched
             //end of   search   
            ?>
    </table>
    
    <h3 class="text-center" id="title1" style=" margin-left:75%; margin-top:45px;">گزارشات مجموعی  </h3>
    
    <table class="table table-bordered table-sm" style="direction:rtl;" id="table1">
        <tr>
            <th>ارز</th>
            <th>معاملات اولیه</th>
            <th>مجموع خریداری</th>
            <th>مجموع مستردی</th>
            <th>مجموع آمد پول</th>
            <th>مجموع رسید پول</th>
            <th>معاملات</th>
        </tr>
        
        <?php
        
        ?>
        
        <tr class="font-weight-bold">
            <td><?php echo $cur_name;?></td>
            <td><?php echo $initial_belance;?></td>
            <td><?php echo $c_tot3;?></td>
            <td><?php echo $c_tot4;?></td>
            <td><?php echo $c_amad;?></td>
            <td><?php echo $c_raft;?></td>
            <?php $total=($initial_belance+$tot3+$amad)-($raft + $tot4);
            
            $correct_total = number_format($total,2);
            ?>
            <td style="direction:ltr; float:right;" ><?php echo $correct_total;?></td>
        
        </tr>
    
    </table>
    
    <?php 
    
        if(isset($_GET['searchsubmit'])){
            
            $cust_id = $_GET['id'];
            $query1="select initial_belance  from companies where id='$cust_id'";
                        $result1=mysqli_query($con,$query1);
                        $row1=mysqli_fetch_assoc($result1);
                        $initial_belance=$row1['initial_belance'];
            
            $query2="select sum(total) as tot3 from purchase_list_vu where companey_id='$cust_id' and  date_meladi not BETWEEN '$date1' and '$date2'";
                        $result2=mysqli_query($con,$query2);
                        $row2=mysqli_fetch_assoc($result2);
                        $tot3=$row2['tot3'];
        
           
        
            $query5="select sum(amount) as raft from purchase_reciepts where companey_id='$cust_id' and type = 'raft' and date_meladi not BETWEEN '$date1' and '$date2'";
                        $result5=mysqli_query($con,$query5);
                        $row5=mysqli_fetch_assoc($result5);
                        $raft=$row5['raft'];
                        
            $query7="select sum(amount) as amad from purchase_reciepts where companey_id='$cust_id' and type='amad' and date_meladi not BETWEEN '$date1' and '$date2'";
                        $result7=mysqli_query($con,$query7);
                        $row7=mysqli_fetch_assoc($result7);
                        $amad=$row7['amad'];
        
            
            
           $total=($initial_belance+$tot3+$amad)-($raft);
            
            $correct_total = number_format($total,2); 
    ?>
    <table class="table table-bordered table-sm" style="direction:rtl;">
        
        <tr>
            <td>  حسابات قبلی  </td>
            <td> <?php echo $correct_total;?>  </td>
            
            <td>  معاملات مجموعی  </td>
            <td> <?php echo $total+$belance ;?>  </td>
        
        </tr>
        
    </table>
<?php
        }
    ?>

    
    
    <!-- next and provice buttons -->
<div class="justify-content-center" style="margin-left:500px;" id="nextlast">
<nav aria-label="Page navigation example">
    <ul class="pagination">
            <li  id="first" class="page-item"><a class="page-link" href="?pageNo=1">اولی</a></li>
            <li  id="pre" class="page-item"><a class="page-link" href="<?php if($pageNo <= 1){echo '#'; } else { echo '?pageNo='.($pageNo - 1); }?>">قبلی</a></li>
            
            <li class="page-item"><a class="page-link">
            
            <!--show pageNO -->
            <?php
                    if(@$_GET['pageNo']==true)
                    {
                ?>
                
                <div id="mess" class="alert-light  text-center ">
                <?php
                echo $_GET['pageNo'];    
                ?>
                </div>
                
                <?php
                    }
                ?>
            
            </a></li>
            
            <li id="next" class="page-item"><a class="page-link" href="<?php if($pageNo >= $get_totalPages){echo '#'; } else { echo '?pageNo='.($pageNo + 1); }?>">بعدی</a></li>
            <li  id="last" class="page-item"><a class="page-link" href="?pageNo=<?php echo $get_totalPages; ?>" >آخری</a></li>

    </ul>
</nav>
</div>

    
<?php
include('../home/footer.php');

?>

</div>
</div>


<script>
	
    function visible(){
        
       var x = document.getElementById('print');
        x.style.display ='true';

        
    }
    
    function printData() {
        
        document.getElementById("print").style.visibility = "hidden";
        document.getElementById("nextlast").style.visibility = "hidden";
        document.getElementById("sideone").style.visibility = "hidden";
        document.getElementById("list").style.visibility = "hidden";
        document.getElementById("date1").style.visibility = "hidden";
        document.getElementById("date2").style.visibility = "hidden";
        document.getElementById("table").style.algin = "center";
        document.getElementById("nameh").style.fontSize = "15px";
        document.getElementById("title").style.fontSize = "15px";
        document.getElementById("title1").style.fontSize = "15px";
        
        document.getElementById("table").style.fontSize = "11px";
        document.getElementById("table1").style.fontSize = "11px";

        window.print();

        
        }
    
    $('#print').on('click', function() {
        
          printData();

        })

</script>