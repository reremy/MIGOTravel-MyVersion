<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - MIGOTravel</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
    <link rel='stylesheet' href='css/style.css'>
</head>

<body>
<div class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recover Your Password</h2>
        <form action="process_forgot_pass.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 mb-2" for="email">Email Address</label>
                <input type="email" id="email" name="email" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your email">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors">
                Send Recovery Link
            </button>
        </form>
        <p class="text-center text-gray-600 mt-4">
            Remembered your password? 
            <a href="admin_login.php" class="text-blue-600 hover:text-blue-800">Sign in</a>
        </p>
    </div>
</div>
</body>
</html>