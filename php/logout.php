<?php
include_once '../config/config.php'; 

session_start();

if (isset($_SESSION['id'])) {
    $_SESSION = [];
    session_unset();
    session_destroy();
}

header("Location: ../index.php");
exit();
?>