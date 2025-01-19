<?php
// Include database configuration
include("../../config/config.php");

// Check if ID is provided
if (isset($_GET['id'])) {
    $packageID = intval($_GET['id']);

    // Retrieve existing package data using a prepared statement
    $sql = "SELECT * FROM packages WHERE packageID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $packageID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $packageName = $row['packageName'];
        $description = $row['description'];
        $price = $row['price'];
        $duration = $row['duration'];
        $availability = $row['availability'];
        $pdfFile = $row['pdf_file']; // Assuming 'pdf_file' stores the file path or name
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
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $availability = isset($_POST['availability']) ? 1 : 0;

    // Handle file upload
    if (isset($_FILES['pdfFile']) && $_FILES['pdfFile']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/'; // Directory to store uploaded files
        $uploadFile = $uploadDir . basename($_FILES['pdfFile']['name']);

        // Move the uploaded file to the designated directory
        if (move_uploaded_file($_FILES['pdfFile']['tmp_name'], $uploadFile)) {
            $pdfFile = $_FILES['pdfFile']['name'];
        } else {
            echo "Failed to upload the PDF file.";
            exit;
        }
    }

    $sql = "UPDATE packages SET packageName = ?, description = ?, price = ?, duration = ?, pdf_file = ?, availability = ? WHERE packageID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdssii", $packageName, $description, $price, $duration, $pdfFile, $availability, $packageID);

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        echo "Package updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect or display a success message
    header("Location: packageList.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" type="text/css" href="../../css/admin.css">
    <title>Package Form</title>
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

                <label for="pdfFile">Upload PDF File:</label>
                <input type="file" id="pdfFile" name="pdfFile" accept="application/pdf">
                <?php if (!empty($pdfFile)): ?>
                    <p>Current File: <a href="../../uploads/<?= htmlspecialchars($pdfFile) ?>" target="_blank">View PDF</a></p>
                <?php endif; ?>
                <br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" <?= $availability ? 'checked' : '' ?>><br><br>

                <button type="submit">Update</button>
            </form>
        </div>
    </div>
</body>

</html>
