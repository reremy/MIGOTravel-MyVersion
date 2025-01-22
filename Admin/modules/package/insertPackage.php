<?php
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageName = $_POST["packageName"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $type = $_POST["type"];
    $price = $_POST["price"];
    $duration = $_POST["duration"];
    $availability = isset($_POST["availability"]) ? 1 : 0;

    // Handle image upload
    $target_dir = "../../../uploads/";
    $target_path = "uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $target_fileDB = $target_path . basename($_FILES["image"]["name"]);
    $upload_ok = 1;

    // Check if image file is an actual image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        $upload_ok = 1;
    } else {
        echo "File is not an image.";
        $upload_ok = 0;
    }

    // Move uploaded file to target directory
    if ($upload_ok && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Debugging: Output image path to verify
        echo "Target File Path for DB: " . $target_fileDB . "<br>";

        // Insert package into database
        $sql = "INSERT INTO packages (packageName, location, type, description, price, duration, image, availability) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdsis", $packageName, $location, $type, $description, $price, $duration, $target_fileDB, $availability);

        if (mysqli_stmt_execute($stmt)) {
            echo "<br>Package added successfully";
            echo "<br><a href='" . ADMIN_BASE_URL . "'>Back to Admin Panel</a>";
        } else {
            echo "<br>Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

mysqli_close($conn);
?>
