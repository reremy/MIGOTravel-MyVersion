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
<html>
<head>
    <title>Create Blog</title>
</head>
<body>
    <h2>Create Blog</h2>
    <form method="POST" action="insertBlog.php" enctype="multipart/form-data">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>
        
        <label>Content:</label><br>
        <textarea name="content" required></textarea><br><br>
        
        <label>Image:</label><br>
        <input type="file" name="image"><br><br>
        
        <input type="submit" value="Create">
    </form>
</body>
</html>
