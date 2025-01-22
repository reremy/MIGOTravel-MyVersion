<?php
$configPath = '../../config/config.php';
$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

if (file_exists($configPath)) {
    include $configPath;
} else {
    echo "Configuration file not found.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" type="text/css" href="../../css/admin.css">
    <title>Activity List</title>
</head>

<body>
    <?php
    if (file_exists($topNavPath)) {
        include $topNavPath;
    } else {
        echo "Top navigation file not found.";
    }
    ?>
    <?php
    if (file_exists($sideNavPath)) {
        include $sideNavPath;
    } else {
        echo "Side navigation file not found.";
    }
    ?>

    <div class="main">
        <h2 style="text-align: center;">Manage Activities</h2>
        <div class="rowform">
            <?php
            if (isset($conn) && $conn instanceof mysqli) {
                $sql_activity = "SELECT a.activityID, a.activityName, a.description, a.availability, p.packageID, p.packageName
                                 FROM activities a
                                 LEFT JOIN packages p ON a.packageID = p.packageID
                                 ORDER BY a.activityID ASC";
                $result = mysqli_query($conn, $sql_activity);
                $rowcount = mysqli_num_rows($result);

                if ($rowcount > 0) {
                    // Start the table
                    echo "<table border='1' cellpadding='5' cellspacing='0' width='100%'>";
                    echo "<tr>";
                    echo "<th>Activity ID</th>";
                    echo "<th>Activity Name</th>";
                    echo "<th>Description</th>";
                    echo "<th>Availability</th>";
                    echo "<th>Package</th>";
                    echo "<th>Actions</th>";
                    echo "</tr>";

                    // Dynamically create HTML table rows based on output data from the activities table
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["activityID"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["activityName"]) . "</td>";
                        echo "<td>" . htmlspecialchars(substr($row["description"], 0, 100)) . "...</td>";
                        echo "<td>" . ($row["availability"] ? "Available" : "Not Available") . "</td>";

                        // Package Link
                        echo "<td>";
                        if ($row['packageID']) {
                            echo "<a href='packageDetail.php?packageID=" . urlencode($row['packageID']) . "'>" . htmlspecialchars($row['packageName']) . "</a>";
                        } else {
                            echo "No Package";
                        }
                        echo "</td>";

                        // Action Links
                        echo "<td>";
                        echo "<a href='editActivity.php?id=" . urlencode($row["activityID"]) . "'>Edit</a> | ";
                        echo "<a href='deleteActivity.php?id=" . urlencode($row["activityID"]) . "' onclick='return confirm(\"Are you sure you want to delete this activity?\");'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                    // Display row count
                    echo "<p>Row Count: $rowcount</p>";
                } else {
                    echo "<p>No activities found.</p>";
                }

                // Free result set
                mysqli_free_result($result);
                // Close connection
                mysqli_close($conn);
            } else {
                echo "Database connection not established.";
            }
            ?>
        </div>
    </div>
    <p><a href="<?php echo ADMIN_BASE_URL; ?>">Admin Page</a></p>
</body>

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

</html>
