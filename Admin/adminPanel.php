<?php
// Include database configuration
include("config/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" type="text/css" href="../../css/admin.css">
    <title>Admin Panel</title>
    <style>
        .dashboard {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 cards per row */
            gap: 20px;
            padding: 20px;
        }

        .card {
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card h3 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .card p {
            font-size: 18px;
            color: #777;
        }
    </style>
</head>
<body>
    <?php include 'includes/topnav.php'; ?>
    <?php include 'includes/sideNav.php'; ?>

    <div class="main-flex">
        <h2 style="text-align: center;">Business Overview</h2>
        <div class="dashboard">
            <?php
            // Queries to fetch data for the dashboard
            $queries = [
                'Total Users' => "SELECT COUNT(*) AS count FROM users",
                'Total Packages' => "SELECT COUNT(*) AS count FROM packages",
                'Total Reservations' => "SELECT COUNT(*) AS count FROM reservations",
                'Total Payments' => "SELECT COUNT(*) AS count FROM payments WHERE paymentStatus = 'Paid'",
                'Pending Payments' => "SELECT COUNT(*) AS count FROM payments WHERE paymentStatus = 'Pending'",
                'Total Reviews' => "SELECT COUNT(*) AS count FROM reviews",
                'Active Accommodations' => "SELECT COUNT(*) AS count FROM accommodations WHERE availability = 1",
                'Active Activities' => "SELECT COUNT(*) AS count FROM activities WHERE availability = 1"
            ];

            // Loop through the queries and display results
            foreach ($queries as $title => $query) {
                $result = mysqli_query($conn, $query);
                $data = mysqli_fetch_assoc($result);
                $count = $data['count'] ?? 0;

                echo "<div class='card'>
                        <h3>$count</h3>
                        <p>$title</p>
                      </div>";
            }

            // Fetching recent reservations for detailed view
            $recentReservationsQuery = "SELECT r.reservationID, u.firstName, u.lastName, p.packageName, r.tripDate, r.status
                                        FROM reservations r
                                        JOIN users u ON r.userID = u.userID
                                        JOIN packages p ON r.packageID = p.packageID
                                        ORDER BY r.createdAt DESC LIMIT 5";
            $recentReservationsResult = mysqli_query($conn, $recentReservationsQuery);
            ?>
        </div>

        <h2 style="text-align: center; margin-top: 40px;">Recent Reservations</h2>
        <table border="1" cellpadding="5" cellspacing="0" width="100%">
            <tr>
                <th>Reservation ID</th>
                <th>Customer Name</th>
                <th>Package Name</th>
                <th>Trip Date</th>
                <th>Status</th>
            </tr>
            <?php
            if (mysqli_num_rows($recentReservationsResult) > 0) {
                while ($row = mysqli_fetch_assoc($recentReservationsResult)) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['reservationID']) . "</td>
                            <td>" . htmlspecialchars($row['firstName'] . " " . $row['lastName']) . "</td>
                            <td>" . htmlspecialchars($row['packageName']) . "</td>
                            <td>" . htmlspecialchars($row['tripDate']) . "</td>
                            <td>" . htmlspecialchars($row['status']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align: center;'>No recent reservations</td></tr>";
            }

            // Close the connection
            mysqli_close($conn);
            ?>
        </table>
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
