<?php
$configPath = '../../config/config.php';

if (file_exists($configPath)) {
    include $configPath;
} else {
    echo "Configuration file not found.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $activityName = mysqli_real_escape_string($conn, $_POST['activityName']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $availability = isset($_POST['availability']) ? 1 : 0;
    $packageID = intval($_POST['packageID']);

    $sql = "INSERT INTO activities (activityName, description, availability, packageID)
            VALUES ('$activityName', '$description', '$availability', '$packageID')";

    if (mysqli_query($conn, $sql)) {
        echo "New activity added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
