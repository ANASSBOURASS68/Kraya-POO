<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Ajouter un client</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="../index.php">Accueil</a>
                <a href="client.php">Clients</a>
                <a href="../vehicules/index.php">Véhicules</a>
                <a href="../reservations/index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="../entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header">
            <h2>Ajouter un client</h2>
            <a href="client.php" class="add-button">Retour</a>
        </div>

        <form action="" method="POST" class="client-form">

            <div class="form-group">
                <label for="id_client">ID Client</label>
                <input type="text" id="id_client" name="id_client"
                       placeholder="Exemple : C11" required>
            </div>

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom"
                       placeholder="Entrez le nom" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom"
                       placeholder="Entrez le prénom" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="exemple@gmail.com">
            </div>

            <div class="form-group">
                <label for="tele">Téléphone</label>
                <input type="tel" id="tele" name="tele"
                       placeholder="06XXXXXXXX" required>
            </div>

            <div class="form-group">
                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville"
                       placeholder="Entrez la ville">
            </div>

            <div class="form-group">
                <label for="date_permis">Date du permis</label>
                <input type="date" id="date_permis" name="date_permis">
            </div>

            <div class="form-group">
                <label for="source">Source</label>
                <input type="text" id="source" name="source"
                       placeholder="Exemple : Facebook" required>
            </div>

            <div class="form-group">
                <label for="remarque">Remarque</label>
                <textarea id="remarque" name="remarque"
                          placeholder="Ajouter une remarque"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="enregistrer" class="add-button">
                    Enregistrer
                </button>

                <a href="client.php" class="cancel-button">Annuler</a>
            </div>

        </form>

    </main>

    <footer class="footer">
        <p>© 2026 <span>KRAYA</span> - Tous droits réservés.</p>
    </footer>

</body>
</html>
