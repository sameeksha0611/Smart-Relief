<?php
require '../includes/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT * FROM assessment_questions
    WHERE id = ?
");
$stmt->execute([$id]);

$question = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $question_text = trim($_POST['question']);

    $stmt = $pdo->prepare("
        UPDATE assessment_questions
        SET question_text = ?
        WHERE id = ?
    ");

    $stmt->execute([$question_text, $id]);

    header("Location: questions.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-warning text-dark py-3">
                    <h3 class="mb-0">
                        ✏️ Edit Assessment Question
                    </h3>
                </div>

                <div class="card-body p-4">

                    <form method="POST">

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Question
                            </label>

                            <textarea
                                name="question"
                                class="form-control"
                                rows="5"
                                required><?= htmlspecialchars($question['question_text']) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="questions.php"
                               class="btn btn-secondary">
                                ← Back
                            </a>

                            <button type="submit"
                                    class="btn btn-success px-4">
                                Update Question
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>