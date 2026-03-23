<?php
require_once 'db.php';
require_once 'auth.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_reg = $_SESSION['user_reg'];
    $stmt = $pdo->prepare("DELETE FROM field_reports WHERE id = ? AND registration_no = ?");
    $stmt->execute([$id, $user_reg]);
}

header("Location: index1.php?msg=deleted");
exit;
?>