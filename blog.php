<?php
session_start();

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
<title>MigoTravel Blog</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-gray-50">
    <?php include 'includes/topnav.php'; ?>

    <div class="relative bg-gray-900 h-96">
        <!-- Swiper Container -->
        <div class="swiper-container h-full relative">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide relative">
                    <img src="uploads/kundasang2.jpg" alt="Travel Hero Image 1" class="w-full h-full object-cover opacity-40"/>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide relative">
                    <img src="uploads/semporna.jpg" alt="Travel Hero Image 2" class="w-full h-full object-cover opacity-40"/>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide relative">
                    <img src="uploads/sipadan.png" alt="Travel Hero Image 3" class="w-full h-full object-cover opacity-40"/>
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/kotakinabalu.jpg" alt="Travel Hero Image 4" class="w-full h-full object-cover opacity-40"/>
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/tgaru.jpg" alt="Travel Hero Image 5" class="w-full h-full object-cover opacity-40"/>
                </div>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation -->
            <div class="swiper-button-prev z-20"></div>
            <div class="swiper-button-next z-20"></div>
        </div>

    <!-- Content Section -->
    <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
        <div class="text-center pointer-events-auto">
            <h1 class="text-4xl font-bold text-white mb-4">Welcome to Our Blog</h1>
            <p class="text-3xl font-bold text-white mb-8">Explore our latest articles and updates</p>
        </div>
    </div>
</section>

    <div class="blog-list">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Latest Posts</h2>
        <div class="blog-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="blog-card">
                        <img src="<?php echo htmlspecialchars($row['imageURL'] ?: 'https://via.placeholder.com/600x200'); ?>" 
                            alt="Blog Image" 
                            class="card-img">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($row['content'], 0, 100000)); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No blog posts available.</p>
            <?php endif; ?>
        </div>
    </div>


    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.swiper-container', {
            loop: true, // Infinite loop
            autoplay: {
                delay: 5000, // Auto slide every 5 seconds
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1, // Ensure only one slide is visible at a time
            centeredSlides: true, // Center the active slide
        });
    </script>
</body>
<?php include 'includes/footer.php'; ?>
</html>

<?php
// Close connection
$conn->close();
?>
