<?php
// db.php
$host = 'localhost';
$dbname = 'oats_to_go'; // Make sure this matches the database name you created
$username = 'root';     // Default XAMPP/WAMP username
$password = '';         // Default XAMPP/WAMP password (usually blank)

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>