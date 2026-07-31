<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'includes/db.php';

$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mood'])) {
    $mood = $_POST['mood'];
    if (in_array($mood, ['Happy', 'Neutral', 'Sad'])) {
        $stmt = $pdo->prepare("INSERT INTO mood_entries (user_id, mood) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $mood]);
        $success = "Mood logged successfully!";
    }
}

// Fetch history
$stmt = $pdo->prepare("SELECT mood, created_at FROM mood_entries WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$_SESSION['user_id']]);
$moods = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="mood-wrapper">

    <!-- Mood Entry Card -->
    <div class="card shadow border-0 mood-card">
        <div class="card-body p-4 text-center">
            <h3 class="mb-4">How are you feeling today?</h3>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="d-flex justify-content-center gap-3">

                <button type="submit" name="mood" value="Happy"
                    class="btn btn-outline-success rounded-circle shadow-sm mood-btn">
                    😀
                </button>

                <button type="submit" name="mood" value="Neutral"
                    class="btn btn-outline-warning rounded-circle shadow-sm mood-btn">
                    😐
                </button>

                <button type="submit" name="mood" value="Sad"
                    class="btn btn-outline-danger rounded-circle shadow-sm mood-btn">
                    😔
                </button>

            </form>
        </div>
    </div>

    <!-- Recent Moods Card -->
    <div class="card shadow border-0 mood-card">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Recent Moods</h3>

            <?php if (count($moods) > 0): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($moods as $m): ?>
                        <li class="list-group-item">

                            <?php
                            $emoji = '😐';
                            if ($m['mood'] == 'Happy') $emoji = '😀';
                            if ($m['mood'] == 'Sad') $emoji = '😔';
                            ?>

                            <div class="text-center">
                                <strong><?= $emoji ?> <?= htmlspecialchars($m['mood']) ?></strong><br>
                                <small class="text-muted">
                                    <?= date('M d, Y h:i A', strtotime($m['created_at'])) ?>
                                </small>
                            </div>

                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-center text-muted">No mood entries yet.</p>
            <?php endif; ?>

        </div>
    </div>

</div>>

<?php include 'includes/footer.php'; ?>
