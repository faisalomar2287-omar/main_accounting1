<script>
    // menu --------------------------------
    $('.open_menu').click(function() {
        $(this).hide();
        $('.close_menu').show();

        $('.close_menu').animate({
            rotate: '180deg'
        }, 200);
        $('.close_menu').animate({
            rotate: '0deg'
        }, 1);

        $('.side_bar').animate({
            right: '0px'
        }, 200);
        if ($(window).width() > 1000) {
            $('.box').animate({
                padding: '65px 245px 20px 20px'
            }, 200);
        } else {
            $('.bg_mask').fadeIn(200);
        }
    })

    $('.close_menu').click(function() {
        close_menu();
    })

    function close_menu() {
        $('.close_menu').hide();
        $('.open_menu').show();
        $('.open_menu').animate({
            rotate: '-180deg'
        }, 200);
        $('.open_menu').animate({
            rotate: '0deg'
        }, 1);
        $('.side_bar').animate({
            right: '-260px'
        }, 200);
        if ($(window).width() > 1000) {
            $('.box').animate({
                padding: '65px 20px 20px 20px'
            }, 200);
        } else {
            $('.bg_mask').fadeOut(200);
        }
    }

    $('.main_menu').click(function() {
        $('.sub_menu').not($(this).children('.sub_menu')).slideUp(200);
        $(this).children('.sub_menu').slideToggle(200);
    });

    // paging --------------------------------
    $('.prev_btn').click(function() {
        $('#page_number').val(Number($('#page_number').val()) - 1);
        $(".paging").submit();
    })
    $('.next_btn').click(function() {
        $('#page_number').val(Number($('#page_number').val()) + 1);
        $(".paging").submit();
    })

    // wehnchange event ---------------------------
    function whenchange(targetSelector, Callback) {
        const targetElement = document.querySelector(targetSelector);
        const observer = new MutationObserver((mutationsList, observer) => {
            for (let mutation of mutationsList) {
                if (mutation.type === 'childList') {
                    Callback();
                }
            }
        });
        observer.observe(targetElement, {
            childList: true
        });
    }

    // other ------------------------------
    function number_format(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function removeDotZero(number) {
        var n = (number.toFixed(2)).split('.');
        if (n[1] == '00') {
            return n[0];
        } else {
            return number.toFixed(2);
        }
    }


    // copy link ---------------------------------
    $(document).on('click', '#copy_btn', function() {
        var url = window.location.href;
        url = url.split('?');
        var id = btoa('customer_id=' + $("#copy_text").val());
        link = url[0].replace('general', 'send_link') + "?id=" + id;
        copyToClipboard(link);
        $('#copy_btn div').fadeIn();
        setTimeout(function() {
            $('#copy_btn div').fadeOut();
        }, 500)
    })

    function copyToClipboard(text) {
        // Create a new textarea element to temporarily hold the text
        const textarea = document.createElement('textarea');
        textarea.value = text;

        // Append the textarea to the DOM
        document.body.appendChild(textarea);

        // Select and copy the text
        textarea.select();
        document.execCommand('copy');

        // Remove the textarea from the DOM
        document.body.removeChild(textarea);
    }

    //myBar -------------------------------------
    if ($('.set_bar').length) {
        whenchange('.set_bar', function() {

            //  height: 250px;     ---->    height of bar

            var max = $('#max').val();

            for (var i = 1; i <= 12; i++) {
                var bar = $('.set_bar > div:nth-child(' + i + ') > div:nth-child(2)').text();
                if (bar == 0) {
                    bar = 0;
                } else {
                    bar = (bar * 250 / max);
                    bar <= 1 ? bar = 2 : bar;
                }
                $('.set_bar > div:nth-child(' + i + ') > div:first-child').animate({
                    'height': bar + 'px'
                }, 1000);
                number_animation('.set_bar > div:nth-child(' + i + ') > div:nth-child(2)');
            }

        });
    }

    function number_animation(selector) {
        var number = $(selector).text();
        $(selector).text(0);

        var n = 0;
        var a = setInterval(function() {
            if (n >= number) {
                clearInterval(a);
                $(selector).text(number_format(number));
            } else {
                $(selector).text(number_format(n));
            }
            n += Number((number / 200).toFixed(0));
        }, 1);
    }


    // barcode -------------------------------
    function generateBarcode(get, set) {

        JsBarcode(set, get, {
            format: "CODE128",
            lineColor: "#000",
            background: "#fff",
            width: 2,
            height: 80,
            displayValue: true,
            fontSize: 12,
            margin: 0
        });
    }

    // exportTablesToCSV -----------------------------------------
    function exportTablesToCSV({
        tables,
        filename = 'گزارشات.csv',
        emptyRowsAtStart = 0,
        emptyColsAtStart = 0,
        spaceBetweenTables = 2
    }) {
        let csvRows = [];

        // Helper function to check if element is visible
        function isVisible(element) {
            const style = window.getComputedStyle(element);
            return style.display !== 'none' &&
                style.visibility !== 'hidden' &&
                style.opacity !== '0' &&
                element.offsetWidth > 0 &&
                element.offsetHeight > 0;
        }

        // ردیف‌های خالی ابتدای فایل
        for (let i = 0; i < emptyRowsAtStart; i++) {
            csvRows.push('');
        }

        tables.forEach((tableConfig, tableIndex) => {
            const table = document.querySelector(tableConfig.selector);
            if (!table) return;

            const skipLast = tableConfig.skipLastColumns || 0;
            const skipHidden = tableConfig.skipHidden !== false; // Default: true

            for (let row of table.rows) {
                // Skip hidden rows
                if (skipHidden && !isVisible(row)) {
                    continue;
                }

                let rowData = [];

                // خواندن سلول‌ها + پشتیبانی colspan
                for (let cell of row.cells) {
                    // Skip hidden cells
                    if (skipHidden && !isVisible(cell)) {
                        continue;
                    }

                    let colspan = cell.colSpan || 1;

                    let text = cell.innerText
                        .replace(/\r?\n|\r/g, ' ')
                        .replace(/"/g, '""')
                        .trim();

                    // سلول اصلی
                    rowData.push(`"${text}"`);

                    // شبیه‌سازی colspan (only for visible cells)
                    for (let i = 1; i < colspan; i++) {
                        rowData.push('""');
                    }
                }

                // Skip empty rows if needed
                if (rowData.length === 0 && tableConfig.skipEmptyRows) {
                    continue;
                }

                // حذف ستون‌های عملیاتی (سمت چپ منطقی جدول)
                if (skipLast > 0) {
                    rowData.splice(-skipLast);
                }

                // RTL → ستون‌ها را برعکس کن
                rowData.reverse();

                // ستون‌های خالی ابتدای ظاهری (سمت راست Excel)
                for (let i = 0; i < emptyColsAtStart; i++) {
                    rowData.unshift('""');
                }

                csvRows.push(rowData.join(','));
            }

            // فاصله بین تیبل‌ها
            if (tableIndex < tables.length - 1) {
                for (let i = 0; i < spaceBetweenTables; i++) {
                    csvRows.push('');
                }
            }
        });

        downloadCSV(csvRows.join('\n'), filename);
    }

    function downloadCSV(content, filename) {
        const BOM = '\uFEFF'; // فارسی
        const blob = new Blob([BOM + content], {
            type: 'text/csv;charset=utf-8;'
        });

        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>