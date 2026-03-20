<?php
// Destroy the session
session_start();
session_unset();
session_destroy();

// Redirect to login.php
header('Location: login.php');
exit();
?>