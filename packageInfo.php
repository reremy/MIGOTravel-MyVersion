<?php
// Include database configuration
include("config/config.php");

// Determine the destination from the query parameter
$destination = isset($_GET['location']) ? $_GET['location'] : 'KotaKinabalu'; // Default to Kota Kinabalu

// Adjust query to fetch packages based on duration if provided
if (isset($_GET['duration']) && ($_GET['duration'] != '0')) {
    $duration = $_GET['duration'];
    // Adjust query to fetch packages based on duration and destination
    $sql_package = "SELECT * FROM packages WHERE duration = '$duration' AND location = '$destination'";
} else {
    // Fetch all packages if no duration filter is applied
    $sql_package = "SELECT * FROM packages WHERE location = '$destination'";
}

// Execute the query
$result = mysqli_query($conn, $sql_package);
$rowcount = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Package Info</title>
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

    <!-- Hero Section -->
    <div class="relative bg-gray-900 h-96 flex">
        <img src="uploads/<?php echo strtolower($destination); ?>.jpg" alt="Travel Hero Image"
            class="w-full h-full object-cover absolute inset-0 opacity-40" />

        <div class="flex w-full relative z-10">
            <div class="flex-1 flex items-center justify-center">
                <h1 class="text-4xl font-bold text-white"><?php echo ucfirst($destination); ?></h1>
            </div>
            <div class="flex-1 flex items-center justify-center p-6">
                <p class="text-xl text-white text-justify max-w-lg">
                    <?php
                    // Display a brief description based on the destination
                    if (strtolower($destination) == 'kotakinabalu') {
                        echo "A vibrant city known for its stunning natural attractions. Hike up Mount Kinabalu for breathtaking views, or relax on the beautiful beaches of Tunku Abdul Rahman Park.";
                    } elseif (strtolower($destination) == 'kundasang') {
                        echo "Escape to Kundasang, a picturesque highland retreat nestled at the foothills of Mount Kinabalu, the tallest peak in Southeast Asia.";
                    } elseif (strtolower($destination) == 'semporna') {
                        echo "Explore pristine islands like Bohey Dulang, with its stunning summit view, or relax on the powdery white sands of Mataking and Pom Pom islands.";
                    } else {
                        echo "Destination not found.";
                    }
                    ?>
                </p>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center p-6">
            <p class="text-xl text-white text-justify max-w-lg">
            <?php
            // Normalize the input value to lowercase
            $destination = isset($_GET['location']) ? strtolower($_GET['location']) : 'kotakinabalu'; // Default to 'kotakinabalu'

            if (strtolower($destination) == 'kotakinabalu') {
                echo "A vibrant city known for its stunning natural attractions. Hike up Mount Kinabalu for breathtaking views, or relax on the beautiful beaches of Tunku Abdul Rahman Park.";
            } elseif (strtolower($destination) == 'kundasang') {
                echo "Escape to Kundasang, a picturesque highland retreat nestled at the foothills of Mount Kinabalu, the tallest peak in Southeast Asia.";
            } elseif (strtolower($destination) == 'semporna') {
                echo "Explore pristine islands like Bohey Dulang, with its stunning summit view, or relax on the powdery white sands of Mataking and Pom Pom islands.";
            } else {
                echo "Destination not found.";
            }
            ?>

            </p>
        </div>
    </div>
</div>

<div class="package-container">
    <?php
    if (isset($result) && mysqli_num_rows($result) > 0) {
        // Output each package
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="package-card">';
            echo '<a href="packageDetail.php?id=' . $row["packageID"] . '">'; // Replace with your target URL
            // Check if the image field exists
            if (isset($row["image"])) {
                echo '<img src="' . $row["image"] . '" alt="' . $row["packageName"] . '">';
            } else {
                echo '<img src="uploads/default.jpg" alt="Default Image">'; // Fallback image
=======
    </div>

    <div class="package-container">
        <?php
        if (isset($result) && mysqli_num_rows($result) > 0) {
            // Output each package
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="package-card">';
                echo '<a href="packageDetail.php?id=' . $row["packageID"] . '">'; // Replace with your target URL
                // Check if the image field exists
                if (isset($row["image"])) {
                    echo '<img src="' . $row["image"] . '" alt="' . $row["packageName"] . '">';
                } else {
                    echo '<img src="uploads/default.jpg" alt="Default Image">'; // Fallback image
                }
                echo '<h3>' . $row["packageName"] . '</h3>';
                echo '<h3>' . $row["description"] . '</h3>';
                echo '<h3>' . $row["duration"] . '</h3>';
                echo '<p> Package ID : ' . $row["packageID"] . '</p>';
                echo '<p> RM ' . $row["price"] . '</p>';
                echo '<h3>' . ($row["availability"] ? 'Available' : 'Not Available') . '</h3>';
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

    <?php include 'includes/footer.php'; ?>

</body>

</html>