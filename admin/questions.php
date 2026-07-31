<?php

require '../includes/db.php';
include 'includes/header.php';
$stmt = $pdo->query("
SELECT *
FROM assessment_questions
ORDER BY display_order
");

$questions = $stmt->fetchAll();
?>

<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Assessment Questions</h3>

            <a href="add_question.php" class="btn btn-light btn-sm">
                + Add New Question
            </a>
        </div>

        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th width="10%">#</th>
                        <th width="70%">Question</th>
                        <th width="20%">Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($questions as $q): ?>

                    <tr>
                        <td><?= $q['display_order']; ?></td>

                        <td>
                            <?= htmlspecialchars($q['question_text']); ?>
                        </td>

                        <td>

                            <a href="edit_question.php?id=<?= $q['id']; ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="delete_question.php?id=<?= $q['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this question?')">
                                Delete
                            </a>

                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>
<?php include 'includes/footer.php'; ?>