<?php
include 'db.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (!in_array($role, ['student', 'lecturer'])) {
        $message = "Please select a valid role.";
        $messageType = "error";

    } elseif (strlen($matric) > 10 || strlen($name) > 100) {
        $message = "Matric or name is too long.";
        $messageType = "error";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (matric, name, password, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $matric,
            $name,
            $hashedPassword,
            $role
        );

        if ($stmt->execute()) {
            $message = "Registration successful! Welcome, lovely!";
            $messageType = "success";
        } elseif ($stmt->errno == 1062) {
            $message = "This matric number is already registered.";
            $messageType = "error";
        } else {
            $message = "Registration failed. Please try again.";
            $messageType = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <div class="brand">
        <h1>♡ User Portal ♡</h1>
        <p>YOUR LITTLE CORNER OF MAGIC</p>
    </div>

    <div class="card form-card">

        <h2>Create Account</h2>
        <p class="subtitle">Join our lovely little community ✧</p>

        <?php if ($message != "") { ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Matric Number</label>
            <input type="text" name="matric"
                   maxlength="10" required>

            <label>Full Name</label>
            <input type="text" name="name"
                   maxlength="100" required>

            <label>Password</label>
            <input type="password" name="password"
                   required>

            <label>Access Level</label>
            <select name="role" required>
                <option value="">Please select</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>

            <button type="submit" class="btn-block">
                Create My Account ♡
            </button>

        </form>

        <div class="form-footer">
            Already have an account?
            <a href="login.php">Login here</a>
        </div>

    </div>

    <div class="footer">
        Made with love and a little sparkle ♡
    </div>

</div>

</body>
</html>
