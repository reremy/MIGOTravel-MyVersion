<?php
session_start();

if (isset($_SESSION['adminID'])) {
    // Unset all session variables
    session_unset();

    // Destroy the session
    session_destroy();

    echo '<script type="text/javascript">
            alert("Logout successful!");
            window.location.href = "../../index.php";
          </script>';
    exit(); // Make sure to exit after performing the redirection
} else {
    echo '<script type="text/javascript">
            window.location.href = "../../index.php";
          </script>';
    exit();
}
?>