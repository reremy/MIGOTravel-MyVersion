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
    <title>Activity Form</title>
</head>

<body>
    <?php
    if (file_exists($topNavPath)) {
        include $topNavPath;
    } else {
        echo "Top navigation file not found.";
    }

    if (file_exists($sideNavPath)) {
        include $sideNavPath;
    } else {
        echo "Side navigation file not found.";
    }
    ?>

    <div class="main">
        <h2 style="text-align: center;">Add New Activity</h2>
        <div class="rowform">
            <form action="insertActivity.php" method="POST">
            <label for="packageID">Package:</label><br>
                <select name="packageID" id="packageID" required>
                    <?php
                    $sql = "SELECT packageID, packageName FROM packages WHERE availability = 1";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . $row['packageID'] . "'>" . $row['packageName'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No available packages</option>";
                    }
                    ?>
                </select><br><br>

                <label for="activityName">Activity Name:</label><br>
                <input type="text" id="activityName" name="activityName" required><br><br>

                <label for="description">Description:</label><br>
                <textarea id="description" name="description" rows="6" required></textarea><br><br>

                <label for="availability">Availability:</label><br>
                <input type="checkbox" id="availability" name="availability" checked><br><br>

               

                <button type="submit">Submit</button>
            </form>
        </div>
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
