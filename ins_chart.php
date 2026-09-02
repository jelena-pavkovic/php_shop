<?php
session_start();
include 'conn.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ID_proizvoda'])) {
    try {
        $korisnikID = $_POST['ID_korisnika'];
        $proizvodID = $_POST['ID_proizvoda'];
        $cena = $_POST['cena'];
        $kolicina = isset($_POST['kolicina']) ? max(1, (int) $_POST['kolicina']) : 1;

        $checkSql = "SELECT * FROM korpa WHERE korisnikID = :korisnikID AND proizvodID = :proizvodID";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->bindParam(':korisnikID', $korisnikID);
        $checkStmt->bindParam(':proizvodID', $proizvodID);
        $checkStmt->execute();

        $pdo->beginTransaction();

        if ($checkStmt->rowCount() > 0) {
            $updateSql = "UPDATE korpa SET 
                         kolicina = kolicina + :kolicina, 
                         ukupnaCena = (kolicina + :kolicina) * (SELECT cena FROM proizvodi WHERE proizvodID = :proizvodID) 
                         WHERE korisnikID = :korisnikID AND proizvodID = :proizvodID";

            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->bindParam(':kolicina', $kolicina);
            $updateStmt->bindParam(':korisnikID', $korisnikID);
            $updateStmt->bindParam(':proizvodID', $proizvodID);
            $updateStmt->execute();
        } else {
            $ukupnaCena = $cena * $kolicina;

            $insertSql = "INSERT INTO korpa (korisnikID, proizvodID, kolicina, ukupnaCena) 
                         VALUES (:korisnikID, :proizvodID, :kolicina, :ukupnaCena)";

            $insertStmt = $pdo->prepare($insertSql);
            $insertStmt->bindParam(':korisnikID', $korisnikID);
            $insertStmt->bindParam(':proizvodID', $proizvodID);
            $insertStmt->bindParam(':kolicina', $kolicina);
            $insertStmt->bindParam(':ukupnaCena', $ukupnaCena);
            $insertStmt->execute();
        }

        $updateStockSql = "UPDATE proizvodi SET stanje = stanje - :kolicina WHERE proizvodID = :proizvodID";
        $updateStockStmt = $pdo->prepare($updateStockSql);
        $updateStockStmt->bindParam(':kolicina', $kolicina);
        $updateStockStmt->bindParam(':proizvodID', $proizvodID);
        $updateStockStmt->execute();

        $pdo->commit();

        header("Location: shop.php?msg=uspesno");
        exit();

    } catch (PDOException $e) {
        header("Location: shop.php?msg=greska");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>