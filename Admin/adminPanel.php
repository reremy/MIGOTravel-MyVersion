<?php
// Include database configuration
include("config/config.php");

// Query to get the number of reservations per month
$query = "SELECT MONTH(createdAt) AS month, YEAR(createdAt) AS year, COUNT(*) AS reservationCount
          FROM reservations
          WHERE status = 'Confirmed'
          GROUP BY YEAR(createdAt), MONTH(createdAt)
          ORDER BY YEAR(createdAt), MONTH(createdAt)";
$result = mysqli_query($conn, $query);

// Initialize arrays for months and reservation counts
$months = [];
$reservationCounts = [];

// Fetch the data from the query
while ($row = mysqli_fetch_assoc($result)) {
    $months[] = date("F", mktime(0, 0, 0, $row['month'], 10)); // Convert month number to month name
    $reservationCounts[] = $row['reservationCount'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" type="text/css" href="../../css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js library -->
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

        .chart-container {
            width: 70%;
            margin: 40px auto;
            text-align: center;
        }

        .styled-table {
            width: 80%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            font-family: 'Raleway', sans-serif;
            text-align: left;
        }

        .styled-table thead tr {
            background-color: #2563eb;
            color: #ffffff;
            text-align: center;
            font-weight: bold;
        }

        .styled-table th, .styled-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }

        .styled-table tbody tr {
            border-bottom: 1px solid #dddddd;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .styled-table tbody tr:last-of-type {
            border-bottom: 2px solid #2563eb;
        }

        .styled-table tbody tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
        }

        .styled-table tbody tr td {
            text-align: center;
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

            foreach ($queries as $title => $query) {
                $result = mysqli_query($conn, $query);
                $data = mysqli_fetch_assoc($result);
                $count = $data['count'] ?? 0;

                echo "<div class='card'>
                        <h3>$count</h3>
                        <p>$title</p>
                      </div>";
            }
            ?>
        </div>

        <!-- New Chart Section -->
        <div class="chart-container">
            <h2>Reservation Overview</h2>
            <canvas id="reservationChart"></canvas>
        </div>

        <h2 style="text-align: center; margin-top: 40px;">Recent Reservations</h2>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Reservation ID</th>
                    <th>Customer Name</th>
                    <th>Package Name</th>
                    <th>Trip Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recentReservationsQuery = "SELECT r.reservationID, u.firstName, u.lastName, p.packageName, r.tripDate, r.status
                                            FROM reservations r
                                            JOIN users u ON r.userID = u.userID
                                            JOIN packages p ON r.packageID = p.packageID
                                            ORDER BY r.createdAt DESC LIMIT 5";
                $recentReservationsResult = mysqli_query($conn, $recentReservationsQuery);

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
                ?>
            </tbody>
        </table>

    </div>
    <script>
        // Use PHP to pass dynamic data to JavaScript
        const months = <?php echo json_encode($months); ?>; // Month names array
        const reservationCounts = <?php echo json_encode($reservationCounts); ?>; // Reservation counts array

        const ctx = document.getElementById('reservationChart').getContext('2d');
        const reservationChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months, // Months from PHP
                datasets: [{
                    label: 'Reservations',
                    data: reservationCounts, // Reservation counts from PHP
                    backgroundColor: 'rgba(37, 99, 235, 0.5)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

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
