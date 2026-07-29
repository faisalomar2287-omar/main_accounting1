<?php
session_start();
$_SESSION['title'] = 'بررسی';
include('../home/menu.php');


$from_date = toShamsi(date('Y-m-d'));
$to_date = toShamsi(date('Y-m-d'));
if (isset($_POST['filter'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
}

?>
<div class="box">

    <form class="modal fade overflow-auto" id="filter" method="post">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-light px-2">
                <h5 class="d-flex gap-2 pt-4 ps-2">
                    <div><i class="fa-solid fa-filter"></i></div>
                    <div class="brand_color">فلتر</div>
                </h5>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $from_date; ?>" class="form-control ltr" placeholder="" id="from_date" name="from_date" required>
                            <label for="from_date">از تاریخ</label>
                        </div>
                        <div class="form-floating col-6 my-1">
                            <input type="text" value="<?php echo $to_date; ?>" class="form-control ltr" placeholder="" id="to_date" name="to_date" required>
                            <label for="to_date">الی تاریخ</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="edit_modal_footer pb-3 text-center d-flex gap-2 justify-content-center">
                    <div><button type="submit" class="fit-content btn btn-sm btn-primary" name="filter">نمایش</button></div>
                    <div><button type="button" class="fit-content btn btn-sm btn-secondary" data-bs-dismiss="modal">لغو</button></div>
                </div>
            </div>
        </div>
    </form>

    <div class="modal fade" id="details" tabindex="-1" aria-labelledby="details" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="fs-3 text-center container">جزئیات جدول</div>
                </div>
                <div class="modal-body" id="modal-body">

                </div>
                <div class="d-flex justify-content-center w-25  align-items-center mb-3">
                    <div class="btn btn-danger col-1" data-bs-dismiss="modal">Close</div>
                </div>
            </div>
        </div>
    </div>



    <div class="d-flex flex-wrap justify-content-between align-items-start">
        <h5 class="d-flex align-items-center gap-2">
            <div><i class="fa-solid fa-layer-group"></i></div>
            <div class="Pinar brand_color">بررسی</div>
        </h5>
        <div class="row">
            <div class="form-floating col-4 my-1">
                <input type="text" class="form-control form-control-sm" placeholder="...جستجو به اساس آیدی" id="idSearch" name="idSearch">
                <label for="idSearch">جستجو به اساس آیدی</label>
            </div>
            <div class="form-floating col-4 my-1">
                <input type="text" class="form-control form-control-sm" placeholder="...جستجو به اساس جدول" id="tableSearch" name="tableSearch">
                <label for="tableSearch">جستجو به اساس جدول</label>
            </div>
            <div class="form-floating col-4 my-1 container justify-content-center">
                <input type="text" class="form-control form-control-sm" placeholder="...جستجو به اساس شخص" id="userSearch" name="userSearch">
                <label for="userSearch">جستجو به اساس شخص</label>
            </div>
            <div class="form-floating col-4 my-1 container justify-content-center">
                <select name="crud_type" id="crud_type" class="form-select">
                    <!-- <option value="" disabled selected>نوعیت</option> -->
                    <option value="">همه</option>
                    <option value="0">ویرایش</option>
                    <option value="1">حذفیات</option>
                </select>
                <label for="crud_type">جستجو به اساس نوعیت</label>
            </div>
        </div>
        <div class="d-flex gap-1 mb-2 no_print">
            <div><input type="button" class="btn btn-sm btn-warning" onclick="print();" value="چاپ"></div>
            <div><input type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#filter" value="فلتر"></div>
        </div>
    </div>
    <!-- <img src='../../assets/image/dropdown.png' style='width:40px; cursor:pointer;' class='all_toggle all_open_img' onclick='openContainerAll(this)' >
    <img src='../../assets/image/dropup.png' style='width:40px; cursor:pointer;' class='all_toggle all_close_img' onclick='closeContainerAll(this)'  > -->



    <div class="container mt-2 shadow-sm rounded-3 bg-light border p-3">


        <!-- <table class="table text-center brand_color">
            <tr>
                <th>آیدی</th>
                <th>جدول</th>
                <th> آیدی ویرایش</th>
                <th>مقادیر</th>
                <th>تاریخ ویرایش</th>
                <th>توسط</th>
                <th>جزئیات</th>
            </tr>
            <tbody class="tbody">
            </tbody>
        </table> -->
        <i class="fas fa-angle-up all_toggle all_close_img" onclick="closeContainerAll(this)" style="font-size: 20px; cursor: pointer;" id="globalToggle"></i>
        <i class="fas fa-angle-down all_toggle all_open_img" onclick="openContainerAll(this)" style="font-size: 20px; cursor: pointer;" id="globalToggle"></i>
        <div class="container data_container mb-3">

        </div>
    </div>
    <div class="w-100 position-sticky bottom-0 container-fluid"><?php include '../home/paging.php'; ?></div>
    <?php include('../home/footer.php'); ?>

</div>

<script>
    $(document).ready(function() {

        const ajax =  $.ajax({
            type: 'POST',
            url: 'select_auditing_2.php',
            data: {
                row_number: $("#row_number").val(),
                page_number: $("#page_number").val(),
                idSearch: $("#idSearch").val(),
                tableSearch: $("#tableSearch").val(),
                userSearch: $("#userSearch").val(),
                name: "All"
            },
            success: function(data) {
                // console.log(data);
                $(".data_container").html(data);
                initial();
            }
        })

        $("#idSearch, #tableSearch, #userSearch, #crud_type").on("input", function() {
            if($("#crud_type") == -1){
                ajax;
            }else{
                ajax = $.ajax({
                    type: 'POST',
                    url: 'select_auditing_2.php',
                    data: {
                        row_number: $("#row_number").val(),
                        page_number: $("#page_number").val(),
                        idSearch: $("#idSearch").val(),
                        tableSearch: $("#tableSearch").val(),
                        crud_type: $("#crud_type").val(),
                        userSearch: $("#userSearch").val(),
                        name: "All"
                    },
                    success: function(data) {
                        $(".data_container").html(data);
                        initial();
                    }
                })
            }
        })


        // $(document).on("click", ".row_id", function() {
        //     var id = $(this).attr("value").split(",").valueOf()[1];
        //     var table_name = $(this).attr("value").split(",").valueOf()[0];
        //     console.log(id);
        //     $.ajax({
        //         type: 'POST',
        //         url: 'select_auditing_2.php',
        //         data: {
        //             edit_id: id,
        //             table_name:table_name,
        //             name:""
        //         },
        //         success: function(data) {
        //             $("#modal-body").html(data);
        //             initial();
        //         }
        //     })
        // })

        $(document).on('click', '.toggle-btn', function(e) {
            e.stopPropagation();
            let $border = $(this).closest('.border');
            let $cardBody = $border.find('.card-body');
            $cardBody.slideToggle(500, function() {
                $border.find('.close_img, .open_img').toggle();
            });
        });

        // $(document).on('click', '.all_toggle', function() {
        //     let $tables = $(".card-body");
        //     let border = $(this).closest(".border").find(".border");
        //     border.css("padding", "0 !important");
        //     $tables.toggle();
        //     $('.close_img, .open_img').toggle();
        //     // console.log($(".table").toggle());

        // });
    });

    function initial() {
        $(".open_img").hide();
        $('.all_open_img').hide();
    }

    function openContainer(el) {
        $(el).closest('.border').find('.open_img').show();
        $(el).closest('.border').find('.close_img').hide();
    }

    function closeContainer(el) {
        $(el).closest('.border').find('.open_img').hide();
        $(el).closest('.border').find('.close_img').show();
    }

    function toggleContainer(el) {
        $(el).closest('.border').find('.open_img').toggle();
        $(el).closest('.border').find('.close_img').toggle();
    }

    function openContainerAll() {
        // let tables = $(".card-body");
        // tables.show();
        // $('.all_open_img').hide();
        // $('.all_close_img').show();
        // $('.open_img').hide();
        // $('.close_img').show();

        $('.card-body').slideDown(500, function() {
            $('.close_img').show();
            $('.open_img').hide();
            $('.all_open_img').hide();
            $('.all_close_img').show();
        });
    }

    function closeContainerAll() {
        // let tables = $(".card-body");
        // tables.hide();
        // $('.all_open_img').show();
        // $('.all_close_img').hide();
        // $('.open_img').show();
        // $('.close_img').hide();

        $('.card-body').slideUp(300, function() {
            $('.close_img').hide();
            $('.open_img').show();
            $('.all_open_img').show();
            $('.all_close_img').hide();
        });
    }
</script>
    <?php include('../home/footer.php'); ?>

</body>

</html>