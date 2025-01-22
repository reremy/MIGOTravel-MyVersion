<?php 
include("../../config/config.php");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog List</title>
</head>
<body>
    <h2>Blog Posts</h2>
    <a href="blogForm.php">Create New Blog</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM blog ORDER BY createdAt DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['blogID']}</td>
                <td>{$row['title']}</td>
                <td>
                    <a href='editBlog.php?id={$row['blogID']}'>Edit</a> |
                    <a href='deleteBlog.php?id={$row['blogID']}' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
