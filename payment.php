<?php
// Include database configuration
session_start();
include("config/config.php");

// Check if the package ID is provided
if (isset($_GET['id'])) {
    $packageID = $_GET['id'];

    // Fetch package details
    $sql_package = "SELECT * FROM packages WHERE packageID = '$packageID'";
    $result_package = mysqli_query($conn, $sql_package);
    $package = mysqli_fetch_assoc($result_package);
} else {
    echo "Package ID is missing.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Booking Details</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <h1>order summary</h1>

    <p>Package:</p>
    <p>
        <?= htmlspecialchars($package['location']) ?> |
        <?= htmlspecialchars($package['type']) ?> |
        <?= htmlspecialchars($package['duration']) ?>
    </p>




    <!-- <div class="booking-details">
        <h2 class="booking-header">Booking Details</h2>
        <form action="payment_method.php" method="POST" class="rowform" id="bookingForm">
            <label for="package">Package:</label>
            <input type="text" id="package" name="package"
                value="<?= htmlspecialchars($package['location']) ?> | <?= htmlspecialchars($package['type']) ?> | <?= htmlspecialchars($package['duration']) ?>"
                readonly>

            <label for="accommodation">Accommodation:</label>
            <input type="text" id="accommodation" name="accommodation" value="TestAccomodation" readonly>

            <label for="pax">No. of Pax:</label>
            <input type="number" id="pax" name="pax" min="1" required>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="totalPrice">Total Price (Per Pax):</label>
            <input type="text" id="totalPrice" name="totalPrice" value="RM <?= number_format($package['price'], 2) ?>"
                readonly>

            <input type="hidden" name="packageID" value="<?= htmlspecialchars($package['packageID']) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($package['price']) ?>">

            <button type="button" class="submit-button" onclick="showPaymentModal()">Confirm Booking</button>
        </form>
    </div>

    <!-- Payment Method Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Choose Payment Method</h3>
            </div>
            <div class="modal-body">
                <button onclick="redirectToPayment('card')">Pay with Card</button>
                <button onclick="redirectToPayment('paypal')">Pay with PayPal</button>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // Show the payment modal
    function showPaymentModal() {
        document.getElementById('paymentModal').style.display = 'block';
    }

    // Redirect to payment details page based on the method chosen
    function redirectToPayment(method) {
        document.getElementById('paymentModal').style.display = 'none';
        var form = document.getElementById('bookingForm');
        var actionUrl = method === 'card' ? 'payment_card.php' : 'payment_paypal.php';
        form.action = actionUrl;
        form.submit();
    }

    // Close the modal if the user clicks outside of it
    window.onclick = function(event) {
        if (event.target == document.getElementById('paymentModal')) {
            document.getElementById('paymentModal').style.display = 'none';
        }
    }
    </script> -->
</body>

</html>