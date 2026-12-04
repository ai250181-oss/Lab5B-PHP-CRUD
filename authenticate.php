<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$matric = trim($_POST['matric'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare(
    "SELECT matric, password FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['matric'] = $user['matric'];

        header("Location: users.php");
        exit();
    }
}

header("Location: login.php?error=invalid");
exit();
?>
