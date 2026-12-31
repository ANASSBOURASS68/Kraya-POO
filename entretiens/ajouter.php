
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Ajouter un entretien</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="../index.php">Accueil</a>
                <a href="../clients/client.php">Clients</a>
                <a href="../vehicules/index.php">Véhicules</a>
                <a href="../reservations/index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header flex flex-col md:flex-row">
            <h2>Ajouter un entretien</h2>
            <a href="index.php" class="add-button">Retour</a>
        </div>

        <form action="" method="POST" class="client-form">

            <div class="form-group">
                <label for="vehicule">Véhicule</label>
                <select id="vehicule" name="vehicule" required>
                    <option value="">Choisir un véhicule</option>
                    <option value="1">Dacia Duster</option>
                    <option value="2">Toyota Corolla</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date_entretien">Date d'entretien</label>
                <input type="date" id="date_entretien" name="date_entretien" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description"
                       placeholder="Exemple : Vidange" required>
            </div>

            <div class="form-group">
                <label for="cout">Coût (DH)</label>
                <input type="number" id="cout" name="cout"
                       placeholder="Exemple : 500" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="enregistrer" class="add-button">
                    Enregistrer
                </button>

                <a href="index.php" class="cancel-button">Annuler</a>
            </div>

        </form>

    </main>

    <footer class="footer">
        <p>© 2026 <span>KRAYA</span> - Tous droits réservés.</p>
    </footer>

</body>
</html>
