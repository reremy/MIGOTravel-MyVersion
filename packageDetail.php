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

    // Fetch reviews for the selected package (without username)
    $sql_reviews = "SELECT r.reviewText, r.rating FROM reviews r WHERE r.packageID = '$packageID' ORDER BY r.createdAt DESC";
    $result_reviews = mysqli_query($conn, $sql_reviews);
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway|Poppins">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* Custom Styles for Package Details */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .package-details {
            padding: 20px 30px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            margin: 40px auto;
        }

        .package-header {
            text-align: center;
            margin: 0; /* Remove all margins */
            padding: 0; /* Remove all padding */
        }


        .package-header h2 {
            font-size: 5em;
            font-weight: 600;
            color: #333;
        }

        .package-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 30px;
        }

        .package-info img {
            width: 100%;
            max-width: 800px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .package-info .info-text {
            flex: 1;
            padding-left: 30px;
        }

        .package-info .info-text p {
            font-size: 1.2em;
            color: #666;
            line-height: 1.6;
            font-weight: bold;
        }

        .price {
            font-size: 1.6em;
            font-weight: 600;
            color: #3182ce;
            margin: 15px 0;
        }

        .availability {
            font-size: 1.2em;
            font-weight: 600;
            color: #2d3748;
        }

        .activities-list {
            list-style-type: none;
            padding: 0;
            margin: 30px 0;
        }

        .activity-item {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .activity-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        .activity-item h4 {
            font-size: 1.5em;
            font-weight: 600;
            color: #333;
        }

        .activity-item p {
            font-size: 1.1em;
            color: #555;
            line-height: 1.5;
        }

        .activity-item .availability {
            font-size: 1.2em;
            color: #38a169;
        }

        .back-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3182ce;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            margin-top: 30px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #2b6cb0;
        }

        /* Custom Styles for Reviews Section */
        .reviews-section {
            margin-top: 40px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .reviews-section h3 {
            font-size: 2em;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .review-item {
            background-color: #f9f9f9;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .review-item h4 {
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
        }

        .review-item .rating {
            font-size: 1.2em;
            color: #ffbb33;
        }

        .review-item p {
            font-size: 1.1em;
            color: #555;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="package-details">
        <?php if ($package): ?>
            <div class="package-details">
            <?php if ($package): ?>
                <div class="package-header">
                    <h2><?= htmlspecialchars($package['packageName']) ?></h2>
                </div>
                
                <div class="package-info">
                    <img src="<?= htmlspecialchars($package['image']) ?>" alt="<?= htmlspecialchars($package['packageName']) ?>" />
                    <div class="info-text">
                        <p><?= htmlspecialchars($package['location']) ?> | <?= htmlspecialchars($package['duration']) ?></p>
                        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($package['description'])) ?></p>
                        <p class="price">RM <?= number_format($package['price'], 2) ?></p>
                        <p class="availability"><?= $package['availability'] ? 'Availability: Available' : 'Availability: Not Available' ?></p>
                    </div>
                </div>

                    <!-- Activities and Reviews Sections remain unchanged -->
                <?php else: ?>
                    <p>Package not found.</p>
                <?php endif; ?>
            </div>

            <div class="activities">
                <h3>Activities Included:</h3>
                <ul class="activities-list">
                    <?php if (mysqli_num_rows($result_activities) > 0): ?>
                        <?php while ($activity = mysqli_fetch_assoc($result_activities)): ?>
                            <li class="activity-item">
                                <h4><?= htmlspecialchars($activity['activityName']) ?></h4>
                                <p><?= nl2br(htmlspecialchars($activity['description'])) ?></p>
                                <p class="availability"><?= $activity['availability'] ? 'Available' : 'Not Available' ?></p>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No activities available for this package.</p>
                    <?php endif; ?>
                </ul>
            </div>

        <!-- Reviews Section -->
        <div class="reviews-section">
            <h3>Customer Reviews:</h3>
            <?php if (mysqli_num_rows($result_reviews) > 0): ?>
                <?php while ($review = mysqli_fetch_assoc($result_reviews)): ?>
                    <div class="review-item">
                        <div class="rating">
                            <?= str_repeat('&#9733;', $review['rating']) ?> <!-- Display star rating -->
                        </div>
                        <p><?= nl2br(htmlspecialchars($review['reviewText'])) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No reviews yet for this package. Be the first to review!</p>
            <?php endif; ?>
        </div>


            <!-- Back to Package List button -->
            <a href="package.php" class="back-button">Back to Package List</a>
            <a href="reservation.php" class="back-button">Book Now</a>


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
if (isset($result_reviews)) {
    mysqli_free_result($result_reviews);
}
// Close connection
mysqli_close($conn);
?>
