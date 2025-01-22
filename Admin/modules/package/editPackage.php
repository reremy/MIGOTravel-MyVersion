<?php
// Include DB config
$configPath = '../../config/config.php';
include($configPath);

$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $packageID = intval($_GET['id']);

    // Retrieve existing package data
    $sql = "SELECT * FROM packages WHERE packageID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $packageID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $packageName = $row['packageName'];
        $description = $row['description'];
        $location = $row['location'];
        $type = $row['type'];
        $price = $row['price'];
        $duration = $row['duration'];
        $image = $row['image'];
        $availability = $row['availability'];
    } else {
        echo "Package not found.";
        exit;
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Invalid request.";
    exit;
}

// Handle Package Update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageName = $_POST['packageName'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $availability = isset($_POST['availability']) ? 1 : 0;

    $uploadDir = '../../../uploads/';
    $imagePath = null;

    // Check if a new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        // Move the uploaded file
        if (move_uploaded_file($tmpName, $targetPath)) {
            $imagePath = "uploads/" . $fileName;

            // Optional: Delete the old image if necessary
            if (file_exists($uploadDir . $image)) {
                unlink($uploadDir . $image);
            }
        }
    }

    if ($imagePath) {
        $sql = "UPDATE packages SET packageName = ?, description = ?, location = ?, type = ?, price = ?, duration = ?, image = ?, availability = ? WHERE packageID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdsisi", $packageName, $description, $location, $type, $price, $duration, $imagePath, $availability, $packageID);
    } else {
        $sql = "UPDATE packages SET packageName = ?, description = ?, location = ?, type = ?, price = ?, duration = ?, availability = ? WHERE packageID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdsii", $packageName, $description, $location, $type, $price, $duration, $availability, $packageID);
    }

    // Execute query
    if (mysqli_stmt_execute($stmt)) {
        echo "Package updated successfully!";
        header("Location: packageList.php");
        exit;
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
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
    <?php include '../../includes/topNav.php'; ?>
    <?php include '../../includes/sideNav.php'; ?>

    <div class="main">
        <h2 style="text-align: center;">Edit Package ID: <?= htmlspecialchars($packageID) ?></h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="packageName">Package Name:</label>
                <input type="text" id="packageName" name="packageName" value="<?= htmlspecialchars($packageName) ?>" required><br><br>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($description) ?></textarea><br><br>

                <label for="location">Location:</label><br>
                <select id="location" name="location" required>
                    <option value="KotaKinabalu" <?= $location == 'KotaKinabalu' ? 'selected' : '' ?>>Kota Kinabalu</option>
                    <option value="Kundasang" <?= $location == 'Kundasang' ? 'selected' : '' ?>>Kundasang</option>
                    <option value="Semporna" <?= $location == 'Semporna' ? 'selected' : '' ?>>Semporna</option>
                </select><br><br>

                <label for="type">Type:</label><br>
                <select id="type" name="type" required>
                    <option value="Budget" <?= $type == 'Budget' ? 'selected' : '' ?>>Budget</option>
                    <option value="Honeymoon" <?= $type == 'Honeymoon' ? 'selected' : '' ?>>Honeymoon</option>
                    <option value="Premium" <?= $type == 'Premium' ? 'selected' : '' ?>>Premium</option>
                </select><br><br>

                <label for="price">Price:</label>
                <input type="text" id="price" name="price" value="<?= htmlspecialchars($price) ?>" required><br><br>

                <label for="duration">Duration:</label>
                <select id="duration" name="duration" required>
                    <option value="2D1N" <?= $duration == '2D1N' ? 'selected' : '' ?>>2D1N</option>
                    <option value="3D2N" <?= $duration == '3D2N' ? 'selected' : '' ?>>3D2N</option>
                    <option value="4D3N" <?= $duration == '4D3N' ? 'selected' : '' ?>>4D3N</option>
                    <option value="Custom" <?= $duration == 'Custom' ? 'selected' : '' ?>>Custom</option>
                </select><br><br>

                <label for="image">Image (JPEG/PNG):</label>
                <input type="file" id="image" name="image" accept="image/jpeg, image/png"><br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" <?= $availability ? 'checked' : '' ?>><br><br>

                <button type="submit">Update Package</button>
            </form>
        </div>
    </div>

    <script>
        /* JS for dropdown content */
        var dropdown = document.getElementsByClassName("dropdown-btn");
        var i;
        for (i = 0; i < dropdown.length; i++) {
            dropdown[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var dropdownContent = this.nextElementSibling;
                if (dropdownContent.style.display === "block") {
                    dropdownContent.style.display = "none";
                } else {
                    dropdownContent.style.display = "block";
                }
            });
        }   
    </script>
</body>
</html>
