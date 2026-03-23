<?php
require_once 'db.php';
require_once 'auth.php';

if (!isset($_GET['id'])) {
    header("Location: daily_work.php");
    exit;
}

$id = $_GET['id'];
$user_reg = $_SESSION['user_reg'];

$stmt = $pdo->prepare("SELECT * FROM daily_work WHERE id = ? AND registration_no = ?");
$stmt->execute([$id, $user_reg]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    header("Location: daily_work.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Daily Work Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Daily Work Entry Details</h2>
        <a href="daily_work.php" class="btn btn-secondary mb-3">Back to List</a>
        <div class="card">
            <div class="card-body">
                <p><strong>Date:</strong> <?php echo $entry['work_date']; ?></p>
                <p><strong>Activities Done:</strong><br><?php echo nl2br(htmlspecialchars($entry['activities_done'])); ?></p>
                <p><strong>New Skills Learnt:</strong><br><?php echo nl2br(htmlspecialchars($entry['new_skills_learnt'])); ?></p>
                <p><strong>Supervisor Comment:</strong><br><?php echo nl2br(htmlspecialchars($entry['supervisor_comment'])); ?></p>
                <p><strong>Name of Field Supervisor:</strong> <?php echo htmlspecialchars($entry['supervisor_name']); ?></p>
                <p><strong>Supervisor Signature:</strong> <?php echo htmlspecialchars($entry['supervisor_signature']); ?></p>
                <p><small>Created: <?php echo $entry['created_at']; ?></small></p>
                <p><small>Last Updated: <?php echo $entry['updated_at']; ?></small></p>
            </div>
        </div>
    </div>
</body>
</html>