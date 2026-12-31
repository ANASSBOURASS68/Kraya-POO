
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Ajouter un paiement</title>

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
                <a href="index.php">Paiements</a>
                <a href="../entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header">
            <h2>Ajouter un paiement</h2>
            <a href="index.php" class="add-button">Retour</a>
        </div>

        <form action="" method="POST" class="client-form">

            <div class="form-group">
                <label for="reservation">Réservation</label>
                <select id="reservation" name="reservation" required>
                    <option value="">Choisir une réservation</option>
                    <option value="1">Réservation #1 - Sara Amrani</option>
                    <option value="2">Réservation #2 - Karim Bennani</option>
                </select>
            </div>

            <div class="form-group">
                <label for="montant">Montant (DH)</label>
                <input type="number" id="montant" name="montant"
                       placeholder="Exemple : 600" required>
            </div>

            <div class="form-group">
                <label for="mode">Mode de paiement</label>
                <select id="mode" name="mode" required>
                    <option value="">Choisir un mode</option>
                    <option value="especes">Espèces</option>
                    <option value="carte">Carte</option>
                    <option value="virement">Virement</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date">Date de paiement</label>
                <input type="date" id="date" name="date" required>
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
