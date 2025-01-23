<?php
session_start();

// Simulate a fake loading process with a delay
sleep(3); // Fake loading time (3 seconds)

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
</head>

<body>
    <h2>Payment Successful</h2>
    <p>Your payment was completed successfully.</p>

    <p>Redirecting to your booking details...</p>

    <meta http-equiv="refresh" content="2;url=dashboard.php">
</body>

</html>