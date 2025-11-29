<?php
// File: includes/auth_admin.php
// Admin authentication check

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
?>