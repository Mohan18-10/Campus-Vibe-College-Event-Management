<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ? AND role = 'student'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    http_response_code(404);
    exit("Student profile not found.");
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM registrations WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$registrationCount = (int) $stmt->get_result()->fetch_row()[0];
$initial = strtoupper(substr($user['name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Campus Vibe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="student-page">
    <a class="back-link" href="../index.php">← Back to Dashboard</a>
    <h1>My Profile</h1>
    <p>Your Campus Vibe account at a glance.</p>

    <section class="student-card">
        <div class="profile-summary">
            <div class="avatar"><?= htmlspecialchars($initial) ?></div>
            <div>
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <p>Student account · <?= htmlspecialchars($user['email']) ?></p>
            </div>
        </div>
    </section>

    <section class="student-section">
        <h2>Account information</h2>
        <div class="student-card">
            <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?: 'Not provided') ?></p>
            <p><strong>Events registered:</strong> <?= number_format($registrationCount) ?></p>
        </div>
        <div class="profile-links">
            <a class="primary-btn" href="my-registrations.php">My registrations ↗</a>
            <a class="secondary-btn" href="../settings.php">Account settings</a>
            <a class="secondary-btn" href="../events.php">Explore events</a>
        </div>
    </section>
</main>
</body>
</html>
