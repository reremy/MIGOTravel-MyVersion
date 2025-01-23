<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MIGOTravel</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
    <link rel='stylesheet' href='../style.css'>
</head>

<body>

<?php if (isset($_SESSION['username'])): ?>
    <div class="p-4 bg-green-100 text-green-800">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
    </div>
<?php endif; 
?>

<!-- Login Modal -->
<div id="loginModal" class="modal">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="modal-content bg-white rounded-lg shadow-xl max-w-md w-full p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Login to MIGOTravel</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form class="space-y-6" method="POST" action="login.php">
                <div>
                    <label class="block text-gray-700 mb-2" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your email" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2" for="password">Password</label>
                    <input type="password" id="password" name="password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your password" required>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-gray-600">Remember me</span>
                    </label>
                    <a href="forgotPass.php" class="text-blue-600 hover:text-blue-800">Forgot Password?</a>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    Sign In
                </button>
                <p class="text-center text-gray-600">
                    Don't have an account? 
                    <a href="register.php" class="text-blue-600 hover:text-blue-800">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php
session_start();
include("../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn = new mysqli('localhost', 'root', '', 'migo');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT userID, firstName, password FROM users WHERE email = ? AND role = 'user'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($userID, $firstName, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
        $_SESSION['userID'] = $userID;
        $_SESSION['firstName'] = $firstName;
        echo "<script>alert('Login successful! Redirecting to homepage...'); window.location.href = '../index.php';</script>";
    } else {
        echo "<script>alert('Invalid email or password.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<script>
function closeModal() {
    document.getElementById('loginModal').style.display = 'none';
}
function closeModal() { 
    window.location.href = '../index.php';
}
</script>
</body>
</html>