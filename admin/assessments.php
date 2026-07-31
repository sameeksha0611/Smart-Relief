<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require '../includes/db.php';
$msg = '';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM stress_assessments WHERE id = ?");
    if ($stmt->execute([$id])) {
        $msg = "Assessment record deleted successfully.";
    }
}

$stmt = $pdo->query("SELECT s.*, u.name as user_name, u.email as user_email FROM stress_assessments s JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC");
$records = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mt-4">
    <div class="col-12">
        <h3 class="mb-4">Stress Assessments</h3>
        <?php if ($msg): ?>
            <div class="alert alert-success"><?= $msg ?></div>
        <?php endif; ?>
        
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Score</th>
                                <th>Level</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['user_name']) ?></td>
                                <td><?= htmlspecialchars($r['user_email']) ?></td>
                                <td><?= $r['score'] ?> / 30</td>
                                <td>
                                    <span class="badge bg-<?= $r['stress_level'] == 'Low' ? 'success' : ($r['stress_level'] == 'Medium' ? 'warning text-dark' : 'danger') ?>">
                                        <?= htmlspecialchars($r['stress_level']) ?>
                                    </span>
                                </td>
                                <td><?= $r['created_at'] ?></td>
                                <td>
                                    <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?');">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
