<?php
include("../../config/config.php");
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
  <div class="topNav">
    <img src="../../img/logo.png" alt="Logo">
    <a href="login.php">
      <i class="fa fa-sign-in" style="font-size: 12px;"></i> Login
    </a>
  </div>

  <?php include '../../includes/sideNav.php'; ?>

  <div class="main">
    <h2 style="text-align: center;">Add Package</h2>
    <div class="rowform">
        <form action="insertPackage.php" method="POST" enctype="multipart/form-data">
            <label for="packageName">Package Name:</label><br>
            <input type="text" id="packageName" name="packageName" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" required></textarea><br><br>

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

            <label for="inclusions">Inclusions (PDF):</label><br>
            <input type="file" id="inclusions" name="inclusions" accept="application/pdf" required><br><br>

            <label for="availability">Availability:</label><br>
            <input type="checkbox" id="availability" name="availability" checked><br><br>

            <button type="submit">Submit</button>
        </form>
    </div>
  </div>

  <script>
    /* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content */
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
<?php
mysqli_close($conn);
?>
