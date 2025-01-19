<?php
// Include database configuration
session_start();
include("config/config.php");

// Get the package ID from the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $packageID = $_GET['id'];

    // Fetch the package details from the database
    $sql_package = "SELECT * FROM packages WHERE packageID = ?";
    $stmt = mysqli_prepare($conn, $sql_package);
    mysqli_stmt_bind_param($stmt, "i", $packageID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Check if the package exists
    if (mysqli_num_rows($result) > 0) {
        $package = mysqli_fetch_assoc($result);
    } else {
        echo "Package not found.";
        exit;
    }
} else {
    echo "Invalid package ID.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Package Details</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .package-details {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .package-details h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .package-details p {
            font-size: 1em;
            color: #333;
            margin-bottom: 10px;
        }

        .download-link {
            text-align: center;
            margin-top: 20px;
        }

        .download-link a {
            text-decoration: none;
            color: #fff;
            background-color: #007BFF;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .download-link a:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="package-details">
        <h2><?php echo htmlspecialchars($package['packageName']); ?></h2>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($package['description']); ?></p>
        <p><strong>Price:</strong> RM <?php echo number_format($package['price'], 2); ?></p>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($package['duration']); ?></p>
        <p><strong>Availability:</strong> <?php echo $package['availability'] ? "Available" : "Not Available"; ?></p>
        <div class="download-link">
            <a href="downloadInclusion.php?id=<?php echo $packageID; ?>">Download Inclusions (PDF)</a>
        </div>
    </div>
</body>

</html>
<?php
mysqli_close($conn);
?>
