<?php
/**
 * التحقق من الجلسة وصلاحية الوصول
 * $required_role: 'admin' أو 'employee' أو null (أي مستخدم مسجّل)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login($required_role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($required_role !== null && $_SESSION['role'] !== $required_role) {
        header("Location: login.php");
        exit();
    }
}
