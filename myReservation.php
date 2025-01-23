<?php
// Start session and include database configuration
session_start();
include("config/config.php");

// Check if the user is logged in
if (!isset($_SESSION['userID'])) {
    // If not logged in, redirect to login.php
    header("Location: userAuthModule/login.php");
    exit;
} else {
    // If logged in, fetch reservations for the logged-in user
    $userID = $_SESSION['userID'];

    // Fetch reservations for the logged-in user
    $sql_reservations = "
        SELECT 
            r.tripDate, 
            p.packageName, 
            p.location, 
            p.type, 
            p.duration
        FROM 
            reservations r
        JOIN 
            packages p 
        ON 
            r.packageID = p.packageID
        WHERE 
            r.userID = '$userID'";

    $result_reservations = mysqli_query($conn, $sql_reservations);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Reservations</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0px;
        }

        .table-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px 0;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: rgb(33, 91, 138);
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-reservations {
            text-align: center;
            padding: 20px;
            color: #888;
        }

        .review-button {
            background-color: #3182ce;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .review-button:hover {
            background-color: #2b6cb0;
        }
    </style>
</head>

<body>

    <!-- User Nav section -->
    <?php include 'includes/topnav.php'; ?>

    <!-- Table Section -->
    <div class="table-container">
        <h1 style="font-size: 1.6em; font-weight: bold; text-align: center;">My Reservations</h1>

        <?php if (mysqli_num_rows($result_reservations) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Package Name</th>
                        <th>Details</th>
                        <th>Date</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result_reservations)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['packageName']) ?></td>
                            <td><?= htmlspecialchars($row['location']) ?> | <?= htmlspecialchars($row['type']) ?> | <?= htmlspecialchars($row['duration']) ?></td>
                            <td><?= htmlspecialchars($row['tripDate']) ?></td>
                            <td>
                                <form action="review.php" method="GET" style="margin: 0;">
                                    <button type="submit" class="review-button" name="packageName" value="<?= htmlspecialchars($row['packageName']) ?>">Review</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-reservations">No reservations found.</div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>

</html>

<?php
// Free result set
if (isset($result_reservations)) {
    mysqli_free_result($result_reservations);
}

// Close connection
mysqli_close($conn);
?>
