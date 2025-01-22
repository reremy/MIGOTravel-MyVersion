<?php
// Include database configuration
include("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and escape input data
    $packageID = mysqli_real_escape_string($conn, $_POST['packageID']);
    $activityName = mysqli_real_escape_string($conn, $_POST['activityName']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $availability = isset($_POST['availability']) ? 1 : 0;  // checkbox field, checked means 1, unchecked means 0

    // Insert activity into the activities table
    $sql = "INSERT INTO activities (packageID, activityName, description, availability)
            VALUES ('$packageID', '$activityName', '$description', '$availability')";

    if (mysqli_query($conn, $sql)) {
        echo "Activity added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
