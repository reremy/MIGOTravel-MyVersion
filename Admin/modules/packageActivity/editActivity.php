<?php
$configPath = '../../config/config.php';
$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

if (file_exists($configPath)) {
    include $configPath;
} else {
    echo "Configuration file not found.";
}

$activityID = $_GET['id'];

$sql = "SELECT * FROM activities WHERE activityID = $activityID";
$result = mysqli_query($conn, $sql);
$activity = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $activityName = mysqli_real_escape_string($conn, $_POST['activityName']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $availability = isset($_POST['availability']) ? 1 : 0;
    $packageID = intval($_POST['packageID']);

    $update_sql = "UPDATE activities SET activityName='$activityName', description='$description', availability='$availability', packageID='$packageID' WHERE activityID = $activityID";

    if (mysqli_query($conn, $update_sql)) {
        echo "Activity updated successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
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
    <title>Edit Activity</title>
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
    <h2 style="text-align: center;">Edit Activity</h2>
    <div class="rowform">
        <form method="POST" enctype="multipart/form-data">
            <label for="activityName">Activity Name:</label>
            <input type="text" id="activityName" name="activityName" value="<?= htmlspecialchars($activity['activityName']) ?>" required><br><br>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="6" required><?= htmlspecialchars($activity['description']) ?></textarea><br><br>

            <label for="availability">Availability:</label>
            <input type="checkbox" id="availability" name="availability" <?= $activity['availability'] ? 'checked' : '' ?>><br><br>

            <label for="packageID">Package:</label><br>
            <select id="packageID" name="packageID" required>
                <?php
                $packages_sql = "SELECT packageID, packageName FROM packages WHERE availability = 1";
                $packages_result = mysqli_query($conn, $packages_sql);

                while ($row = mysqli_fetch_assoc($packages_result)) {
                    $selected = $row['packageID'] == $activity['packageID'] ? 'selected' : '';
                    echo "<option value='" . $row['packageID'] . "' $selected>" . htmlspecialchars($row['packageName']) . "</option>";
                }
                ?>
            </select><br><br>

            <button type="submit">Update Activity</button>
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
