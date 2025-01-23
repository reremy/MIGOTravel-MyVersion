<?php
// Include db config
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $reviewID = intval($_GET['id']);
    
    // Check if the review record exists
    $sql_check = "SELECT reviewID FROM reviews WHERE reviewID = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "i", $reviewID);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (mysqli_fetch_assoc($result_check)) {
        // Delete the review record
        $sql_delete = "DELETE FROM reviews WHERE reviewID = ?";
        $stmt_delete = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $reviewID);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            echo "Review ID $reviewID deleted successfully!";
            echo "<br><a href='" . ADMIN_BASE_URL . "'>Back to Admin Panel</a>";
        } else {
            echo "Error deleting record: " . mysqli_stmt_error($stmt_delete);
        }
        
        mysqli_stmt_close($stmt_delete);
    } else {
        echo "Review ID $reviewID does not exist.";
    }
    
    mysqli_stmt_close($stmt_check);
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
