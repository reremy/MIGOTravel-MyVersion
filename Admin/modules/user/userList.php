<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "migo"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch users from the database
$sql = "SELECT userID, firstName, lastName, email, phoneNumber, role, createdAt FROM user";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
</head>
<body>
    <h1>User List</h1>
    <table border="1">
        <tr>
            <th>UserID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Role</th>
            <th>Created At</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["userID"]. "</td>
                        <td>" . $row["firstName"]. "</td>
                        <td>" . $row["lastName"]. "</td>
                        <td>" . $row["email"]. "</td>
                        <td>" . $row["phoneNumber"]. "</td>
                        <td>" . $row["role"]. "</td>
                        <td>" . $row["createdAt"]. "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No users found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>