<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';
?>

<div class="text-center mt-5">
    <h2 class="fw-bold mb-4">🌿 Relax & Breathe</h2>
    
    <div class="row justify-content-center">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h3>🫁 Breathing Exercise</h3>
                    <div id="breathing-circle" class="mx-auto my-4 bg-success rounded-circle shadow" style="width: 150px; height: 150px; transition: transform 4s ease-in-out;"></div>
                    <button class="btn btn-primary rounded-pill mb-3" onclick="startBreathing()">Start Breathing</button>
                    <p id="breathing-text" class="fw-bold text-muted mt-2"></p>
                </div>
            </div>
        </div>
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h3>🎵 Relaxing Music</h3>
                    <p class="text-muted mt-3 mb-4">Listen to calming nature sounds.</p>
                    <button class="btn btn-success rounded-pill px-4" onclick="playMusic()">Play</button>
                    <button class="btn btn-danger rounded-pill px-4" onclick="pauseMusic()">Pause</button>
                    
                    <audio id="music" loop class="d-none">
                        <source src="assets/media/relax.mp4" type="audio/mpeg">
                    </audio>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="recommendation.php" class="btn btn-outline-secondary">⬅ Back to Recommendation</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
