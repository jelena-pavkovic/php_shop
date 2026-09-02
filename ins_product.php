<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A') {
    $naziv = $_POST['naziv'] ?? '';
    $imgURL = $_POST['imgURL'] ?? '';
    $cena = $_POST['cena'] ?? 0;
    $stanje = $_POST['stanje'] ?? 0;
    $kategorijaID = $_POST['kategorijaID'] ?? null;
    $proizvodjacID = $_POST['proizvodjacID'] ?? null;
    $status = $_POST['status'] ?? 'N';

    $sql = "INSERT INTO proizvodi (naziv, imgURL, cena, stanje, kategorijaID, proizvodjacID, status)
            VALUES (:naziv, :imgURL, :cena, :stanje, :kategorijaID, :proizvodjacID, :status)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':naziv' => $naziv,
        ':imgURL' => $imgURL,
        ':cena' => $cena,
        ':stanje' => $stanje,
        ':kategorijaID' => $kategorijaID,
        ':proizvodjacID' => $proizvodjacID,
        ':status' => $status
    ]);
}

header("Location: admin.php#proizvod");
exit();