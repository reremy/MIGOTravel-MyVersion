<?php 
// Include db config
include("../../config/config.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accommodationName = $_POST['accommodationName'];
    $location = $_POST['location'];
    $availability = isset($_POST['availability']) ? 1 : 0;
    $type = $_POST['type'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['image']['name']);
        $targetDir = "../../../uploads/";
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Image uploaded successfully
        } else {
            echo "Error uploading image.";
            exit;
        }
    } else {
        $imageName = null; // No image uploaded
    }

    $sql = "INSERT INTO accommodations (accommodationName, location, availability, type, image)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssiss", $accommodationName, $location, $availability, $type, $imageName);

    if (mysqli_stmt_execute($stmt)) {
        echo "Accommodation added successfully!";
        header("Location: accommodationList.php");
        exit;
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }


}


?>
