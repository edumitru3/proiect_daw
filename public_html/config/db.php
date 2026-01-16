<?php
$host = "localhost";
$dbname = "edumitru_proiect_daw";
$user = "edumitru_proiect_daw";
$pass = "proiect_daw";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
} catch (PDOException $e) {
    die("Eroare conexiune DB.");
}
