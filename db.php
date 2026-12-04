<?php

$conn = new mysqli("127.0.0.1", "root", "", "lab_5b", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
