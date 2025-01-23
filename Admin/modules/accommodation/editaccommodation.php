<?php
// Include DB config
$configPath = '../../config/config.php';
include($configPath);

$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $accommodationID = intval($_GET['id']);

    // Retrieve existing package data
    $sql = "SELECT * FROM accommodations WHERE accommodationID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $accommodationID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $accommodationName = $row['accommodationName'];
        $location = $row['location'];
        $roomType = $row['roomType'];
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
    $accommodationName = $_POST['accommodationName'];
    $location = $_POST['location'];
    $roomType = $_POST['roomType'];
    $availability = isset($_POST['availability']) ? 1 : 0;

    $sql = "UPDATE accommodations SET accommodationName = ?, location = ?, roomType = ?, availability = ? WHERE accommodationID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssdsisi", $accommodationName, $location, $roomType, $availability, $accommodationID);


    // Execute query
    if (mysqli_stmt_execute($stmt)) {
        echo "Package updated successfully!";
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
    <title>Edit accommodations</title>
</head>
<body>
    <?php include '../../includes/topNav.php'; ?>
    <?php include '../../includes/sideNav.php'; ?>

    <div class="main">
        <h2 style="text-align: center;">Edit Accommodation ID: <?= htmlspecialchars($accommodationID) ?></h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="packageName">Accommodation Name:</label>
                <input type="text" id="AccommodationName" name="AccommodationName" value="<?= htmlspecialchars($AccommodationName) ?>" required><br><br>

                <label for="location">Location:</label><br>
                <select id="location" name="location" required>
                    <option value="KotaKinabalu" <?= $location == 'KotaKinabalu' ? 'selected' : '' ?>>Kota Kinabalu</option>
                    <option value="Kundasang" <?= $location == 'Kundasang' ? 'selected' : '' ?>>Kundasang</option>
                    <option value="Semporna" <?= $location == 'Semporna' ? 'selected' : '' ?>>Semporna</option>
                </select><br><br>

                <label for="roomType">Room Type:</label><br>
                <input type="text" id="roomType" name="roomType" value="<?= htmlspecialchars($roomType) ?>" required><br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" <?= $availability ? 'checked' : '' ?>><br><br>

                <button type="submit">Update accommodation</button>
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
