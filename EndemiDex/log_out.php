<?php
session_start();

// Clear admin session
$_SESSION = [];

// Destroy session
session_destroy();

// Return to homepage
header("Location: home.php");
exit;
?>