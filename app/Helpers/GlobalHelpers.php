<?php

use App\Helpers\Helpers;
use Carbon\Carbon;

if (!function_exists('thai_datetime')) {
    /**
     * แปลงหรือแสดงวันเวลาโซนไทย (Asia/Bangkok)
     * เช่น 27/11/2026 12:05 น.
     */
    function thai_datetime($date = null, bool $withSeconds = false, bool $buddhist = false): string
    {
        if ($date === null) {
            return Helpers::thaiDateTime(Carbon::now('Asia/Bangkok'), $withSeconds, $buddhist);
        }
        return Helpers::thaiDateTime($date, $withSeconds, $buddhist);
    }
}

if (!function_exists('thai_date')) {
    /**
     * แปลงหรือแสดงวันที่โซนไทย (Asia/Bangkok)
     * เช่น 27/11/2026 หรือ 27/11/2569 (หาก buddhist = true)
     */
    function thai_date($date = null, bool $buddhist = false): string
    {
        if ($date === null) {
            return Helpers::thaiDate(Carbon::now('Asia/Bangkok'), $buddhist);
        }
        return Helpers::thaiDate($date, $buddhist);
    }
}

if (!function_exists('thai_date_long')) {
    /**
     * แสดงวันเดือนปีภาษาไทยเต็ม เช่น 27 พฤศจิกายน 2569
     */
    function thai_date_long($date = null, bool $buddhist = true): string
    {
        if ($date === null) {
            return Helpers::thaiDateLong(Carbon::now('Asia/Bangkok'), $buddhist);
        }
        return Helpers::thaiDateLong($date, $buddhist);
    }
}

if (!function_exists('thai_now')) {
    /**
     * วันเวลาปัจจุบันโซนไทย
     */
    function thai_now(string $format = 'd/m/Y H:i น.'): string
    {
        return Helpers::thaiNow($format);
    }
}
