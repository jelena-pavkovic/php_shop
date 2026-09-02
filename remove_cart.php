<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proizvodID'])) {
    $korisnikID = $_SESSION['korisnikID'];
    $proizvodID = $_POST['proizvodID'];

    $sql = "DELETE FROM korpa WHERE korisnikID = :korisnikID AND proizvodID = :proizvodID";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':korisnikID', $korisnikID, PDO::PARAM_INT);
    $stmt->bindParam(':proizvodID', $proizvodID, PDO::PARAM_INT);
    $stmt->execute();
}

header("Location: cart.php");
exit;
