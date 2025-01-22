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
  <title>Package Form</title>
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
    <h2 style="text-align: center;">Add Package</h2>
    <div class="rowform">
        <form action="insertPackage.php" method="POST" enctype="multipart/form-data">
            <label for="packageName">Package Name:</label><br>
            <input type="text" id="packageName" name="packageName" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" required></textarea><br><br>

            <label for="location">Location:</label><br>
            <select id="location" name="location" required>
                <option value="">Select Location</option>
                <option value="KotaKinabalu">Kota Kinabalu</option>
                <option value="Kundasang">Kundasang</option>
                <option value="Semporna">Semporna</option>
            </select><br><br>

            <label for="type">Type:</label><br>
            <select id="type" name="type" required>
                <option value="">Select Type</option>
                <option value="Budget">Budget</option>
                <option value="Honeymoon">Honeymoon</option>
                <option value="Premium">Premium</option>
            </select><br><br>

            <label for="price">Price (RM):</label><br>
            <input type="number" id="price" name="price" min="0.01" step="0.01" required><br><br>

            <label for="duration">Duration:</label><br>
            <select id="duration" name="duration" required>
                <option value="">Select Duration</option>
                <option value="2D1N">2D1N</option>
                <option value="3D2N">3D2N</option>
                <option value="4D3N">4D3N</option>
                <option value="Custom">Custom</option>
            </select><br><br>

            <label for="image">Package Image (JPEG/PNG):</label><br>
            <input type="file" id="image" name="image" accept="image/jpeg, image/png" required><br><br>

            <label for="availability">Availability:</label><br>
            <input type="checkbox" id="availability" name="availability" checked><br><br>

            <button type="submit">Submit</button>
        </form>
    </div>
  </div>

  <?php
  // Ensure $conn is defined and connected before closing it
  if (isset($conn) && $conn instanceof mysqli) {
      mysqli_close($conn);
  }
  ?>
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
