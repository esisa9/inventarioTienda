<?php
require_once'../config/config.php';
//session_start();

if(!isset($_SESSION['id']) || empty($_SESSION['id']))
{
    // Redireccionar si no hay sesión activa
    $url = BASE_URL . '/index.php';
    header("Location: $url");
    exit();
}

$session_id = $_SESSION['id'];

// Incluir clase solo si la sesión es válida
require_once('../class/userClass.php');
$userClass = new userClass();
?>