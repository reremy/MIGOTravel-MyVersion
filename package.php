<?php
// Include database configuration
//session_start();
include("config/config.php");

// Initialize query with a base query to fetch all packages
$sql_package = "SELECT * FROM packages WHERE 1";

// Check if the location filter is set and not equal to '0'
if (isset($_GET['location']) && $_GET['location'] != '0') {
    $location = $_GET['location'];
    // Append condition for location
    $sql_package .= " AND location = '$location'";
}

// Check if the package type filter (cat) is set
if (isset($_GET['cat']) && $_GET['cat'] != '') {
    $cat = $_GET['cat'];
    // Append condition for package type
    $sql_package .= " AND type = '$cat'";
}

// Check if the duration filter is set and not equal to '0'
if (isset($_GET['duration']) && $_GET['duration'] != '0') {
    $duration = $_GET['duration'];
    // Append condition for duration
    $sql_package .= " AND duration = '$duration'";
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
    <link rel='stylesheet' href='style.css'>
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

        /* Style the section */
        .section {
            display: flex;
            justify-content: center;
            padding: 20px;
            background-color: #f4f4f4;
        }

        /* Style the form */
        .filter-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 800px;
            transition: all 0.3s ease;
        }

        /* Style each form group */
        .form-group {
            margin-bottom: 16px;
        }

        /* Style form labels */
        .form-group label {
            font-weight: normal;
            display: block;
            margin-bottom: 6px;
            color: #555;
        }

        /* Style the select elements */
        .filter-form select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
            color: #333;
            transition: all 0.3s ease;
        }

        .filter-form select:hover,
        .filter-form select:focus {
            border-color: #007bff;
            outline: none;
        }

        /* Style the submit button */
        .submit-btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }

        .submit-btn:active {
            background-color: #004080;
        }
    </style>

</head>
<body class="bg-gray-50">
    <?php include 'includes/topnav.php'; ?>

    <!-- User Info Section -->
    <div class="flex justify-end p-4">
        <?php if (isset($_SESSION['firstName'])): ?>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['firstName']); ?>!</span>
                <a href="userAuthModule/logout.php" class="text-blue-600 hover:text-blue-800">Logout</a>
            </div>
        <?php else: ?>
            <a href="userAuthModule/login.php" class="text-blue-600 hover:text-blue-800">Login</a>
        <?php endif; ?>
    </div>

    <div class="relative bg-gray-900 h-96">
        <!-- Swiper Container -->
        <div class="swiper-container h-full relative">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide relative">
                    <img src="uploads/kundasang2.jpg" alt="Travel Hero Image 1" class="w-full h-full object-cover opacity-40"/>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide relative">
                    <img src="uploads/semporna.jpg" alt="Travel Hero Image 2" class="w-full h-full object-cover opacity-40"/>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide relative">
                    <img src="uploads/sipadan.png" alt="Travel Hero Image 3" class="w-full h-full object-cover opacity-40"/>
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/kotakinabalu.jpg" alt="Travel Hero Image 4" class="w-full h-full object-cover opacity-40"/>
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/tgaru.jpg" alt="Travel Hero Image 5" class="w-full h-full object-cover opacity-40"/>
                </div>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation -->
            <div class="swiper-button-prev z-20"></div>
            <div class="swiper-button-next z-20"></div>
        </div>

    <!-- Content Section -->
    <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
        <div class="text-center pointer-events-auto">
            <h1 class="text-4xl font-bold text-white mb-4">Exclusive Travel Packages</h1>
            <p class="text-3xl font-bold text-white mb-8">Browse our curated travel packages designed just for you</p>
        </div>
    </div>

    <div class="section">
    <form action="package.php" method="get" class="filter-form">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Location Select -->
            <select name="location" class="p-2 border rounded-lg shadow-md bg-white">
                <option value="0">Location: All</option>
                <option value="KotaKinabalu">Location: Kota Kinabalu</option>
                <option value="Kundasang">Location: Kundasang</option>
                <option value="Semporna">Location: Semporna</option>
            </select>

            <!-- Package Type Select -->
            <select name="cat" class="p-2 border rounded-lg shadow-md bg-white">
                <option value="">Package Type: All</option>
                <option value="Budget">Package Type: Budget</option>
                <option value="Honeymoon">Package Type: Honeymoon</option>
                <option value="Premium">Package Type: Premium</option>
            </select>

            <!-- Duration Select -->
            <select name="duration" class="p-2 border rounded-lg shadow-md bg-white">
                <option value="0">Duration: All</option>
                <option value="2D1N">Duration: 2D1N</option>
                <option value="3D2N">Duration: 3D2N</option>
                <option value="4D3N">Duration: 4D3N</option>
            </select>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn p-2 rounded-lg">Search</button>
        </div>
    </form>
</div>

    <div class="package-container">
        <?php
        if (isset($result) && mysqli_num_rows($result) > 0) {
            // Output each package
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="package-card">';
                echo '<a href="packageDetail.php?id=' . $row["packageID"] . '">';
                echo '<img src="' . $row["image"] . '" alt="' . $row["packageName"] . '">';
                echo '<h3><strong>' . $row["packageName"] . '</strong></h3>';

                // Check the location value
                if ($row["location"] == 'KotaKinabalu') {
                    echo '<h3>Location: Kota Kinabalu</h3>';
                } elseif ($row["location"] == 'Kundasang') {
                    echo '<h3>Location: Kundasang</h3>';
                } elseif ($row["location"] == 'Semporna') {
                    echo '<h3>Location: Semporna</h3>';
                }

                // Check the type value
                if ($row["type"] == 'Budget') {
                    echo '<h6>Package Type: Budget</h6>';
                } elseif ($row["type"] == 'Honeymoon') {
                    echo '<h6>Package Type: Honeymoon</h6>';
                } elseif ($row["type"] == 'Premium') {
                    echo '<h6>Package Type: Premium</h6>';
                }

                echo '<h3>' . $row["description"] . '</h3>';
                
                // Check the duration value
                if ($row["duration"] == '2D1N') {
                    echo '<h3>Duration: 2D1N</h3>';
                } elseif ($row["duration"] == '3D2N') {
                    echo '<h3>Duration: 3D2N</h3>';
                } elseif ($row["duration"] == '4D3N') {
                    echo '<h3>Duration: 4D3N</h3>';
                }
                
                echo '<p>RM ' . number_format($row["price"], 2) . '</p>';
                
                // Check the availability value
                if ($row["availability"] == 1) {
                    echo '<h3>Availability: ✔</h3>';
                } else {
                    echo '<h3>Availability: ✘</h3>';
                }
                
                echo '</a>';
                echo '</div>';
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

    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.swiper-container', {
            loop: true, // Infinite loop
            autoplay: {
                delay: 5000, // Auto slide every 5 seconds
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1, // Ensure only one slide is visible at a time
            centeredSlides: true, // Center the active slide
        });
    </script>
</body>

<?php include 'includes/footer.php'; ?>

</html>
