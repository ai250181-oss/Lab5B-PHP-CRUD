<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$matric = $_GET['matric'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $role = $_POST['role'] ?? '';

    if ($name === '' || strlen($name) > 100 ||
        !in_array($role, ['student', 'lecturer'])) {
        die("Invalid input. Please go back and try again.");
    }

    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, role = ? WHERE matric = ?"
    );

    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();

    header("Location: users.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT matric, name, role FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <div class="brand">
        <h1>♡ User Portal ♡</h1>
        <p>USER MANAGEMENT</p>
    </div>

    <div class="card form-card">

        <h2>Edit User</h2>
        <p class="subtitle">Update your member details ✧</p>

        <form method="POST">

            <label>Matric Number</label>
            <input type="text"
                   value="<?php echo htmlspecialchars($user['matric']); ?>"
                   disabled>

            <label>Full Name</label>
            <input type="text"
                   name="name"
                   value="<?php echo htmlspecialchars($user['name']); ?>"
                   maxlength="100"
                   required>

            <label>Access Level</label>

            <select name="role" required>

                <option value="student"
                    <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>
                    Student
                </option>

                <option value="lecturer"
                    <?php echo $user['role'] === 'lecturer' ? 'selected' : ''; ?>>
                    Lecturer
                </option>

            </select>

            <button type="submit" class="btn-block">
                Save Changes ♡
            </button>

            <p class="form-footer">
                <a href="users.php">← Back to Dashboard</a>
            </p>

        </form>

    </div>

    <div class="footer">
        Made with love ♡
    </div>

</div>

</body>
</html>
