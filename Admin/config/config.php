<?php
$databaseHost = 'localhost';
$databaseUsername = 'root';
$databasePassword = '';
$databaseName = 'migo';
define('BASE_URL', 'http://localhost/MIGOTravel');
define('ADMIN_BASE_URL', 'http://localhost/MIGOTravel/Admin');
define('ADMIN_BASE_PATH', '/Admin');

$conn = mysqli_connect($databaseHost, $databaseUsername,
$databasePassword, $databaseName);

// Check connection
if (mysqli_connect_errno())
{
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

//echo "DB Connection Successful." . "<br>";
?>