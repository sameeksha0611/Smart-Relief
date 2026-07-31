<?php
require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $question = trim($_POST['question']);

$stmt = $pdo->query("
    SELECT COALESCE(MAX(display_order),0) + 1 AS next_order
    FROM assessment_questions
");

$nextOrder = $stmt->fetch()['next_order'];

$stmt = $pdo->prepare("
    INSERT INTO assessment_questions
    (question_text, display_order)
    VALUES (?, ?)
");

$stmt->execute([$question, $nextOrder]);

    header("Location: questions.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="admin-card">

                <h2 class="admin-title text-center mb-4">
                    ➕ Add Assessment Question
                </h2>

                <form method="POST">

                    <div class="mb-4 text-start">
                        <label class="form-label fw-bold mb-2">
                            Question
                        </label>

                        <textarea
                            name="question"
                            rows="4"
                            class="form-control admin-form-control"
                            placeholder="Enter assessment question..."
                            required></textarea>
                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="questions.php"
                           class="btn btn-secondary admin-btn">
                            ← Back
                        </a>

                        <button type="submit"
                                class="btn btn-success admin-btn">
                            Save Question
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>