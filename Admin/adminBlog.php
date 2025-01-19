<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "migo"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add or Update Blog
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $imageURL = $conn->real_escape_string($_POST['imageURL']);
    $createdBy = intval($_POST['createdBy']);
    $id = isset($_POST['blogID']) ? intval($_POST['blogID']) : null;

    if ($id) {
        // Update existing blog
        $sql = "UPDATE blog SET title='$title', content='$content', imageURL='$imageURL', createdBy=$createdBy WHERE blogID=$id";
    } else {
        // Add new blog
        $sql = "INSERT INTO blog (title, content, imageURL, createdBy) VALUES ('$title', '$content', '$imageURL', $createdBy)";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Blog saved successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Delete Blog
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM blog WHERE blogID=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Blog deleted successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch existing blogs
$sql = "SELECT * FROM blog ORDER BY createdAt DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Admin Panel</title>
</head>
<body>
    <h1>Blog Admin Panel</h1>

    <form method="POST" action="">
        <input type="hidden" name="blogID" id="blogID">
        
        <label for="title">Title:</label><br>
        <input type="text" name="title" id="title" required><br><br>

        <label for="content">Content:</label><br>
        <textarea name="content" id="content" rows="5" required></textarea><br><br>

        <label for="imageURL">Image URL:</label><br>
        <input type="text" name="imageURL" id="imageURL" required><br><br>

        <label for="createdBy">Created By (User ID):</label><br>
        <input type="number" name="createdBy" id="createdBy" required><br><br>

        <button type="submit">Save</button>
    </form>

    <h2>Existing Blogs</h2>
    <table border="1">
        <tr>
            <th>Title</th>
            <th>Content</th>
            <th>Image</th>
            <th>Created By</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['content']) ?></td>
                    <td><img src="<?= htmlspecialchars($row['imageURL']) ?>" alt="Blog Image" width="100"></td>
                    <td><?= htmlspecialchars($row['createdBy']) ?></td>
                    <td><?= htmlspecialchars($row['createdAt']) ?></td>
                    <td>
                        <a href="?edit=<?= $row['blogID'] ?>">Edit</a> | 
                        <a href="?delete=<?= $row['blogID'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No blogs found.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
