<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'includes/db.php';
$user_id = $_SESSION['user_id'];

// Fetch stress data for trend chart
$stmt = $pdo->prepare("SELECT score, DATE_FORMAT(created_at, '%b %d') as date FROM stress_assessments WHERE user_id = ? ORDER BY created_at ASC LIMIT 10");
$stmt->execute([$user_id]);
$stressData = $stmt->fetchAll();
$stressDates = [];
$stressScores = [];
foreach ($stressData as $row) {
    $stressDates[] = $row['date'];
    $stressScores[] = $row['score'];
}

// Fetch mood data for distribution chart
$stmt = $pdo->prepare("SELECT mood, COUNT(*) as count FROM mood_entries WHERE user_id = ? GROUP BY mood");
$stmt->execute([$user_id]);
$moodData = $stmt->fetchAll();
$moodLabels = [];
$moodCounts = [];
foreach ($moodData as $row) {
    $moodLabels[] = $row['mood'];
    $moodCounts[] = $row['count'];
}

include 'includes/header.php';
?>

<div class="row mt-4">
    <div class="col-12 mb-4">
        <h2 class="fw-bold text-success">Wellness Dashboard</h2>
        <p class="text-muted">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>! Here are your wellness insights.</p>
    </div>

    <!-- Stress Trend Chart -->
    <div class="col-md-7 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body p-4">
                <h4 class="mb-4">Stress Level Trend</h4>
                <?php if (count($stressScores) > 0): ?>
                    <div class="chart-container">
                    <canvas id="stressChart"></canvas>
                    </div>
                <?php else: ?>
                    <p class="text-muted mt-5 text-center">No stress assessments taken yet. <a href="assessment.php">Take one now</a>.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Mood Distribution Chart -->
    <div class="col-md-5 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body p-4">
                <h4 class="mb-4">Mood Distribution</h4>
                <?php if (count($moodCounts) > 0): ?>
                    <div class="chart-container">
                    <canvas id="moodChart"></canvas>
                    </div>
                <?php else: ?>
                    <p class="text-muted mt-5 text-center">No moods logged yet. <a href="mood.php">Log your mood</a>.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stress Line Chart
    <?php if (count($stressScores) > 0): ?>
    const ctxStress = document.getElementById('stressChart').getContext('2d');
    new Chart(ctxStress, {
        type: 'line',
        data: {
            labels: <?= json_encode($stressDates) ?>,
            datasets: [{
                label: 'Stress Score (Higher is more stressed)',
                data: <?= json_encode($stressScores) ?>,
                borderColor: 'rgba(220, 53, 69, 1)',
                backgroundColor: 'rgba(220, 53, 69, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 30
                }
            }
        }
    });
    <?php endif; ?>

    // Mood Doughnut Chart
    <?php if (count($moodCounts) > 0): ?>
    const ctxMood = document.getElementById('moodChart').getContext('2d');
    new Chart(ctxMood, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($moodLabels) ?>,
            datasets: [{
                data: <?= json_encode($moodCounts) ?>,
                backgroundColor: [
                    'rgba(25, 135, 84, 0.7)', // Happy (Green)
                    'rgba(255, 193, 7, 0.7)', // Neutral (Yellow)
                    'rgba(220, 53, 69, 0.7)'  // Sad (Red)
                ]
            }]
        }
    });
    <?php endif; ?>
});
</script>

<?php include 'includes/footer.php'; ?>
