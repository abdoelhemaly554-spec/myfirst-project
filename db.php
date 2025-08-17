<?php
// عرض الأخطاء أثناء التطوير
ini_set('display_errors', 1);
error_reporting(E_ALL);

// الاتصال بقاعدة البيانات (عدّل الباسورد لو مختلف عندك)
$conn = mysqli_connect('localhost', 'root', 'root', 'win');
if (!$conn) {
    die('DB connect error: ' . mysqli_connect_error());
}
?>