
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Ajouter un véhicule</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="../index.php">Accueil</a>
                <a href="../clients/index.php">Clients</a>
                <a href="index.php">Véhicules</a>
                <a href="../reservations/index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="../entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header">
            <h2>Ajouter un véhicule</h2>
            <a href="index.php" class="add-button">Retour</a>
        </div>

        <form action="" method="POST" class="client-form">

            <div class="form-group">
                <label for="marque">Marque</label>
                <input type="text" id="marque" name="marque"
                       placeholder="Exemple : Dacia" required>
            </div>

            <div class="form-group">
                <label for="modele">Modèle</label>
                <input type="text" id="modele" name="modele"
                       placeholder="Exemple : Duster" required>
            </div>

            <div class="form-group">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" id="immatriculation" name="immatriculation"
                       placeholder="12345-A-6" required>
            </div>

            <div class="form-group">
                <label for="prix">Prix par jour (DH)</label>
                <input type="number" id="prix" name="prix"
                       placeholder="Exemple : 450" required>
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
