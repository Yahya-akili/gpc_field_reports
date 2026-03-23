<?php
require_once 'db.php';
require_once 'auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_reg = $_SESSION['user_reg'];
    $stmt = $pdo->prepare("DELETE FROM daily_work WHERE id = ? AND registration_no = ?");
    $stmt->execute([$id, $user_reg]);
}
header("Location: daily_work.php?msg=deleted");
exit;