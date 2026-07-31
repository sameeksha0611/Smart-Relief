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
    $stmt = $pdo->prepare("DELETE FROM mood_entries WHERE id = ?");
    if ($stmt->execute([$id])) {
        $msg = "Mood entry deleted successfully.";
    }
}

$stmt = $pdo->query("SELECT m.*, u.name as user_name, u.email as user_email FROM mood_entries m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC");
$records = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mt-4">
    <div class="col-12">
        <h3 class="mb-4">Mood Logs</h3>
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
                                <th>Mood</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

<?php $count = count($records); ?>

<?php foreach ($records as $r): ?>
<tr>

    <td><?= $count-- ?></td>

    <td><?= htmlspecialchars($r['user_name']) ?></td>

    <td><?= htmlspecialchars($r['user_email']) ?></td>

    <td>
        <?php
        $emoji = '😐';
        if ($r['mood'] == 'Happy') $emoji = '😀';
        if ($r['mood'] == 'Sad') $emoji = '😔';

        echo $emoji . ' ' . htmlspecialchars($r['mood']);
        ?>
    </td>

    <td><?= $r['created_at'] ?></td>

    <td>
        <a href="?delete=<?= $r['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this record?');">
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
    </div>
</div>

<?php include 'includes/footer.php'; ?>
