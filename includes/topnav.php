<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MIGOTravel - Your Journey Begins Here</title>
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
<link rel='stylesheet' href='style.css'>

<nav class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-blue-600">MIGO</span>
                    <span class="text-2xl font-bold text-gray-700">Travel</span>
                </div>
            </div>  
            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-gray-700 hover:text-blue-600">Home</a>
                <a href="package.php" class="text-gray-700 hover:text-blue-600">Packages</a>
                <a href="blog.php" class="text-gray-700 hover:text-blue-600">Our Blogs</a>
                <a href="myReservation.php" class="text-gray-700 hover:text-blue-600">My Reservation</a>
                <a href="ContactUs&HelpCenterModule/contactUs.php" class="text-gray-700 hover:text-blue-600">Contact Us</a>
                <a href="ContactUs&HelpCenterModule/helpCenter.php" class="text-gray-700 hover:text-blue-600">Help Center</a>
                <?php if (isset($_SESSION['firstName'])): ?>
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['firstName']); ?>!</span>
                    <a href="userAuthModule/logout.php" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Logout</a>
                <?php else: ?>
                    <a href="userAuthModule/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>