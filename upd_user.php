<?php
include 'session_checker.php';
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['tip'] === 'A' && isset($_POST['korisnici'])) {
    foreach ($_POST['korisnici'] as $korisnik) {
        $sql = "UPDATE korisnici SET aktivan = :aktivan WHERE korisnikID = :korisnikID";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':aktivan' => (int) $korisnik['aktivan'],
            ':korisnikID' => (int) $korisnik['korisnikID']
        ]);
    }
}

header("Location: admin.php#korisnici");
exit;