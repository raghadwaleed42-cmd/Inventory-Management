<?php
/**
 * ملف الاتصال المركزي بقاعدة البيانات
 * نظام إدارة المخازن
 */

$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "warehouse_management";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
