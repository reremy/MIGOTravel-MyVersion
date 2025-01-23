<?php
// Include database configuration and start session
session_start();
include("config/config.php");

// Get the package ID and other details from the reservation page (via POST)
if (isset($_POST['packageID'])) {
    $packageID = $_POST['packageID'];
    $accommodation = $_POST['accommodation'];
    $pax = $_POST['pax'];
    $date = $_POST['date'];
    $totalPrice = $_POST['totalPrice'];
    $price = $_POST['price'];

    // You can fetch more details from the database if necessary
    // Example: fetching package details again for confirmation
    $sql_package = "SELECT * FROM packages WHERE packageID = '$packageID'";
    $result_package = mysqli_query($conn, $sql_package);
    $package = mysqli_fetch_assoc($result_package);
} else {
    echo "Error: Missing booking details.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Payment</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <style>
    .payment-details {
        padding: 20px;
        background-color: #f5f5f5;
    }

    .payment-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .rowform {
        display: flex;
        flex-direction: column;
        gap: 15px;
        max-width: 600px;
        margin: auto;
    }

    .rowform label {
        font-weight: bold;
    }

    .rowform input,
    .rowform select {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .submit-button {
        background-color: #3182ce;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    .submit-button:hover {
        background-color: #2b6cb0;
    }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="payment-details">
        <h2 class="payment-header">Payment Details</h2>
        <form action="payment_process.php" method="POST" class="rowform">
            <label for="package">Package:</label>
            <input type="text" id="package" name="package"
                value="<?= htmlspecialchars($package['location']) ?> | <?= htmlspecialchars($package['type']) ?> | <?= htmlspecialchars($package['duration']) ?>"
                readonly>

            <label for="accommodation">Accommodation:</label>
            <input type="text" id="accommodation" name="accommodation" value="<?= htmlspecialchars($accommodation) ?>"
                readonly>

            <label for="pax">No. of Pax:</label>
            <input type="number" id="pax" name="pax" value="<?= htmlspecialchars($pax) ?>" readonly>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" readonly>

            <label for="totalPrice">Total Price:</label>
            <input type="text" id="totalPrice" name="totalPrice" value="RM <?= number_format($totalPrice, 2) ?>"
                readonly>

            <!-- Payment gateway integration (mock or real) -->
            <label for="payment_method">Select Payment Method:</label>
            <select id="payment_method" name="payment_method" required>
                <option value="credit_card">Credit Card</option>
                <option value="paypal">PayPal</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>

            <button type="submit" class="submit-button">Confirm Payment</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>

</html>

<?php
// Free result set
if (isset($result_package)) {
    mysqli_free_result($result_package);
}
// Close connection
mysqli_close($conn);
?>