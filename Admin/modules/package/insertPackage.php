<?php
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageName = $_POST["packageName"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $duration = $_POST["duration"];
    $availability = isset($_POST["availability"]) ? 1 : 0;

    // Check if an image was uploaded
    if (isset($_FILES['inclusions']) && $_FILES['inclusions']['error'] == 0) {
        $fileTmpPath = $_FILES['inclusions']['tmp_name'];
        $fileName = $_FILES['inclusions']['name'];
        $fileType = $_FILES['inclusions']['type'];
        $fileSize = $_FILES['inclusions']['size'];

        // Validate the file type (JPEG, PNG only)
        $allowedTypes = ['image/jpeg', 'image/png'];
        if (in_array($fileType, $allowedTypes)) {
            // Define the upload directory
            $uploadDir = '../../uploads/';
            $destination = $uploadDir . basename($fileName);

            // Move the uploaded file to the destination directory
            if (move_uploaded_file($fileTmpPath, $destination)) {
                // Save file path (relative) in the database
                $filePath = 'uploads/' . basename($fileName);

                $sql = "INSERT INTO packages (packageName, description, price, duration, inclusions, availability)
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssdssi", $packageName, $description, $price, $duration, $filePath, $availability);

                if (mysqli_stmt_execute($stmt)) {
                    echo "Package added successfully!";
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                echo "Error moving the uploaded file.";
            }
        } else {
            echo "Please upload a valid image file (JPEG/PNG).";
        }
    } else {
        echo "Error uploading file.";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" type="text/css" href="../../css/admin.css">
    <title>Add Package</title>
</head>

<body>
    <div class="topNav">
        <img src="../../img/coffee_logo.png" alt="Logo">
        <a href="login.php">
            <i class="fa fa-sign-in" style="font: size 12px;"></i> Login
        </a>
    </div>

    <?php
    include '../../includes/sideNav.php';
    ?>

    <div class="main">
        <h2 style="text-align: center;">Add New Package</h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="packageName">Package Name:</label>
                <input type="text" id="packageName" name="packageName" required><br><br>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required></textarea><br><br>

                <label for="price">Price:</label>
                <input type="text" id="price" name="price" required><br><br>

                <label for="duration">Duration:</label>
                <select id="duration" name="duration" required>
                    <option value="2D1N">2D1N</option>
                    <option value="3D2N">3D2N</option>
                    <option value="4D3N">4D3N</option>
                    <option value="Custom">Custom</option>
                </select><br><br>

                <label for="inclusions">Inclusion Image (JPEG/PNG):</label>
                <input type="file" id="inclusions" name="inclusions" accept="image/jpeg, image/png" required><br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" checked><br><br>

                <button type="submit">Add Package</button>
            </form>
        </div>
    </div>
</body>

</html>
