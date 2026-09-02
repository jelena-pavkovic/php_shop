<?php
session_start();

if (isset($_POST['username'], $_POST['password']) && !empty($_POST['username']) && !empty($_POST['password'])) {

    include 'conn.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    $aktivan = 1;

    $upit = $pdo->prepare("SELECT * FROM korisnici WHERE username = :username AND password = :password AND aktivan =:aktivan");
    $upit->bindParam(':username', $username);
    $upit->bindParam(':password', $password);
    $upit->bindParam(':aktivan', $aktivan);

    $upit->execute();

    $rezultat = $upit->fetch(PDO::FETCH_ASSOC);

    if (!$rezultat) {
        header("Location:index.php?error=2");
        exit();
    } else {
        $_SESSION['korisnikID'] = $rezultat['korisnikID'];
        $_SESSION['email'] = $rezultat['email'];
        $_SESSION['telefon'] = $rezultat['telefon'];
        $_SESSION['tip'] = $rezultat['tip'];

        if ($_SESSION['tip'] == 'A') {
            header("Location:admin.php");
            exit();
        }
        if ($_SESSION['tip'] == 'U') {
            header("Location:user.php");
            exit();
        }
    }
} else {
    header("Location:index.php?error=1");
    exit();
}

