<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A' && isset($_POST['proizvodi'])) {
    foreach ($_POST['proizvodi'] as $proizvodID => $data) {
        $sql = "UPDATE proizvodi SET cena = :cena, stanje = :stanje, kategorijaID = :kategorijaID,
                 proizvodjacID = :proizvodjacID, status = :status WHERE proizvodID = :proizvodID";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':cena' => $data['cena'],
            ':stanje' => $data['stanje'],
            ':kategorijaID' => $data['kategorijaID'],
            ':proizvodjacID' => $data['proizvodjacID'],
            ':status' => $data['status'],
            ':proizvodID' => $proizvodID
        ]);
    }
}

header("Location: admin.php#proizvod");
exit();
