<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Insertion Client</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border: 1px solid #ccc;
            width: 500px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header,
        footer {
            background: #fff;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }

        footer {
            border-top: 1px solid #ccc;
            border-bottom: none;
            display: flex;
            justify-content: space-between;
            padding: 15px;
        }

        h2 {
            text-align: center;
            margin: 10px 0;
            font-weight: normal;
        }

        form {
            padding: 20px;
        }

        .field-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        label {
            flex: 1;
            font-size: 0.9em;
        }

        input,
        select {
            flex: 1.5;
            padding: 8px;
            border: 1px solid #888;
            border-radius: 3px;
        }

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        button {
            padding: 10px 30px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            color: white;
            font-weight: bold;
            margin: 0 10px;
        }

        .btn-valider {
            background-color: #000;
        }

        .btn-annuler {
            background-color: #000;
        }

        .count-box {
            border: 1px solid #000;
            padding: 5px 15px;
        }
        .btn-annuler {
            background-color: #000;
            padding: 10px 30px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>Entête de page</header>
        <h2>Insertion d'un Client</h2>

        <form id="clientForm" action="save_client.php" method="POST">
            <div class="field-group">
                <label>Nom Complet :</label>
                <input type="text" name="nom" id="nom">
            </div>
            <div class="field-group">
                <label>Téléphone :</label>
                <input type="text" name="tel" id="tel">
            </div>
            <div class="field-group">
                <label>Adresse E-mail :</label>
                <input type="email" name="email" id="email">
            </div>
            <div class="field-group">
                <label>Classe Bus :</label>
                <select name="classe" id="classe">
                    <option value="VIP">VIP</option>
                    <option value="Classique">Classique</option>
                </select>
            </div>
            <div class="field-group">
                <label>Date de Voyage :</label>
                <input type="date" name="date_voyage">
            </div>
            <div class="field-group">
                <label>Nombre de Places :</label>
                <input type="number" name="places">
            </div>
            <div class="field-group">
                <label>Code de Confirmation :</label>
                <input type="text" name="code">
            </div>

            <div class="buttons">
                <button type="submit" class="btn-valider">Valider</button>
                <a href="index.php" class="btn btn-annuler">Annuler</a >
            </div>
        </form>

        <footer>
            <div>Nombre de Clients :</div>
            <!-- <div>Pied de page</div> -->
            <div class="count-box">
                <?php include 'count_clients.php'; ?>
            </div>
        </footer>
    </div>
    <script>
        document.getElementById('clientForm').addEventListener('submit', function(e) {
            let nom = document.getElementById('nom').value;
            let tel = document.getElementById('tel').value;
            let email = document.getElementById('email').value;
            let classe = document.getElementById('classe').value;

            if (nom === "" || tel === "" || email === "" || classe === "") {
                alert("Veuillez remplir les quatre premiers champs !");
                e.preventDefault(); // Empêche l'envoi du formulaire
            }
        });
    </script>

</body>
</html>
