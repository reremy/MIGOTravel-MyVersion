<?php
session_start();
$paymentMethod = $_POST['paymentMethod'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
</head>

<body>
    <h2>Enter Payment Details</h2>
    <form action="payment_success.php" method="POST">
        <input type="hidden" name="paymentMethod" value="<?= $paymentMethod ?>">
        <input type="hidden" name="totalPrice" value="<?= $_POST['totalPrice'] ?>">
        <input type="hidden" name="pax" value="<?= $_POST['pax'] ?>">
        <input type="hidden" name="package" value="<?= $_POST['package'] ?>">
        <input type="hidden" name="accommodation" value="<?= $_POST['accommodation'] ?>">

        <?php if ($paymentMethod == 'card'): ?>
        <label for="cardNumber">Card Number:</label>
        <input type="text" name="cardNumber" required>
        <?php elseif ($paymentMethod == 'paypal'): ?>
        <label for="paypalAccount">PayPal Account:</label>
        <input type="email" name="paypalAccount" required>
        <?php endif; ?>

        <button type="submit">Pay</button>
    </form>
</body>

</html>