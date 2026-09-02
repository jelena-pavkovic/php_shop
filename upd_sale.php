<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A' && isset($_POST['akcije'])) {
    foreach ($_POST['akcije'] as $akcijaID => $data) {
        $sql = "UPDATE akcije SET postotak = :postotak, start_at = :start_at, end_at = :end_at WHERE akcijaID = :akcijaID";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':postotak' => $data['postotak'],
            ':start_at' => $data['start_at'],
            ':end_at' => $data['end_at'],
            ':akcijaID' => $data['akcijaID']
        ]);
    }
}

header("Location: admin.php#akcija");
exit;