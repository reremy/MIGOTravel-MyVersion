<?php
include("../../config/config.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM blog WHERE blogID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: blogList.php");
} else {
    echo "Invalid request.";
}
?>
