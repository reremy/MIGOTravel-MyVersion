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

    // Fetch related activities for the selected package
    $sql_activities = "SELECT * FROM activities WHERE packageID = '$packageID'";
    $result_activities = mysqli_query($conn, $sql_activities);
} else {
    echo "Package ID is missing.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Package Details</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .package-details {
            padding: 20px;
            background-color: #f5f5f5;
        }

        .package-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .package-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .package-info img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .package-image {
        width: 320px;
        height: auto;
        display: block;
        margin-left: auto;
        margin-right: auto;
        }

        .activities-list {
            list-style-type: none;
            padding: 0;
        }

        .activity-item {
            background-color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3182ce;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            margin-top: 20px;
        }

        .back-button:hover {
            background-color: #2b6cb0;
        }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="package-details">
        <?php if ($package): ?>
            <div class="package-header">
                <h2><?= htmlspecialchars($package['packageName']) ?></h2>
                <p><?= htmlspecialchars($package['location']) ?> | <?= htmlspecialchars($package['duration']) ?></p>
                <p><?= nl2br(htmlspecialchars($package['description'])) ?></p>
                <p><strong>Price:</strong> RM <?= number_format($package['price'], 2) ?></p>
                <p><strong>Availability:</strong> <?= $package['availability'] ? 'Available' : 'Not Available' ?></p>
                
                <!-- Display package image with a class -->
                <img src="<?= htmlspecialchars($package['image']) ?>" alt="<?= htmlspecialchars($package['packageName']) ?>" class="package-image" />
            </div>
            <div class="activities">
                <h3>Activities Included:</h3>
                <ul class="activities-list">
                    <?php if (mysqli_num_rows($result_activities) > 0): ?>
                        <?php while ($activity = mysqli_fetch_assoc($result_activities)): ?>
                            <li class="activity-item">
                                <h4><?= htmlspecialchars($activity['activityName']) ?></h4>
                                <p><?= nl2br(htmlspecialchars($activity['description'])) ?></p>
                                <p><strong>Availability:</strong> <?= $activity['availability'] ? 'Available' : 'Not Available' ?></p>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No activities available for this package.</p>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Back to Package List button -->
            <a href="package.php" class="back-button a">Back to Package List</a>

            <a href="reservation.php?id=<?= $package['packageID'] ?>" class="book-now-button bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block mt-4">Book Now</a>


        <?php else: ?>
            <p>Package not found.</p>
        <?php endif; ?>

       
    </div>

    <?php include 'includes/footer.php'; ?>

</body>

</html>

<?php
// Free result set
if (isset($result_package)) {
    mysqli_free_result($result_package);
}
if (isset($result_activities)) {
    mysqli_free_result($result_activities);
}
// Close connection
mysqli_close($conn);
?>
