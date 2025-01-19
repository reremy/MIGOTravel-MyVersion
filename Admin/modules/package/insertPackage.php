<?php
include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageName = $_POST["packageName"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $duration = $_POST["duration"];
    $availability = isset($_POST["availability"]) ? 1 : 0;

    // Check if a file was uploaded
    if (isset($_FILES['inclusions']) && $_FILES['inclusions']['error'] == 0) {
        $fileTmpPath = $_FILES['inclusions']['tmp_name'];
        $fileType = $_FILES['inclusions']['type'];

        // Ensure it's a PDF
        if ($fileType === 'application/pdf') {
            $fileContent = file_get_contents($fileTmpPath);

            // Insert into the database
            $sql = "INSERT INTO packages (packageName, description, price, duration, inclusions, availability)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssdssi", $packageName, $description, $price, $duration, $fileContent, $availability);

            if (mysqli_stmt_execute($stmt)) {
                echo "Package added successfully!";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Please upload a valid PDF file.";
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
            <form action="" method="POST">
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

                <label for="inclusions">Inclusions:</label>
                <textarea id="inclusions" name="inclusions" rows="4" required></textarea><br><br>

                <label for="availability">Availability:</label>
                <input type="checkbox" id="availability" name="availability" checked><br><br>

                <button type="submit">Add Package</button>
            </form>
        </div>
    </div>
</body>

</html>
