<?php
// في جهازك (XAMPP) القيم هي:
$host = "localhost";
$user = "root";
$pass = "";
$db   = "alhamra_db";

$conn = mysqli_connect($host, $user, $pass, $db);

// لضمان دعم اللغة العربية
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>