<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username' ;
    $email    = $_POST['email'];
    $password = $_POST['password'];

    echo "<h2>Profile Page</h2>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password received but not displayed for security.<br>";
} else {
    echo "Please submit the form first.";
}
?>