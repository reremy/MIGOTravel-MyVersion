<?php
include("../../config/config.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE userID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: userList.php");
} else {
    echo "Invalid request.";
}
?>
