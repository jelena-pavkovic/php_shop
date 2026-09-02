<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A') {
    $proizvodID = !empty($_POST['proizvodID']) ? $_POST['proizvodID'] : null;
    $kategorijaID = !empty($_POST['kategorijaID']) ? $_POST['kategorijaID'] : null;
    $postotak = $_POST['postotak'] ?? 0;
    $start_at = $_POST['start_at'] ?? null;
    $end_at = $_POST['end_at'] ?? null;

    if (($proizvodID || $kategorijaID) && $start_at && $end_at) {
        $sql = "INSERT INTO akcije (proizvodID, kategorijaID, postotak, start_at, end_at)
                VALUES (:proizvodID, :kategorijaID, :postotak, :start_at, :end_at)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':proizvodID' => $proizvodID,
            ':kategorijaID' => $kategorijaID,
            ':postotak' => $postotak,
            ':start_at' => $start_at,
            ':end_at' => $end_at
        ]);
    }


}

header("Location: admin.php#akcija");
exit;