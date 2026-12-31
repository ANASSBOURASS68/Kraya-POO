
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Ajouter une réservation</title>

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
                <a href="index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="../entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header">
            <h2>Ajouter une réservation</h2>
            <a href="index.php" class="add-button">Retour</a>
        </div>

        <form action="" method="POST" class="client-form">

            <div class="form-group">
                <label for="client">Client</label>
                <select id="client" name="client" required>
                    <option value="">Choisir un client</option>
                    <option value="1">Sara Amrani</option>
                    <option value="2">Karim Bennani</option>
                </select>
            </div>

            <div class="form-group">
                <label for="vehicule">Véhicule</label>
                <select id="vehicule" name="vehicule" required>
                    <option value="">Choisir un véhicule</option>
                    <option value="1">Dacia Duster</option>
                    <option value="2">Toyota Corolla</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut" required>
            </div>

            <div class="form-group">
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin" required>
            </div>

            <div class="form-group">
                <label for="statut">Statut</label>
                <select id="statut" name="statut" required>
                    <option value="">Choisir un statut</option>
                    <option value="en_attente">En attente</option>
                    <option value="confirmee">Confirmée</option>
                    <option value="en_cours">En cours</option>
                    <option value="terminee">Terminée</option>
                    <option value="annulee">Annulée</option>
                </select>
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
