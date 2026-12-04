<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Location: users.php");
    exit();
}

$matric = $_GET['matric'] ?? '';

if ($matric === '') {
    header("Location: users.php");
    exit();
}

// Prevent deleting the currently logged-in account
if ($matric === $_SESSION['matric']) {
    header("Location: users.php?error=selfdelete");
    exit();
}

$stmt = $conn->prepare(
    "DELETE FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$stmt->close();

header("Location: users.php");
exit();
?>
