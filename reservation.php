<?php
session_start();
include("config/config.php");

// Check if the package ID and accommodation ID are provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $packageID = intval($_GET['id']);
} else {
    echo "<p>Error: Package ID is missing or invalid. Please go back and select a package.</p>";
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $packageID = intval($_GET['id']);
} else {
    echo "<p>Error: Package ID is missing or invalid. Please go back and select a package.</p>";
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

// Fetch package details
$sql_package = "SELECT packages.*, accommodations.accommodationName 
                FROM packages 
                LEFT JOIN accommodations 
                ON packages.accommodationID = accommodations.accommodationID 
                WHERE packages.packageID = $packageID";
$result_package = mysqli_query($conn, $sql_package);

if ($result_package && mysqli_num_rows($result_package) > 0) {
    $package = mysqli_fetch_assoc($result_package);
} else {
    echo "<p>Error: Package not found. Please go back and select a valid package.</p>";
    exit;
}

/// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];
        $packageID = $_POST['packageID'];
        $accommodationID = $_POST['accommodationID']; // Now also passing accommodationID
        $tripDate = $_POST['date'];
        $status = 'Pending';

        $sql_insert = "INSERT INTO reservations (userID, packageID, accommodationID, tripDate, status) 
                       VALUES ('$userID', '$packageID', '$accommodationID', '$tripDate', '$status')";

        if (mysqli_query($conn, $sql_insert)) {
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
        body {
            font-family: 'Raleway', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .booking-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }

        .booking-header {
            text-align: center;
            color: #333;
        }

        .rowform {
            display: flex;
            flex-direction: column;
        }

        label {
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .submit-button {
            background-color: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .submit-button:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="booking-details">
        <h2 class="booking-header">Booking Details</h2>

        <form action="payment_test.php?id=<?= htmlspecialchars($packageID) ?>&accommodationID=<?= htmlspecialchars($accommodationID) ?>" method="POST" class="rowform">
            <label for="package">Package:</label>
            <input type="text" id="package" name="package"
                   value="<?= htmlspecialchars($package['packageName'] ?? 'N/A') ?> | <?= htmlspecialchars($package['location'] ?? 'N/A') ?> | <?= htmlspecialchars($package['type'] ?? 'N/A') ?> | <?= htmlspecialchars($package['duration'] ?? 'N/A') ?>"
                   readonly>

            <label for="accommodation">Accommodation:</label>
            <input type="text" id="accommodation" name="accommodation"
                   value="<?= htmlspecialchars($accommodationName ?? 'N/A') ?>" readonly> <!-- Use accommodationName fetched earlier -->

            <label for="pax">No. of Pax:</label>
            <input type="number" id="pax" name="pax" min="1" required>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="totalPrice">Total Price (Per Pax):</label>
            <input type="text" id="totalPrice" name="totalPrice"
                   value="RM <?= number_format($package['price'] ?? 0, 2) ?>" readonly>

            <input type="hidden" name="packageID" value="<?= htmlspecialchars($package['packageID'] ?? '') ?>">
            <input type="hidden" name="accommodationID" value="<?= htmlspecialchars($accommodationID ?? '') ?>"> <!-- Added hidden field for accommodationID -->
            <input type="hidden" name="price" value="<?= htmlspecialchars($package['price'] ?? 0) ?>">

            <button type="submit" class="submit-button">Confirm Booking</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>
