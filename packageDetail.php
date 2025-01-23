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

    // Fetch accommodations data where location and type match the selected package
    $sql_accommodations = "
        SELECT a.accommodationID, a.accommodationName, a.availability, a.type 
        FROM accommodations a
        JOIN packages p ON a.location = p.location AND a.type = p.type
        WHERE p.packageID = '$packageID'
    ";
    $result_accommodations = mysqli_query($conn, $sql_accommodations);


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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway|Poppins">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
                <p class="availability">
                <?= $package['availability'] 
                    ? 'Availability: ✔' 
                    : 'Availability: ✖' ?>
                </p>
                 </div>
                </div>

                    <!-- Activities and Reviews Sections remain unchanged -->
                <?php else: ?>
                    <p>Package not found.</p>
                <?php endif; ?>
            </div>
            
                     <!-- Accommodations Dropdown -->
            <div class="accommodations-section">
                <h3><strong>Select Accommodation:</strong></h3>
                <?php if (mysqli_num_rows($result_accommodations) > 0): ?>
                    <form action="selectAccommodation.php" method="post">
                        <label for="accommodation">Choose Accommodation:</label>
                        <select name="accommodationID" id="accommodation" required>
                            <option value="">-- Select an Accommodation --</option>
                            <?php while ($accommodation = mysqli_fetch_assoc($result_accommodations)): ?>
                                <option value="<?= htmlspecialchars($accommodation['accommodationID']) ?>">
                                    <?= htmlspecialchars($accommodation['accommodationName']) ?> - 
                                    <?= htmlspecialchars($accommodation['type']) ?> 
                                    (<?= $accommodation['availability'] ? 'Available' : 'Not Available' ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="select-button">Select</button>
                    </form>
                <?php else: ?>
                    <p>No accommodations available that match this package's location and type.</p>
                <?php endif; ?>
            </div>



            <div class="activities">
               
                <ul class="activities-list">
                <h3><strong>Activities Included:</strong></h3>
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

        <!-- Conditional Book Now button -->
        <?php if (isset($_SESSION['userID'])): ?>
            <a href="reservation.php?id=<?= $package['packageID'] ?>" class="back-button">Book Now</a>
        <?php else: ?>
            <a href="userAuthModule/login.php" class="back-button">Sign In to Book Now</a>
        <?php endif; ?>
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
