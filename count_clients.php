<?php
// Connexion rapide pour le comptage
require 'db.php';
$res = $pdo->query("SELECT COUNT(*) FROM CLIENT");
$count = $res->fetchColumn();
echo str_pad($count, 2, "0", STR_PAD_LEFT); 
?>
