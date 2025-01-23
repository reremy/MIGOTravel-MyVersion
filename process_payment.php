<?php
session_start();
include("config/config.php");

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Extract submitted data
    $bookingNumber = $_POST['bookingNumber'] ?? '';
    $packageID = $_POST['packageID'] ?? '';
    $price = $_POST['price'] ?? 0;
    $totalPrice = $_POST['totalPrice'] ?? 0;
    $pax = $_POST['pax'] ?? 1;
    $paymentMethod = $_POST['paymentMethod'] ?? '';

    // Validate basic fields
    if (empty($bookingNumber) || empty($packageID) || empty($paymentMethod)) {
        die("Invalid form submission.");
    }

    // Check payment method and display respective form
    if (!isset($_POST['paymentDetailsSubmitted'])) {
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        padding: 20px;
    }

    .payment-form {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        max-width: 400px;
        margin: 0 auto;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .payment-form h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .payment-form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .payment-form input[type="text"],
    .payment-form input[type="number"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .payment-form button {
        background-color: #3182ce;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    .payment-form button:hover {
        background-color: #2b6cb0;
    }
    </style>
</head>

<body>
    <div class="payment-form">
        <h2>Payment Details</h2>
        <form action="process_payment.php" method="POST">
            <?php if ($paymentMethod === 'Card'): ?>
            <label for="cardName">Card Holder Name:</label>
            <input type="text" id="cardName" name="cardName" required>

            <label for="cardNumber">Card Number:</label>
            <input type="text" id="cardNumber" name="cardNumber" required>
            <?php elseif ($paymentMethod === 'PayPal'): ?>
            <label for="recipientEmail">Recipient's Email:</label>
            <input type="text" id="recipientEmail" name="recipientEmail" required>
            <?php endif; ?>

            <input type="hidden" name="paymentDetailsSubmitted" value="true">
            <input type="hidden" name="bookingNumber" value="<?= htmlspecialchars($bookingNumber) ?>">
            <input type="hidden" name="packageID" value="<?= htmlspecialchars($packageID) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
            <input type="hidden" name="totalPrice" value="<?= htmlspecialchars($totalPrice) ?>">
            <input type="hidden" name="pax" value="<?= htmlspecialchars($pax) ?>">
            <input type="hidden" name="paymentMethod" value="<?= htmlspecialchars($paymentMethod) ?>">

            <button type="submit">Proceed to Payment</button>
        </form>
    </div>
</body>

</html>
<?php
        exit;
    } else {
        // Simulate payment processing and redirect
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment</title>
    <style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
    }

    .loading {
        text-align: center;
    }

    .spinner {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3182ce;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
    </style>
</head>

<body>
    <div class="loading">
        <div class="spinner"></div>
        <p>Processing your payment...</p>
    </div>
    <script>
    setTimeout(() => {
        window.location.href = "myReservations.php";
    }, 3000); // 3-second delay
    </script>
</body>

</html>
<?php
        // Save reservation to database
        $sql = "INSERT INTO reservations (bookingID, packageID, pax, bookingDate) 
                VALUES ('$bookingNumber', '$packageID', '$pax', NOW())";
        mysqli_query($conn, $sql);

        exit;
    }
} else {
    die("Invalid access.");
}
?>