<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';
?>

<div class="text-center mt-5">
    <h2 class="fw-bold mb-4">🎮 Relax with a Game</h2>
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="card-body p-5">
            <h3>🟢 Click the Circle Game</h3>
            <p class="text-muted mb-4">Click the circle as many times as you can in 10 seconds to distract your mind!</p>

            <div id="circle" onclick="increaseScore()" class="mx-auto my-4 rounded-circle shadow" style="width: 120px; height: 120px; background-color: #ff6b6b; cursor: pointer; transition: transform 0.1s;"></div>

            <p id="score" class="h4 fw-bold mb-4">Score: 0</p>
            <button class="btn btn-primary rounded-pill btn-lg px-4" onclick="startGame()">Start Game</button>
            
            <div class="mt-5">
                <a href="recommendation.php" class="btn btn-outline-secondary">⬅ Back to Recommendation</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
