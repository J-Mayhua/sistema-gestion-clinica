<?php
require_once __DIR__ . '/../../config/bootstrap.php';
app_session_start();
session_destroy();
header("Location: login_register.php");
exit();
?>
