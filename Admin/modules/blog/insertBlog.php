<?php
include("../../config/config.php");

$title = $_POST['title'];
$content = $_POST['content'];
$imageURL = '';

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $imagePath = 'uploads/' . basename($_FILES['image']['name']);
    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        $imageURL = $imagePath;
    }
}

if (isset($_POST['id']) && !empty($_POST['id'])) {
    // Update existing blog
    $id = $_POST['id'];
    $sql = $imageURL
        ? "UPDATE blog SET title = ?, content = ?, imageURL = ? WHERE blogID = ?"
        : "UPDATE blog SET title = ?, content = ? WHERE blogID = ?";
    $stmt = $conn->prepare($sql);

    if ($imageURL) {
        $stmt->bind_param("sssi", $title, $content, $imageURL, $id);
    } else {
        $stmt->bind_param("ssi", $title, $content, $id);
    }
} else {
    // Insert new blog
    $sql = "INSERT INTO blog (title, content, imageURL, createdBy) VALUES (?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $imageURL);
}

$stmt->execute();
header("Location: blogList.php");
?>
