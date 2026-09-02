<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A') {
    $naziv = trim($_POST['naziv'] ?? '');

    if (!empty($naziv)) {
        $sql = "INSERT INTO proizvodjaci (naziv) VALUES (:naziv)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':naziv' => $naziv]);
    }
}

header("Location: admin.php#proizvodjac");
exit;