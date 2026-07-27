<!DOCTYPE html>
<html>
<head></head>
    <body>
    <button id="btn">hover</button>
        <script src="jquery-3.4.1.min.js"></script>
        <script src="sweetalert2.all.min.js"></script>
        <script>
        $('#btn').on('click',function(){
            swal.fire({
                type: 'success',
                title: 'اخطاریه',
                text: 'به موفقیت اضافه شد!'
            })
        })
        </script>
    
    
    </body>
</html>







<!--message box-->
<script src="../../assets/sweetalert/jquery-3.4.1.min.js"></script>
        <script src="../../assets/sweetalert/sweetalert2.all.min.js"></script> 
<script>
    $('.btn-delete').on('click', function(e) {
                        e.preventDefault();
                        const href = $(this).attr('href')
                        
                        swal.fire({
                            title: 'آیا مطمین هستید؟',
                            text: 'این مصرف حذف خواهد شد',
                            type: 'warning',
                            showCancelButton: true,
                            cancelButtonText: 'لغو',
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'حذف',
                            

                            
                        }) .then((result) =>{
                                 if(result.value){
                            document.location.href = href;
                            
                        }
                     })

    })
</script>