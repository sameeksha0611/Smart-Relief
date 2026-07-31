<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'includes/db.php';

$stmt = $pdo->query("
SELECT *
FROM assessment_questions
ORDER BY display_order
");

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$options = [
    0 => "Never",
    1 => "Sometimes",
    2 => "Often",
    3 => "Almost Always"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $total_score = 0;

    foreach ($questions as $index => $q) {
        if (isset($_POST["q_$index"])) {
            $total_score += (int)$_POST["q_$index"];
        }
    }

    if ($total_score <= 10) {
        $stress_level = "Low";
    } elseif ($total_score <= 20) {
        $stress_level = "Medium";
    } else {
        $stress_level = "High";
    }

    $stmt = $pdo->prepare(
        "INSERT INTO stress_assessments (user_id, score, stress_level)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $_SESSION['user_id'],
        $total_score,
        $stress_level
    ]);

    $_SESSION['latest_stress_level'] = $stress_level;

    header("Location: recommendation.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container my-5">

    <div class="assessment-card">

        <h2 class="text-center text-success fw-bold mb-3">
            🌿 Stress Assessment Questionnaire
        </h2>

        <p class="text-center text-muted mb-5">
            Answer the following questions honestly to determine your current
            stress level and receive personalized recommendations.
        </p>

        <form method="POST">

           <?php foreach ($questions as $index => $question): ?>

                <div class="question-box mb-4">

                    <h5 class="fw-bold mb-3">
                        Question <?= $index + 1 ?>
                    </h5>

                   <p><?= htmlspecialchars($question['question_text']) ?></p>

                    <div class="option-group">

                        <?php foreach ($options as $val => $label): ?>

                            <div class="option-item">

                                <input
                                    type="radio"
                                    name="q_<?= $index ?>"
                                    id="q_<?= $index ?>_<?= $val ?>"
                                    value="<?= $val ?>"
                                    required>

                                <label for="q_<?= $index ?>_<?= $val ?>">
                                    <?= $label ?>
                                </label>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endforeach; ?>

            <div class="text-center mt-4">
                <button type="submit" class="submit-btn w-100">
                    Submit Assessment
                </button>
            </div>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>