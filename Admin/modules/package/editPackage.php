<?php
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageID = $_POST["packageID"];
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

                // Update the package information in the database
                $sql = "UPDATE packages SET packageName = ?, description = ?, price = ?, duration = ?, inclusions = ?, availability = ? WHERE packageID = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssdssii", $packageName, $description, $price, $duration, $filePath, $availability, $packageID);

                if (mysqli_stmt_execute($stmt)) {
                    echo "Package updated successfully!";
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
    <title>Edit Package</title>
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
        <h2 style="text-align: center;">Edit Package ID: <?= $packageID ?></h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="packageID" value="<?= htmlspecialchars($packageID) ?>">

                <label for="packageName">Package Name:</label>
                <input type="text" id="packageName" name="packageName" value="<?= htmlspecialchars($packageName) ?>" required><br><br>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($description) ?></textarea><br><br>

                <label for="price">Price:</label>
                <input type="text" id="price" name="price" value="<?= htmlspecialchars($price) ?>" required><br><br>

                <label for="duration">Duration:</label>
                <select id="duration" name="duration" required>
                    <option value="2D1N" <?= $duration == '2D1N' ? 'selected' : '' ?>>2D1N</option>
                    <option value="3D2N" <?= $duration == '3D2N' ? 'selected' : '' ?>>3D2N</option>
                    <option value="4D3N" <?= $duration == '4D3N' ? 'selected' : '' ?>>4D3N</option>
                    <option value="Custom" <?= $duration == 'Custom' ? 'selected' : '' ?>>Custom</option>
                </select><br><br>

                <label for="inclusions">Inclusion Image (JPEG/PNG):</label>
                <input type="file" id="inclusions" name="inclusions" accept="image/jpeg, image/png" required><br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" <?= $availability ? 'checked' : '' ?>><br><br>

                <button type="submit">Update Package</button>
            </form>
        </div>
    </div>
</body>
</html>
