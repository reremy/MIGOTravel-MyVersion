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
    <title>Reservation List</title>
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
        <h2 style="text-align: center;">Manage Reservations</h2>
        <div class="rowform">
            <?php
            if (isset($conn) && $conn instanceof mysqli) {
                $sql_reservations = "SELECT reservationID, userID, packageID, tripDate, status, createdAt 
                                     FROM reservations
                                     ORDER BY reservationID ASC";
                $result = mysqli_query($conn, $sql_reservations);
                $rowcount = mysqli_num_rows($result);

                if ($rowcount > 0) {
                    // Start the table
                    echo "<table border='1' cellpadding='5' cellspacing='0' width='100%'>";
                    echo "<tr>";
                    echo "<th>Reservation ID</th>";
                    echo "<th>User ID</th>";
                    echo "<th>Package ID</th>";
                    echo "<th>Trip Date</th>";
                    echo "<th>Status</th>";
                    echo "<th>Created At</th>";
                    echo "<th>Actions</th>";
                    echo "</tr>";

                    // Dynamically create HTML table rows based on output data from the reservations table
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["reservationID"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["userID"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["packageID"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["tripDate"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["status"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["createdAt"]) . "</td>";

                        echo "<td>";
                        echo "<a href='deleteReservation.php?id=" . urlencode($row["reservationID"]) . "' onclick='return confirm(\"Are you sure you want to delete this reservation?\");'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                    // Display row count
                    echo "<p>Row Count: $rowcount</p>";
                } else {
                    echo "<p>No reservations found.</p>";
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
