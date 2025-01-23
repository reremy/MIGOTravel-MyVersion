<?php
// Include database configuration
session_start();
include("config/config.php");

// Check if the reservation ID is provided
if (isset($_GET['reservationID'])) {
    $reservationID = $_GET['reservationID'];

    // Fetch reservation details
    $sql_reservation = "SELECT * FROM reservations WHERE reservationID = '$reservationID'";
    $result_reservation = mysqli_query($conn, $sql_reservation);
    $reservation = mysqli_fetch_assoc($result_reservation);
} else {
    echo "Reservation ID is missing.";
    exit;
}

// Variable to store submission status
$submissionStatus = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if userID exists in the session
    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];
        $reservationID = $_POST['reservationID'];
        $reviewText = $_POST['reviewText'];
        $rating = $_POST['rating'];

        // Insert into reviews table
        $sql_insert = "INSERT INTO reviews (userID, reservationID, reviewText, rating) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql_insert);
        mysqli_stmt_bind_param($stmt, "iisi", $userID, $reservationID, $reviewText, $rating);

        if (mysqli_stmt_execute($stmt)) {
            // Set success status
            $submissionStatus = "success";
        } else {
            // Set error status
            $submissionStatus = "error";
        }
    } else {
        echo "User is not logged in. Please log in to submit a review.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Submit Review</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .review-details {
            padding: 20px;
            background-color: #f5f5f5;
        }

        .review-header {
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
        .rowform textarea {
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

        .popup {
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #4caf50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
        }

        .popup.error {
            background-color: #f44336;
        }
    </style>
    <script>
        // Display popup and reset the form
        function showPopup(message, isError = false) {
            const popup = document.createElement('div');
            popup.className = 'popup' + (isError ? ' error' : '');
            popup.textContent = message;

            document.body.appendChild(popup);

            popup.style.display = 'block';

            // Hide popup after 3 seconds
            setTimeout(() => {
                popup.style.display = 'none';
                document.body.removeChild(popup);
                if (!isError) {
                    document.querySelector('#reviewForm').reset();
                }
            }, 3000);
        }

        // Check if PHP sets a status
        document.addEventListener('DOMContentLoaded', () => {
            <?php if ($submissionStatus === "success"): ?>
            showPopup('Review submitted successfully!');
            <?php elseif ($submissionStatus === "error"): ?>
            showPopup('Failed to submit the review. Please try again.', true);
            <?php endif; ?>
        });
    </script>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="review-details">
        <h2 class="review-header">Submit Your Review</h2>

        <form id="reviewForm" action="review.php?reservationID=<?= htmlspecialchars($reservationID) ?>" method="POST"
            class="rowform">
            <label for="reservation">Reservation Details:</label>
            <input type="text" id="reservation" name="reservation" value="Reservation ID: <?= htmlspecialchars($reservation['reservationID']) ?> | Trip Date: <?= htmlspecialchars($reservation['tripDate']) ?>" readonly>

            <label for="reviewText">Your Review:</label>
            <textarea id="reviewText" name="reviewText" rows="5" placeholder="Write your review here..." required></textarea>

            <label for="rating">Rating (1-5):</label>
            <input type="number" id="rating" name="rating" min="1" max="5" required>

            <input type="hidden" name="reservationID" value="<?= htmlspecialchars($reservation['reservationID']) ?>">

            <button type="submit" class="submit-button">Submit Review</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>

<?php
// Free result set
if (isset($result_reservation)) {
    mysqli_free_result($result_reservation);
}
// Close connection
mysqli_close($conn);
?>
