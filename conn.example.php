<?php
$server = "localhost";
$dbname = "shop_2023201325";
$username = "shop_user";
$password = "VAŠA_LOZINKA";

$pdo = new PDO("mysql:host=$server;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);