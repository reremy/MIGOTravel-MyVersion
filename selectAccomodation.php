<?php
session_start();
include("config/config.php");

// Process selected accommodation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accommodationID'])) {
    $accommodationID = intval($_POST['accommodationID']);

    // Fetch selected accommodation details (optional)
    $sql = "SELECT * FROM accommodations WHERE accommodationID = $accommodationID";
    $result = mysqli_query($conn, $sql);
    $accommodation = mysqli_fetch_assoc($result);

    if ($accommodation) {
        // Save the selected accommodation in session or redirect to another page
        $_SESSION['selectedAccommodation'] = $accommodation;
        header("Location: reservation.php");
    } else {
        echo "Invalid accommodation selection.";
    }
} else {
    echo "No accommodation selected.";
}
?>
