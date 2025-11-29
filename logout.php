<?php
// File: logout.php
// Logout script

include 'config.php';

// Destroy all session data
session_destroy();

// Redirect to login page
header("Location: index.php");
exit();
?>