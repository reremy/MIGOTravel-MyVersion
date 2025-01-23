<?php
// Include database configuration
session_start();
include("config/config.php");

// Check if the package ID is provided
if (isset($_GET['id'])) {
    $packageID = $_GET['id'];

    // Fetch package details
    // Fetch package details with accommodation name
    $sql_package = "SELECT packages.*, accommodations.accommodationName 
                FROM packages 
                JOIN accommodations 
                ON packages.accommodationID = accommodations.accommodationID 
                WHERE packages.packageID = '$packageID'";
    $result_package = mysqli_query($conn, $sql_package);
    $package = mysqli_fetch_assoc($result_package);
} else {
    echo "Package ID is missing.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if userID exists in the session
    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];
        $packageID = $_POST['packageID'];
        $tripDate = $_POST['date'];
        $status = 'Pending'; // Default status is "Pending"

        // Insert into reservations table
        $sql_insert = "INSERT INTO reservations (userID, packageID, tripDate, status) VALUES ('$userID', '$packageID', '$tripDate', '$status')";

        if (mysqli_query($conn, $sql_insert)) {
            // Redirect to a success page or display a success message
            header("Location: payment.php");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "User is not logged in. Please log in to book a package.";
    }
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
    <style>
    .booking-details {
        padding: 20px;
        background-color: #f5f5f5;
    }

    .booking-header {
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

    <div class="booking-details">
        <h2 class="booking-header">Booking Details</h2>

        <form action="payment_test.php?id=<?= htmlspecialchars($packageID) ?>" method="POST" class="rowform">
            <label for="package">Package:</label>
            <input type="text" id="package" name="package"
                value="<?= htmlspecialchars($package['packageName']) ?> | <?= htmlspecialchars($package['location']) ?> | <?= htmlspecialchars($package['type']) ?> | <?= htmlspecialchars($package['duration']) ?>"
                readonly>

            <label for="accommodation">Accommodation:</label>
            <input type="text" id="accommodation" name="accommodation"
                value="<?= htmlspecialchars($package['accommodationName']) ?>" readonly>


            <label for=" pax">No. of Pax:</label>
            <input type="number" id="pax" name="pax" min="1" required>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="totalPrice">Total Price (Per Pax):</label>
            <input type="text" id="totalPrice" name="totalPrice" value="RM <?= number_format($package['price'], 2) ?>"
                readonly>

            <input type="hidden" name="packageID" value="<?= htmlspecialchars($package['packageID']) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($package['price']) ?>">

            <button type="submit" class="submit-button">Confirm Booking</button>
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