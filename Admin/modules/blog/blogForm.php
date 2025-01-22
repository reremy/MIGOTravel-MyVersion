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
  <title>Blog Form</title>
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
    <h2 style="text-align: center;">Add Blog Post</h2>
    <div class="rowform">
        <form action="insertBlog.php" method="POST" enctype="multipart/form-data">
            <label for="blogTitle">Blog Title:</label><br>
            <input type="text" id="blogTitle" name="blogTitle" required><br><br>

            <label for="content">Content:</label><br>
            <textarea id="content" name="content" rows="6" required></textarea><br><br>

            <label for="image">Blog Image (JPEG/PNG):</label><br>
            <input type="file" id="image" name="image" accept="image/jpeg, image/png"><br><br>

            <label for="tags">Tags:</label><br>
            <input type="text" id="tags" name="tags" placeholder="e.g., travel, lifestyle"><br><br>

            <label for="status">Publish:</label><br>
            <input type="checkbox" id="status" name="status" checked><br><br>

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
