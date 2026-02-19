<?php
/**
 * إعدادات الاتصال بقاعدة البيانات - وكالة الغزالي للسفريات والسياحة
 */

// إعدادات البيئة المحلية
$host = '127.0.0.1';
$db   = 'alghazali_seo';
$user = 'alghazali_user';
$pass = 'password123';

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
