<?php
$pdo = new PDO("mysql:host=localhost;dbname=AgenceVoyage", "root", "");

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM CLIENT WHERE idClient = ?");
    $stmt->execute([$_GET['id']]);
    $client = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE CLIENT SET NomComplet=?, telephone=?, adresseEmail=?, Nombreplaces=? WHERE idClient=?";
    $pdo->prepare($sql)->execute([
        $_POST['nom'],
        $_POST['tel'],
        $_POST['email'],
        $_POST['places'],
        $_POST['id']
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Client</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #fff;
            width: 450px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0f172a;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-save {
            background: #3b82f6;
            color: white;
        }

        .btn-save:hover {
            background: #2563eb;
        }

        .btn-cancel {
            background: #ef4444;
            color: white;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            line-height: 35px;
        }

        .btn-cancel:hover {
            background: #dc2626;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>✏️ Modifier Client</h2>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $client['idClient'] ?>">

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom" value="<?= $client['NomComplet'] ?>">
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="tel" value="<?= $client['telephone'] ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $client['adresseEmail'] ?>">
            </div>

            <div class="form-group">
                <label>Nombre de places</label>
                <input type="number" name="places" value="<?= $client['Nombreplaces'] ?>">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-save">💾 Enregistrer</button>
                <a href="liste_clients.php" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </div>

    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            const inputs = document.querySelectorAll("input[type='text'], input[type='email'], input[type='number']");

            for (let input of inputs) {
                if (input.value.trim() === "") {
                    alert("Tous les champs sont obligatoires !");
                    e.preventDefault();
                    return;
                }
            }
        });
    </script>

</body>

</html>
