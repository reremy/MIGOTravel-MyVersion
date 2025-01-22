<?php
/**
 * using mysqli_connect for database connection
 */
$databaseHost = '127.0.0.1'; // Change to 127.0.0.1
$databaseUsername = 'root';
$databasePassword = '';
$databaseName = 'migo';

$url = "http://localhost/MIGOTravel"; 
define('BASE_URL', 'http://localhost/MIGOTRravel/');
define('BASE_PATH', __DIR__);

$conn = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName); 

// Check connection
if (mysqli_connect_errno())
{
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
} 

//echo "DB Connection Successful." . "<br>";
?>
