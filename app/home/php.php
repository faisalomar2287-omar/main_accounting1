<?php

// Paging ---------------------------------------------------------
$page_number = 1;
$row_number = $s_paging;
if (isset($_POST['row_number']) || isset($_POST['page_number'])) {
    if ($_POST['page_number'] == '' || $_POST['page_number'] < 1) {
        $page_number = 1;
    } else {
        $page_number = $_POST['page_number'];
    }
    if ($_POST['row_number'] == '' || $_POST['row_number'] < 1) {
        $row_number = 1;
    } else {
        $row_number = $_POST['row_number'];
    }
}
$show_row = $row_number * ($page_number - 1);


// Calendar changer -------------------------------------------------
include('../lib/jdf.php');
function toShamsi($date)
{
    $date = explode("-", $date);
    $date = gregorian_to_jalali($date[0], $date[1], $date[2], "-");
    $year = explode("-", $date)[0];
    explode("-", $date)[1] >= 10 ? $month = explode("-", $date)[1] : $month = '0' . explode("-", $date)[1];
    explode("-", $date)[2] >= 10 ? $day = explode("-", $date)[2] : $day = '0' . explode("-", $date)[2];
    return "$year-$month-$day";
}
function toMiladi($date)
{
    $date = explode("-", $date);
    $date = jalali_to_gregorian($date[0], $date[1], $date[2], "-");
    $year = explode("-", $date)[0];
    explode("-", $date)[1] >= 10 ? $month = explode("-", $date)[1] : $month = '0' . explode("-", $date)[1];
    explode("-", $date)[2] >= 10 ? $day = explode("-", $date)[2] : $day = '0' . explode("-", $date)[2];
    return "$year-$month-$day";
}

function my_number_format($result)
{
    if (strpos($result, '.') !== false) {
        $number = explode('.', $result);
        if ($number[1] == '00') {
            return number_format($number[0]);
        } else {
            return number_format($result, 2);
        }
    } else {
        return number_format($result);
    }
}

function dayname($gregorianDate)
{
    // Persian names for days of the week
    $days = array('یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه');

    // Split the Gregorian date
    list($year, $month, $day) = explode('-', $gregorianDate);

    // Calculate the day of the week
    $timestamp = strtotime("$year-$month-$day");
    $dayOfWeek = date('w', $timestamp); // 0 = Sunday, ..., 6 = Saturday

    // Return the Persian name of the day
    return $days[$dayOfWeek];
}

function countDaysBetween($startDate, $endDate)
{
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $difference = $start->diff($end);
    return (int)$difference->format('%r%a'); // %r gives the sign (+/-)
}
