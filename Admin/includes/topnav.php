<?php
session_start();
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MIGOTravel - Your Journey Begins Here</title>
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
<link rel='stylesheet' href='style.css'>

<nav class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <span class="text-2xl font-bold text-blue-600">MIGO</span>
                <span class="text-2xl font-bold text-gray-700">Travel</span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <input type="text" placeholder="Search" class="p-2 border rounded w-64"/>
                    <button class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Search</button>
                </div>
                <?php if (isset($_SESSION['adminFirstName'])): ?>
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['adminFirstName']); ?>!</span>
                    <a href="../Admin/modules/adminAuthModule/admin_logout.php" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Logout</a>
                <?php else: ?>
                    <a href="../Admin/modules/adminAuthModule/admin_login.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>