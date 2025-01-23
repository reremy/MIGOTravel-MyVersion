<?php
// Include db config
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $accommodationID = intval($_GET['id']);
    
    // Check if the accommodation record exists
    $sql_check = "SELECT image FROM accommodations WHERE accommodationID = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "i", $accommodationID);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if ($row = mysqli_fetch_assoc($result_check)) {
        $imagePath = "../../uploads/" . $row["image"];
        
        // Delete the accommodation record
        $sql_delete = "DELETE FROM accommodations WHERE accommodationID = ?";
        $stmt_delete = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $accommodationID);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            // Check if the image file exists and delete it
            if (file_exists($imagePath) && $row["image"]) {
                unlink($imagePath);
                echo "Image deleted successfully. ";
            }
            echo "Accommodation ID $accommodationID deleted successfully!";
            echo "<br><a href='" . ADMIN_BASE_URL . "'>Back to Admin Panel</a>";
        } else {
            echo "Error deleting record: " . mysqli_stmt_error($stmt_delete);
        }
        
        mysqli_stmt_close($stmt_delete);
    } else {
        echo "Accommodation ID $accommodationID does not exist.";
    }
    
    mysqli_stmt_close($stmt_check);
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
