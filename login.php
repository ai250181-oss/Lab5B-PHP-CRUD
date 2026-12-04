<?php
session_start();

if (isset($_SESSION['matric'])) {
    header("Location: users.php");
    exit();
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <div class="brand">
        <h1>♡ User Portal ♡</h1>
        <p>WELCOME TO YOUR LITTLE WORLD</p>
    </div>

    <div class="card form-card">

        <h2>Welcome Back</h2>
        <p class="subtitle">Your magical space is waiting for you ✧</p>

        <?php if ($error == "invalid") { ?>
            <div class="message error">
                Invalid matric or password. Please try again.
            </div>
        <?php } ?>

        <form action="authenticate.php" method="POST">

            <label>Matric Number</label>
            <input type="text" name="matric" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-block">
                Login to My Account ♡
            </button>

        </form>

        <div class="form-footer">
            Don't have an account?
            <a href="register.php">Register here</a>
        </div>

    </div>

    <div class="footer">
        A little princess magic awaits you ♡
    </div>

</div>

</body>
</html>