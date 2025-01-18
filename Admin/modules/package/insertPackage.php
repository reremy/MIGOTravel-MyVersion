<?php
// Include db config
include("../../config/config.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = $_POST['productName'];
    $productQty = $_POST['productQty'];
    $productPrice = $_POST['productPrice'];
    $categoryID = $_POST['categoryID'];

    // Handle image upload
    $target_dir = "../../../uploads/";
    $target_path = "uploads/";
    $target_file = $target_dir . basename($_FILES["productImg"]["name"]);
    $target_fileDB = $target_path . basename($_FILES["productImg"]["name"]);
    $upload_ok = 1;

    // Check if image file is an actual image
    $check = getimagesize($_FILES["productImg"]["tmp_name"]);
    if ($check !== false) {
        $upload_ok = 1;
    } else {
        echo "File is not an image.";
        $upload_ok = 0;
    }

    // Move uploaded file to target directory
    if ($upload_ok && move_uploaded_file($_FILES["productImg"]["tmp_name"], $target_file)) {
        $productStatus = ($productQty > 0) ? 1 : 0;
        $sql = "INSERT INTO product (productName, productQty, productPrice, categoryID, productImg) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sidis", $productName, $productQty, $productPrice, $categoryID, $target_fileDB);

        if (mysqli_stmt_execute($stmt)) {
            echo "<br>Product added successfully";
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