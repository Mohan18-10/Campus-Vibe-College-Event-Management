<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT r.status, r.registration_date, e.id AS event_id, e.title,
           e.category, e.event_date, e.event_time, e.venue
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.user_id = ?
    ORDER BY r.registration_date DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$registrations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations | Campus Vibe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="student-page">
    <a class="back-link" href="../index.php">← Back to Dashboard</a>
    <h1>My Registrations</h1>
    <p>Keep track of the campus events you have joined.</p>

    <section class="student-section">
        <?php if ($registrations): ?>
            <?php foreach ($registrations as $registration): ?>
                <article class="student-card registration-card">
                    <div>
                        <span class="tag"><?= htmlspecialchars($registration['category'] ?? 'Campus Event') ?></span>
                        <h3><?= htmlspecialchars($registration['title']) ?></h3>
                        <div class="registration-meta">
                            <span><?= htmlspecialchars(date('d M Y', strtotime($registration['event_date']))) ?></span>
                            <span><?= htmlspecialchars(date('h:i A', strtotime($registration['event_time']))) ?></span>
                            <span><?= htmlspecialchars($registration['venue'] ?? 'Campus Venue') ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="status-pill"><?= htmlspecialchars($registration['status']) ?></span>
                        <a class="secondary-btn" href="../event-details.php?id=<?= (int) $registration['event_id'] ?>">Event details ↗</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="student-card">
                <h2>No registrations yet</h2>
                <p>Find an event that interests you and reserve your place.</p>
                <a class="primary-btn" href="../events.php">Explore events ↗</a>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
