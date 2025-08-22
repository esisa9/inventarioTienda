<?php
// Verifica si no hay una sesión activa, y si es así, la inicia.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/* Configuracion base de datos */
define('SERVER', 'localhost');
define('PORT', '3306');
define('USERNAME', 'root');
define('PASSWORD', '');
define('DATABASE', 'inventario');
define("BASE_URL", "http://localhost/inventarioTienda"); 

function getDB() 
{
    $dbhost=SERVER;
    $dbport=PORT;
    $dbuser=USERNAME;
    $dbpass=PASSWORD;
    $dbname=DATABASE;
    try
    {
        $dbConnection = new PDO("mysql:host=$dbhost;port=$dbport;dbname=$dbname", $dbuser, $dbpass); 
        $dbConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $dbConnection;
    }
    catch (PDOException $e)
    {
        error_log ('Error de conexión a la base de datos: ' . $e->getMessage());
        return null;
    }
}
?>

