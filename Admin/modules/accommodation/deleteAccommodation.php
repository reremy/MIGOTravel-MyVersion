<?php
// Include database configuration
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $accID = intval($_GET['id']); // Get the accommodation ID from the request
    // Delete the accommodation record
    $sql = "DELETE FROM accomodations WHERE accommodationID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $accID);

    if (mysqli_stmt_execute($stmt)) {
        echo "Accommodation ID $accID deleted successfully!";
        echo "<br><a href='" . ADMIN_BASE_URL . "'>Back to Admin Panel</a>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
