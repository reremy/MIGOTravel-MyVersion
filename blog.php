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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Blog</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
    <link rel='stylesheet' href='style.css'>
    <style>
        /* Additional specific styles if needed */
        .blog-list {
            max-width: 1000px;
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
        max-width: 1200px; /* Set a max-width for the grid */
        margin: 0 auto; /* Center the grid */
        }
        }
        .blog-card {
            background: #fff;
            max-width: 100%;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

    </style>
</head>
<body class="bg-gray-50">
    <?php include 'includes/topnav.php'; ?>

   <!-- User Info Section -->
   <div class="flex justify-end p-4">
        <?php if (isset($_SESSION['firstName'])): ?>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['firstName']); ?>!</span>
                <a href="userAuthModule/logout.php" class="text-blue-600 hover:text-blue-800">Logout</a>
            </div>
        <?php else: ?>
            <a href="userAuthModule/login.php" class="text-blue-600 hover:text-blue-800">Login</a>
        <?php endif; ?>
    </div>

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
<style>
    .hero {
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        height: 50vh; /* Full viewport height */
        position: relative;
    }

    .swiper-container {
        width: 100%;
        height: 100%;
    }

    .swiper-wrapper {
        display: flex;
    }

    .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .overlay {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.4); /* Optional semi-transparent background */
    }

    .overlay h1, .overlay p {
        color: white;
        margin-bottom: 20px;
    }
</style>

    <div class="blog-list">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Latest Posts</h2>
        <div class="blog-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="blog-card">
                        <img src="<?php echo htmlspecialchars($row['imageURL'] ?: 'https://via.placeholder.com/600x200'); ?>" 
                             alt="Blog Image" 
                             class="card-img">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($row['content'], 0, 100000)) . '.'; ?></p>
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
