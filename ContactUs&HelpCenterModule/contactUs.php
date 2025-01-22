<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel='stylesheet' href='../css/style.css'>
</head>
<body>
<!-- Back Button -->
<div class="back-button">
    <a href="javascript:history.back()" class="text-blue-600 hover:text-blue-800"> Back</a>
</div>
<!-- Contact Us Section -->
<div class="contact-us">
    <div class="container">
        <h2>Contact Us</h2>
        <form action="contactUs.php" method="POST">
            <div>
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            <div>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div>
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Enter your message" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $status = 'pending';
    $createdAt = date('Y-m-d H:i:s');

    $conn = new mysqli('localhost', 'root', '', 'migo');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch userID based on the entered email
    $stmt = $conn->prepare("SELECT userID FROM users WHERE email = ?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($userID);
    $stmt->fetch();
    $stmt->close();

    // If userID is not found, set it to null
    if (empty($userID)) {
        $userID = null;
    }

    // Insert the contact message into the contacts table
    $stmt = $conn->prepare("INSERT INTO contacts (userID, message, status, createdAt) VALUES (?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("isss", $userID, $message, $status, $createdAt);

    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>