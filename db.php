<?php
//connexion a la bd
$host = 'localhost';
$dbname = 'AgenceVoyage';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connexion réussie à la base de données.";
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
