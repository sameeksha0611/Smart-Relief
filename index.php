<?php
include 'includes/header.php';
?>

<div class="text-center mt-5">
    <h1 class="display-4 fw-bold">Stress Relief Activity Recommender</h1>
    <p class="lead mt-3">Welcome! Take a moment for your mental wellness 🌿</p>
    
    <div class="mt-5">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="assessment.php" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow">Check My Stress Level</a>
            <a href="dashboard.php" class="btn btn-outline-success btn-lg px-5 py-3 rounded-pill shadow ms-2">View Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow">Login to Get Started</a>
            <p class="mt-3">Don't have an account? <a href="register.php" class="text-success text-decoration-none fw-bold">Register here</a>.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
