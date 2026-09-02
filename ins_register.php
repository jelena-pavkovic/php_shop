<?php
include 'conn.php';

$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];

$tip = "U";
$aktivan = 1;

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.php?error=email");
    exit();
}

$sql = "INSERT INTO korisnici (username, password, email, telefon, tip, aktivan) 
                    VALUES (:username, :password, :email, :telefon, :tip, :aktivan)";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':telefon', $telefon);
$stmt->bindParam(':tip', $tip);
$stmt->bindParam(':aktivan', $aktivan);

$stmt->execute();

header("Location:index.php?register=1");
