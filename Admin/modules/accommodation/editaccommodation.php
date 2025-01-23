<?php
// Include DB config
$configPath = '../../config/config.php';
include($configPath);



// Check if ID is provided
if (isset($_GET['id'])) {
    $accommodationID = intval($_GET['id']);

    // Retrieve existing accommodation data
    $sql = "SELECT * FROM accommodations WHERE accommodationID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $accommodationID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $accommodationName = $row['accommodationName'];
        $location = $row['location'];

        $availability = $row['availability'];
        $type = $row['type'];
        $image = $row['image']; // Retrieve image path
    } else {
        echo "Accommodation not found.";
        exit;
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Invalid request.";
    exit;
}

// Handle Accommodation Update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accommodationName = $_POST['accommodationName'];
    $location = $_POST['location'];

    $availability = isset($_POST['availability']) ? 1 : 0;
    $type = $_POST['type'];

    // Handle image update (if any)
    $imageName = $image; // Keep the current image if no new one is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['image']['name']);
        $targetDir = "../../uploads/";
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Successfully uploaded new image
        } else {
            echo "Error uploading image.";
            exit;
        }
    }

    $sql = "UPDATE accommodations 
            SET accommodationName = ?, location = ?, availability = ?, type = ?, image = ? 
            WHERE accommodationID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssissi", $accommodationName, $location, $availability, $type, $imageName, $accommodationID);

    // Execute query
    if (mysqli_stmt_execute($stmt)) {
        echo "Accommodation updated successfully!";
        header("Location: accommodationList.php");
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
    <title>Edit Accommodation</title>
</head>
<body>
    <?php include '../../includes/topNav.php'; ?>
    <?php include '../../includes/sideNav.php'; ?>

    <div class="main">
        <h2 style="text-align: center;">Edit Accommodation ID: <?= htmlspecialchars($accommodationID) ?></h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="accommodationName">Accommodation Name:</label>
                <input type="text" id="accommodationName" name="accommodationName" value="<?= htmlspecialchars($accommodationName) ?>" required><br><br>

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

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" <?= $availability ? 'checked' : '' ?>><br><br>

                <label for="image">Image:</label><br>
                <input type="file" id="image" name="image" accept="image/*"><br><br>
                <img src="../../uploads/<?= $image ?>" alt="Current Image" width="100"><br><br>

                <button type="submit">Update Accommodation</button>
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
