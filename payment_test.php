<?php
// Include database configuration
session_start();
include("config/config.php");

// Check if the package ID is provided via POST
if (isset($_POST['packageID'])) {
    $packageID = $_POST['packageID'];

    // Fetch package details
    $sql_package = "SELECT * FROM packages WHERE packageID = '$packageID'";
    $result_package = mysqli_query($conn, $sql_package);
    $package = mysqli_fetch_assoc($result_package);

    if (!$package) {
        echo "Package not found.";
        exit;
    }
} else {
    echo "Package ID is missing.";
    exit;
}

if (isset($_GET['accommodationID']) && is_numeric($_GET['accommodationID'])) {
    $accommodationID = intval($_GET['accommodationID']);

    // Fetch accommodation name based on accommodationID
    $sql_accommodation = "SELECT accommodationName FROM accommodations WHERE accommodationID = $accommodationID";
    $result_accommodation = mysqli_query($conn, $sql_accommodation);

    if ($result_accommodation && mysqli_num_rows($result_accommodation) > 0) {
        $accommodation = mysqli_fetch_assoc($result_accommodation);
        $accommodationName = $accommodation['accommodationName'];
    } else {
        $accommodationName = 'Accommodation not found';
    }
} else {
    echo "<p>Error: Accommodation ID is missing or invalid. Please go back and select an accommodation.</p>";
    exit;
}

// Generate a booking number
$bookingNumber = strtoupper(uniqid("BK"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Order Summary</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
    .order-summary {
        padding: 20px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        max-width: 600px;
        margin: auto;
        border-radius: 10px;
    }

    .order-summary h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .order-summary label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .order-summary .detail {
        display: flex;
        justify-content: space-between;
        /* Distribute label and span to opposite sides */
        align-items: center;
        /* Vertically align items */
        margin-bottom: 15px;
        font-size: 16px;
        /* Adjust font size as needed */
    }

    .order-summary .detail label {
        font-weight: bold;
        margin-right: 10px;
        /* Add some spacing between label and value */
        flex: 1;
        /* Allow the label to take up some space */
    }

    .order-summary .detail span {
        flex: 1;
        /* Allow the value to take up some space */
        text-align: right;
        /* Align the value to the right */
    }

    .payment-options {
        margin-top: 20px;
    }

    .payment-options label {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .payment-options input[type="radio"] {
        margin-right: 10px;
    }

    .pay-button {
        background-color: #3182ce;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    .pay-button:hover {
        background-color: #2b6cb0;
    }

    /* Style for loading screen */
    .loading-message {
        text-align: center;
        font-size: 18px;
        margin-top: 20px;
    }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="order-summary">
        <h2>Order Summary</h2>

        <div class="detail">
            <label>Booking Number:</label>
            <span><?= htmlspecialchars($bookingNumber) ?></span>
        </div>

        <div class="detail">
            <label>Package Name:</label>
            <span><?= htmlspecialchars($package['packageName']) ?></span>
        </div>

        <div class="detail">
            <label>Accommodation Name:</label>
            <span><?= htmlspecialchars($accommodationName ?? 'N/A') ?></span>
        </div>

        <div class="detail">
            <label>Number of Pax:</label>
            <span><?= htmlspecialchars($_POST['pax'] ?? 1) ?></span>
        </div>

        <div class="detail">
            <label>Price per Pax (in RM):</label>
            <span>RM <?= number_format($package['price'], 2) ?></span>
        </div>

        <div class="detail">
            <label>Total Price (in RM):</label>
            <span>RM <?= number_format(($package['price'] * ($_POST['pax'] ?? 1)), 2) ?></span>
        </div>

        <br>
        <form action="payment_test.php" method="POST" class="payment-options" id="payment-form">
            <input type="hidden" name="bookingNumber" value="<?= htmlspecialchars($bookingNumber) ?>">
            <input type="hidden" name="packageID" value="<?= htmlspecialchars($package['packageID']) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($package['price']) ?>">
            <input type="hidden" name="totalPrice"
                value="<?= htmlspecialchars($package['price'] * ($_POST['pax'] ?? 1)) ?>">
            <input type="hidden" name="pax" value="<?= htmlspecialchars($_POST['pax'] ?? 1) ?>">

            <label for="payment-method">How would you like to pay?</label>

            <label>
                <input type="radio" name="paymentMethod" value="Card" checked onclick="showPaymentForm('Card')"> Card
            </label>

            <label>
                <input type="radio" name="paymentMethod" value="PayPal" onclick="showPaymentForm('PayPal')"> PayPal
            </label>

            <!-- Dynamic payment details form -->
            <div id="card-details" class="payment-details">
                <label for="cardHolder">Card Holder Name:</label>
                <input type="text" name="cardHolder" id="cardHolder" required>

                <label for="cardNumber">Card Number:</label>
                <input type="text" name="cardNumber" id="cardNumber" required>
            </div>

            <div id="paypal-details" class="payment-details" style="display: none;">
                <label for="recipientEmail">Recipient's PayPal Email:</label>
                <input type="email" name="recipientEmail" id="recipientEmail" required>
            </div>
            <br>
            <button type="button" class="pay-button" id="proceed-to-payment" onclick="startPaymentProcess()"
                disabled>Proceed to Payment</button>
        </form>

        <!-- Fake loading message -->
        <div id="loading-message" class="loading-message" style="display: none;">Payment is undergoing...</div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // Function to show payment form based on the selected payment method
    function showPaymentForm(paymentMethod) {
        // Hide both forms initially
        document.getElementById('card-details').style.display = 'none';
        document.getElementById('paypal-details').style.display = 'none';

        // Show the selected form
        if (paymentMethod === 'Card') {
            document.getElementById('card-details').style.display = 'block';
        } else if (paymentMethod === 'PayPal') {
            document.getElementById('paypal-details').style.display = 'block';
        }

        // Re-check if the form is filled out
        checkFormCompletion();
    }

    // Function to check if required fields are filled out
    function checkFormCompletion() {
        const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
        const proceedButton = document.getElementById('proceed-to-payment');

        let isFormComplete = false;

        if (paymentMethod === 'Card') {
            const cardHolder = document.getElementById('cardHolder').value.trim();
            const cardNumber = document.getElementById('cardNumber').value.trim();
            isFormComplete = cardHolder !== '' && cardNumber !== '';
        } else if (paymentMethod === 'PayPal') {
            const recipientEmail = document.getElementById('recipientEmail').value.trim();
            isFormComplete = recipientEmail !== '';
        }

        // Enable or disable the proceed button
        proceedButton.disabled = !isFormComplete;
    }

    // Validate the form on input change
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', checkFormCompletion);
    });

    function startPaymentProcess() {
        // Show loading message
        document.getElementById('loading-message').style.display = 'block';

        // Hide the payment form to avoid multiple submissions
        document.getElementById('payment-form').style.display = 'none';

        // Fake delay (simulate payment processing)
        setTimeout(() => {
            // After delay, show success message and redirect
            document.getElementById('loading-message').textContent = "Payment is successful!";
            setTimeout(() => {
                window.location.href = "myReservation.php?payment=success"; // Redirect after 1 second
            }, 1000);
        }, 3000); // Fake delay of 3 seconds
    }
    </script>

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