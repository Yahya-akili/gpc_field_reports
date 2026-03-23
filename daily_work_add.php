<?php
require_once 'db.php';
require_once 'auth.php';

$user_reg = $_SESSION['user_reg'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $work_date = $_POST['work_date'];
    $activities_done = trim($_POST['activities_done']);
    $new_skills_learnt = trim($_POST['new_skills_learnt']);
    $supervisor_comment = trim($_POST['supervisor_comment']);
    $supervisor_name = trim($_POST['supervisor_name']);
    $supervisor_signature = trim($_POST['supervisor_signature']);

    $errors = [];
    if (empty($work_date)) $errors[] = "Work date is required.";
    if (empty($activities_done)) $errors[] = "Activities done is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO daily_work (registration_no, work_date, activities_done, new_skills_learnt, supervisor_comment, supervisor_name, supervisor_signature) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_reg, $work_date, $activities_done, $new_skills_learnt, $supervisor_comment, $supervisor_name, $supervisor_signature])) {
            header("Location: daily_work.php?msg=added");
            exit;
        } else {
            $errors[] = "Failed to save entry.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Daily Work Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4" style="max-width: 800px;">
        <h2>Add Daily Work Entry</h2>
        <a href="daily_work.php" class="btn btn-secondary mb-3">Back to List</a>

        <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="work_date" class="form-label">Date *</label>
                <input type="date" class="form-control" id="work_date" name="work_date" required>
            </div>
            <div class="mb-3">
                <label for="activities_done" class="form-label">Activities Done *</label>
                <textarea class="form-control" id="activities_done" name="activities_done" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label for="new_skills_learnt" class="form-label">New Skills Learnt</label>
                <textarea class="form-control" id="new_skills_learnt" name="new_skills_learnt" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="supervisor_comment" class="form-label">Supervisor Comment</label>
                <textarea class="form-control" id="supervisor_comment" name="supervisor_comment" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="supervisor_name" class="form-label">Name of Field Supervisor</label>
                <input type="text" class="form-control" id="supervisor_name" name="supervisor_name">
            </div>
            <div class="mb-3">
                <label for="supervisor_signature" class="form-label">Signature (Field Supervisor)</label>
                <input type="text" class="form-control" id="supervisor_signature" name="supervisor_signature">
            </div>
            <button type="submit" class="btn btn-primary">Save Entry</button>
            <a href="daily_work.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>