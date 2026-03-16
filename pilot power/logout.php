<?php
require_once __DIR__ . '/includes/auth.php';

session_unset();
session_destroy();
header("Location: /pilot%20power/login.php");
exit;
?>
