<form method="post" class="paging d-flex flex-wrap justify-content-between align-items-center shadow-sm rounded-3 bg-light border my-2 py-1 px-2 no_print">
    <div class="d-flex flex-wrap gap-1 my-2 justify-content-between align-items-center">
        <div><button class="btn btn-sm btn-primary" type="submit">نمایش</button></div>
        <div><input type="number" name="row_number" id="row_number" min="1" value="<?php isset($_POST['row_number']) ? print $row_number : print $s_paging; ?>" class="form-control input-sm fw-bold" style="width: 70px;"></div>
        <div><button class="btn btn-sm btn-light" type="button">سطر</button></div>
    </div>
    <div class="d-flex flex-wrap gap-1 my-2 justify-content-between align-items-center">
        <div><button class="btn btn-sm btn-secondary prev_btn" type="button">قبلی</button></div>
        <div><input type="number" name="page_number" id="page_number" min="1" value="<?php isset($_POST['page_number']) ? print $page_number : print 1; ?>" class="form-control input-sm fw-bold" style="width: 70px;"></div>
        <div><button class="btn btn-sm btn-primary next_btn" type="button">بعدی</button></div>
    </div>
</form>