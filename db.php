<?php
// db.php
$DB_HOST = 'localhost';
$DB_USER = 'root';      // change if needed
$DB_PASS = '';          // change if needed
$DB_NAME = 'cleancare';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
