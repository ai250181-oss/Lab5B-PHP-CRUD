<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query(
    "SELECT matric, name, role FROM users ORDER BY name ASC"
);

$totalUsers = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];

$currentMatric = $_SESSION['matric'];

$stmt = $conn->prepare(
    "SELECT name FROM users WHERE matric = ?"
);
$stmt->bind_param("s", $currentMatric);
$stmt->execute();

$currentUser = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <div class="brand">
        <h1>♡ User Portal ♡</h1>
        <p>YOUR LITTLE WORLD OF MAGIC</p>
    </div>

    <div class="card">

        <div class="dashboard-header">
            <div>
                <h2>Welcome, <?php echo htmlspecialchars($currentUser['name'] ?? 'Princess'); ?>!</h2>
                <p>Here is your lovely user management dashboard ✧</p>
            </div>

            <a href="logout.php" class="btn">Logout ♡</a>
        </div>

        <div class="stats">

            <div class="stat-card">
                <h3><?php echo (int)$totalUsers; ?></h3>
                <p>Total Users ♡</p>
            </div>

            <div class="stat-card">
                <h3>✧</h3>
                <p>Princess Portal</p>
            </div>

            <div class="stat-card">
                <h3>♡</h3>
                <p>Welcome Back</p>
            </div>

        </div>

        <h2 style="font-size:24px;">User Collection</h2>
        <p class="subtitle">Manage your lovely community members below.</p>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Matric</th>
                        <th>Name</th>
                        <th>Level</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['matric']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <span class="badge-role">
                                <?php echo htmlspecialchars($row['role']); ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-links">

                                <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                                    ✎ Update
                                </a>

                                <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                    ♡ Delete
                                </a>

                            </div>
                        </td>

                    </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

    <div class="footer">
        Thank you for visiting our princess portal ♡
    </div>

</div>

</body>
</html>
