<?php

/*
|--------------------------------------------------------------------------
| Web Routes Registry (ศูนย์รวมการจัดการ Route ของระบบ)
|--------------------------------------------------------------------------
|
| ระบบถูกแบ่งแยกไฟล์และการทำงานออกเป็น 3 ส่วนหลักอย่างชัดเจน:
|
| 1. routes/auth.php     -> ระบบเข้าสู่ระบบ/ออกจากระบบ (Authentication: Login & Logout)
| 2. routes/frontend.php -> ส่วนหน้าบ้าน (Frontend Public Portal & News - รูปที่ 1)
| 3. routes/backend.php  -> ส่วนหลังบ้าน (Backend Admin, Dashboard & Management - รูปที่ 2)
|
*/

// 1. ระบบยืนยันตัวตน (Authentication: Login / Logout)
require __DIR__ . '/auth.php';

// 2. ส่วนหน้าบ้าน (Frontend Portal - รูปที่ 1)
require __DIR__ . '/frontend.php';

// 3. ส่วนหลังบ้าน (Backend Dashboard & Admin Management - รูปที่ 2)
require __DIR__ . '/backend.php';
