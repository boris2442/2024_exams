<?php
require 'db.php';
try {
    $query = $pdo->query("SELECT * FROM CLIENT ORDER BY idClient DESC");
    $clients = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
$count = $pdo->query("SELECT COUNT(*) FROM CLIENT")->fetchColumn();
?>

<head>
    <meta charset="UTF-8">
    <title>Liste des Clients</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            color: white;
        }

        .btn-edit {
            background-color: #4CAF50;
        }

        .btn-delete {
            background-color: #f44336;
        }
    </style>
</head>

<body>
    <h1>Liste des Clients Enregistrés</h1>
    <p>Total des clients : <?= $count ?></p>
    <div class="btn-group">
        <a href="insertClient.php" class="">Ajouter un client</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom Complet</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Places</th>
            <th>Actions</th>

        </tr>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= $client['idClient'] ?></td>
                <td><?= htmlspecialchars($client['NomComplet']) ?></td>
                <td><?= htmlspecialchars($client['telephone']) ?></td>
                <td><?= htmlspecialchars($client['adresseEmail']) ?></td>
                <td><?= $client['Nombreplaces'] ?></td>
                <td>
                    <a href="editer_client.php?id=<?= $client['idClient'] ?>" class="btn
btn-edit">Modifier</a>
                    <a href="supprimer_client.php?id=<?= $client['idClient'] ?>" class="btn btn-delete"
                        onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>
