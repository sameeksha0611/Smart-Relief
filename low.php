<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';
?>

<div class="text-center mt-5">
    <h2 class="fw-bold mb-4">⏳ Relax & Take a Break</h2>
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="card-body p-5">
            <button class="btn btn-success btn-lg rounded-pill mb-4" onclick="startTimer()">Start 2-Min Timer</button>
            <p id="timer" class="display-6 fw-bold text-muted"></p>
            
            <div class="mt-5">
                <a href="recommendation.php" class="btn btn-outline-secondary">⬅ Back to Recommendation</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
