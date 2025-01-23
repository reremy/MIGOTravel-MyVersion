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

    // Fetch reviews for the selected package
    $sql_reviews = "SELECT r.reviewText, r.rating FROM reviews r WHERE r.packageID = '$packageID' ORDER BY r.createdAt DESC";
    $result_reviews = mysqli_query($conn, $sql_reviews);

    // Fetch accommodations data matching the package's location and type
    $sql_accommodations = "
        SELECT a.accommodationID, a.accommodationName, a.availability, a.type, a.image, a.location 
        FROM accommodations a
        JOIN packages p ON a.location = p.location AND a.type = p.type
        WHERE p.packageID = '$packageID'
    ";
    $result_accommodations = mysqli_query($conn, $sql_accommodations);

    // Handle accommodation selection
    $selectedAccommodation = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accommodationID'])) {
        $accommodationID = intval($_POST['accommodationID']);
        $sql_selected_accommodation = "SELECT * FROM accommodations WHERE accommodationID = '$accommodationID'";
        $result_selected_accommodation = mysqli_query($conn, $sql_selected_accommodation);
        $selectedAccommodation = mysqli_fetch_assoc($result_selected_accommodation);
    }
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
                        <?= $package['availability'] ? 'Availability: ✔' : 'Availability: ✖' ?>
                    </p>
                </div>
            </div>

            <div class="accommodations-section">
            <h3><strong>Select Accommodation:</strong></h3>
            <?php if (mysqli_num_rows($result_accommodations) > 0): ?>
                <form action="" method="post">
                    <div class="dropdown-container">
                        <select name="accommodationID" id="accommodation" required class="styled-dropdown">
                            <option value="" class="default-option">-- Select an Accommodation --</option>
                            <?php while ($accommodation = mysqli_fetch_assoc($result_accommodations)): ?>
                                <option value="<?= htmlspecialchars($accommodation['accommodationID']) ?>" 
                                    <?= isset($_POST['accommodationID']) && $_POST['accommodationID'] == $accommodation['accommodationID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($accommodation['accommodationName']) ?> - 
                                    <?= htmlspecialchars($accommodation['type']) ?> 
                                    (<?= $accommodation['availability'] ? 'Available' : 'Not Available' ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="select-button">Select</button>
                </form>

                <?php
                // If the form is submitted, store the selected accommodation ID in the session
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accommodationID'])) {
                    $_SESSION['selectedAccommodationID'] = $_POST['accommodationID'];
                }
                ?>

            <?php else: ?>
                <p>No accommodations available for this package.</p>
            <?php endif; ?>
        </div>


            <!-- Accommodation Details and Image Preview Section -->
            <div class="accommodation-image-section">
                <?php if (isset($_POST['accommodationID'])): ?>
                    <?php
                        $selectedAccommodationID = $_POST['accommodationID'];
                        $sql_selected_accommodation = "SELECT * FROM accommodations WHERE accommodationID = '$selectedAccommodationID'";
                        $result_selected_accommodation = mysqli_query($conn, $sql_selected_accommodation);
                        $accommodation_details = mysqli_fetch_assoc($result_selected_accommodation);
                    ?>
                    <h2><strong>Selected Accommodation:<strong></strong></h2>
                    <div class="accommodation-details">
                        <!-- Accommodation Image Frame -->
                        <div class="image-frame">
                            <img src="<?= htmlspecialchars($accommodation_details['image']) ?>" alt="<?= htmlspecialchars($accommodation_details['accommodationName']) ?>" class="accommodation-image">
                        </div>
                        <!-- Accommodation Information -->
                        <div class="info">
                            <h5><strong><?= htmlspecialchars($accommodation_details['accommodationName']) ?></strong></h5>
                            <p><strong>Type:</strong> <?= htmlspecialchars($accommodation_details['type']) ?></p>
                            <p><strong>Location:</strong> <?= htmlspecialchars($accommodation_details['location']) ?></p>
                            <p><strong>Availability:</strong> <?= $accommodation_details['availability'] ? 'Available' : 'Not Available' ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>


            <!-- Activities Section -->
            <div class="activities">
                <h3><strong>Activities Included:</strong></h3>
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
                            <div class="rating"><?= str_repeat('&#9733;', $review['rating']) ?></div>
                            <p><?= nl2br(htmlspecialchars($review['reviewText'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No reviews yet for this package. Be the first to review!</p>
                <?php endif; ?>
            </div>

            <!-- Back and Booking Buttons -->
            <a href="package.php" class="back-button">Back to Package List</a>
            <?php if (isset($_SESSION['userID'])): ?>
                <?php if (isset($_SESSION['selectedAccommodationID'])): ?>
                    <a href="reservation.php?id=<?= $package['packageID'] ?>&accommodationID=<?= $_SESSION['selectedAccommodationID'] ?>" class="back-button">Book Now</a>
                <?php else: ?>
                    <p>Please select an accommodation first.</p>
                <?php endif; ?>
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
mysqli_free_result($result_package);
mysqli_free_result($result_activities);
mysqli_free_result($result_reviews);
mysqli_close($conn);
?>
