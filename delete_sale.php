<?php
include 'session_checker.php';
include 'conn.php';

if (isset($_GET['id']) && $_SESSION['tip'] === 'A') {
    $id = (int) $_GET['id'];

    $sql = "DELETE FROM akcije WHERE akcijaID = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

header("Location: admin.php#akcija");
exit;