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
        <form>
            <div>
                <label for="name">Full Name</label>
                <input type="text" id="name" placeholder="Enter your full name">
            </div>
            <div>
                <label for="email">Email Address</label>
                <input type="email" id="email" placeholder="Enter your email">
            </div>
            <div>
                <label for="message">Message</label>
                <textarea id="message" placeholder="Enter your message"></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>
</body>
</html>