<?php
$host = 'localhost';
$username = 'root';
$password = ''; // your MySQL password if any
$database = 'hostel_db';

$conn = new mysqli($host, $username, $password, $database);//mysqli helps us to interact with the mysql server 

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
