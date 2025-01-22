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
    <title>Blog List</title>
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
        <h2 style="text-align: center;">Manage Blog Posts</h2>
        <div class="rowform">
            <?php
            if (isset($conn) && $conn instanceof mysqli) {
                $sql_blog = "SELECT blogID, title, content, imageURL, createdAt 
                             FROM blog
                             ORDER BY createdAt DESC";
                $result = mysqli_query($conn, $sql_blog);
                $rowcount = mysqli_num_rows($result);

                if ($rowcount > 0) {
                    // Start the table
                    echo "<table border='1' cellpadding='5' cellspacing='0' width='100%'>";
                    echo "<tr>";
                    echo "<th>Blog ID</th>";
                    echo "<th>Title</th>";
                    echo "<th>Content</th>";
                    echo "<th>Image</th>";
                    echo "<th>Created At</th>";
                    echo "<th>Actions</th>";
                    echo "</tr>";

                    // Dynamically create HTML table rows based on output data from the blog table
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["blogID"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                        echo "<td>" . htmlspecialchars(substr($row["content"], 0, 100)) . "...</td>";

                        // Display Image
                        echo "<td>";
                        if (!empty($row["imageURL"])) {
                            echo "<img src='" . htmlspecialchars($row["imageURL"]) . "' alt='Blog Image' style='max-width:100px; height:auto;'>";
                        } else {
                            echo "No Image";
                        }
                        echo "</td>";

                        echo "<td>" . htmlspecialchars($row["createdAt"]) . "</td>";

                        echo "<td>";
                        echo "<a href='editBlog.php?id=" . urlencode($row["blogID"]) . "'>Edit</a> | ";
                        echo "<a href='deleteBlog.php?id=" . urlencode($row["blogID"]) . "' onclick='return confirm(\"Are you sure you want to delete this blog post?\");'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                    // Display row count
                    echo "<p>Row Count: $rowcount</p>";
                } else {
                    echo "<p>No blog posts found.</p>";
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
