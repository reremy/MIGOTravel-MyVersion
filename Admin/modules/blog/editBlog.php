<?php
$configPath = '../../config/config.php';
$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

if (file_exists($configPath)) {
    include $configPath;
} else {
    echo "Configuration file not found.";
    exit;
}

// Check if the blog ID is provided
if (isset($_GET['id'])) {
    $blogID = intval($_GET['id']);

    if (isset($conn) && $conn instanceof mysqli) {
        $sql = "SELECT * FROM blog WHERE blogID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $blogID);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $title = $row['title'];
            $content = $row['content'];
            $image = $row['imageURL'];
        } else {
            echo "Blog post not found.";
            exit;
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Database connection not established.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}

// Handle form submission for updating blog
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $uploadDir = '../../../uploads/';
    $imagePath = null;

    // Check if a new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            $imagePath = "uploads/" . $fileName;

            // Delete the old image if necessary
            if (file_exists($uploadDir . $image)) {
                unlink($uploadDir . $image);
            }
        }
    }

    if ($imagePath) {
        $sql = "UPDATE blog SET title = ?, content = ?, imageURL = ? WHERE blogID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $title, $content, $imagePath, $blogID);
    } else {
        $sql = "UPDATE blog SET title = ?, content = ? WHERE blogID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $blogID);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo "Blog updated successfully!";
        header("Location: blogList.php");
        exit;
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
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
    <title>Edit Blog</title>
</head>

<body>
    <?php include '../../includes/sideNav.php'; ?>
    <?php include '../../includes/topNav.php'; ?>

    <div class="main">
        <h2 style="text-align: center;">Edit Blog ID: <?= htmlspecialchars($blogID) ?></h2>
        <div class="rowform">
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required><br><br>

                <label for="content">Content:</label>
                <textarea id="content" name="content" rows="6" required><?= htmlspecialchars($content) ?></textarea><br><br>

                <label for="image">Image (optional):</label>
                <input type="file" id="image" name="image" accept="image/jpeg, image/png"><br><br>

                <button type="submit">Update Blog</button>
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
