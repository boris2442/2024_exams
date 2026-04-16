<?php
require 'db.php';
try {


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sql = "INSERT INTO CLIENT (NomComplet, telephone, adresseEmail, Nombreplaces, CodeConfirmation) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['nom'],
            $_POST['tel'],
            $_POST['email'],
            $_POST['places'],
            $_POST['code']
        ]);

        header("Location: index.php"); // Retour à la page principale
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
