<?php
$configPath = '../../config/config.php';
$sideNavPath = '../../includes/sideNav.php';
$topNavPath = '../../includes/topnav.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM blog WHERE blogID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
</head>
<body>
    <h2>Edit Blog</h2>
    <form method="POST" action="insertBlog.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $post['blogID']; ?>">
        
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo $post['title']; ?>" required><br><br>
        
        <label>Content:</label><br>
        <textarea name="content" required><?php echo $post['content']; ?></textarea><br><br>
        
        <label>Image (optional):</label><br>
        <input type="file" name="image"><br><br>
        
        <input type="submit" value="Update">
    </form>
</body>
</html>
