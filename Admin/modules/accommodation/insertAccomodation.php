<?php
// Include db config
include("../../config/config.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accommodationName = $_POST['accommodationName'];
    $location = $_POST['location'];
    $roomType = $_POST['roomType'];
    $availability = $_POST['availability'];

    // Insert the accommodation record into the database
    $sql = "INSERT INTO accomodation (accName, locationID, roomType, availability) 
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sisi", $accommodationName, $location, $roomType, $availability);

    if (mysqli_stmt_execute($stmt)) {
        echo "<br>Accommodation added successfully";
        echo "<br><a href='" . ADMIN_BASE_URL . "'>Back to Admin Panel</a>";
    } else {
        echo "<br>Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
