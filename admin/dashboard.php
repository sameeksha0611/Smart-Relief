<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../includes/db.php';

$stats = [];
$stats['users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['assessments'] = $pdo->query("SELECT COUNT(*) FROM stress_assessments")->fetchColumn();
$stats['moods'] = $pdo->query("SELECT COUNT(*) FROM mood_entries")->fetchColumn();
$stats['questions'] = $pdo->query("SELECT COUNT(*) FROM assessment_questions")->fetchColumn();

include 'includes/header.php';
?>

<div class="row mt-4">

    <div class="col-12 mb-4">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">
            Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>.
            Here is the system overview.
        </p>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h1 class="display-4"><?= $stats['users'] ?></h1>
                <a href="users.php" class="text-white text-decoration-none">
                    Manage Users ➜
                </a>
            </div>
        </div>
    </div>

    <!-- Stress Assessments -->
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Stress Assessments</h5>
                <h1 class="display-4"><?= $stats['assessments'] ?></h1>
                <a href="assessments.php" class="text-white text-decoration-none">
                    View Records ➜
                </a>
            </div>
        </div>
    </div>

    <!-- Mood Entries -->
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Moods Logged</h5>
                <h1 class="display-4"><?= $stats['moods'] ?></h1>
                <a href="moods.php" class="text-dark text-decoration-none">
                    View Records ➜
                </a>
            </div>
        </div>
    </div>

    <!-- Manage Questionnaire -->
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Questionnaire</h5>
                <h1 class="display-4"><?= $stats['questions'] ?></h1>
                <a href="questions.php" class="text-white text-decoration-none">
                    Manage Questions ➜
                </a>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>