<?php
// قراءة ملف كامل
$content = file_get_contents('file.txt');

// قراءة سطر بسطر
$lines = file('file.txt', FILE_IGNORE_NEW_LINES);

// فتح ملف للقراءة
$handle = fopen('file.txt', 'r');
if ($handle) {
    while (($line = fgets($handle)) !== false) {
        // معالجة السطر
    }
    fclose($handle);
}

// الكتابة في ملف (استبدال المحتوى)
file_put_contents('file.txt', 'محتوى جديد');

// إضافة محتوى دون حذف القديم
file_put_contents('file.txt', "\nمحتوى إضافي", FILE_APPEND);

// الكتابة باستخدام fopen
$handle = fopen('file.txt', 'w');
fwrite($handle, 'محتوى');
fclose($handle); 

// الطابع الزمني UNIX
$timestamp = time();

// التاريخ الحالي بصيغة نصية
echo date('Y-m-d H:i:s'); // 2024-01-15 14:30:00

// تفصيل الوقت الحالي كمصفوفة
$timeArray = getdate();

// تفصيل الوقت محلياً
$localTime = localtime();

$timestamp = time();

// التنسيق الأساسي
echo date('Y-m-d H:i:s', $timestamp); // 2024-01-15 14:30:00
echo date('d/m/Y', $timestamp);        // 15/01/2024

// اليوم والشهر
echo date('l', $timestamp); // Monday (اليوم بالأنجليزية)
echo date('F', $timestamp); // January (الشهر بالأنجليزية)

// بتنسيق 12 ساعة
echo date('h:i:s A', $timestamp); // 02:30:00 PM

// ضبط المنطقة الزمنية في ملف php.ini
// date.timezone = "Asia/Riyadh"

// ضبط المنطقة زمنياً في الكود
date_default_timezone_set('Asia/Riyadh');

// الحصول على المنطقة الزمنية الحالية
echo date_default_timezone_get();
?>