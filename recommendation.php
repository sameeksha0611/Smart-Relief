<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'includes/db.php';

$stress_level = "Unknown";
if (isset($_SESSION['latest_stress_level'])) {
    $stress_level = $_SESSION['latest_stress_level'];
} else {
    $stmt = $pdo->prepare("SELECT stress_level FROM stress_assessments WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    if ($result) {
        $stress_level = $result['stress_level'];
    } else {
        header("Location: assessment.php");
        exit();
    }
}

$recommendation_text = "";
$action_link = "";
$action_text = "";

if ($stress_level == "Low") {
    $recommendation_text = "You are currently experiencing a Low level of stress. Taking a short break and relaxing is a great way to maintain this positive state.";
    $action_link = "low.php";
    $action_text = "Take a 2-Min Break";
} elseif ($stress_level == "Medium") {
    $recommendation_text = "You are experiencing Medium stress. A quick breathing exercise and listening to relaxing music can help you refocus and calm your mind.";
    $action_link = "medium.php";
    $action_text = "Start Breathing Exercise";
} elseif ($stress_level == "High") {
    $recommendation_text = "You are experiencing High stress. It's important to step away from your work. Try this simple distraction game to break the cycle of stressful thoughts.";
    $action_link = "high.php";
    $action_text = "Play a Relaxing Game";
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 mt-5">
        <div class="card shadow border-0 text-center">
            <div class="card-body p-5">
                <h2 class="mb-4">Your Recommendation</h2>
                <h4 class="mb-3">
                    Detected Stress Level: 
                    <span class="badge bg-<?= $stress_level == 'Low' ? 'success' : ($stress_level == 'Medium' ? 'warning text-dark' : 'danger') ?>">
                        <?= htmlspecialchars($stress_level) ?>
                    </span>
                </h4>
                <p class="lead mb-5"><?= $recommendation_text ?></p>
                <a href="<?= $action_link ?>" class="btn btn-primary btn-lg rounded-pill shadow px-5 py-3"><?= $action_text ?></a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
