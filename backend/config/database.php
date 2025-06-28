<?php
$conn = new mysqli("localhost", "root", "", "eventSystem");

if ($conn->connect_error) {
    die("Database connection failed");
}
// session_start();
?>