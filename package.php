<?php
// Include database configuration
session_start();
include("config/config.php");

if(isset($_GET['duration']) && ($_GET['duration'] != '0')) {
    $duration = $_GET['duration'];
    // Adjust query to fetch packages based on duration
    $sql_package = "SELECT * FROM packages WHERE duration = '$duration'";
} else {
    // Fetch all packages if no duration filter is applied
    $sql_package = "SELECT * FROM packages";
}

// Execute the query
$result = mysqli_query($conn, $sql_package);
$rowcount = mysqli_num_rows($result);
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
        .package-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 20px;
        }

        .package-card {
            width: 400px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            background-color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
        }

        .package-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }

        .package-card h3 {
            font-size: 1.2em;
            margin: 10px 0;
            color: #333;
        }

        .package-card p {
            font-size: 0.9em;
            color: #666;
            margin: 0 10px 10px;
        }

        /* Make the entire card clickable */
        .package-card a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>

<body>
    <?php include 'includes/topnav.php'; ?>

    <div class="package-container">
        <?php
        if (isset($result) && mysqli_num_rows($result) > 0) {
            // Output each product
            while ($row = mysqli_fetch_assoc($result)) {
                // Link to the details page or another URL
                echo '<div class="package-card">';
                echo '<a href="package_details.php?id=' . $row["packageID"] . '">';
                echo '<img src="' . $row["image"] . '" alt="' . $row["packageName"] . '">';
                echo '<h3>' . $row["packageName"] . '</h3>';
                echo '<h3>' . $row["location"] . '</h3>';
                echo '<h3>' . $row["type"] . '</h3>';
                echo '<h3>' . $row["description"] . '</h3>';
                echo '<h3>' . $row["duration"] . '</h3>';
                echo '<p> Package ID : ' . $row["packageID"] . '</p>';
                echo '<p> RM ' . $row["price"] . '</p>';
                
                // Check the availability value
                if ($row["availability"] == 1) {
                    echo '<h3>Availability: ✔</h3>';
                } else {
                    echo '<h3>Availability: ✘</h3>';
                }
                
                echo '</a>';
                echo '<br></div>';
            }
        } else {
            echo "No package found.";
        }
        // Free result set
        if (isset($result)) {
            mysqli_free_result($result);
        }
        // Close connection
        mysqli_close($conn);
        ?>
    </div>

</body>

<?php include 'includes/footer.php'; ?>

</html>
