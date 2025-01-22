<?php
// Database connection
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = "";     // Replace with your database password
$dbname = "migo";   // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch blog posts
$sql = "SELECT blogID, title, content, imageURL, createdAt FROM blog ORDER BY createdAt DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/newstyle.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Blog</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to the provided CSS -->
    <style>
        /* Additional specific styles if needed */
        .blog-list {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .blog-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php include 'includes/topnav.php'; ?>

    <section class="hero">
    <div class="overlay">
        <h1 class="hero-title">Welcome to Our Blog</h1>
        <p class="hero-subtitle">Explore our latest articles and updates</p>
    </div>
</section>

    <div class="blog-list">
        <h2 class="text-center">Latest Posts</h2>
        <div class="blog-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="blog-card">
                        <img src="<?php echo htmlspecialchars($row['imageURL'] ?: 'https://via.placeholder.com/600x200'); ?>" 
                             alt="Blog Image" 
                             class="card-img">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($row['content'], 0, 100)) . '...'; ?></p>
                        <a href="blogDetail.php?id=<?php echo $row['blogID']; ?>" class="text-blue-600 font-bold">Read More</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No blog posts available.</p>
            <?php endif; ?>
        </div>
    </div>

   
<?php include 'includes/footer.php'; ?>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
