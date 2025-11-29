<?php
// File: includes/auth_cashier.php
// Cashier authentication check

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'cashier') {
    header("Location: ../index.php");
    exit();
}
?>